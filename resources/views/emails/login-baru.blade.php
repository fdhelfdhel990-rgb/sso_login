<x-mail::message>
# Login baru terdeteksi

Halo {{ $user->name }}, ada login baru ke akun Anda.

**Waktu login:** {{ $loginTime }}  
**Alamat IP:** {{ $ipAddress }}

Jika bukan Anda yang login, segera hubungi administrator.

Salam,<br>
Tim {{ config('app.name') }}
</x-mail::message>
