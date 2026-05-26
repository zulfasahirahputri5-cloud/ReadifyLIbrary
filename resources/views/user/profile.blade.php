<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Readify Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --bg-color: #f7f5f0;       /* Krem Muda */
            --primary-color: #2c4a3e;  /* Hijau Tua */
            --secondary-color: #8b9a47;/* Hijau Sage/Zaitun */
            --text-color: #333333;
            --white: #ffffff;
            --shadow: 0 4px 15px rgba(0,0,0,0.05);
            --transition: all 0.3s ease;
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
            min-height: 100vh;
            padding-bottom: 50px;
        }

        /* Navbar */
        .navbar {
            background-color: var(--white);
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--shadow);
            margin-bottom: 40px;
        }

        .navbar .brand {
            font-size: 20px;
            font-weight: 700;
            color: var(--primary-color);
            text-decoration: none;
        }

        .navbar .nav-links a {
            color: var(--text-color);
            text-decoration: none;
            margin-left: 20px;
            font-size: 14px;
            transition: var(--transition);
        }

        .navbar .nav-links a:hover, .navbar .nav-links a.active {
            color: var(--primary-color);
            font-weight: 600;
        }

        /* Container */
        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Flash Message alert */
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Grid Layout */
        .profile-grid {
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 30px;
            align-items: start;
        }

        /* KARTU ANGGOTA (Kiri) */
        .profile-card {
            background-color: var(--white);
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: var(--shadow);
            border-top: 5px solid var(--primary-color);
            position: sticky;
            top: 20px;
        }

        .avatar-container {
            width: 100px;
            height: 100px;
            background-color: #e2e8f0;
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: var(--primary-color);
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.05);
        }

        .profile-card h3 {
            font-size: 18px;
            color: var(--primary-color);
            margin-bottom: 5px;
            word-break: break-word;
        }

        .profile-card p {
            font-size: 13px;
            color: #777;
            margin-bottom: 20px;
            word-break: break-all;
        }

        .badge-member {
            display: inline-block;
            background-color: var(--secondary-color);
            color: var(--white);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            margin-bottom: 25px;
        }

        .info-list {
            text-align: left;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 13px;
        }

        .info-item span.label {
            color: #888;
        }

        /* STATS COUNTER DASHBOARD */
        .stats-overview {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }

        .stat-box {
            background: var(--white);
            padding: 15px;
            border-radius: 12px;
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .stat-icon.blue { background: #e0f2fe; color: #0369a1; }
        .stat-icon.green { background: #dcfce7; color: #15803d; }
        .stat-icon.orange { background: #fef3c7; color: #b45309; }

        .stat-info h5 {
            font-size: 11px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-info p {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-color);
        }

        /* SECTION CONTAINER (Right Column) */
        .history-container, .bookmark-container {
            background-color: var(--white);
            border-radius: 15px;
            padding: 30px;
            box-shadow: var(--shadow);
        }

        .bookmark-container {
            margin-top: 30px;
        }

        .history-container h2, .bookmark-container h2 {
            font-size: 20px;
            color: var(--primary-color);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Tabel Responsif */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 14px;
            white-space: nowrap;
        }

        th {
            background-color: #f8fafc;
            color: var(--primary-color);
            padding: 12px 15px;
            font-weight: 600;
            border-bottom: 2px solid #e2e8f0;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
        }

        .book-title-cell {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            white-space: normal;
        }

        .book-mini-cover {
            width: 42px;
            height: 58px;
            background-color: #e2e8f0;
            border-radius: 6px;
            object-fit: cover;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            color: #94a3b8;
            box-shadow: 0 2px 5px rgba(0,0,0,0.08);
            flex-shrink: 0;
        }

        /* Status Badges */
        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .status-pending { background-color: #fef3c7; color: #d97706; }
        .status-dipinjam { background-color: #fee2e2; color: #dc2626; }
        .status-kembali { background-color: #d1fae5; color: #059669; }

        /* Tombol Aksi */
        .action-cell-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--white);
            text-decoration: none;
            padding: 6px 14px;
            font-size: 12px;
            font-weight: 500;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-print { background-color: var(--primary-color); }
        .btn-print:hover { background-color: var(--secondary-color); }

        .btn-return { background-color: #dc2626; }
        .btn-return:hover { background-color: #b91c1c; }

        .btn-review { background-color: #059669; }
        .btn-review:hover { background-color: #047857; }

        .btn-hapus-bookmark {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: #fee2e2;
            color: #ef4444;
            border: none;
            padding: 8px 12px;
            font-size: 12px;
            border-radius: 6px;
            cursor: pointer;
            transition: var(--transition);
        }
        .btn-hapus-bookmark:hover {
            background-color: #ef4444;
            color: #ffffff;
        }

        /* Modal Custom Pop-up */
        .custom-modal {
            display: none; 
            position: fixed; 
            z-index: 9999; 
            left: 0; top: 0;
            width: 100%; height: 100%; 
            background-color: rgba(0,0,0,0.5); 
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(2px);
        }

        .custom-modal.show { display: flex; }

        .modal-content-card {
            background-color: #fefefe;
            padding: 25px;
            border-radius: 12px;
            width: 90%;
            max-width: 450px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from { transform: translateY(-20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .modal-header-area {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .modal-header-area h4 {
            color: var(--primary-color);
            font-size: 16px;
            font-weight: 600;
        }

        .modal-close-btn {
            color: #aaa;
            font-size: 22px;
            cursor: pointer;
            border: none;
            background: none;
        }
        .modal-close-btn:hover { color: #333; }

        .form-group-custom {
            margin-bottom: 15px;
        }

        .form-group-custom label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 6px;
            color: #4a5568;
        }

        .form-group-custom textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 13px;
            resize: vertical;
        }
        .form-group-custom textarea:focus {
            outline: none;
            border-color: var(--primary-color);
        }

        /* Input Bintang Rating */
        .star-rating-box {
            display: flex;
            flex-direction: row-reverse;
            justify-content: center;
            gap: 5px;
            margin: 10px 0;
        }

        .star-rating-box input { display: none; }

        .star-rating-box label {
            font-size: 30px;
            color: #cbd5e1;
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .star-rating-box input:checked ~ label,
        .star-rating-box label:hover,
        .star-rating-box label:hover ~ label {
            color: #ffc107;
        }

        .modal-footer-area {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            border-top: 1px solid #e2e8f0;
            padding-top: 15px;
            margin-top: 20px;
        }

        .btn-modal-cancel {
            background-color: #e2e8f0;
            color: #475569;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
        }

        .btn-modal-submit {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            transition: var(--transition);
        }
        .btn-modal-submit:hover { background-color: var(--secondary-color); }

        .empty-state {
            text-align: center;
            padding: 30px 0;
            color: #888;
        }

        .empty-state i {
            font-size: 36px;
            color: #cbd5e1;
            margin-bottom: 10px;
            display: block;
        }

        /* Responsive Design */
        @media (max-width: 900px) {
            .profile-grid {
                grid-template-columns: 1fr;
            }
            .profile-card {
                position: relative;
                top: 0;
            }
        }

        @media (max-width: 600px) {
            .stats-overview {
                grid-template-columns: 1fr;
            }
            .action-cell-group {
                flex-direction: column;
                align-items: flex-start;
            }
            .navbar {
                flex-direction: column;
                gap: 10px;
            }
            .navbar .nav-links {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 10px;
            }
            .navbar .nav-links a { margin-left: 0; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="{{ route('homelogin') }}" class="brand"><i class="fa-solid fa-book-open"></i> Readify</a>
        <div class="nav-links">
            <a href="{{ route('homelogin') }}">Home</a>
            <a href="{{ route('user.koleksi') }}">Koleksi</a>
            <a href="{{ route('user.profile') }}" class="active">Profil</a>
            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="color: #dc2626;"><i class="fa-solid fa-sign-out"></i> Keluar</a>
        </div>
    </nav>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="profile-grid">
            
            <div class="profile-card">
                <div class="avatar-container">
                    <i class="fa-solid fa-user-astronaut"></i>
                </div>
                <h3>{{ $user->name }}</h3>
                <p>{{ $user->email }}</p>
                <span class="badge-member"><i class="fa-solid fa-id-card"></i> Anggota Aktif</span>
                
                <div class="info-list">
                    <div class="info-item">
                        <span class="label">ID Pengguna</span>
                        <strong>#{{ $user->id }}</strong>
                    </div>
                    <div class="info-item">
                        <span class="label">Bergabung Pada</span>
                        <strong>{{ $user->created_at ? $user->created_at->format('d M Y') : 'Baru Saja' }}</strong>
                    </div>
                </div>
            </div>

            <div class="right-column-wrapper">
                
                <div class="stats-overview">
                    <div class="stat-box">
                        <div class="stat-icon blue"><i class="fa-solid fa-book"></i></div>
                        <div class="stat-info">
                            <h5>Total Pinjam</h5>
                            <p>{{ count($histori) }}</p>
                        </div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-icon orange"><i class="fa-solid fa-hourglass-half"></i></div>
                        <div class="stat-info">
                            <h5>Aktif Pinjam</h5>
                            <p>{{ $histori->where('status', 'dipinjam')->count() }}</p>
                        </div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-icon green"><i class="fa-solid fa-bookmark"></i></div>
                        <div class="stat-info">
                            <h5>Disimpan</h5>
                            <p>{{ count($bookmarks) }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="history-container">
                    <h2><i class="fa-solid fa-clock-rotate-left"></i> Histori Peminjaman Buku</h2>
                    
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Buku</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Batas Kembali</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($histori as $row)
                                @php $currentStatus = strtolower($row->status); @endphp
                                <tr>
                                    <td>
                                        <div class="book-title-cell">
                                            @if(isset($row->cover) && $row->cover)
                                                <img src="{{ asset('storage/' . $row->cover) }}" class="book-mini-cover" alt="Cover">
                                            @else
                                                <div class="book-mini-cover"><i class="fa-solid fa-book"></i></div>
                                            @endif
                                            <span>{{ $row->judul }}</span>
                                        </div>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($row->tanggal_peminjaman)->format('d M Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($row->tanggal_pengembalian)->format('d M Y') }}</td>
                                    <td>
                                        @if($currentStatus == 'pending')
                                            <span class="status-badge status-pending">Tunggu Konfirmasi</span>
                                        @elseif($currentStatus == 'dipinjam')
                                            <span class="status-badge status-dipinjam">Dipinjam</span>
                                        @else
                                            <span class="status-badge status-kembali">Dikembalikan</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="action-cell-group">
                                            <a href="{{ route('user.buku.cetak', $row->id) }}" class="btn-action btn-print" target="_blank">
                                                <i class="fa-solid fa-print"></i> Struk
                                            </a>

                                            @if($currentStatus == 'dipinjam')
                                                <form action="{{ route('user.buku.kembalikan', $row->id) }}" method="POST" onsubmit="return confirm('Apakah kamu yakin ingin mengembalikan buku ini bray?')">
                                                    @csrf
                                                    <button type="submit" class="btn-action btn-return">
                                                        <i class="fa-solid fa-arrow-rotate-left"></i> Kembali
                                                    </button>
                                                </form>
                                            @elseif($currentStatus == 'dikembalikan' || $currentStatus == 'selesai')
                                                <button type="button" class="btn-action btn-review" onclick="openReviewModal('{{ $row->id }}')">
                                                    <i class="fa-solid fa-star"></i> Beri Ulasan
                                                </button>

                                                <div id="reviewModal-{{ $row->id }}" class="custom-modal">
                                                    <div class="modal-content-card">
                                                        <div class="modal-header-area">
                                                            <h4>Beri Ulasan: {{ $row->judul }}</h4>
                                                            <button type="button" class="modal-close-btn" onclick="closeReviewModal('{{ $row->id }}')">&times;</button>
                                                        </div>
                                                        <form action="{{ route('user.ulasan.store') }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="buku_id" value="{{ $row->buku_id }}">
                                                            
                                                            <div class="form-group-custom">
                                                                <label style="text-align:center;">Rating Bintang</label>
                                                                <div class="star-rating-box">
                                                                    <input type="radio" id="star5-{{ $row->id }}" name="rating" value="5" required/><label for="star5-{{ $row->id }}"><i class="fa-solid fa-star"></i></label>
                                                                    <input type="radio" id="star4-{{ $row->id }}" name="rating" value="4" /><label for="star4-{{ $row->id }}"><i class="fa-solid fa-star"></i></label>
                                                                    <input type="radio" id="star3-{{ $row->id }}" name="rating" value="3" /><label for="star3-{{ $row->id }}"><i class="fa-solid fa-star"></i></label>
                                                                    <input type="radio" id="star2-{{ $row->id }}" name="rating" value="2" /><label for="star2-{{ $row->id }}"><i class="fa-solid fa-star"></i></label>
                                                                    <input type="radio" id="star1-{{ $row->id }}" name="rating" value="1" /><label for="star1-{{ $row->id }}"><i class="fa-solid fa-star"></i></label>
                                                                </div>
                                                            </div>

                                                            <div class="form-group-custom">
                                                                <label>Komentar Ulasan</label>
                                                                <textarea name="ulasan" rows="4" placeholder="Tulis komentar ulasan kamu tentang buku ini bray..." minlength="5" required></textarea>
                                                            </div>

                                                            <div class="modal-footer-area">
                                                                <button type="button" class="btn-modal-cancel" onclick="closeReviewModal('{{ $row->id }}')">Batal</button>
                                                                <button type="submit" class="btn-modal-submit">Kirim Ulasan</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5">
                                        <div class="empty-state">
                                            <i class="fa-solid fa-folder-open"></i>
                                            <p>Kamu belum pernah meminjam buku apa pun.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bookmark-container">
                    <h2><i class="fa-solid fa-bookmark" style="color: var(--secondary-color);"></i> Buku Yang Kamu Simpan</h2>
                    
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Buku</th>
                                    <th>Penulis</th>
                                    <th style="text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bookmarks as $mark)
                                <tr>
                                    <td>
                                        <div class="book-title-cell">
                                            @if(isset($mark->buku->cover) && $mark->buku->cover)
                                                <img src="{{ asset('storage/' . $mark->buku->cover) }}" class="book-mini-cover" alt="Cover">
                                            @else
                                                <div class="book-mini-cover"><i class="fa-solid fa-book"></i></div>
                                            @endif
                                            <span>{{ $mark->buku->judul ?? 'Judul Tidak Diketahui' }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $mark->buku->penulis ?? 'Anonim' }}</td>
                                    <td style="text-align: center;">
                                        <div class="action-cell-group" style="justify-content: center;">
                                            <a href="{{ route('user.buku.detail', $mark->buku_id) }}" class="btn-action btn-print" style="padding: 6px 14px;">
                                                <i class="fa-solid fa-eye"></i> Lihat
                                            </a>
                                            
                                            <form action="{{ route('user.buku.bookmark', $mark->buku_id) }}" method="POST" onsubmit="return confirm('Hapus buku ini dari daftar simpanan kamu bray?')">
                                                @csrf
                                                <button type="submit" class="btn-hapus-bookmark" title="Hapus Bookmark">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3">
                                        <div class="empty-state">
                                            <i class="fa-regular fa-bookmark"></i>
                                            <p>Belum ada buku yang kamu bookmark bray.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div> 
        </div>
    </div>

    <script>
        function openReviewModal(id) {
            const modal = document.getElementById('reviewModal-' + id);
            if (modal) modal.classList.add('show');
        }

        function closeReviewModal(id) {
            const modal = document.getElementById('reviewModal-' + id);
            if (modal) modal.classList.remove('show');
        }

        window.onclick = function(event) {
            if (event.target.classList.contains('custom-modal')) {
                event.target.classList.remove('show');
            }
        }
    </script>
</body>
</html>