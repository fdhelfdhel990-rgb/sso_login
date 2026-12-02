<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login · {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="min-vh-100 d-flex flex-column">
    <nav class="navbar navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ route('login') }}">{{ config('app.name') }}</a>
        </div>
    </nav>

    <main class="container flex-grow-1 d-flex align-items-center justify-content-center py-5">
        <div class="card border-0 shadow-sm" style="width: min(100%, 430px)">
            <div class="card-body p-4 p-md-5 text-center">
                <h1 class="h4 fw-semibold mb-2">Masuk ke {{ config('app.name') }}</h1>
                <p class="text-secondary mb-4">Gunakan akun Google Anda untuk login.</p>

                @if (session('error'))
                    <div class="alert alert-danger text-start" role="alert">{{ session('error') }}</div>
                @endif
                @if (session('success'))
                    <div class="alert alert-success text-start" role="status">{{ session('success') }}</div>
                @endif

                <a href="{{ route('google.redirect') }}" class="btn btn-outline-secondary bg-white text-dark w-100 py-2 d-flex align-items-center justify-content-center gap-2">
                    <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" width="20" height="20" alt="">
                    <span>Login dengan Google</span>
                </a>
            </div>
        </div>
    </main>
</div>
</body>
</html>
