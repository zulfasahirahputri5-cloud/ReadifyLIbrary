<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Readify</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        /* CSS RESET & LAYOUT KONSISTEN */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { display: flex; height: 100vh; background-color: #E1F0C4; overflow: hidden; }

        /* SIDEBAR STYLE (SAMA DENGAN HALAMAN LAIN) */
        #sidebar-admin { 
            width: 280px; background-color: #2D3B1F; color: white; 
            display: flex; flex-direction: column; padding: 20px; height: 100vh; flex-shrink: 0;
            position: fixed;
        }
        .logo-text { font-size: 32px; font-weight: bold; color: #C8D9A3; margin-bottom: 40px; text-decoration: none; display: block; }
        #nav-menu { display: flex; flex-direction: column; gap: 8px; flex-grow: 1; overflow-y: auto; }
        
        .nav-link { 
            display: block; color: #C8D9A3 !important; text-decoration: none; 
            padding: 12px 15px; font-size: 15px; border-radius: 8px; transition: 0.3s;
        }
        .nav-link:hover { color: white !important; background-color: rgba(200, 217, 163, 0.1); }
        .nav-link.active-page { background-color: #4A6629 !important; color: white !important; font-weight: 600; }
        .menu-label { font-size: 11px; color: #7a8c69; margin: 15px 0 5px 10px; font-weight: bold; text-transform: uppercase; }

        .logout-btn { width: 100%; background-color: #4A6629; color: white; border: none; padding: 12px; border-radius: 8px; font-weight: bold; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        .logout-btn:hover { background-color: #c0392b; }

        /* CONTENT AREA */
        .main-wrapper { flex: 1; padding: 40px; margin-left: 280px; overflow-y: auto; }
        .welcome-text { color: #4A6629; font-weight: 500; margin-bottom: 5px; }
        .page-title { font-size: 36px; color: #2D3B1F; margin-bottom: 30px; font-weight: bold; }

        /* DASHBOARD CARDS */
        .stats-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; }
        .card { background-color: #4A6629; color: white; padding: 25px; border-radius: 15px; display: flex; flex-direction: column; justify-content: space-between; height: 140px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); transition: 0.3s; }
        .card:hover { transform: translateY(-5px); background-color: #3d5522; }
        .card-title { font-size: 14px; opacity: 0.8; text-transform: uppercase; letter-spacing: 1px; }
        .card-value { font-size: 38px; font-weight: bold; text-align: right; }
    </style>
</head>
<body>

    @php 
        $role = auth()->user()->role;
        $prefix = ($role == 'admin') ? 'admin' : 'petugas';
    @endphp

    {{-- SIDEBAR AREA --}}
    <aside id="sidebar-admin">
        <a href="{{ route($prefix.'.dashboard') }}" class="logo-text">📚 Readify</a>
        
        <nav id="nav-menu">
            <a href="{{ route($prefix.'.dashboard') }}" class="nav-link {{ request()->is('*/dashboard') ? 'active-page' : '' }}">🏠 Dashboard</a>
            <a href="{{ route($prefix.'.kategori') }}" class="nav-link {{ request()->is('*/kategori*') ? 'active-page' : '' }}">📁 Kelola Kategori</a>
            <a href="{{ route($prefix.'.buku') }}" class="nav-link {{ request()->is('*/buku*') ? 'active-page' : '' }}">📖 Kelola Buku</a>
            <a href="{{ route($prefix.'.peminjam') }}" class="nav-link {{ request()->is('*/peminjam*') ? 'active-page' : '' }}">🤝 Kelola Peminjam</a>

            @if($role == 'admin')
                <div class="menu-label">Master Data Admin</div>
                {{-- 🟩 FIX: Mengubah rute dari admin.petugas.index ke admin.petugas bray! --}}
                <a href="{{ route('admin.petugas') }}" class="nav-link {{ request()->routeIs('admin.petugas*') ? 'active-page' : '' }}">👮 Kelola Petugas</a>
                <a href="{{ route('admin.user') }}" class="nav-link {{ request()->routeIs('admin.user*') ? 'active-page' : '' }}">👥 Kelola User</a>
                <a href="{{ route('admin.ulasan') }}" class="nav-link {{ request()->routeIs('admin.ulasan*') ? 'active-page' : '' }}">⭐ Kelola Ulasan</a>
                <a href="{{ route('admin.laporan') }}" class="nav-link {{ request()->routeIs('admin.laporan*') ? 'active-page' : '' }}">📊 Generate Laporan</a>
            @endif

            @if($role == 'petugas')
                <div class="menu-label">Laporan Petugas</div>
                {{-- ADJUSTMENT: Diarahkan ke indeks laporan umum petugas --}}
                <a href="{{ route('petugas.laporan') }}" class="nav-link {{ request()->is('*/laporan*') ? 'active-page' : '' }}">📊 Generate Laporan</a>
            @endif
        </nav>

        <div style="padding-top: 20px; border-top: 1px solid rgba(200, 217, 163, 0.1);">
            <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Yakin ingin keluar?')">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </aside>

    {{-- MAIN CONTENT AREA --}}
    <main class="main-wrapper">
        {{-- 🛠️ UPDATE: Mengubah auth()->user()->name menjadi nama sesuai database lu bray --}}
        <p class="welcome-text">Selamat Datang, {{ auth()->user()->nama }}!</p>
        <h1 class="page-title">{{ $role == 'admin' ? 'Admin Dashboard' : 'Petugas Dashboard' }}</h1>

        <div class="stats-container">
            <div class="card">
                <span class="card-title">Total Buku</span>
                <span class="card-value">{{ $totalBuku ?? 0 }}</span>
            </div>
            
            <div class="card">
                <span class="card-title">Kategori Buku</span>
                <span class="card-value">{{ $totalKategori ?? 0 }}</span>
            </div>
            
            @if($role == 'admin')
            <div class="card">
                <span class="card-title">Total Petugas</span>
                <span class="card-value">{{ $totalPetugas ?? 0 }}</span>
            </div>
            @endif

            <div class="card">
                <span class="card-title">Total Peminjam</span>
                <span class="card-value">{{ $totalPeminjam ?? 0 }}</span>
            </div>
        </div>
    </main>
</body>
</html>