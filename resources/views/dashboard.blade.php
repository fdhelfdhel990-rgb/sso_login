<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary shadow-sm">
    <div class="container d-flex justify-content-between">
        <a class="navbar-brand fw-semibold" href="{{ route('dashboard') }}">{{ config('app.name') }}</a>
        <div class="d-flex align-items-center gap-3 text-white">
            @if ($user->isAdmin())
                @php($unreadCount = $user->unreadNotifications()->count())
                <div class="d-flex align-items-center gap-2">
                    <span class="small d-none d-md-inline">Notifikasi</span>
                    <span class="badge rounded-pill text-bg-light text-primary" aria-label="{{ $unreadCount }} notifikasi belum dibaca">{{ $unreadCount }}</span>
                    @if ($unreadCount > 0)
                        <form action="{{ route('notifikasi.baca') }}" method="POST" class="m-0">
                            @csrf
                            <button class="btn btn-sm btn-outline-light" type="submit">Tandai semua dibaca</button>
                        </form>
                    @endif
                </div>
            @endif
            <div class="d-none d-sm-flex align-items-center gap-2 small">
                @if ($user->avatar)
                    <img src="{{ $user->avatar }}" class="rounded-circle border border-2 border-white" width="32" height="32" alt="" referrerpolicy="no-referrer">
                @endif
                <span>{{ $user->name }}</span>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button class="btn btn-sm btn-light fw-semibold" type="submit">Logout</button>
            </form>
        </div>
    </div>
</nav>
<main class="container py-4">
    <div class="alert alert-success border-0 shadow-sm mb-4" role="status">
        @if (session('success'))
            {{ session('success') }}
        @else
            Selamat datang, <strong>{{ $user->name }}</strong>!
        @endif
    </div>
    <div class="row g-4">
        <section class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center py-4 px-3">
                    @if ($user->avatar)
                        <img src="{{ $user->avatar }}" class="rounded-circle border mb-3 object-fit-cover" width="88" height="88" alt="Foto profil {{ $user->name }}" referrerpolicy="no-referrer">
                    @else
                        <div class="rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center mb-3 fw-semibold" style="width:88px;height:88px;font-size:2rem" aria-hidden="true">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                    @endif
                    <h2 class="h5 fw-semibold mb-1">{{ $user->name }}</h2>
                    <p class="text-secondary small mb-3">{{ $user->email }}</p>
                    <span class="badge rounded-pill text-bg-secondary">{{ ucfirst($user->role) }}</span>
                </div>
            </div>
        </section>
        <section class="col-md-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <strong class="d-flex align-items-center gap-2">
                        Notifikasi
                        @if ($user->unreadNotifications->isNotEmpty())
                            <span class="badge rounded-pill text-bg-primary">{{ $user->unreadNotifications->count() }}</span>
                        @endif
                    </strong>
                    @if ($user->unreadNotifications->isNotEmpty())
                        <form action="{{ route('notifikasi.baca') }}" method="POST">
                            @csrf
                            <button class="btn btn-sm btn-outline-primary" type="submit">Tandai semua dibaca</button>
                        </form>
                    @endif
                </div>
                <ul class="list-group list-group-flush">
                    @forelse ($notifications as $notification)
                        <li class="list-group-item px-3 py-3 {{ $notification->read_at ? '' : 'fw-semibold' }}">
                            <div class="d-flex align-items-start gap-2">
                                <span class="rounded-circle mt-2 {{ $notification->read_at ? 'bg-secondary-subtle' : 'bg-primary' }}" style="width:8px;height:8px;flex:0 0 8px" aria-hidden="true"></span>
                                <div>
                                    <div>{{ $notification->data['pesan'] ?? 'Notifikasi baru' }}</div>
                                    <small class="text-secondary fw-normal">{{ $notification->created_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-secondary py-5">
                            <div class="mb-2 text-primary opacity-50" aria-hidden="true">
                                <svg width="34" height="34" viewBox="0 0 24 24" fill="none"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </div>
                            <div class="fw-semibold text-dark">Belum ada notifikasi</div>
                            <small>Notifikasi baru akan muncul di sini.</small>
                        </li>
                    @endforelse
                </ul>
            </div>
        </section>
    </div>
</main>
</body>
</html>
