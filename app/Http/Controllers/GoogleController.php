<?php

namespace App\Http\Controllers;

use App\Jobs\KirimEmailSelamatDatang;
use App\Mail\LoginBaruMail;
use App\Models\User;
use App\Notifications\UserBaruNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')
            ->with(['hd' => 'mail.ugm.ac.id'])
            ->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $exception) {
            Log::warning('Google OAuth callback failed.', ['exception' => $exception]);

            return redirect()->route('login')->with('error', 'Login Google dibatalkan atau gagal. Silakan coba lagi.');
        }

        $email = strtolower((string) $googleUser->getEmail());
        if (! $email || ! str_ends_with($email, '@mail.ugm.ac.id')) {
            return redirect()->route('login')->with('error', 'Hanya akun kampus @mail.ugm.ac.id yang boleh login.');
        }

        if (! ($googleUser->user['verified_email'] ?? false)) {
            return redirect()->route('login')->with('error', 'Google tidak memberikan email yang terverifikasi.');
        }

        $user = User::query()
            ->where('google_id', $googleUser->getId())
            ->orWhere('email', $email)
            ->first();
        $isNewUser = $user === null;

        if ($isNewUser) {
            $user = User::create([
                'name' => $googleUser->getName() ?: $email,
                'email' => $email,
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'email_verified_at' => now(),
            ]);
        } else {
            $user->forceFill([
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
            ])->save();
        }

        Auth::login($user);
        $request->session()->regenerate();

        Mail::to($user->email)->queue(new LoginBaruMail(
            $user,
            now('Asia/Jakarta')->format('d/m/Y H:i:s T'),
            $request->ip() ?? 'Tidak diketahui',
        ));

        if ($isNewUser) {
            KirimEmailSelamatDatang::dispatch($user);
            User::query()->where('role', 'admin')->get()
                ->each(fn (User $admin) => $admin->notify(new UserBaruNotification($user)));
        }

        return redirect()->intended(route('dashboard'));
    }
}
