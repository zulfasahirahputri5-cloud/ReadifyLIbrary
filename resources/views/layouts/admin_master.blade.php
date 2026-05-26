<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Readify</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        /* CSS RESET & LAYOUT GLOBAL */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { display: flex; height: 100vh; background-color: #E1F0C4; overflow: hidden; }

        /* SIDEBAR STYLE UTAMA */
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
        .header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .page-title { font-size: 32px; color: #2D3B1F; font-weight: bold; }

        /* REUSABLE BUTTONS & TABLES */
        .btn-tambah { background-color: #2D3B1F; color: white; padding: 10px 20px; border-radius: 12px; text-decoration: none; font-size: 14px; font-weight: 600; transition: 0.3s; }
        .btn-tambah:hover { background-color: #1A2410; transform: translateY(-2px); }
        .custom-table-card { background-color: #4A6629; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; color: white; }
        thead th { background-color: #2D3B1F; padding: 20px; text-align: left; font-size: 14px; border-bottom: 1px solid #E1F0C4; }
        tbody td { padding: 18px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); font-size: 14px; vertical-align: middle; }
        .btn-edit { background-color: #2D3B1F; color: white; padding: 6px 14px; border-radius: 20px; text-decoration: none; font-size: 12px; margin-right: 5px; transition: 0.2s; display: inline-block; }
        .btn-edit:hover { background-color: #000; }
        .btn-hapus { background-color: #F5F5F5; color: #2D3B1F; padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: bold; border: none; cursor: pointer; transition: 0.2s; }
        .btn-hapus:hover { background-color: #e0e0e0; }
        
        /* UTILS FOR PEMINJAM/ULASAN */
        .badge { padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: bold; text-transform: uppercase; display: inline-block; }
        .badge-pinjam { background-color: #F39C12; color: white; }
        .badge-kembali { background-color: #2ECC71; color: white; }
        .text-done { color: #C8D9A3; font-size: 12px; font-style: italic; font-weight: 500; }
        .text-warning { color: #F1C40F; font-weight: bold; }
    </style>
</head>
<body>

    @php 
        $role = auth()->user()->role;
        $prefix = ($role == 'admin') ? 'admin' : 'petugas';
    @endphp

    <aside id="sidebar-admin">
        <a href="{{ route($prefix.'.dashboard') }}" class="logo-text">📚 Readify</a>
        
        <nav id="nav-menu">
            <a href="{{ route($prefix.'.dashboard') }}" class="nav-link {{ request()->is('*/dashboard') ? 'active-page' : '' }}">🏠 Dashboard</a>
            <a href="{{ route($prefix.'.kategori') }}" class="nav-link {{ request()->is('*/kategori*') ? 'active-page' : '' }}">📁 Kelola Kategori</a>
            <a href="{{ route($prefix.'.buku') }}" class="nav-link {{ request()->is('*/buku*') ? 'active-page' : '' }}">📖 Kelola Buku</a>
            <a href="{{ route($prefix.'.peminjam') }}" class="nav-link {{ request()->is('*/peminjam*') ? 'active-page' : '' }}">🤝 Kelola Peminjam</a>

            @if($role == 'admin')
                <div class="menu-label">Master Data Admin</div>
                <a href="{{ route('admin.petugas') }}" class="nav-link {{ request()->routeIs('admin.petugas*') ? 'active-page' : '' }}">👮 Kelola Petugas</a>
                <a href="{{ route('admin.user') }}" class="nav-link {{ request()->routeIs('admin.user*') ? 'active-page' : '' }}">👥 Kelola User</a>
                <a href="{{ route('admin.ulasan') }}" class="nav-link {{ request()->routeIs('admin.ulasan*') ? 'active-page' : '' }}">⭐ Kelola Ulasan</a>
                <a href="{{ route('admin.laporan') }}" class="nav-link {{ request()->routeIs('admin.laporan*') ? 'active-page' : '' }}">📊 Generate Laporan</a>
            @endif

            @if($role == 'petugas')
                <div class="menu-label">Laporan Petugas</div>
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

    {{-- KONTEN DINAMIS AKAN MASUK KE SINI --}}
    <main class="main-wrapper">
        @yield('content')
    </main>

</body>
</html>