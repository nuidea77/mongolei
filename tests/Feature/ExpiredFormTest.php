<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ExpiredFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_opening_a_post_only_url_redirects_instead_of_405(): void
    {
        $this->get('/admin/logout')->assertRedirect(route('admin.login'));

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->get('/admin/logout')->assertRedirect(route('admin.dashboard'));
    }

    public function test_an_expired_form_goes_back_with_a_message(): void
    {
        Route::post('/_expired-site', fn () => throw new TokenMismatchException)->middleware('web');
        Route::post('/admin/_expired', fn () => throw new TokenMismatchException)->middleware('web');

        $this->from('/contact')->post('/_expired-site', ['name' => 'A'])
            ->assertRedirect('/contact')->assertSessionHasErrors('session')->assertSessionHasInput('name', 'A');
        $this->from('/admin/login')->post('/admin/_expired', ['email' => 'a@b.c', 'password' => 'x'])
            ->assertRedirect('/admin/login')->assertSessionHas('error')->assertSessionMissing('_old_input.password');
    }

    public function test_a_put_form_that_lost_its_method_field_goes_back(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->from('/admin/settings')->post('/admin/settings', ['x' => 1])
            ->assertRedirect('/admin/settings')->assertSessionHas('error');
    }
}
