<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peminjaman - Readify Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #2c4a3e; /* Hijau Tua Readify */
            --secondary-color: #8b9a47; /* Hijau Muda Lembut */
            --bg-color: #f7f5f0;
            --text-color: #333;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.04);
        }

        .header-area {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #edf2f7;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }

        .header-area h2 {
            margin: 0;
            color: var(--primary-color);
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-dashboard {
            background-color: var(--primary-color);
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            transition: 0.3s;
        }

        .btn-dashboard:hover {
            background-color: #1e332a;
        }

        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Styling Tabel */
        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background-color: var(--primary-color);
            color: white;
            padding: 14px 16px;
            font-weight: 500;
            font-size: 14px;
        }

        th:first-child { border-top-left-radius: 8px; border-bottom-left-radius: 8px; }
        th:last-child { border-top-right-radius: 8px; border-bottom-right-radius: 8px; }

        td {
            padding: 16px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
            vertical-align: middle;
        }

        tr:hover td {
            background-color: #fcfbf9;
        }

        /* Badge Status */
        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .bg-pending { background-color: #fef3c7; color: #d97706; }
        .bg-dipinjam { background-color: #d1fae5; color: #065f46; }
        .bg-banned { background-color: #fee2e2; color: #b91c1c; }
        .bg-kembali { background-color: #e2e8f0; color: #475569; }

        /* Tombol Aksi */
        .btn-action {
            padding: 6px 14px;
            border-radius: 6px;
            border: none;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }

        .btn-approve { background-color: var(--secondary-color); color: white; }
        .btn-approve:hover { background-color: #738237; }

        .btn-return { background-color: #3182ce; color: white; }
        .btn-return:hover { background-color: #2b6cb0; }

        .btn-banned { background-color: #e53e3e; color: white; }
        .btn-banned:hover { background-color: #c53030; }

        .text-muted {
            color: #a0aec0;
            font-size: 13px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header-area">
        <h2><i class="fa-solid fa-book-bookmark"></i> Kelola Peminjaman Buku</h2>
        <a href="{{ (isset($role) && $role == 'admin') || (Auth::check() && Auth::user()->role == 'admin') ? route('admin.dashboard') : route('petugas.dashboard') }}" class="btn-dashboard">
            <i class="fa-solid fa-gauge"></i> Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="alert-success">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Nama Anggota</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Batas Kembali</th>
                    <th>Status</th>
                    <th style="text-align: center;">Aksi Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjaman as $p)
                <tr>
                    <td><strong>{{ $p->user }}</strong></td>
                    <td>{{ $p->buku }}</td>
                    
                    {{-- 🟩 JALUR AMAN: Otomatis mendeteksi kolom asli database (tanggal_peminjaman / tanggal_pengembalian) --}}
                    <td>{{ date('d M Y', strtotime($p->tanggal_peminjaman ?? $p->tgl_pinjam ?? now())) }}</td>
                    <td>{{ date('d M Y', strtotime($p->tanggal_pengembalian ?? $p->jatuh_tempo ?? now()->addDays(7))) }}</td>
                    
                    <td>
                        <span class="badge {{ strtolower($p->status) == 'dipinjam' ? 'bg-dipinjam' : (strtolower($p->status) == 'pending' ? 'bg-pending' : (strtolower($p->status) == 'banned' ? 'bg-banned' : 'bg-kembali')) }}">
                            {{ $p->status }}
                        </span>
                    </td>
                    <td style="text-align: center;">
                        @if(strtolower($p->status) == 'pending')
                            <form action="{{ (isset($role) && $role == 'admin') || (Auth::check() && Auth::user()->role == 'admin') ? route('admin.peminjam.setujui', $p->id) : route('petugas.peminjam.setujui', $p->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn-action btn-approve">
                                    <i class="fa-solid fa-check"></i> Setujui
                                </button>
                            </form>
                        @elseif(strtolower($p->status) == 'dipinjam')
                            <form action="{{ (isset($role) && $role == 'admin') || (Auth::check() && Auth::user()->role == 'admin') ? route('admin.peminjam.kembali', $p->id) : route('petugas.peminjam.kembali', $p->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn-action btn-return">
                                    <i class="fa-solid fa-rotate-left"></i> Kembalikan
                                </button>
                            </form>

                            {{-- Tombol Banned jika login sebagai Admin --}}
                            @if((isset($role) && $role == 'admin') || (Auth::check() && Auth::user()->role == 'admin'))
                                <a href="{{ route('admin.user.banned', $p->id) }}" class="btn-action btn-banned" onclick="return confirm('Apakah Anda yakin ingin membekukan user ini?')">
                                    <i class="fa-solid fa-ban"></i> Banned
                                </a>
                            @endif
                        @else
                            <span class="text-muted"><i class="fa-solid fa-circle-check"></i> Selesai</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: #a0aec0; padding: 30px;">
                        <i class="fa-solid fa-folder-open" style="font-size: 30px; display: block; margin-bottom: 10px;"></i>
                        Belum ada data pengajuan peminjaman buku.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</body>
</html>