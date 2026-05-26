<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Petugas - Readify</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        /* --- CSS DASAR --- */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { display: flex; height: 100vh; background-color: #E1F0C4; }

        /* --- SIDEBAR STYLE (Konsisten) --- */
        .sidebar { width: 280px; background-color: #2D3B1F; color: white; display: flex; flex-direction: column; padding: 20px; justify-content: space-between; flex-shrink: 0; }
        .logo { font-size: 32px; font-weight: bold; color: #C8D9A3; margin-bottom: 40px; display: flex; align-items: center; gap: 10px; text-decoration: none; }
        
        nav { display: flex; flex-direction: column; gap: 8px; }
        .menu-item { display: flex; align-items: center; color: #C8D9A3; text-decoration: none; padding: 12px 15px; font-size: 16px; border-radius: 8px; transition: all 0.3s ease; }
        .menu-item:hover { color: white; background-color: rgba(200, 217, 163, 0.1); padding-left: 20px; }
        .active { background-color: #4A6629 !important; color: white !important; font-weight: 600; }

        .btn-logout { background-color: #4A6629; color: white; border-radius: 8px; padding: 12px; border: none; font-weight: bold; cursor: pointer; transition: 0.3s; }

        /* --- FORM CONTENT STYLE --- */
        .main-content { flex: 1; padding: 40px; overflow-y: auto; }
        .header-title { font-size: 36px; color: #2D3B1F; margin-bottom: 30px; }
        
        .form-container { background-color: #4A6629; padding: 30px; border-radius: 15px; color: white; max-width: 600px; box-shadow: 0 8px 20px rgba(0,0,0,0.15); }
        .form-group { margin-bottom: 20px; display: flex; flex-direction: column; gap: 8px; }
        .form-group label { font-weight: 500; font-size: 14px; color: #E1F0C4; }
        .form-group input, .form-group select { padding: 12px; border-radius: 8px; border: none; background-color: #f8f9fa; font-size: 14px; color: #2D3B1F; }
        .form-group input:focus { outline: 2px solid #C8D9A3; }

        .btn-simpan { background-color: #1A2410; color: white; padding: 12px 25px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; transition: 0.3s; font-size: 14px; }
        .btn-simpan:hover { background-color: #2D3B1F; transform: translateY(-2px); }
        .btn-batal { color: white; text-decoration: none; margin-left: 15px; font-size: 14px; opacity: 0.8; }
        .btn-batal:hover { opacity: 1; text-decoration: underline; }

        .alert-error { background-color: #f8d7da; color: #842029; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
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
        <h1 class="header-title">Tambah Petugas</h1>

        @if ($errors->any())
            <div class="alert-error">
                <ul style="list-style-position: inside;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="form-container">
            <form action="{{ route('admin.petugas.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama petugas" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="petugas@example.com" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Minimal 8 karakter" required>
                </div>

                <div class="form-group">
                    <label>Status Akun</label>
                    <select name="status">
                        <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Nonaktif" {{ old('status') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <div style="margin-top: 30px;">
                    <button type="submit" class="btn-simpan">💾 Simpan Petugas</button>
                    <a href="{{ route('admin.petugas') }}" class="btn-batal">Kembali</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>