<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengguna - Readify Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg-color: #f7f5f0;
            --primary-color: #2c4a3e;
            --secondary-color: #8b9a47;
            --text-color: #333;
            --white: #ffffff;
            --shadow: 0 10px 30px rgba(0,0,0,0.06);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: var(--bg-color); color: var(--text-color); padding: 40px 20px; }
        
        .dashboard-container { max-width: 1100px; margin: 0 auto; width: 100%; display: flex; flex-direction: column; gap: 35px; }
        
        /* Header Profile */
        .welcome-card { background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); padding: 35px; border-radius: 24px; color: var(--white); display: flex; align-items: center; gap: 20px; box-shadow: var(--shadow); }
        .avatar-circle { width: 70px; height: 70px; background-color: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; border-radius: 50%; font-size: 32px; }
        
        .main-grid { display: grid; grid-template-columns: 1fr; gap: 30px; }
        @media (min-width: 900px) { .main-grid { grid-template-columns: 1fr 1fr; } }

        .content-card { background: var(--white); padding: 30px; border-radius: 20px; box-shadow: var(--shadow); }
        .card-title { font-size: 18px; font-weight: 600; color: var(--primary-color); margin-bottom: 20px; display: flex; align-items: center; gap: 10px; border-bottom: 2px solid #f1f0ea; padding-bottom: 10px; }

        /* Item Grid Buku */
        .book-list-mini { display: flex; flex-direction: column; gap: 15px; max-height: 500px; overflow-y: auto; padding-right: 5px; }
        .book-item-mini { display: flex; align-items: center; gap: 15px; padding: 12px; border-radius: 12px; background-color: #faf9f6; transition: 0.2s; border: 1px solid rgba(0,0,0,0.02); }
        .book-item-mini:hover { transform: translateY(-2px); background-color: #f3f1eb; }
        .mini-cover { width: 50px; height: 70px; object-fit: cover; border-radius: 6px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); background-color: #ddd; }
        .mini-cover-placeholder { width: 50px; height: 70px; background: var(--primary-color); color: white; display: flex; align-items: center; justify-content: center; border-radius: 6px; font-size: 18px; }
        
        .book-info { flex: 1; }
        .b-title { font-size: 14px; font-weight: 600; color: #333; margin-bottom: 2px; }
        .b-author { font-size: 12px; color: #777; }
        
        /* Status Badge */
        .status-badge { font-size: 11px; padding: 4px 10px; border-radius: 20px; font-weight: 500; display: inline-block; margin-top: 4px; }
        .status-pending { background-color: #fef3c7; color: #d97706; }
        .status-dipinjam { background-color: #e0f2fe; color: #0369a1; }
        .status-kembali { background-color: #dcfce7; color: #15803d; }

        .btn-view { padding: 6px 12px; border-radius: 8px; border: none; background-color: var(--primary-color); color: white; font-size: 12px; font-weight: 500; cursor: pointer; text-decoration: none; transition: 0.2s; }
        .btn-view:hover { background-color: var(--secondary-color); }

        .empty-state { text-align: center; padding: 40px 20px; color: #aaa; font-size: 14px; }
        .empty-state i { font-size: 36px; margin-bottom: 10px; color: #ddd; display: block; }
        
        .nav-link-back { color: var(--white); text-decoration: none; font-size: 14px; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 10px; opacity: 0.8; transition: 0.2s; }
        .nav-link-back:hover { opacity: 1; transform: translateX(-3px); }
    </style>
</head>
<body>

    <div class="dashboard-container">
        
        <div class="welcome-card">
            <div class="avatar-circle">
                <i class="fa-solid fa-user-astronaut"></i>
            </div>
            <div>
                <a href="{{ url('/') }}" class="nav-link-back"><i class="fa-solid fa-arrow-left"></i> Kembali Ke Beranda</a>
                <h1 style="font-size: 24px; font-weight: 700;">Halo, {{ Auth::user()->name }}!</h1>
                <p style="font-size: 14px; opacity: 0.9;">Selamat datang di ruang bacamu. Atur buku favorit dan pantau riwayat bacaanmu di sini.</p>
            </div>
        </div>

        <div class="main-grid">
            
            <div class="content-card">
                <div class="card-title">
                    <i class="fa-solid fa-bookmark" style="color: #d4a373;"></i> Buku Favorit Saya ({{ $bookmarks->count() }})
                </div>

                @if($bookmarks->isEmpty())
                    <div class="empty-state">
                        <i class="fa-regular fa-bookmark"></i>
                        Belum ada buku yang kamu simpan. Jelajahi katalog dan simpan buku yang kamu minati!
                    </div>
                @else
                    <div class="book-list-mini">
                        @foreach($bookmarks as $fav)
                            <div class="book-item-mini">
                                @if(!empty($fav->buku->cover))
                                    <img src="{{ asset('storage/' . $fav->buku->cover) }}" class="mini-cover" alt="">
                                @else
                                    <div class="mini-cover-placeholder"><i class="fa-solid fa-book"></i></div>
                                @endif
                                
                                <div class="book-info">
                                    <p class="b-title">{{ $fav->buku->judul }}</p>
                                    <p class="b-author">Oleh: {{ $fav->buku->penulis }}</p>
                                </div>

                                <a href="{{ url('/buku/detail/' . $fav->buku->id) }}" class="btn-view">Detail</a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="content-card">
                <div class="card-title">
                    <i class="fa-solid fa-clock-rotate-left" style="color: var(--secondary-color);"></i> Histori Aktivitas Membaca
                </div>

                @if($historiMembaca->isEmpty())
                    <div class="empty-state">
                        <i class="fa-solid fa-book-open"></i>
                        Kamu belum pernah meminjam atau membaca buku di sini.
                    </div>
                @else
                    <div class="book-list-mini">
                        @foreach($historiMembaca as $histori)
                            <div class="book-item-mini">
                                @if(!empty($histori->buku->cover))
                                    <img src="{{ asset('storage/' . $histori->buku->cover) }}" class="mini-cover" alt="">
                                @else
                                    <div class="mini-cover-placeholder"><i class="fa-solid fa-book"></i></div>
                                @endif

                                <div class="book-info">
                                    <p class="b-title">{{ $histori->buku->judul }}</p>
                                    <p class="b-author" style="font-size: 11px;">Pinjam: {{ date('d M Y', strtotime($histori->tanggal_peminjaman)) }}</p>
                                    
                                    @if($histori->status == 'pending')
                                        <span class="status-badge status-pending">Menunggu Persetujuan</span>
                                    @elseif($histori->status == 'dipinjam')
                                        <span class="status-badge status-dipinjam">Sedang Dibaca</span>
                                    @else
                                        <span class="status-badge status-kembali">Selesai Dibaca</span>
                                    @endif
                                </div>

                                <a href="{{ url('/buku/detail/' . $histori->buku->id) }}" class="btn-view">Ulas lagi</a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>

</body>
</html>