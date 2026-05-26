<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku - Readify</title>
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
        .btn-logout:hover { background-color: #c0392b; }

        /* --- MAIN CONTENT --- */
        .main-content { flex: 1; padding: 40px; overflow-y: auto; }
        .header-title { font-size: 32px; color: #2D3B1F; margin-bottom: 20px; }

        /* --- FORM STYLING --- */
        .form-container { background-color: #4A6629; padding: 30px; border-radius: 15px; color: white; box-shadow: 0 4px 10px rgba(0,0,0,0.1); max-width: 800px; }
        .form-group { margin-bottom: 15px; display: flex; flex-direction: column; gap: 5px; }
        .form-group label { font-size: 14px; font-weight: 500; }
        .form-group input, .form-group select, .form-group textarea { padding: 12px; border-radius: 8px; border: none; outline: none; font-size: 14px; background-color: #F5F5F5; color: #2D3B1F; }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { box-shadow: 0 0 0 3px rgba(225, 240, 196, 0.5); }
        
        .error-msg { color: #FFCACA; font-size: 12px; font-weight: 500; margin-top: -10px; margin-bottom: 10px; }

        .btn-simpan { background-color: #1A2410; color: white; padding: 12px 25px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; margin-top: 10px; transition: 0.3s; font-size: 14px; }
        .btn-simpan:hover { background-color: #2D3B1F; transform: translateY(-2px); box-shadow: 0 4px 8px rgba(0,0,0,0.2); }
        .btn-batal { color: #E1F0C4; text-decoration: none; font-size: 14px; margin-left: 15px; font-weight: 500; }
        .btn-batal:hover { text-decoration: underline; }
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
        <h1 class="header-title">Tambah Buku Baru</h1>

        <div class="form-container">
            <form action="{{ route('admin.buku.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="form-group">
                    <label>Judul Buku</label>
                    <input type="text" name="judul" value="{{ old('judul') }}" placeholder="Masukkan judul buku" required>
                    @error('judul') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori_id" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategori as $cat)
                            <option value="{{ $cat->id }}" {{ old('kategori_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori_id') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label>Penulis</label>
                        <input type="text" name="penulis" value="{{ old('penulis') }}" placeholder="Nama penulis" required>
                        @error('penulis') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>Penerbit</label>
                        <input type="text" name="penerbit" value="{{ old('penerbit') }}" placeholder="Nama penerbit" required>
                        @error('penerbit') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label>Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit') }}" placeholder="Contoh: 2024" required>
                        @error('tahun_terbit') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>Cover Buku (Opsional)</label>
                        <input type="file" name="cover" accept="image/*">
                        @error('cover') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-group" style="margin-top: 5px;">
                    <label>Sinopsis / Deskripsi Buku</label>
                    <textarea name="deskripsi" rows="5" placeholder="Masukkan sinopsis atau deskripsi ringkas isi buku..." style="resize: none;">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <div style="margin-top: 20px;">
                    <button type="submit" class="btn-simpan">Simpan Buku</button>
                    <a href="{{ route('admin.buku') }}" class="btn-batal">Batal</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>