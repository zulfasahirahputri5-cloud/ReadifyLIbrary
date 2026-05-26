<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pusat Cetak Laporan - Readify</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { display: flex; height: 100vh; background-color: #E1F0C4; overflow: hidden; }

        /* SIDEBAR STYLE */
        #sidebar-admin { 
            width: 280px; background-color: #2D3B1F; color: white; 
            display: flex; flex-direction: column; padding: 20px; height: 100vh; flex-shrink: 0; position: fixed;
        }
        .logo-text { font-size: 32px; font-weight: bold; color: #C8D9A3; margin-bottom: 40px; text-decoration: none; display: block; }
        #nav-menu { display: flex; flex-direction: column; gap: 8px; flex-grow: 1; overflow-y: auto; }
        .nav-link { display: block; color: #C8D9A3 !important; text-decoration: none; padding: 12px 15px; font-size: 15px; border-radius: 8px; transition: 0.3s; }
        .nav-link:hover { color: white !important; background-color: rgba(200, 217, 163, 0.1); }
        .nav-link.active-page { background-color: #4A6629 !important; color: white !important; font-weight: 600; }
        .menu-label { font-size: 11px; color: #7a8c69; margin: 15px 0 5px 10px; font-weight: bold; text-transform: uppercase; }
        .logout-btn { width: 100%; background-color: #4A6629; color: white; border: none; padding: 12px; border-radius: 8px; font-weight: bold; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        .logout-btn:hover { background-color: #c0392b; }

        /* MAIN CONTENT AREA */
        .main-wrapper { flex: 1; padding: 40px; margin-left: 280px; overflow-y: auto; }
        .page-title { font-size: 32px; color: #2D3B1F; margin-bottom: 5px; font-weight: bold; }
        .page-subtitle { font-size: 14px; color: #556B3F; margin-bottom: 35px; }

        /* GRID SYSTEM UNTUK KARTU LAPORAN */
        .report-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 25px; }
        .report-card { background: white; border-radius: 16px; padding: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); display: flex; flex-direction: column; justify-content: space-between; transition: transform 0.2s; }
        .report-card:hover { transform: translateY(-3px); }
        
        .card-header-box { display: flex; align-items: center; gap: 15px; margin-bottom: 15px; }
        .card-icon { font-size: 35px; background: #E1F0C4; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; border-radius: 12px; }
        .card-title-meta h3 { font-size: 18px; color: #2D3B1F; font-weight: 600; }
        .card-title-meta p { font-size: 12px; color: #7A8C69; font-weight: 500; }

        .card-desc { font-size: 13px; color: #666; line-height: 1.5; margin-bottom: 20px; min-height: 40px; }
        .btn-print { background-color: #8B9E6A; color: white; border: none; padding: 12px; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; text-align: center; text-decoration: none; transition: 0.2s; }
        .btn-print:hover { background-color: #2D3B1F; }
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
                <div class="menu-label">Laporan Sektor</div>
                <a href="{{ route('admin.laporan') }}" class="nav-link {{ request()->is('*/laporan*') ? 'active-page' : '' }}">📊 Generate Laporan</a>
            @endif

            @if($role == 'petugas')
                <div class="menu-label">Laporan Petugas</div>
                <a href="{{ route('petugas.laporan') }}" class="nav-link {{ request()->is('*/laporan*') ? 'active-page' : '' }}">📊 Generate Laporan</a>
            @endif
        </nav>
        <div>
            <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Yakin ingin keluar?')">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </aside>

    <main class="main-wrapper">
        <h1 class="page-title">📊 Pusat Cetak Laporan</h1>
        <p class="page-subtitle">Silakan pilih jenis dokumen laporan perpustakaan yang ingin Anda cetak atau arsipkan.</p>

        <div class="report-grid">
            <div class="report-card">
                <div class="card-header-box">
                    <div class="card-icon">📖</div>
                    <div class="card-title-meta">
                        <h3>Laporan Data Buku</h3>
                        <p>Total: {{ $stats['total_buku'] }} Koleksi</p>
                    </div>
                </div>
                <p class="card-desc">Mencetak seluruh daftar katalog buku, kategori, penerbit, serta kelengkapan data fisik buku di perpustakaan.</p>
                <a href="{{ route($prefix.'.laporan.cetak', ['jenis' => 'buku']) }}" target="_blank" class="btn-print">Buka & Cetak</a>
            </div>

            <div class="report-card">
                <div class="card-header-box">
                    <div class="card-icon">🔄</div>
                    <div class="card-title-meta">
                        <h3>Laporan Peminjaman</h3>
                        <p>{{ $stats['total_peminjaman'] }} Transaksi Aktif</p>
                    </div>
                </div>
                <p class="card-desc">Mencetak sirkulasi buku yang statusnya masih berjalan (sedang dipinjam atau menunggu persetujuan admin).</p>
                <a href="{{ route($prefix.'.laporan.cetak', ['jenis' => 'peminjaman']) }}" target="_blank" class="btn-print">Buka & Cetak</a>
            </div>

            <div class="report-card">
                <div class="card-header-box">
                    <div class="card-icon">✅</div>
                    <div class="card-title-meta">
                        <h3>Lap. Pengembalian</h3>
                        <p>Arsip Selesai: {{ $stats['pengembalian'] }}</p>
                    </div>
                </div>
                <p class="card-desc">Mencetak rekaman jejak riwayat pengembalian buku beserta tanggal kepulangan buku oleh anggota secara akurat.</p>
                <a href="{{ route($prefix.'.laporan.cetak', ['jenis' => 'pengembalian']) }}" target="_blank" class="btn-print">Buka & Cetak</a>
            </div>

            <div class="report-card">
                <div class="card-header-box">
                    <div class="card-icon">👥</div>
                    <div class="card-title-meta">
                        <h3>Lap. Data Anggota</h3>
                        <p>{{ $stats['total_user'] }} User Terdaftar</p>
                    </div>
                </div>
                <p class="card-desc">Mencetak database berkas identitas profil seluruh siswa/anggota umum yang terdaftar di dalam sistem.</p>
                <a href="{{ route($prefix.'.laporan.cetak', ['jenis' => 'anggota']) }}" target="_blank" class="btn-print">Buka & Cetak</a>
            </div>

            <div class="report-card">
                <div class="card-header-box">
                    <div class="card-icon">👮</div>
                    <div class="card-title-meta">
                        <h3>Lap. Data Petugas</h3>
                        <p>{{ $stats['total_petugas'] }} Staff Aktif</p>
                    </div>
                </div>
                <p class="card-desc">Mencetak berkas data manajemen internal kepengurusan, staf petugas perpustakaan, beserta hak aksesnya.</p>
                <a href="{{ route($prefix.'.laporan.cetak', ['jenis' => 'petugas']) }}" target="_blank" class="btn-print">Buka & Cetak</a>
            </div>
        </div>
    </main>
</body>
</html>