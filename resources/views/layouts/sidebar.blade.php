<div class="sidebar">
    <div class="brand">📚 Readify Library</div>

    <nav>
        {{-- MENU UMUM (Muncul di Admin & Petugas) --}}
        <a href="{{ auth()->user()->role == 'admin' ? route('admin.dashboard') : route('petugas.dashboard') }}" 
           class="menu-item {{ request()->is('*/dashboard') ? 'active' : '' }}">
            📊 Dashboard
        </a>

        <a href="{{ auth()->user()->role == 'admin' ? route('admin.kategori') : route('petugas.kategori') }}" 
           class="menu-item {{ request()->is('*/kategori*') ? 'active' : '' }}">
            📂 Kelola Kategori
        </a>

        <a href="{{ auth()->user()->role == 'admin' ? route('admin.buku') : route('petugas.buku') }}" 
           class="menu-item {{ request()->is('*/buku*') ? 'active' : '' }}">
            📚 Kelola Buku
        </a>

        <a href="{{ auth()->user()->role == 'admin' ? route('admin.peminjam') : route('petugas.peminjam') }}" 
           class="menu-item {{ request()->is('*/peminjam*') ? 'active' : '' }}">
            🤝 Kelola Peminjam
        </a>

        {{-- 📊 MENU LAPORAN DINAMIS (Admin & Petugas Bisa Akses Hub Laporan) --}}
        <a href="{{ auth()->user()->role == 'admin' ? route('admin.laporan') : route('petugas.laporan') }}" 
           class="menu-item {{ request()->is('*/laporan*') ? 'active' : '' }}">
            📋 Laporan Utama
        </a>

        {{-- 🔒 FILTER KETAT ADMIN (Hanya keluar saat Admin login bray!) --}}
        @if(auth()->user()->role == 'admin')
            <div class="menu-label" style="font-size: 11px; color: #7a8c69; margin: 15px 0 5px 10px; font-weight: bold; text-transform: uppercase;">
                Admin Control
            </div>
            
            <a href="{{ route('admin.petugas') }}" class="menu-item {{ request()->is('*/petugas*') ? 'active' : '' }}">
                👮 Kelola Petugas
            </a>
            
            <a href="{{ route('admin.user') }}" class="menu-item {{ request()->is('*/user*') ? 'active' : '' }}">
                👥 Kelola User
            </a>
            
            <a href="{{ route('admin.ulasan') }}" class="menu-item {{ request()->is('*/ulasan*') ? 'active' : '' }}">
                ⭐ Kelola Ulasan
            </a>
        @endif
    </nav>

    <div style="margin-top: auto; padding-top: 20px;">
        <hr style="border: 0; border-top: 1px solid rgba(200, 217, 163, 0.2); margin-bottom: 20px;">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout" style="width: 100%; text-align: left; background: none; border: none; cursor: pointer; color: #C8D9A3; padding: 12px 15px; font-weight: bold; transition: 0.3s;">
                🚪 Logout
            </button>
        </form>
    </div>
</div>