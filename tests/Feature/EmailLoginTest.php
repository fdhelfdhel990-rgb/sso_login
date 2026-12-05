<?php

namespace Tests\Feature;

use App\Mail\LoginBaruMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class EmailLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_shows_email_login_form(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Login dengan Email')
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false);
    }

    public function test_user_can_login_with_valid_email_and_password(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'admin@ssologin.test',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $response = $this->post(route('login.attempt'), [
            'email' => 'ADMIN@SSOLOGIN.TEST',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        Mail::assertQueued(LoginBaruMail::class, fn (LoginBaruMail $mail): bool => $mail->user->is($user));
    }

    public function test_user_cannot_login_with_invalid_password(): void
    {
        Mail::fake();

        User::factory()->create([
            'email' => 'admin@ssologin.test',
            'password' => 'password123',
        ]);

        $response = $this->from(route('login'))->post(route('login.attempt'), [
            'email' => 'admin@ssologin.test',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
        Mail::assertNothingQueued();
    }

    public function test_google_user_without_password_cannot_login_with_password(): void
    {
        Mail::fake();

        User::factory()->create([
            'email' => 'mahasiswa@mail.ugm.ac.id',
            'password' => null,
            'google_id' => 'google-123',
        ]);

        $response = $this->from(route('login'))->post(route('login.attempt'), [
            'email' => 'mahasiswa@mail.ugm.ac.id',
            'password' => 'any-password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
        Mail::assertNothingQueued();
    }

    public function test_email_login_validates_required_fields(): void
    {
        $response = $this->from(route('login'))->post(route('login.attempt'), []);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors(['email', 'password']);
        $this->assertGuest();
    }
}
