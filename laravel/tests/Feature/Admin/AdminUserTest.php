<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserTest extends AdminTestCase
{
    public function test_list_and_forms_render(): void
    {
        $me = $this->admin();
        $other = User::factory()->create(['is_admin' => true, 'name' => 'Second Admin']);
        $this->actingAs($me);

        $this->get(route('admin.users.index'))->assertOk()->assertSee('Second Admin')->assertSee('You');
        $this->get(route('admin.users.create'))->assertOk()->assertSee('Add admin');
        $this->get(route('admin.users.edit', $other))->assertOk()->assertSee('Second Admin');
        $this->get(route('admin.users.edit', $me))->assertRedirect(route('admin.account.edit'));
    }

    public function test_add_admin_who_can_log_in(): void
    {
        $this->actingAsAdmin();
        $this->post(route('admin.users.store'), [
            'name' => 'New Person', 'email' => 'new@example.com',
            'password' => 'long-enough-1', 'password_confirmation' => 'long-enough-1',
        ])->assertRedirect(route('admin.users.index'));

        $u = User::where('email', 'new@example.com')->firstOrFail();
        $this->assertTrue($u->is_admin);
        $this->assertTrue(Hash::check('long-enough-1', $u->password));

        auth()->logout();
        $this->post(route('admin.login.attempt'), ['email' => 'new@example.com', 'password' => 'long-enough-1'])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_add_validates(): void
    {
        $this->actingAsAdmin();
        $this->post(route('admin.users.store'), ['name' => '', 'email' => 'boss@example.com', 'password' => 'short', 'password_confirmation' => 'x'])
            ->assertSessionHasErrors(['name', 'email', 'password']);
        $this->assertSame(1, User::count());
    }

    public function test_update_other_admin(): void
    {
        $this->actingAsAdmin();
        $other = User::factory()->create(['is_admin' => true]);
        $this->put(route('admin.users.update', $other), ['name' => 'Renamed', 'email' => 'renamed@example.com', 'password' => '', 'password_confirmation' => ''])
            ->assertRedirect(route('admin.users.index'));
        $this->assertSame('Renamed', $other->fresh()->name);
    }

    public function test_remove_admin_but_not_yourself(): void
    {
        $me = $this->admin();
        $other = User::factory()->create(['is_admin' => true]);
        $this->actingAs($me);

        $this->delete(route('admin.users.destroy', $me))->assertSessionHas('error');
        $this->assertNotNull($me->fresh());

        $this->delete(route('admin.users.destroy', $other))->assertRedirect(route('admin.users.index'));
        $this->assertNull($other->fresh());
    }

    public function test_non_admin_users_are_not_managed_here(): void
    {
        $this->actingAsAdmin();
        $plain = User::factory()->create(['is_admin' => false]);
        $this->get(route('admin.users.edit', $plain))->assertNotFound();
        $this->delete(route('admin.users.destroy', $plain))->assertNotFound();
    }
}
