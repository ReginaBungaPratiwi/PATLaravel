<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Sekolah</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap & Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8fafc;
        }

        .sidebar {
            height: 100vh;
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #0d6efd;
            padding-top: 30px;
            transition: all 0.3s;
        }

        .sidebar h4 {
            text-align: center;
            color: white;
            margin-bottom: 40px;
            font-weight: bold;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            color: white;
            padding: 12px 20px;
            margin: 4px 15px;
            border-radius: 8px;
            text-decoration: none;
            transition: background 0.2s;
        }

        .sidebar a i {
            margin-right: 12px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: white;
            color: #0d6efd !important;
            font-weight: 600;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        .navbar {
            background-color: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }

        .content-area {
            background-color: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                padding: 20px;
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h4>📚 Dashboard</h4>
        @auth
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i> Data User
                </a>
                <a href="{{ route('matapelajaran.index') }}" class="{{ request()->routeIs('matapelajaran.*') ? 'active' : '' }}">
                    <i class="fas fa-book"></i> Mata Pelajaran
                </a>
                <a href="{{ route('guru.index') }}" class="{{ request()->routeIs('guru.*') ? 'active' : '' }}">
                    <i class="fas fa-chalkboard-teacher"></i> Data Guru
                </a>
                <a href="{{ route('murid.index') }}" class="{{ request()->routeIs('murid.*') ? 'active' : '' }}">
                    <i class="fas fa-user-graduate"></i> Data Murid
                </a>
                <a href="{{ route('nilai.index') }}" class="{{ request()->routeIs('nilai.*') ? 'active' : '' }}">
                    <i class="fas fa-clipboard-list"></i> Data Nilai
                </a>
            @elseif(auth()->user()->role === 'guru')
                <a href="{{ route('guru.dashboard') }}" class="{{ request()->routeIs('guru.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="{{ route('nilai.index') }}" class="{{ request()->routeIs('nilai.*') ? 'active' : '' }}">
                    <i class="fas fa-clipboard-list"></i> Data Nilai
                </a>
            @elseif(auth()->user()->role === 'murid')
                <a href="{{ route('murid.dashboard') }}" class="{{ request()->routeIs('murid.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home"></i> Dashboard
                </a>
            @endif

            {{-- Menu Bantuan untuk semua role --}}
            <a href="{{ route('bantuan') }}" class="{{ request()->routeIs('bantuan') ? 'active' : '' }}">
                <i class="fas fa-question-circle"></i> Bantuan
            </a>
        @endauth
    </div>

    <div class="main-content">
        <div class="navbar d-flex justify-content-between align-items-center">
            <span class="h5 mb-0">Sistem Informasi Sekolah</span>
            @auth
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-danger">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            @endauth
        </div>

        <div class="content-area">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
