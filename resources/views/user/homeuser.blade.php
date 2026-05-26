<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Readify Library — Beranda</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=Syne:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --green-dark:   #1a2310;
            --green-dark-2: #2D3B1F;
            --green-mid:    #3D5229;
            --green-main:   #546B41;
            --green-light:  #7A9E62;
            --green-pale:   #C8D9A3;
            --green-mint:   #D4E4B8;
            --green-mist:   #EAF0DC;
            --cream:        #F8F6F0;
            --cream-dark:   #F0EDE2;
            --ink:          #1C2412;
            --white:        #FFFFFF;
            --shadow:       0 12px 40px rgba(28,36,18,0.06);
            --transition:   all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { height: 100%; }
        body { display: flex; flex-direction: column; font-family: 'Syne', sans-serif; background-color: var(--cream); color: var(--ink); overflow-x: hidden; }
        .page-wrapper { flex: 1 0 auto; display: flex; flex-direction: column; }

        #loading { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: var(--cream); z-index: 9999; display: flex; align-items: center; justify-content: center; transition: opacity 0.5s ease; }
        .spinner { width: 50px; height: 50px; border: 4px solid var(--green-mist); border-top: 4px solid var(--green-dark); border-radius: 50%; animation: spin 1s linear infinite; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 24px 8%; background: var(--white); position: sticky; top: 0; z-index: 1000; box-shadow: 0 4px 20px rgba(26,35,16,0.04); }
        .logo { font-family: 'Playfair Display', serif; font-size: 26px; font-weight: 900; color: var(--green-dark); text-decoration: none; }
        .logo span { color: var(--green-light); }
        .nav-menu { display: flex; gap: 40px; list-style: none; align-items: center; }
        .nav-link { text-decoration: none; color: var(--green-dark); font-weight: 600; font-size: 15px; transition: var(--transition); }
        .nav-link:hover { color: var(--green-light); }
        .btn-nav { background: var(--green-dark); color: var(--cream); padding: 12px 28px; border-radius: 50px; font-weight: 600; text-decoration: none; transition: var(--transition); }
        .btn-nav:hover { background: var(--green-main); transform: translateY(-2px); }

        /* ==========================================
           🟩 CUSTOM CSS: STYLE NOTIFIKASI DROPDOWN
           ========================================== */
        .notif-dropdown {
            position: relative;
            display: inline-block;
        }
        .notif-badge {
            position: absolute;
            top: -6px;
            right: -6px;
            background: #e74c3c;
            color: var(--white);
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 10px;
            font-weight: 700;
        }
        .notif-box {
            display: none;
            position: absolute;
            right: 0;
            top: calc(100% + 15px);
            background: var(--white);
            border: 1px solid rgba(84,107,65,0.1);
            border-radius: 16px;
            width: 320px;
            max-height: 400px;
            overflow-y: auto;
            box-shadow: 0 10px 30px rgba(26,35,16,0.1);
            padding: 20px;
            z-index: 2000;
        }
        /* Efek Hover untuk memunculkan Dropdown */
        .notif-dropdown:hover .notif-box {
            display: block;
            animation: fadeIn 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .notif-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--green-mist);
            padding-bottom: 10px;
            margin-bottom: 12px;
        }
        .notif-header h4 {
            font-family: 'Playfair Display', serif;
            color: var(--green-dark);
            font-size: 16px;
        }
        .notif-clear-btn {
            background: none;
            border: none;
            color: var(--green-light);
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Syne', sans-serif;
            transition: var(--transition);
        }
        .notif-clear-btn:hover {
            color: var(--green-dark);
        }
        .notif-item {
            background: var(--cream);
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 8px;
            border-left: 4px solid var(--green-light);
        }
        .notif-item p {
            font-size: 13px;
            color: var(--green-dark-2);
            line-height: 1.4;
            margin-bottom: 4px;
        }
        .notif-item small {
            color: var(--green-main);
            font-size: 11px;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .hero { min-height: 65vh; display: flex; align-items: center; padding: 60px 8%; background: linear-gradient(135deg, #F3EFE6 0%, #E6EADF 100%); position: relative; }
        .hero-content { max-width: 650px; z-index: 2; }
        .hero-tag { display: inline-block; background: var(--green-mist); color: var(--green-dark); padding: 6px 16px; border-radius: 50px; font-size: 13px; font-weight: 700; margin-bottom: 24px; text-transform: uppercase; letter-spacing: 1px; }
        .hero h1 { font-family: 'Playfair Display', serif; font-size: 64px; font-weight: 900; line-height: 1.1; color: var(--green-dark); margin-bottom: 24px; }
        .hero h1 em { font-family: 'Playfair Display', serif; font-style: italic; font-weight: 400; color: var(--green-main); }
        .hero p { font-size: 18px; color: var(--green-dark-2); line-height: 1.6; margin-bottom: 40px; font-weight: 400; max-width: 550px; }
        .btn-primary { background: var(--green-dark); color: var(--cream); padding: 18px 40px; border-radius: 50px; font-weight: 700; font-size: 16px; text-decoration: none; transition: var(--transition); box-shadow: 0 10px 30px rgba(26,35,16,0.15); }
        .btn-primary:hover { background: var(--green-main); transform: translateY(-3px); box-shadow: 0 15px 35px rgba(26,35,16,0.25); }

        .main-container { padding: 80px 8%; background: var(--cream); }
        .section-header { margin-bottom: 48px; text-align: center; }
        .section-tag { color: var(--green-light); font-size: 14px; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 12px; display: block; }
        .section-title { font-family: 'Playfair Display', serif; font-size: 42px; font-weight: 900; color: var(--green-dark); }

        /* Grid Kategori Bergaya Figma */
        .categories-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 24px; }
        .category-card { background: var(--white); border: 1px solid rgba(84,107,65,0.1); border-radius: 20px; padding: 32px 24px; text-align: center; text-decoration: none; transition: var(--transition); box-shadow: var(--shadow); display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 180px; }
        .category-card .folder-icon { font-size: 36px; margin-bottom: 14px; color: var(--green-light); transition: var(--transition); }
        .category-card h3 { font-size: 20px; font-weight: 700; color: var(--green-dark); margin-bottom: 4px; }
        .category-card p { font-size: 13px; color: var(--green-main); font-weight: 500; }
        .category-card:hover { background: var(--green-dark-2); border-color: var(--green-dark-2); transform: translateY(-5px); }
        .category-card:hover h3 { color: var(--white); }
        .category-card:hover p { color: var(--green-pale); }
        .category-card:hover .folder-icon { color: var(--green-pale); transform: scale(1.1); }

        .footer { background: #131A0C; padding: 60px 8% 30px 8%; color: var(--green-pale); border-top: 1px solid rgba(200,217,163,0.1); width: 100%; flex-shrink: 0; }
        .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 40px; margin-bottom: 40px; }
        .footer-col h4 { font-family: 'Playfair Display', serif; color: var(--white); font-size: 20px; margin-bottom: 20px; }
        .footer-col p { font-size: 14px; line-height: 1.6; color: rgba(200,217,163,0.7); margin-bottom: 10px; }
        .footer-col ul { list-style: none; }
        .footer-col ul li { margin-bottom: 12px; font-size: 14px; }
        .footer-col ul li a { color: var(--green-light); text-decoration: none; transition: var(--transition); }
        .footer-col ul li a:hover { color: var(--white); padding-left: 4px; }
        .footer-bottom { display: flex; justify-content: space-between; align-items: center; padding-top: 30px; border-top: 1px solid rgba(200,217,163,0.08); font-size: 13px; }
        .footer-brand strong { color: var(--white); font-family: 'Playfair Display', serif; }

        @media (max-width: 992px) {
            .navbar { padding: 20px 5%; } 
            .nav-menu { display: none; }
            .hero { padding: 60px 5%; text-align: center; justify-content: center; }
            .hero h1 { font-size: 46px; } .main-container, .footer { padding: 60px 5%; }
            .footer-grid { grid-template-columns: 1fr; gap: 30px; }
        }
    </style>
</head>
<body>

    <div id="loading"><div class="spinner"></div></div>

    <div class="page-wrapper">
        <nav class="navbar">
            <a href="{{ url('/home') }}" class="logo">Readify<span>.</span></a>
            <ul class="nav-menu">
                <li><a href="{{ url('/home') }}" class="nav-link">Beranda</a></li>
                <li><a href="{{ route('user.koleksi') }}" class="nav-link">Semua Koleksi</a></li>
                <li><a href="{{ route('user.peraturan') }}" class="nav-link">Peraturan Peminjaman</a></li>
                
                @auth
                    <li class="notif-dropdown">
                        <a href="#" class="nav-link" style="font-size: 18px; position: relative; padding: 4px;">
                            🔔
                            @if(auth()->user()->unreadNotifications->count() > 0)
                                <span class="notif-badge">{{ auth()->user()->unreadNotifications->count() }}</span>
                            @endif
                        </a>
                        
                        <div class="notif-box">
                            <div class="notif-header">
                                <h4>Notifikasi</h4>
                                @if(auth()->user()->unreadNotifications->count() > 0)
                                    <form action="{{ route('user.notifikasi.baca') }}" method="POST" style="margin: 0;">
                                        @csrf
                                        <button type="submit" class="notif-clear-btn">Tandai Dibaca</button>
                                    </form>
                                @endif
                            </div>

                            @forelse(auth()->user()->unreadNotifications as $notif)
                                <div class="notif-item">
                                    <p>{{ $notif->data['pesan'] }}</p>
                                    <small>📅 {{ $notif->data['waktu'] }}</small>
                                </div>
                            @empty
                                <div style="text-align: center; color: var(--green-main); font-size: 13px; padding: 20px 0;">
                                    Tidak ada notifikasi baru bray.
                                </div>
                            @endforelse
                        </div>
                    </li>

                    <li><a href="{{ route('user.profile') }}" class="btn-nav">Profil Saya</a></li>
                @else
                    <li><a href="{{ route('login') }}" class="btn-nav">Masuk</a></li>
                @endauth
            </ul>
        </nav>

        <section class="hero">
            <div class="hero-content">
                <span class="hero-tag">Ruang Literasi Digital Modern</span>
                <h1>Jelajahi Dunia Lewat <em>Jendela</em> Kata.</h1>
                <p>Selamat datang di Readify Library. Temukan berbagai macam pustaka digital terstruktur dalam genggaman tangan Anda.</p>
                <div class="hero-actions">
                    <a href="#rak-kategori" class="btn-primary">Lihat Rak Kategori</a>
                </div>
            </div>
        </section>

        <section class="main-container" id="rak-kategori">
            <div class="section-header">
                <span class="section-tag">Klasifikasi Pustaka</span>
                <h2 class="section-title">Pilih Kategori Rak</h2>
            </div>

            <div class="categories-grid">
                @forelse($kategori as $kat)
                    <a href="{{ route('user.koleksi', ['kategori' => $kat->id]) }}" class="category-card">
                        <div class="folder-icon">📂</div>
                        <h3>{{ $kat->nama_kategori }}</h3>
                        <p>Buka Koleksi Buku &rarr;</p>
                    </a>
                @empty
                    <div style="grid-column: 1/-1; text-align: center; color: var(--green-main);">Belum ada kategori yang terdaftar.</div>
                @endforelse
            </div>
        </section>
    </div>

    <footer class="footer">
        <div class="footer-grid">
            <div class="footer-col">
                <h4>Readify Library</h4>
                <p>Platform digital perpustakaan modern dengan ekosistem terstruktur, gratis, dan legal.</p>
            </div>
            <div class="footer-col">
                <h4>Hubungi Kami</h4>
                <p>📍 Jl. Terusan Jenderal Sudirman No. 45, Jakarta</p>
                <p>📧 Email: support@readify.com</p>
            </div>
            <div class="footer-col">
                <h4>Navigasi Pintas</h4>
                <ul>
                    <li><a href="{{ route('user.peraturan') }}">Syarat & Ketentuan</a></li>
                    <li><a href="#">Kebijakan Privasi</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="footer-brand">&copy; {{ date('Y') }} <strong>Readify Library</strong>.</div>
        </div>
    </footer>

    <script>
        window.addEventListener('load', function() {
            const loader = document.getElementById('loading');
            if(loader) { loader.style.opacity = '0'; setTimeout(() => loader.style.display = 'none', 500); }
        });
    </script>
</body>
</html>