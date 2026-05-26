<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $buku->judul }} - Readify Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --bg-color: #f7f5f0;       /* Krem */
            --primary-color: #2c4a3e;  /* Hijau Tua */
            --secondary-color: #8b9a47;/* Hijau Sage */
            --accent-color: #d4a373;   /* Coklat Muda */
            --text-color: #333;
            --white: #ffffff;
            --shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-color);
            padding: 40px 20px;
            display: flex;
            flex-direction: column; 
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            gap: 30px; /* Jarak aman vertikal antar container card */
        }

        .container {
            max-width: 900px;
            width: 100%;
            background-color: var(--white);
            border-radius: 24px;
            padding: 40px;
            box-shadow: var(--shadow);
            position: relative;
        }

        .alert-box {
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideDown 0.4s ease-out;
        }
        .alert-success {
            background-color: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        .alert-error {
            background-color: #fdf2f2;
            color: #9b1c1c;
            border: 1px solid #f8d7da;
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 24px;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            color: var(--secondary-color);
            transform: translateX(-4px);
        }

        .book-detail-wrapper {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 40px;
        }

        @media (max-width: 768px) {
            .book-detail-wrapper {
                grid-template-columns: 1fr;
            }
            body { padding: 20px 10px; }
            .container, .reviews-container { padding: 24px; }
            .action-area { flex-direction: column; }
            .btn-bookmark { width: 100%; justify-content: center; }
        }

        .cover-area {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .book-cover {
            width: 100%;
            max-width: 280px;
            height: 380px;
            object-fit: cover;
            border-radius: 16px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
            background-color: #e2e8f0;
        }

        .cover-placeholder {
            width: 100%;
            max-width: 280px;
            height: 380px;
            border-radius: 16px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }

        .info-area {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .book-title {
            font-size: 32px;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 8px;
            line-height: 1.2;
        }

        .book-author {
            font-size: 16px;
            color: #666;
            margin-bottom: 24px;
            font-weight: 500;
        }

        .meta-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
            margin-bottom: 30px;
            background-color: #faf9f6;
            padding: 20px;
            border-radius: 16px;
            border: 1px solid rgba(0,0,0,0.03);
        }

        .meta-item {
            display: flex;
            flex-direction: column;
        }

        .meta-item span {
            font-size: 12px;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .meta-item strong {
            font-size: 15px;
            color: var(--text-color);
            font-weight: 600;
        }

        .synopsis-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 12px;
        }

        .synopsis-text {
            font-size: 14px;
            line-height: 1.6;
            color: #555;
            margin-bottom: 32px;
            text-transform: none;
            text-align: justify;
        }

        .action-area {
            display: flex;
            gap: 16px;
            align-items: center;
        }

        .btn-pinjam {
            background-color: var(--primary-color);
            color: var(--white);
            border: none;
            padding: 16px 32px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 12px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(44, 74, 62, 0.2);
            flex: 1;
            justify-content: center;
        }

        .btn-pinjam:hover {
            background-color: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(139, 154, 71, 0.3);
        }

        /* Style Baru untuk Tombol Ketika Kuota Penuh */
        .btn-pinjam:disabled {
            background-color: #cbd5e1 !important;
            color: #64748b !important;
            cursor: not-allowed !important;
            transform: none !important;
            box-shadow: none !important;
        }

        .btn-bookmark {
            background-color: #faf9f6;
            color: var(--primary-color);
            border: 2px solid #e2e8f0;
            padding: 16px;
            font-size: 18px;
            border-radius: 12px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .btn-bookmark:hover {
            background-color: #fff;
            border-color: var(--accent-color);
            color: var(--accent-color);
            transform: translateY(-2px);
        }

        .btn-bookmark.is-bookmarked {
            background-color: #fef3c7;
            border-color: #f59e0b;
            color: #d97706;
        }

        .reviews-container {
            max-width: 900px;
            width: 100%;
            background-color: var(--white);
            border-radius: 24px;
            padding: 40px;
            box-shadow: var(--shadow);
        }

        .reviews-header-box {
            display: flex;
            align-items: center;
            gap: 20px;
            background-color: #faf9f6;
            padding: 24px;
            border-radius: 16px;
            margin-bottom: 24px;
            border: 1px solid rgba(0,0,0,0.02);
        }

        .rating-big-number {
            font-size: 42px;
            font-weight: 700;
            color: var(--primary-color);
            line-height: 1;
        }

        .stars-gold {
            color: #f59e0b; 
            font-size: 16px;
            display: flex;
            gap: 3px;
        }

        .review-card {
            padding: 20px 0;
            border-bottom: 1px solid #edf2f7;
        }

        .review-card:last-child {
            border-bottom: none;
        }

        .review-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .review-user {
            font-weight: 600;
            font-size: 15px;
            color: var(--primary-color);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .review-date {
            font-size: 12px;
            color: #999;
        }

        .review-text {
            font-size: 14px;
            color: #4a5568;
            line-height: 1.5;
            font-style: italic;
        }

        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }

        .modal-box {
            background: var(--white);
            width: 100%;
            max-width: 480px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            overflow: hidden;
            animation: modalFadeIn 0.3s ease-out;
        }

        @keyframes modalFadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        .modal-header {
            background-color: var(--primary-color);
            color: var(--white);
            padding: 18px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 {
            font-size: 16px;
            font-weight: 600;
        }

        .modal-close {
            background: none;
            border: none;
            color: var(--white);
            font-size: 22px;
            cursor: pointer;
            opacity: 0.8;
            transition: 0.2s;
        }

        .modal-close:hover {
            opacity: 1;
        }

        .modal-body {
            padding: 24px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 6px;
            color: #444;
        }

        .form-group input[type="date"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
        }

        .form-group input[type="date"]:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(44, 74, 62, 0.1);
        }

        .modal-footer {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            margin-top: 24px;
        }

        .btn-cancel {
            background-color: #e2e8f0;
            color: #475569;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-cancel:hover {
            background-color: #cbd5e1;
        }

        .btn-submit {
            background-color: var(--secondary-color);
            color: var(--white);
            border: none;
            padding: 10px 24px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-submit:hover {
            background-color: var(--primary-color);
        }
    </style>
</head>
<body>

    <div class="container">
        @if(session('success'))
            <div class="alert-box alert-success">
                <i class="fa-solid fa-circle-check" style="font-size: 18px;"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="alert-box alert-error">
                <i class="fa-solid fa-circle-exclamation" style="font-size: 18px;"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <a href="javascript:history.back()" class="btn-back">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Katalog
        </a>

        <div class="book-detail-wrapper">
            <div class="cover-area">
                @if(!empty($buku->cover))
                    @if(str_contains($buku->cover, 'http://') || str_contains($buku->cover, 'https://'))
                        <img src="{{ $buku->cover }}" alt="{{ $buku->judul }}" class="book-cover">
                    @else
                        <img src="{{ asset('storage/' . $buku->cover) }}" alt="{{ $buku->judul }}" class="book-cover">
                    @endif
                @else
                    <div class="cover-placeholder">
                        <i class="fa-solid fa-book"></i>
                    </div>
                @endif
            </div>

            <div class="info-area">
                <h1 class="book-title">{{ $buku->judul ?? 'Judul Tidak Tersedia' }}</h1>
                <p class="book-author">Oleh: {{ $buku->penulis ?? 'Anonim' }}</p>

                <div class="meta-grid">
                    <div class="meta-item">
                        <span>Penerbit</span>
                        <strong>{{ $buku->penerbit ?? '-' }}</strong>
                    </div>
                    <div class="meta-item">
                        <span>Kategori</span>
                        <strong>{{ $buku->kategori->nama_kategori ?? 'Umum' }}</strong>
                    </div>
                    <div class="meta-item">
                        <span>Tahun Terbit</span>
                        <strong>{{ $buku->tahun_terbit ?? '-' }}</strong>
                    </div>
                    <div class="meta-item">
                        <span>Status</span>
                        @if(isset($jumlahPinjamanAktif) && $jumlahPinjamanAktif >= 2)
                            <strong style="color: #ef4444;">Kuota Penuh</strong>
                        @else
                            <strong style="color: #059669;">Tersedia</strong>
                        @endif
                    </div>
                </div>

                <h3 class="synopsis-title">Sinopsis Buku</h3>
                <p class="synopsis-text">
                    {{ $buku->deskripsi ?? 'Belum ada deskripsi untuk buku ini. Silakan hubungi pustakawan untuk informasi lebih lanjut mengenai konten buku.' }}
                </p>

                <div class="action-area">
                    @if(isset($jumlahPinjamanAktif) && $jumlahPinjamanAktif >= 2)
                        <button type="button" class="btn-pinjam" disabled title="Selesaikan atau kembalikan peminjaman kamu sebelumnya untuk meminjam lagi.">
                            <i class="fa-solid fa-lock"></i> Kuota Maksimal Tercapai (Maks 2)
                        </button>
                    @else
                        <button type="button" class="btn-pinjam" id="openModalBtn">
                            <i class="fa-solid fa-calendar-days"></i> Ajukan Peminjaman
                        </button>
                    @endif

                    @if(Auth::check())
                        @php
                            $sudahDisimpan = DB::table('bookmarks')
                                ->where('user_id', Auth::id())
                                ->where('buku_id', $buku->id)
                                ->exists();
                        @endphp
                        <form action="{{ route('user.buku.bookmark', $buku->id) }}" method="POST" style="display: inline-block;">
                            @csrf
                            <button type="submit" class="btn-bookmark {{ $sudahDisimpan ? 'is-bookmarked' : '' }}" title="{{ $sudahDisimpan ? 'Hapus dari Simpanan' : 'Simpan Buku ini bray' }}">
                                <i class="{{ $sudahDisimpan ? 'fa-solid' : 'fa-regular' }} fa-bookmark"></i>
                            </button>
                        </form>
                    @endif
                </div>
                
                <p style="margin-top: 20px; font-size: 11px; color: #999;">
                    * Mengisi formulir tanggal peminjaman diperlukan sebelum menunggu verifikasi konfirmasi oleh pihak Admin.
                </p>
            </div>
        </div>
    </div> 

    <div class="reviews-container">
        <h3 class="synopsis-title" style="font-size: 20px; margin-bottom: 20px;">
            <i class="fa-solid fa-comments text-secondary"></i> Ulasan & Rating Pembaca ({{ $ulasan->count() }})
        </h3>

        @if($ulasan->isEmpty())
            <div style="padding: 30px; text-align: center; color: #888; background-color: #faf9f6; border-radius: 12px;">
                <i class="fa-solid fa-comment-slash" style="font-size: 32px; margin-bottom: 10px; display: block; color: #ccc;"></i>
                <p style="font-size: 14px;">Belum ada ulasan untuk buku ini bray. Jadilah yang pertama membaca dan memberikan ulasan!</p>
            </div>
        @else
            <div class="reviews-header-box">
                <div class="rating-big-number">
                    {{ number_format($rataRataRating, 1) }}
                </div>
                <div>
                    <div class="stars-gold" style="font-size: 20px; margin-bottom: 4px;">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= round($rataRataRating))
                                <i class="fa-solid fa-star"></i>
                            @else
                                <i class="fa-regular fa-star"></i>
                            @endif
                        @endfor
                    </div>
                    <p style="font-size: 12px; color: #777;">Rata-rata Rating Keseluruhan</p>
                </div>
            </div>

            <div class="reviews-list-wrapper">
                @foreach($ulasan as $item)
                    <div class="review-card">
                        <div class="review-meta">
                            <div class="review-user">
                                <i class="fa-solid fa-circle-user text-muted" style="font-size: 18px;"></i>
                                {{ $item->nama_user }}
                            </div>
                            <div class="review-date">
                                {{ date('d M Y', strtotime($item->created_at)) }}
                            </div>
                        </div>

                        <div class="stars-gold" style="margin-bottom: 10px;">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $item->rating)
                                    <i class="fa-solid fa-star"></i>
                                @else
                                    <i class="fa-regular fa-star"></i>
                                @endif
                            @endfor
                        </div>

                        <p class="review-text">"{{ $item->ulasan }}"</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="modal-overlay" id="peminjamanModal">
        <div class="modal-box">
            <div class="modal-header">
                <h3><i class="fa-solid fa-wpforms"></i> Formulir Rentang Peminjaman</h3>
                <button type="button" class="modal-close" id="closeModalBtn">&times;</button>
            </div>
            
            <form action="{{ route('user.buku.pinjam', $buku->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div style="margin-bottom: 15px; background-color: #faf9f6; padding: 12px; border-radius: 8px; border-left: 4px solid var(--secondary-color);">
                        <span style="font-size: 11px; color: #888; text-transform: uppercase;">Buku Yang Diajukan:</span>
                        <p style="font-size: 14px; font-weight: 600; color: var(--primary-color);">{{ $buku->judul }}</p>
                    </div>

                    <div class="form-group">
                        <label for="tanggal_peminjaman"><i class="fa-solid fa-calendar-check"></i> Tanggal Mulai Pinjam :</label>
                        <input type="date" id="tanggal_peminjaman" name="tanggal_peminjaman" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="form-group">
                        <label for="tanggal_pengembalian"><i class="fa-solid fa-calendar-xmark"></i> Tanggal Rencana Kembali :</label>
                        <input type="date" id="tanggal_pengembalian" name="tanggal_pengembalian" value="{{ date('Y-m-d', strtotime('+7 days')) }}" required>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" id="cancelModalBtn">Batal</button>
                        <button type="submit" class="btn-submit">Kirim Pengajuan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('peminjamanModal');
        const openBtn = document.getElementById('openModalBtn');
        const closeBtn = document.getElementById('closeModalBtn');
        const cancelBtn = document.getElementById('cancelModalBtn');

        // Pastikan event listener hanya dipasang jika tombol openBtn ada di halaman
        if (openBtn) {
            openBtn.addEventListener('click', () => {
                modal.style.display = 'flex';
            });
        }

        if (closeBtn) {
            closeBtn.addEventListener('click', () => {
                modal.style.display = 'none';
            });
        }

        if (cancelBtn) {
            cancelBtn.addEventListener('click', () => {
                modal.style.display = 'none';
            });
        }

        window.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.style.display = 'none';
            }
        });
    </script>
</body>
</html>