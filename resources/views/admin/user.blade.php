@php
    // Taktik otomatis menentukan prefix link rute berdasarkan URL yang aktif bray!
    $isAdminPage = request()->is('admin/*') || request()->is('admin');
    $prefix = $isAdminPage ? 'admin' : 'petugas';
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User - Readify</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        /* CSS RESET */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { display: flex; height: 100vh; background-color: #E1F0C4; overflow: hidden; }

        /* SIDEBAR FIXED */
        #sidebar-admin { 
            width: 280px; 
            background-color: #2D3B1F; 
            color: white; 
            display: flex; 
            flex-direction: column; 
            padding: 20px; 
            height: 100vh;
            flex-shrink: 0;
        }
        
        .logo-text { font-size: 32px; font-weight: bold; color: #C8D9A3; margin-bottom: 40px; text-decoration: none; display: block; }
        
        #nav-menu { display: flex; flex-direction: column; gap: 8px; flex-grow: 1; }

        .nav-link { 
            display: block; 
            color: #C8D9A3 !important; 
            text-decoration: none; 
            padding: 12px 15px; 
            font-size: 16px; 
            border-radius: 8px; 
            transition: 0.3s;
        }

        .nav-link:hover { 
            color: white !important; 
            background-color: rgba(200, 217, 163, 0.1); 
        }

        .nav-link.active-page { 
            background-color: #4A6629 !important; 
            color: white !important; 
            font-weight: 600; 
        }

        /* TOMBOL LOGOUT */
        .bottom-section { border-top: 1px solid rgba(200, 217, 163, 0.1); padding-top: 20px; }
        .logout-btn { 
            width: 100%; 
            background-color: #4A6629; 
            color: white; 
            border: none; 
            padding: 12px; 
            border-radius: 8px; 
            font-weight: bold; 
            cursor: pointer;
            font-size: 16px;
            transition: 0.3s;
        }
        .logout-btn:hover { background-color: #3d5422; }

        /* CONTENT AREA */
        .main-wrapper { flex: 1; padding: 40px; overflow-y: auto; }
        .page-title { font-size: 36px; color: #2D3B1F; margin-bottom: 30px; font-weight: bold; }

        /* TABEL STYLE */
        .custom-table-card { background-color: #4A6629; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; color: white; }
        thead th { background-color: #2D3B1F; padding: 18px 15px; text-align: left; font-size: 14px; color: white; border-bottom: 1px solid #E1F0C4; }
        tbody td { padding: 15px; border-bottom: 1px solid rgba(255,255,255,0.1); font-size: 14px; }

        /* Status & Action Buttons */
        .status-badge-banned {
            background-color: #FF4B4B;
            color: white;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
            margin-left: 8px;
            text-transform: uppercase;
        }
        
        .row-banned { background-color: rgba(0, 0, 0, 0.1); }

        .btn-action-edit { background-color: #2D3B1F; color: white; padding: 6px 18px; border-radius: 20px; text-decoration: none; font-size: 12px; margin-right: 5px; display: inline-block; }
        .btn-action-hapus { background-color: #F5F5F5; color: #2D3B1F; padding: 6px 18px; border-radius: 20px; border: none; font-size: 12px; font-weight: bold; cursor: pointer; display: inline-block; }
        
        .text-disabled { color: #FF4B4B; font-weight: 600; font-size: 12px; font-style: italic; }
    </style>
</head>
<body>

    <aside id="sidebar-admin">
        <a href="{{ route($prefix . '.dashboard') }}" class="logo-text">📚 Readify</a>
        
        <nav id="nav-menu">
            <a href="{{ route($prefix . '.dashboard') }}" class="nav-link {{ request()->routeIs($prefix . '.dashboard') ? 'active-page' : '' }}">🏠 Dashboard</a>
            <a href="{{ route($prefix . '.kategori') }}" class="nav-link {{ request()->routeIs($prefix . '.kategori*') ? 'active-page' : '' }}">📁 Kelola Kategori</a>
            <a href="{{ route($prefix . '.buku') }}" class="nav-link {{ request()->routeIs($prefix . '.buku*') ? 'active-page' : '' }}">📖 Kelola Buku</a>
            
            {{-- 🔐 MENU EKSKLUSIF ADMIN: Hanya muncul kalau login sebagai Admin --}}
            @if($role == 'admin')
                <a href="{{ route('admin.petugas') }}" class="nav-link {{ request()->routeIs('admin.petugas*') ? 'active-page' : '' }}">👮 Kelola Petugas</a>
                <a href="{{ route('admin.user') }}" class="nav-link {{ request()->routeIs('admin.user*') ? 'active-page' : '' }}">👥 Kelola User</a>
            @endif

            <a href="{{ route($prefix . '.peminjam') }}" class="nav-link {{ request()->routeIs($prefix . '.peminjam*') ? 'active-page' : '' }}">🤝 Kelola Peminjam</a>
            
            {{-- 🔐 MENU EKSKLUSIF ADMIN --}}
            @if($role == 'admin')
                <a href="{{ route('admin.ulasan') }}" class="nav-link {{ request()->routeIs('admin.ulasan*') ? 'active-page' : '' }}">⭐ Kelola Ulasan</a>
            @endif

            <a href="{{ route($prefix . '.laporan') }}" class="nav-link {{ request()->routeIs($prefix . '.laporan*') ? 'active-page' : '' }}">📊 Generate Laporan</a>
        </nav>

        <div class="bottom-section">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </aside>

    <main class="main-wrapper">
        <h1 class="page-title">Kelola User</h1>
        
        <div class="custom-table-card">
            <table>
                <thead>
                    <tr>
                        <th style="width: 50px;">NO</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Alamat</th>
                        <th style="text-align: center;">Kelola</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $u)
                    <tr class="{{ $u->status == 'banned' ? 'row-banned' : '' }}">
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <strong>{{ $u->name }}</strong>
                            @if($u->status == 'banned')
                                <span class="status-badge-banned">🚫 BANNED</span>
                            @endif
                        </td>
                        <td>{{ $u->email }}</td>
                        <td>{{ $u->alamat ?? 'Alamat belum diisi' }}</td>
                        <td style="text-align: center;">
                            @if($u->status != 'banned')
                                <a href="{{ route('admin.user.edit', $u->id) }}" class="btn-action-edit">Edit</a>
                                
                                <form action="{{ route('admin.user.delete', $u->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action-hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus user ini?')">Hapus</button>
                                </form>
                            @else
                                <span class="text-disabled">Akun Dinonaktifkan</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 20px;">Belum ada data user terdaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>