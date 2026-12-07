<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CityLink')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --ink: #17212b;
            --muted: #667085;
            --line: #d9e2ec;
            --brand: #0f766e;
            --brand-dark: #134e4a;
            --accent: #f59e0b;
            --page: #f5f7f9;
        }
        body { background: var(--page); color: var(--ink); font-family: "Segoe UI", system-ui, sans-serif; }
        .sidebar { width: 258px; min-height: 100vh; position: fixed; inset: 0 auto 0 0; background: var(--brand-dark); color: #d9f2ef; display: flex; flex-direction: column; }
        .brand { padding: 1.25rem; border-bottom: 1px solid rgba(255,255,255,.12); }
        .brand-mark { width: 42px; height: 42px; border-radius: 8px; background: var(--accent); color: #111827; display: grid; place-items: center; font-weight: 800; }
        .nav-link { color: #c8e6e1; border-left: 3px solid transparent; padding: .72rem 1.25rem; display: flex; gap: .7rem; align-items: center; }
        .nav-link:hover, .nav-link.active { color: #fff; background: rgba(255,255,255,.1); border-left-color: var(--accent); }
        .main { margin-left: 258px; min-height: 100vh; }
        .topbar { background: #fff; border-bottom: 1px solid var(--line); padding: .85rem 1.5rem; position: sticky; top: 0; z-index: 10; }
        .page { padding: 1.5rem; }
        .card { border: 1px solid var(--line); border-radius: 8px; box-shadow: none; }
        .card-header { background: #fff; border-bottom: 1px solid var(--line); font-weight: 700; }
        .stat { border-left: 4px solid var(--brand); }
        .table th { color: var(--muted); font-size: .77rem; text-transform: uppercase; letter-spacing: .04em; }
        .badge-soft { background: #e6fffb; color: var(--brand-dark); }
        .btn-primary { background: var(--brand); border-color: var(--brand); }
        .btn-primary:hover { background: var(--brand-dark); border-color: var(--brand-dark); }
        .form-control, .form-select { border-radius: 6px; }
        @media (max-width: 768px) {
            .sidebar { position: static; width: 100%; min-height: auto; }
            .main { margin-left: 0; }
        }
    </style>
</head>
<body>
@auth
<aside class="sidebar">
    <div class="brand d-flex align-items-center gap-3">
        <div class="brand-mark">CL</div>
        <div>
            <div class="fw-bold text-white">CityLink</div>
            <small>Transport Management</small>
        </div>
    </div>
    <nav class="py-3 flex-grow-1">
        @if(auth()->user()->isAdmin())
            <a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Operations</a>
        @elseif(auth()->user()->isDriver())
            <a class="nav-link {{ request()->routeIs('driver.*') ? 'active' : '' }}" href="{{ route('driver.dashboard') }}"><i class="bi bi-car-front"></i> Driver Console</a>
        @else
            <a class="nav-link {{ request()->routeIs('passenger.*') ? 'active' : '' }}" href="{{ route('passenger.dashboard') }}"><i class="bi bi-pin-map"></i> Book Ride</a>
        @endif
    </nav>
    <div class="p-3 border-top border-white border-opacity-10">
        <div class="small text-white fw-semibold">{{ auth()->user()->name }}</div>
        <div class="small text-capitalize mb-3">{{ auth()->user()->role }}</div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-outline-light btn-sm w-100"><i class="bi bi-box-arrow-left me-1"></i> Logout</button>
        </form>
    </div>
</aside>
@endauth

<main class="@auth main @endauth">
    @auth
    <div class="topbar d-flex justify-content-between align-items-center">
        <div>
            <div class="fw-bold">@yield('page_title', 'Dashboard')</div>
            <small class="text-muted">@yield('page_subtitle', 'CityLink operations center')</small>
        </div>
        <span class="badge badge-soft text-capitalize">{{ auth()->user()->role }}</span>
    </div>
    @endauth
    <div class="@auth page @endauth">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('content')
    </div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
