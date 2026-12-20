<?php

namespace Tests\Feature\Admin;

use App\Models\User;

class AuthTest extends AdminTestCase
{
    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/tours')->assertRedirect(route('admin.login'));
    }

    public function test_login_page_renders(): void
    {
        $this->get(route('admin.login'))->assertOk()->assertSee('Нэвтрэх');
    }

    public function test_non_admin_gets_403(): void
    {
        $user = User::factory()->create(['is_admin' => false]);
        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_admin_can_log_in_and_out(): void
    {
        $this->admin();
        $this->post(route('admin.login.attempt'), ['email' => 'boss@example.com', 'password' => 'secret-pass'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();

        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_wrong_password_and_non_admin_cannot_log_in(): void
    {
        $this->admin();
        $this->from(route('admin.login'))->post(route('admin.login.attempt'), ['email' => 'boss@example.com', 'password' => 'nope'])
            ->assertRedirect(route('admin.login'))->assertSessionHasErrors('email');
        $this->assertGuest();

        User::factory()->create(['email' => 'user@example.com', 'password' => 'secret-pass', 'is_admin' => false]);
        $this->post(route('admin.login.attempt'), ['email' => 'user@example.com', 'password' => 'secret-pass'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_account_update_requires_current_password(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->put(route('admin.account.update'), ['name' => 'Boss', 'email' => 'boss@example.com', 'password' => 'new-password-1', 'password_confirmation' => 'new-password-1', 'current_password' => 'wrong'])
            ->assertSessionHasErrors('current_password');

        $this->actingAs($admin)->put(route('admin.account.update'), ['name' => 'Boss 2', 'email' => 'boss2@example.com', 'password' => 'new-password-1', 'password_confirmation' => 'new-password-1', 'current_password' => 'secret-pass'])
            ->assertSessionHasNoErrors()->assertRedirect(route('admin.account.edit'));
        $admin->refresh();
        $this->assertSame('Boss 2', $admin->name);
        $this->assertSame('boss2@example.com', $admin->email);
        $this->assertTrue(password_verify('new-password-1', $admin->password));
    }
}
