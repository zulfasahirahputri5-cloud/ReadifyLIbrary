<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pengajuan Peminjaman</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f7f5f0; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; }
        .invoice-card { background: #fff; padding: 40px; border-radius: 20px; max-width: 500px; width: 100%; box-shadow: 0 10px 30px rgba(0,0,0,0.05); text-align: center; border-top: 8px solid #2c4a3e; }
        .success-icon { color: #8b9a47; font-size: 48px; margin-bottom: 15px; }
        h2 { color: #2c4a3e; margin-bottom: 5px; }
        .status-badge { display: inline-block; background: #fef3c7; color: #d97706; padding: 6px 16px; border-radius: 20px; font-size: 13px; font-weight: 600; margin-bottom: 25px; text-transform: uppercase; }
        .info-table { width: 100%; text-align: left; margin-bottom: 30px; border-collapse: collapse; }
        .info-table td { padding: 10px 0; border-bottom: 1px dashed #e2e8f0; font-size: 14px; }
        .info-table td:first-child { color: #888; }
        .info-table td:last-child { font-weight: 600; color: #333; text-align: right; }
        .btn-group { display: flex; gap: 10px; }
        .btn { flex: 1; padding: 12px; border-radius: 10px; text-decoration: none; font-size: 14px; font-weight: 600; transition: all 0.3s; text-align: center; }
        .btn-print { background: #2c4a3e; color: #fff; border: none; cursor: pointer; }
        .btn-print:hover { background: #8b9a47; }
        .btn-home { background: #e2e8f0; color: #4a5568; }
        .btn-home:hover { background: #cbd5e1; }
        @media print { .btn-group, .success-icon { display: none; } body { background: #fff; } .invoice-card { box-shadow: none; padding: 0; border: none; } }
    </style>
</head>
<body>

<div class="invoice-card">
    <div class="success-icon"><i class="fa-solid fa-circle-check"></i></div>
    <h2>Bukti Pengajuan</h2>
    <p style="color: #666; font-size: 13px; margin-bottom: 10px;">Gunakan bukti ini untuk verifikasi ke petugas</p>
    <div class="status-badge">⏳ Status: {{ $peminjaman->status }}</div>

    <table class="info-table">
        <tr>
            <td>ID Transaksi</td>
            <td>#TRX-00{{ $peminjaman->id }}</td>
        </tr>
        <tr>
            <td>Nama Peminjam</td>
            <td>{{ $peminjaman->nama_user }}</td>
        </tr>
        <tr>
            <td>Judul Buku</td>
            <td>{{ $peminjaman->judul }}</td>
        </tr>
        <tr>
            <td>Tanggal Pengajuan</td>
            <td>{{ $peminjaman->tanggal_peminjaman }}</td>
        </tr>
        <tr>
            <td>Batas Pengembalian</td>
            <td>{{ $peminjaman->tanggal_pengembalian }}</td>
        </tr>
    </table>

    <div class="btn-group">
        <button onclick="window.print()" class="btn btn-print"><i class="fa-solid fa-print"></i> Cetak Bukti</button>
        <a href="{{ route('user.home') }}" class="btn btn-home">Kembali</a>
    </div>
</div>

</body>
</html>