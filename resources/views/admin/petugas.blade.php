<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Petugas - Readify</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        /* --- CSS DASAR --- */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { display: flex; height: 100vh; background-color: #E1F0C4; }

        /* --- SIDEBAR STYLE --- */
        .sidebar { width: 280px; background-color: #2D3B1F; color: white; display: flex; flex-direction: column; padding: 20px; justify-content: space-between; flex-shrink: 0; }
        .logo { font-size: 32px; font-weight: bold; color: #C8D9A3; margin-bottom: 40px; display: flex; align-items: center; gap: 10px; text-decoration: none; }
        
        nav { display: flex; flex-direction: column; gap: 8px; }
        .menu-item { 
            display: flex; 
            align-items: center; 
            color: #C8D9A3; 
            text-decoration: none; 
            padding: 12px 15px; 
            font-size: 16px; 
            border-radius: 8px; 
            transition: all 0.3s ease; 
        }
        .menu-item:hover { color: white; background-color: rgba(200, 217, 163, 0.1); padding-left: 20px; }
        
        /* State Aktif */
        .active { background-color: #4A6629 !important; color: white !important; font-weight: 600; box-shadow: 0 4px 10px rgba(0,0,0,0.2); }

        .btn-logout { background-color: #4A6629; color: white; border-radius: 8px; padding: 12px; border: none; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .btn-logout:hover { background-color: #3d5422; }

        /* --- CONTENT STYLE --- */
        .main-content { flex: 1; padding: 40px; overflow-y: auto; position: relative; }
        .header-title { font-size: 36px; color: #2D3B1F; margin-bottom: 30px; }
        
        .btn-tambah { background-color: #1A2410; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-size: 14px; position: absolute; right: 40px; top: 45px; transition: 0.3s; font-weight: 500; }
        .btn-tambah:hover { background-color: #2D3B1F; transform: translateY(-2px); }

        .table-container { background-color: #4A6629; margin-top: 20px; border-radius: 12px; overflow: hidden; box-shadow: 0 8px 20px rgba(0,0,0,0.15); }
        table { width: 100%; border-collapse: collapse; color: white; }
        th { background-color: #2D3B1F; padding: 18px 15px; text-align: left; font-size: 15px; font-weight: 600; border-bottom: 2px solid #4A6629; }
        td { padding: 15px; border-bottom: 1px solid rgba(255,255,255,0.1); font-size: 14px; vertical-align: middle; }

        .btn-edit { background-color: #2D3B1F; color: white; padding: 8px 20px; border-radius: 20px; text-decoration: none; font-size: 13px; margin-right: 8px; display: inline-block; transition: 0.3s; }
        .btn-edit:hover { background-color: #1a2410; }
        
        .btn-hapus { background-color: #F5F5F5; color: #2D3B1F; padding: 8px 20px; border-radius: 20px; border: none; font-size: 13px; font-weight: 600; cursor: pointer; transition: 0.3s; }
        .btn-hapus:hover { background-color: #ffcccc; color: #b91c1c; }

        .status-tag { background-color: rgba(225, 240, 196, 0.2); color: #E1F0C4; padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 500; }
        .alert-success { background-color: #2D3B1F; color: #C8D9A3; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 5px solid #E1F0C4; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="logo">📚 Readify</a>
            <nav>
                <a href="{{ route('admin.dashboard') }}" class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    🏠 Dashboard
                </a>
                <a href="{{ route('admin.kategori') }}" class="menu-item {{ request()->routeIs('admin.kategori*') ? 'active' : '' }}">
                    📁 Kelola Kategori
                </a>
                <a href="{{ route('admin.buku') }}" class="menu-item {{ request()->routeIs('admin.buku*') ? 'active' : '' }}">
                    📖 Kelola Buku
                </a>
                <a href="{{ route('admin.petugas') }}" class="menu-item {{ request()->routeIs('admin.petugas*') ? 'active' : '' }}">
                    👮 Kelola Petugas
                </a>
                <a href="{{ route('admin.user') }}" class="menu-item {{ request()->routeIs('admin.user*') ? 'active' : '' }}">
                    👥 Kelola User
                </a>
                <a href="{{ route('admin.peminjam') }}" class="menu-item {{ request()->routeIs('admin.peminjam*') ? 'active' : '' }}">
                    🤝 Kelola Peminjam
                </a>
                <a href="{{ route('admin.ulasan') }}" class="menu-item {{ request()->routeIs('admin.ulasan*') ? 'active' : '' }}">
                    ⭐ Kelola Ulasan
                </a>
                <a href="{{ route('admin.laporan') }}" class="menu-item {{ request()->routeIs('admin.laporan*') ? 'active' : '' }}">
                    📊 Generate Laporan
                </a>
            </nav>
        </div>
        
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout" style="width: 100%;">🚪 Logout</button>
        </form>
    </div>

    <div class="main-content">
        <h1 class="header-title">Kelola Petugas</h1>

        @if(session('success'))
            <div class="alert-success">
                ✅ {{ session('success') }}
            </div>
        @endif
        
        <a href="{{ route('admin.petugas.create') }}" class="btn-tambah">+ Tambah Petugas</a>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th width="20%">Nama</th>
                        <th width="30%">Email</th>
                        <th width="15%">Role</th>
                        <th width="15%">Status</th>
                        <th width="20%">Kelola</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($petugas as $p)
                    <tr>
                        <td>{{ $p->name }}</td>
                        <td>{{ $p->email }}</td>
                        <td><span style="text-transform: capitalize;">{{ $p->role }}</span></td>
                        <td><span class="status-tag">{{ $p->status ?? 'Aktif' }}</span></td>
                        <td>
                            <div style="display: flex; align-items: center;">
                                <a href="#" class="btn-edit">Edit</a>
                                
                                <form action="{{ route('admin.petugas.delete', $p->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus petugas ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-hapus">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 40px; color: #C8D9A3;">
                            📭 Belum ada data petugas terdaftar.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>