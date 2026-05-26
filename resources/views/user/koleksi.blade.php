<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Buku Pustaka — Readify</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=Syne:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --green-dark:   #1a2310;
            --green-dark-2: #2D3B1F;
            --green-main:   #546B41;
            --green-light:  #7A9E62;
            --green-pale:   #C8D9A3;
            --green-mint:   #D4E4B8;
            --cream:        #F8F6F0;
            --cream-dark:   #F0EDE2;
            --white:        #FFFFFF;
            --shadow:       0 12px 40px rgba(28,36,18,0.06);
            --transition:   all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Syne', sans-serif; background-color: var(--cream); color: var(--green-dark); display: flex; flex-direction: column; min-height: 100vh; }
        .page-wrapper { flex: 1; padding: 50px 8%; }

        /* Tombol Navigasi Kembali Fisik */
        .back-bar { margin-bottom: 40px; display: flex; justify-content: space-between; align-items: center; }
        .btn-back { display: inline-flex; align-items: center; gap: 8px; text-decoration: none; color: var(--green-dark); font-weight: 700; font-size: 15px; transition: var(--transition); background: var(--white); padding: 12px 24px; border-radius: 50px; box-shadow: var(--shadow); }
        .btn-back:hover { background: var(--green-dark); color: var(--cream); transform: translateX(-4px); }

        .section-header { margin-bottom: 32px; }
        .section-tag { color: var(--green-light); font-size: 14px; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; display: block; margin-bottom: 8px; }
        .section-title { font-family: 'Playfair Display', serif; font-size: 38px; font-weight: 900; }

        /* Style Baru: Search Bar Container */
        .search-container { margin-bottom: 48px; max-width: 600px; }
        .search-form { display: flex; gap: 12px; align-items: center; }
        .search-input-wrapper { flex: 1; position: relative; }
        .search-input { width: 100%; padding: 16px 24px; border-radius: 50px; border: 1px solid rgba(84,107,65,0.2); background: var(--white); font-family: 'Syne', sans-serif; font-size: 15px; color: var(--green-dark); outline: none; transition: var(--transition); box-shadow: var(--shadow); }
        .search-input:focus { border-color: var(--green-light); box-shadow: 0 12px 30px rgba(122,158,98,0.15); }
        .btn-search { background: var(--green-dark); color: var(--cream); border: none; padding: 16px 32px; border-radius: 50px; font-weight: 700; font-family: 'Syne', sans-serif; font-size: 15px; cursor: pointer; transition: var(--transition); box-shadow: var(--shadow); }
        .btn-search:hover { background: var(--green-main); transform: translateY(-2px); }
        .btn-reset { background: #ef4444; color: var(--white); text-decoration: none; display: inline-flex; align-items: center; justify-content: center; padding: 16px 24px; border-radius: 50px; font-size: 14px; font-weight: 700; font-family: 'Syne', sans-serif; transition: var(--transition); box-shadow: var(--shadow); }
        .btn-reset:hover { background: #dc2626; transform: translateY(-2px); }

        /* Grid Buku */
        .books-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 35px; }
        .book-card { background: var(--white); border-radius: 24px; overflow: hidden; box-shadow: var(--shadow); border: 1px solid rgba(84,107,65,0.04); transition: var(--transition); display: flex; flex-direction: column; }
        .book-card:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(28,36,18,0.1); }
        
        .cover-wrapper { width: 100%; height: 340px; overflow: hidden; background: var(--cream-dark); position: relative; }
        .book-cover { width: 100%; height: 100%; object-fit: cover; }
        
        .book-info { background: var(--green-dark-2); padding: 22px; color: var(--white); flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between; }
        .book-title { font-family: 'Syne', sans-serif; font-size: 18px; font-weight: 700; color: var(--white); text-decoration: none; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; margin-bottom: 4px; }
        .book-title:hover { color: var(--green-pale); }
        .book-author { font-size: 13px; color: var(--green-pale); margin-bottom: 15px; }
        
        .book-footer { display: flex; justify-content: space-between; align-items: center; }
        .btn-detail { background: var(--white); color: var(--green-dark); padding: 8px 16px; border-radius: 8px; font-weight: 700; font-size: 12px; text-decoration: none; transition: var(--transition); }
        .btn-detail:hover { background: var(--green-mint); }
        
        .status-badge { font-size: 11px; font-weight: 600; padding: 4px 12px; border-radius: 20px; }
        .status-tersedia { background: rgba(200,217,163,0.2); color: var(--green-pale); }
        .status-dipinjam { background: rgba(239,68,68,0.2); color: #fca5a5; }

        .empty-state { text-align: center; padding: 60px 0; color: var(--green-main); font-size: 16px; grid-column: 1/-1; }
    </style>
</head>
<body>

    <div class="page-wrapper">
        <div class="back-bar">
            <a href="{{ url('/home') }}" class="btn-back">&larr; Kembali ke Beranda</a>
        </div>

        <div class="section-header">
            <span class="section-tag">Arsip Rak Buku</span>
            <h2 class="section-title">
                @if(request('kategori'))
                    Kategori: {{ $kategori->firstWhere('id', request('kategori'))->nama_kategori ?? 'Pustaka' }}
                @else
                    Semua Koleksi Buku
                @endif
            </h2>
        </div>

        <div class="search-container">
            <form action="{{ route('user.koleksi') }}" method="GET" class="search-form">
                
                @if(request('kategori'))
                    <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                @endif

                <div class="search-input-wrapper">
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Cari judul buku atau penulis di rak ini..." 
                           class="search-input">
                </div>
                
                <button type="submit" class="btn-search">Cari</button>

                @if(request('search'))
                    <a href="{{ route('user.koleksi', request()->only('kategori')) }}" class="btn-reset">
                        Reset
                    </a>
                @endif
            </form>
        </div>
        <div class="books-grid">
            @forelse($buku as $b)
                <div class="book-card">
                    <div class="cover-wrapper">
                        @if($b->cover)
                            <img src="{{ asset('storage/' . $b->cover) }}" class="book-cover" alt="{{ $b->judul }}">
                        @else
                            <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; background:#cbd5e1; color:#64748b; font-size:12px;">No Cover</div>
                        @endif
                    </div>
                    <div class="book-info">
                        <div>
                            <a href="{{ route('user.buku.detail', $b->id) }}" class="book-title">{{ $b->judul }}</a>
                            <div class="book-author">oleh {{ $b->penulis ?? 'Anonim' }}</div>
                        </div>
                        <div class="book-footer">
                            <a href="{{ route('user.buku.detail', $b->id) }}" class="btn-detail">Lihat</a>
                            @if(($b->stok ?? 1) > 0)
                                <span class="status-badge status-tersedia">Tersedia</span>
                            @else
                                <span class="status-badge status-dipinjam">Dipinjam</span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    @if(request('search'))
                        <p>Buku dengan kata kunci "<strong>{{ request('search') }}</strong>" tidak ditemukan di rak ini, bray.</p>
                    @else
                        <p>Belum ada buku di dalam rak kategori ini bray.</p>
                    @endif
                </div>
            @endforelse
        </div>
    </div>

</body>
</html>