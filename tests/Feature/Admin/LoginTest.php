<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_show_login_page(): void
    {
        $response = $this->get(route('admin.login.show'));

        $response->assertStatus(200);
    }

    public function test_unsuccessful_login_attempt(): void
    {
        $response = $this->post(route('admin.login.authenticate'),
            [
                'login' => 'unknown_user',
                'password' => 'unknown_password'
            ]);

        $response->assertRedirect(route('admin.login.show'));
        $response->assertSessionHasErrors(['login']);
    }

    public function test_successful_login_attempt(): void
    {
        $user = User::create([
            'name' => 'TestName',
            'login' => 'TestLogin',
            'password' => 'TestPassword'
        ]);

        $response = $this->post(route('admin.login.authenticate'),
            [
                'login' => $user->login,
                'password' => 'TestPassword'
            ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertDatabaseHas('users', [
            'name' => 'TestName'
        ]);
    }
}
