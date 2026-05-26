<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori - Readify</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { display: flex; height: 100vh; background-color: #E1F0C4; }

        /* --- SIDEBAR --- */
        .sidebar { width: 280px; background-color: #2D3B1F; color: white; display: flex; flex-direction: column; padding: 20px; justify-content: space-between; }
        .logo { font-size: 32px; font-weight: bold; color: #C8D9A3; margin-bottom: 40px; display: flex; align-items: center; gap: 10px; text-decoration: none; }
        nav { display: flex; flex-direction: column; gap: 5px; }
        .menu-item { display: block; color: #C8D9A3; text-decoration: none; padding: 12px 15px; font-size: 16px; border-radius: 8px; transition: 0.3s; }
        .menu-item:hover { color: white; background-color: rgba(200, 217, 163, 0.1); transform: translateX(5px); }
        .active { background-color: #4A6629 !important; color: white !important; font-weight: 600; }
        .btn-logout { background-color: #4A6629; color: white; border-radius: 8px; padding: 12px; border: none; font-weight: bold; cursor: pointer; transition: 0.3s; }

        /* --- MAIN CONTENT --- */
        .main-content { flex: 1; padding: 40px; overflow-y: auto; }
        .header-title { font-size: 32px; color: #2D3B1F; margin-bottom: 20px; }

        /* --- FORM STYLING --- */
        .form-container { background-color: #4A6629; padding: 30px; border-radius: 15px; color: white; box-shadow: 0 4px 10px rgba(0,0,0,0.1); max-width: 500px; }
        .form-group { margin-bottom: 20px; display: flex; flex-direction: column; gap: 8px; }
        .form-group label { font-size: 14px; font-weight: 500; }
        .form-group input { padding: 12px; border-radius: 8px; border: none; outline: none; font-size: 14px; background-color: #F5F5F5; color: #2D3B1F; }
        
        .error-msg { color: #FFCACA; font-size: 12px; font-weight: 500; margin-top: -5px; }

        .btn-update { background-color: #1A2410; color: white; padding: 12px 25px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; transition: 0.3s; font-size: 14px; }
        .btn-update:hover { background-color: #2D3B1F; transform: translateY(-2px); }
        .btn-batal { color: #E1F0C4; text-decoration: none; font-size: 14px; margin-left: 15px; font-weight: 500; }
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
            <button type="submit" class="btn-logout" style="width: 100%;">Logout</button>
        </form>
    </div>

    <div class="main-content">
        <h1 class="header-title">Edit Kategori</h1>

        <div class="form-container">
            <form action="{{ route('admin.kategori.update', $kategori->id) }}" method="POST">
                @csrf
                @method('PUT') <div class="form-group">
                    <label>Nama Kategori</label>
                    <input type="text" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}" required autofocus>
                    @error('nama_kategori') 
                        <span class="error-msg">{{ $message }}</span> 
                    @enderror
                </div>

                <div style="margin-top: 10px;">
                    <button type="submit" class="btn-update">Simpan Perubahan</button>
                    <a href="{{ route('admin.kategori') }}" class="btn-batal">Batal</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>