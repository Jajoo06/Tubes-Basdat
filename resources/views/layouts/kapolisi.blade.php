<!DOCTYPE html>

<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

```
<title>@yield('title', 'Dashboard Kepala Polisi')</title>

<link rel="stylesheet" href="{{ asset('css/styles2.css') }}">

@stack('styles')
```

</head>

<body>

<div class="container">

```
<!-- SIDEBAR -->
<div class="sidebar">

    <div class="sidebar-header">
        <div class="logo-container">
            <img src="{{ asset('assets/logo.jpg') }}" class="logo">
            <h3 class="site-title">
                Kepala Polisi
            </h3>
        </div>
    </div>

    <div class="sidebar-content">

        <ul class="nav-menu">

            <li class="nav-item {{ request()->is('kapolisi/dashboard') ? 'active' : '' }}">
                <a href="{{ url('/kapolisi/dashboard') }}" class="nav-link">
                    📊 Dashboard
                </a>
            </li>

            <li class="nav-item {{ request()->is('kapolisi/laporan') ? 'active' : '' }}">
                <a href="{{ route('kapolisi.laporan') }}" class="nav-link">
                    📋 Monitoring Laporan
                </a>
            </li>

            <li class="nav-item {{ request()->is('kapolisi/petugas') ? 'active' : '' }}">
                <a href="{{ url('/kapolisi/petugas') }}" class="nav-link">
                    👮 Monitoring Petugas
                </a>
            </li>

            <li class="nav-item {{ request()->is('kapolisi/feedback') ? 'active' : '' }}">
                <a href="{{ url('/kapolisi/feedback') }}" class="nav-link">
                    ⭐ Monitoring Feedback
                </a>
            </li>

            <li class="nav-item">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                            class="nav-link logout-btn">

                        🚪 Logout

                    </button>
                </form>
            </li>

        </ul>

    </div>

    <div class="sidebar-footer">
        © {{ date('Y') }} Sahabat Warga
    </div>

</div>

<!-- CONTENT -->
<div class="content">

    @yield('content')

</div>
```

</div>

@stack('scripts')

</body>
</html>
