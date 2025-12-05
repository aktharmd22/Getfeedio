<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title','FeedTrack') — FeedTrack</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    :root {
      --ft-primary: #0d6efd;
      --sidebar-width: 260px;
      --card-shadow: 0 6px 20px rgba(13, 16, 24, .06);
    }

    body {
      font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto;
      background:#f7f8fb;
    }

    .ft-sidebar {
      width: var(--sidebar-width);
      min-height: 100vh;
      background: #ffffff;
      border-right: 1px solid #e9edf2;
      padding: 22px 18px;
    }

    .ft-logo {
      display:flex; 
      gap:12px; 
      align-items:center;
    }
    .ft-logo img {
      height:44px; 
      border-radius:8px;
      object-fit:contain;
    }
    .ft-logo .brand {
      font-weight:600; 
      font-size:1.05rem;
      color: #0b1726;
    }

    .ft-sidebar .nav-link {
      color: #394b5a;
      border-radius: 10px;
      padding: 10px 12px;
      margin: 6px 0;
      transition: all .15s ease;
    }
    .ft-sidebar .nav-link.active,
    .ft-sidebar .nav-link:hover {
      background: linear-gradient(180deg, rgba(13,110,253,0.06), rgba(13,110,253,0.03));
      color: var(--ft-primary);
      transform: translateX(2px);
    }

    .ft-topbar {
      height:64px;
      background: #fff;
      border-bottom: 1px solid #e9edf2;
      display:flex;
      align-items:center;
      justify-content:space-between;
      padding: 0 20px;
    }

    .ft-card {
      background: #fff;
      border-radius: 12px;
      padding: 18px;
      box-shadow: var(--card-shadow);
      border: 1px solid rgba(15,20,30,0.03);
    }

    .ft-content { padding: 26px; }
    .ft-footer { padding: 18px; text-align:center; color:#9aa5b1; font-size:.9rem; }

    @media (max-width: 991px) {
      .ft-sidebar { 
        display:none; 
        position:fixed;
        z-index:1030; 
        left:0; 
        top:0; 
        transform:translateX(-110%); 
        transition:transform .22s ease; 
      }
      .ft-sidebar.show { transform: translateX(0); }
      .btn-toggle { display:inline-flex; }
    }

    .btn-toggle { display:none; }
  </style>

</head>
<body>
<div class="d-flex">

  <!-- Sidebar -->
  <aside class="ft-sidebar d-none d-lg-block">
    <div class="ft-logo mb-3">
      <img src="https://pink-turtle-245675.hostingersite.com/Feedtrack%20logo.png" alt="FeedTrack logo">

    </div>

    <nav class="nav flex-column">

      @if(auth()->check() && auth()->user()->isSuperAdmin())
        <a class="nav-link {{ request()->is('admin') ? 'active' : '' }}" href="{{ url('/admin') }}">
          <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>

        <a class="nav-link {{ request()->is('admin/users*') ? 'active' : '' }}" href="{{ url('/admin/users') }}">
          <i class="bi bi-people me-2"></i> Users
        </a>

        <a class="nav-link {{ request()->is('admin/businesses*') ? 'active' : '' }}" href="{{ url('/admin/businesses') }}">
          <i class="bi bi-building me-2"></i> Businesses
        </a>

        <a class="nav-link {{ request()->is('admin/settings*') ? 'active' : '' }}" href="{{ url('/admin/settings') }}">
          <i class="bi bi-gear me-2"></i> Settings
        </a>

      @else
        <a class="nav-link {{ request()->is('app') ? 'active' : '' }}" href="{{ url('/app') }}">
          <i class="bi bi-grid-1x2-fill me-2"></i> Dashboard
        </a>

        <a class="nav-link {{ request()->is('app/questions*') ? 'active' : '' }}" href="{{ url('/app/questions') }}">
          <i class="bi bi-card-text me-2"></i> Questions
        </a>

        <a class="nav-link {{ request()->is('app/responses*') ? 'active' : '' }}" href="{{ url('/app/responses') }}">
          <i class="bi bi-chat-left-text me-2"></i> Responses
        </a>

        <a class="nav-link {{ request()->is('app/settings*') ? 'active' : '' }}" href="{{ url('/app/settings') }}">
          <i class="bi bi-gear me-2"></i> Settings
        </a>
        <a class="nav-link {{ request()->is('app/templates*') ? 'active' : '' }}" href="{{ url('/app/templates') }}">
          <i class="bi bi-bookmark me-2"></i> Templates
        </a>

      @endif

    </nav>

    <div class="mt-4">
      <small class="text-muted">© {{ date('Y') }}</small>
    </div>
  </aside>

  <!-- Main content -->
  <div class="flex-fill" style="min-height:100vh;">

    <!-- Topbar -->
    <header class="ft-topbar">
      <div class="d-flex align-items-center gap-3">
        <button class="btn btn-sm btn-outline-secondary d-lg-none btn-toggle" id="sidebarToggle">
          <i class="bi bi-list"></i>
        </button>
        <h5 class="mb-0">@yield('page-title','Dashboard')</h5>
      </div>

      <div class="d-flex align-items-center gap-3">

        <div class="d-none d-md-flex align-items-center text-muted me-3">
          <i class="bi bi-calendar3 me-1"></i> {{ now()->format('M d, Y') }}
        </div>

        <!-- User dropdown -->
        <div class="dropdown">
          <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle"
             id="userMenu" data-bs-toggle="dropdown">

            <div style="width:40px;height:40px;background:#eef2ff;border-radius:10px;
                        display:flex;align-items:center;justify-content:center;
                        color:var(--ft-primary);font-weight:700;">
              {{ strtoupper(substr(auth()->user()->name ?? 'U',0,1)) }}
            </div>

            <div class="ms-2 d-none d-lg-block text-start">
              <div style="font-weight:600;">{{ auth()->user()->name }}</div>
              <small class="text-muted">{{ auth()->user()->email }}</small>
            </div>

          </a>

          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
            <li>
              <a class="dropdown-item" href="{{ url('/') }}">
                <i class="bi bi-house-door me-2"></i> Home
              </a>
            </li>

            <li>
              <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="dropdown-item d-flex align-items-center">
                  <i class="bi bi-box-arrow-right me-2"></i> Logout
                </button>
              </form>
            </li>
          </ul>
        </div>

      </div>
    </header>

    <!-- Content -->
    <main class="ft-content">
      <div class="container-fluid">
        @yield('content')
      </div>
    </main>

    <footer class="ft-footer">
      Built with ♥ by FeedTrack
    </footer>

  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  document.getElementById('sidebarToggle')?.addEventListener('click', function () {
    document.querySelector('.ft-sidebar')?.classList.toggle('show');
  });
</script>

</body>
</html>
