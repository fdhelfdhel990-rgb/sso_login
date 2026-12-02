<x-mail::message>
# Selamat datang, {{ $user->name }}!

Terima kasih telah masuk ke **{{ config('app.name') }}** menggunakan akun Google kampus Anda.
Anda sekarang dapat menggunakan layanan aplikasi.

<x-mail::button :url="route('dashboard')">
Buka Dashboard
</x-mail::button>

Salam,<br>
Tim {{ config('app.name') }}
</x-mail::message>
