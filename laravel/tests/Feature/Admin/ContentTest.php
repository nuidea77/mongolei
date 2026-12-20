<?php

namespace Tests\Feature\Admin;

use App\Models\Faq;
use App\Models\Page;
use App\Models\Setting;
use App\Models\UiString;
use App\Support\HtmlSanitizer;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ContentTest extends AdminTestCase
{
    public function test_sanitizer_drops_dangerous_html(): void
    {
        $out = HtmlSanitizer::clean('<p style="x" class="y" onclick="z()">Hi <b>there</b></p><script>alert(1)</script><style>p{}</style>'
            .'<img src="javascript:alert(1)" onerror="x()"><img src="/storage/uploads/a.jpg" alt="A"><a href=" JaVa&#10;script:alert(1)">x</a>'
            .'<a href="https://e.com" target="_blank">e</a><iframe src="https://evil"></iframe><font color="red">plain</font><h2>Ü 한글</h2>');

        $this->assertStringNotContainsString('script', strtolower($out));
        $this->assertStringNotContainsString('style', $out);
        $this->assertStringNotContainsString('onclick', $out);
        $this->assertStringNotContainsString('onerror', $out);
        $this->assertStringNotContainsString('class=', $out);
        $this->assertStringNotContainsString('iframe', $out);
        $this->assertStringNotContainsString('<font', $out);
        $this->assertStringContainsString('<p>Hi <b>there</b></p>', $out);
        $this->assertStringContainsString('<img src="/storage/uploads/a.jpg" alt="A">', $out);
        $this->assertStringContainsString('rel="noopener noreferrer"', $out);
        $this->assertStringContainsString('plain', $out);
        $this->assertStringContainsString('<h2>Ü 한글</h2>', $out);
        $this->assertSame('', HtmlSanitizer::clean('<script>x</script>'));
    }

    public function test_upload_stores_image(): void
    {
        Storage::fake('public');
        $this->actingAsAdmin();

        $res = $this->postJson(route('admin.upload'), ['file' => UploadedFile::fake()->image('photo.jpg', 40, 30)]);
        $res->assertOk()->assertJsonStructure(['url']);
        $url = $res->json('url');
        $this->assertStringStartsWith('/storage/uploads/', $url);
        Storage::disk('public')->assertExists(substr($url, strlen('/storage/')));

        $this->postJson(route('admin.upload'), ['file' => UploadedFile::fake()->create('doc.pdf', 10, 'application/pdf')])->assertStatus(422);
        $this->postJson(route('admin.upload'), ['file' => UploadedFile::fake()->image('big.jpg')->size(9000)])->assertStatus(422);
    }

    public function test_upload_requires_admin(): void
    {
        $this->postJson(route('admin.upload'), [])->assertUnauthorized();
        Storage::fake('public');
        $this->actingAs(\App\Models\User::factory()->create(['is_admin' => false]))->postJson(route('admin.upload'), ['file' => UploadedFile::fake()->image('a.jpg')])->assertForbidden();
    }

    public function test_settings_update(): void
    {
        $this->seedContent();
        $this->actingAsAdmin();

        $this->put(route('admin.settings.update'), [
            'contact' => ['phone' => '+976 99', 'whatsapp' => '+976 88', 'email' => 'info@example.com', 'map' => 'https://maps', 'address' => ['en' => 'UB', 'de' => 'UB DE', 'ko' => '울란']],
            'social' => ['facebook' => 'https://fb.com/x', 'instagram' => '', 'messenger' => ''],
            'home' => [
                'hero_title' => ['en' => 'The <em onclick="x">endless</em> sky<script>1</script>', 'de' => 'Der Himmel', 'ko' => '하늘'],
                'hero_text' => ['en' => 'Ride', 'de' => 'Reiten', 'ko' => '승마'],
                'hero_images' => ['/assets/img/1.jpg', '', '/storage/uploads/2.jpg'],
                'split_image' => '/assets/img/split.jpg',
                'seasons' => [['slug' => 'spring', 'image' => '/s.jpg', 'months' => ['en' => 'Mar', 'de' => 'März', 'ko' => '3월'], 'text' => ['en' => 'a', 'de' => 'b', 'ko' => 'c']]],
                'gallery' => [['image' => '/g1.jpg', 'caption' => ['en' => 'One', 'de' => 'Eins', 'ko' => '하나']], ['image' => '', 'caption' => ['en' => 'dropped']]],
            ],
        ])->assertSessionHasNoErrors()->assertRedirect(route('admin.settings.edit'));

        $all = Setting::query()->pluck('value', 'key');
        $this->assertSame('+976 99', $all['contact.phone']);
        $this->assertSame('UB DE', $all['contact.address']['de']);
        $this->assertSame('The <em>endless</em> sky', $all['home.hero_title']['en']);
        $this->assertSame(['/assets/img/1.jpg', '/storage/uploads/2.jpg'], $all['home.hero_images']);
        $this->assertSame('März', $all['home.seasons'][0]['months']['de']);
        $this->assertCount(1, $all['home.gallery']);
        $this->assertSame('하나', $all['home.gallery'][0]['caption']['ko']);
        $this->assertSame('+976 99', Setting::get('contact.phone'), 'cache is cleared');

        $this->put(route('admin.settings.update'), ['contact' => ['email' => 'not-an-email']])->assertSessionHasErrors('contact.email');
    }

    public function test_ui_string_overrides(): void
    {
        $this->actingAsAdmin();
        $key = array_key_first(json_decode(file_get_contents(lang_path('de.json')), true));

        $this->get(route('admin.ui-strings.index', ['q' => $key]))->assertOk()->assertSee($key);

        $this->put(route('admin.ui-strings.update'), ['rows' => [
            ['key' => $key, 'en' => '', 'de' => 'Neu', 'ko' => ''],
            ['key' => 'Untouched key', 'en' => '', 'de' => '', 'ko' => ''],
        ]])->assertRedirect();
        $this->assertSame('Neu', UiString::where('key', $key)->value('de'));
        $this->assertFalse(UiString::where('key', 'Untouched key')->exists());
        $this->assertSame('Neu', __($key, [], 'de'));

        // all blank → the override is removed
        $this->put(route('admin.ui-strings.update'), ['rows' => [['key' => $key, 'en' => '', 'de' => '', 'ko' => '']]])->assertRedirect();
        $this->assertFalse(UiString::where('key', $key)->exists());
    }

    public function test_page_crud(): void
    {
        $this->actingAsAdmin();
        $this->post(route('admin.pages.store'), [
            'type' => 'blog', 'slug' => '', 'title' => ['en' => 'My First Post', 'de' => 'Mein Beitrag', 'ko' => '첫 글'],
            'excerpt' => ['en' => 'Ex'], 'body' => ['en' => '<p>Hi</p><script>x</script>', 'de' => '<p>Hallo</p>', 'ko' => ''],
            'hero_image' => '/storage/uploads/p.jpg', 'is_published' => '1', 'sort' => '2',
        ])->assertSessionHasNoErrors();

        $page = Page::where('slug', 'my-first-post')->firstOrFail();
        $this->assertSame('blog', $page->type);
        $this->assertSame('<p>Hi</p>', $page->body['en']);

        $this->put(route('admin.pages.update', $page), ['type' => 'blog', 'slug' => 'my-first-post', 'title' => ['en' => 'Renamed']])->assertSessionHasNoErrors();
        $this->assertSame('Renamed', $page->fresh()->title['en']);
        $this->assertFalse($page->fresh()->is_published);

        // same slug in another type is fine, in the same type not
        $this->post(route('admin.pages.store'), ['type' => 'page', 'slug' => 'my-first-post', 'title' => ['en' => 'X']])->assertSessionHasNoErrors();
        $this->post(route('admin.pages.store'), ['type' => 'blog', 'slug' => 'my-first-post', 'title' => ['en' => 'X']])->assertSessionHasErrors('slug');

        $this->delete(route('admin.pages.destroy', $page))->assertRedirect(route('admin.pages.index', ['type' => 'blog']));
        $this->assertDatabaseMissing('pages', ['id' => $page->id]);
    }

    public function test_faq_crud(): void
    {
        $this->actingAsAdmin();
        $this->post(route('admin.faqs.store'), [
            'group' => ['en' => 'General', 'de' => 'Allgemein', 'ko' => '일반'],
            'question' => ['en' => 'Visa?', 'de' => 'Visum?', 'ko' => '비자?'],
            'answer' => ['en' => '<p>No <a href="javascript:x">x</a></p>', 'de' => '<p>Nein</p>', 'ko' => '<p>아니요</p>'],
            'sort' => '1',
        ])->assertSessionHasNoErrors();
        $faq = Faq::firstOrFail();
        $this->assertSame('비자?', $faq->question['ko']);
        $this->assertStringNotContainsString('javascript', $faq->answer['en']);

        $this->put(route('admin.faqs.update', $faq), ['group' => ['en' => 'G'], 'question' => ['en' => 'Q'], 'answer' => ['en' => '']])->assertSessionHasErrors('answer.en');
        $this->delete(route('admin.faqs.destroy', $faq))->assertRedirect(route('admin.faqs.index'));
        $this->assertDatabaseCount('faqs', 0);
    }
}
