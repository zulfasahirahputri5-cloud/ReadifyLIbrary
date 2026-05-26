<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kategori - Readify</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { display: flex; height: 100vh; background-color: #E1F0C4; }

        /* --- SIDEBAR --- */
        .sidebar { width: 280px; background-color: #2D3B1F; color: white; display: flex; flex-direction: column; padding: 20px; justify-content: space-between; }
        .logo { font-size: 32px; font-weight: bold; color: #C8D9A3; margin-bottom: 40px; display: flex; align-items: center; gap: 10px; text-decoration: none; }
        nav a { display: block; color: #C8D9A3; text-decoration: none; padding: 10px 15px; font-size: 16px; transition: 0.3s; margin-bottom: 5px; }
        nav a:hover { color: white; }
        .active { background-color: #F5F5F5; color: #2D3B1F !important; border-radius: 20px; font-weight: 600; }
        .btn-logout { background-color: #4A6629; color: white; border-radius: 8px; padding: 10px; cursor: pointer; border: none; font-weight: bold; }
        .menu-label { font-size: 11px; color: #7a8c69; margin: 15px 0 5px 10px; font-weight: bold; text-transform: uppercase; }

        /* --- MAIN CONTENT --- */
        .main-content { flex: 1; padding: 40px; }
        .header-title { font-size: 36px; color: #2D3B1F; margin-bottom: 30px; text-transform: capitalize; }

        /* --- FORM CARD --- */
        .form-card { background-color: #4A6629; padding: 30px; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); max-width: 600px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; color: white; margin-bottom: 10px; font-weight: 500; }
        .form-group input { width: 100%; padding: 12px; border-radius: 8px; border: none; outline: none; font-size: 16px; }
        
        .btn-container { display: flex; gap: 10px; margin-top: 30px; }
        .btn-simpan { background-color: #2D3B1F; color: white; padding: 12px 25px; border-radius: 10px; border: none; cursor: pointer; font-weight: bold; font-size: 15px; }
        .btn-batal { background-color: #F5F5F5; color: #2D3B1F; padding: 12px 25px; border-radius: 10px; text-decoration: none; font-weight: bold; font-size: 15px; text-align: center; }
    </style>
</head>
<body>

    @php
        // Mengambil role user yang sedang login (admin / petugas)
        $userRole = auth()->user()->role;
    @endphp

    <div class="sidebar">
        <div>
            <a href="{{ route($userRole . '.dashboard') }}" class="logo">📚 Readify</a>
            <nav>
                {{-- MENU UMUM --}}
                <a href="{{ route($userRole . '.dashboard') }}" class="menu-item">
                    🏠 Dashboard
                </a>
                <a href="{{ route($userRole . '.kategori') }}" class="menu-item active">
                    📁 Kelola Kategori
                </a>
                <a href="{{ route($userRole . '.buku') }}" class="menu-item">
                    📖 Kelola Buku
                </a>
                <a href="{{ route($userRole . '.peminjam') }}" class="menu-item">
                    🤝 Kelola Peminjam
                </a>
                <a href="{{ route($userRole . '.laporan') }}" class="menu-item">
                    📊 Generate Laporan
                </a>

                {{-- 🔒 FILTER KETAT ADMIN (Hanya keluar jika Admin yang buka bray!) --}}
                @if($userRole == 'admin')
                    <div class="menu-label">Admin Control</div>
                    <a href="{{ route('admin.petugas') }}" class="menu-item">
                        👮 Kelola Petugas
                    </a>
                    <a href="{{ route('admin.user') }}" class="menu-item">
                        👥 Kelola User
                    </a>
                    <a href="{{ route('admin.ulasan') }}" class="menu-item">
                        ⭐ Kelola Ulasan
                    </a>
                @endif
            </nav>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout" style="width: 100%;">Logout</button>
        </form>
    </div>

    <div class="main-content">
        {{-- 💡 JUDUL HEADER DINAMIS (Nge-print "Admin" atau "Petugas" sesuai role) --}}
        <h1 class="header-title">{{ $userRole }}</h1>

        <div class="form-card">
            <h2 style="color: white; margin-bottom: 20px;">Tambah Kategori Baru</h2>
            
            {{-- 💡 ACTION FORM DINAMIS (Nembak ke admin.kategori.store atau petugas.kategori.store) --}}
            <form action="{{ route($userRole . '.kategori.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="nama_kategori">Nama Kategori</label>
                    <input type="text" name="nama_kategori" id="nama_kategori" placeholder="Contoh: Novel, Biografi, Sejarah..." required autofocus>
                </div>

                <div class="btn-container">
                    <button type="submit" class="btn-simpan">Simpan Kategori</button>
                    {{-- 💡 TOMBOL BATAL DINAMIS --}}
                    <a href="{{ route($userRole . '.kategori') }}" class="btn-batal">Batal</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>