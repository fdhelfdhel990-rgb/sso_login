<?php

namespace Tests\Feature;

use App\Jobs\KirimEmailSelamatDatang;
use App\Mail\LoginBaruMail;
use App\Mail\SelamatDatangMail;
use App\Models\User;
use App\Notifications\UserBaruNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Tests\TestCase;

class GoogleLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_shows_google_sign_in_option(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Login dengan Google');
    }

    public function test_welcome_mailable_renders_the_markdown_template(): void
    {
        $user = User::factory()->create([
            'name' => 'Mahasiswa Kampus',
            'email' => 'mahasiswa@mail.ugm.ac.id',
        ]);

        $html = (new SelamatDatangMail($user))->render();

        $this->assertStringContainsString('Selamat datang, Mahasiswa Kampus!', $html);
        $this->assertStringContainsString(route('dashboard'), $html);
    }

    public function test_new_google_user_is_logged_in_and_queues_welcome_email_and_admin_notification(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Queue::fake([KirimEmailSelamatDatang::class]);
        Notification::fake();
        Mail::fake();

        Socialite::fake('google', SocialiteUser::fake([
            'id' => 'google-user-100',
            'name' => 'Mahasiswa Baru',
            'email' => 'mahasiswa@mail.ugm.ac.id',
            'avatar' => 'https://example.test/avatar.png',
            'verified_email' => true,
        ]));

        $response = $this->get(route('google.callback'));

        $response->assertRedirect(route('dashboard'));
        $user = User::where('email', 'mahasiswa@mail.ugm.ac.id')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('users', [
            'email' => 'mahasiswa@mail.ugm.ac.id',
            'google_id' => 'google-user-100',
            'role' => 'user',
        ]);
        $this->get(route('dashboard'))->assertOk()->assertSee('Mahasiswa Baru');
        Queue::assertPushed(KirimEmailSelamatDatang::class);
        Notification::assertSentTo($admin, UserBaruNotification::class);
        Mail::assertQueued(LoginBaruMail::class, fn (LoginBaruMail $mail): bool => $mail->user->is($user)
            && $mail->ipAddress === '127.0.0.1'
            && $mail->loginTime !== ''
        );
    }

    public function test_existing_email_account_is_linked_without_creating_a_duplicate(): void
    {
        Queue::fake([KirimEmailSelamatDatang::class]);
        Mail::fake();
        $user = User::factory()->create(['email' => 'existing@mail.ugm.ac.id']);
        Socialite::fake('google', SocialiteUser::fake([
            'id' => 'google-existing-200',
            'name' => $user->name,
            'email' => $user->email,
            'verified_email' => true,
        ]));

        $this->get(route('google.callback'))
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'google_id' => 'google-existing-200',
        ]);
        Queue::assertNotPushed(KirimEmailSelamatDatang::class);
        Mail::assertQueued(LoginBaruMail::class);
    }

    public function test_google_user_outside_the_campus_domain_is_rejected(): void
    {
        Socialite::fake('google', SocialiteUser::fake([
            'id' => 'google-unverified-300',
            'email' => 'student@ugm.ac.id',
            'verified_email' => true,
        ]));

        $this->get(route('google.callback'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('error', 'Hanya akun kampus @mail.ugm.ac.id yang boleh login.');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'student@ugm.ac.id']);
    }

    public function test_google_user_with_unverified_campus_email_is_rejected(): void
    {
        Socialite::fake('google', SocialiteUser::fake([
            'id' => 'google-unverified-301',
            'email' => 'student@mail.ugm.ac.id',
            'verified_email' => false,
        ]));

        $this->get(route('google.callback'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('error', 'Google tidak memberikan email yang terverifikasi.');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'student@mail.ugm.ac.id']);
    }

    public function test_dashboard_redirects_guests_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_admin_can_view_unread_count_and_mark_notifications_as_read(): void
    {
        Mail::fake();
        $admin = User::factory()->create(['role' => 'admin']);
        $newUser = User::factory()->create(['role' => 'user']);
        Notification::sendNow($admin, new UserBaruNotification($newUser));

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Tandai semua dibaca')
            ->assertSee('1');

        $this->post(route('notifikasi.baca'))->assertRedirect();

        $this->assertSame(0, $admin->fresh()->unreadNotifications()->count());
    }
}
