<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Bukti Peminjaman - #{{ $peminjaman->id }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Courier+Prime:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Courier Prime', monospace;
            background-color: #ffffff;
            color: #000000;
            padding: 20px;
            margin: 0;
        }
        .struk-box {
            max-width: 400px;
            margin: 0 auto;
            border: 1px dashed #000;
            padding: 20px;
        }
        .text-center {
            text-align: center;
        }
        .divider {
            border-top: 1px dashed #000;
            margin: 15px 0;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 14px;
        }
        .info-row span {
            text-align: left;
        }
        .info-row strong {
            text-align: right;
            max-width: 60%;
            word-wrap: break-word;
        }
        .footer-msg {
            margin-top: 25px;
            font-size: 12px;
            text-align: center;
        }
        
        /* Menyembunyikan elemen ini saat dicetak ke kertas bray */
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                padding: 0;
            }
            .struk-box {
                border: none;
            }
        }

        /* Tombol aksi manual jika pop-up ke-close */
        .btn-group {
            text-align: center;
            margin-top: 20px;
        }
        .btn {
            padding: 8px 16px;
            font-size: 14px;
            cursor: pointer;
            border: 1px solid #000;
            background: #fff;
            margin: 0 5px;
            font-family: inherit;
        }
        .btn:hover {
            background: #000;
            color: #fff;
        }
    </style>
</head>
<body>

    <div class="struk-box">
        <div class="text-center">
            <h2>READIFY LIBRARY</h2>
            <p>Bukti Pengajuan Peminjaman Buku</p>
        </div>

        <div class="divider"></div>

        <div class="info-row">
            <span>ID Transaksi:</span>
            <strong>#{{ $peminjaman->id }}</strong>
        </div>
        <div class="info-row">
            <span>Nama Anggota:</span>
            <strong>{{ $peminjaman->nama_user }}</strong>
        </div>
        <div class="info-row">
            <span>Judul Buku:</span>
            <strong>{{ $peminjaman->judul }}</strong>
        </div>

        <div class="divider"></div>

        <div class="info-row">
            <span>Tgl Pinjam:</span>
            <strong>{{ \Carbon\Carbon::parse($peminjaman->tanggal_peminjaman)->format('d M Y') }}</strong>
        </div>
        <div class="info-row">
            <span>Batas Kembali:</span>
            <strong>{{ \Carbon\Carbon::parse($peminjaman->tanggal_pengembalian)->format('d M Y') }}</strong>
        </div>
        <div class="info-row">
            <span>Status:</span>
            <strong style="text-transform: uppercase;">{{ $peminjaman->status }}</strong>
        </div>

        <div class="divider"></div>

        <div class="footer-msg">
            <p>Simpan struk ini sebagai bukti fisik.</p>
            <p>Terima kasih telah membaca bray!</p>
        </div>
    </div>

    <div class="btn-group no-print">
        <button onclick="window.print()" class="btn">Cetak Ulang</button>
        <a href="{{ route('user.profile') }}" class="btn" style="text-decoration: none; color: #000;">Ke Halaman Profil</a>
    </div>

    {{-- 🟩 JAVASCRIPT OTOMATIS MEMICU WINDOW PRINT --}}
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            // Beri sedikit delay 500ms agar style CSS ter-render sempurna sebelum print muncul bray
            setTimeout(() => {
                window.print();
            }, 500);
        });

        // OPTIONAL FIX: Mengembalikan user ke halaman profil secara otomatis setelah dialog cetak ditutup
        window.onafterprint = function() {
            // Un-comment baris di bawah ini kalau lu mau user otomatis balik ke profil pasca cetak/cancel bray
            // window.location.href = "{{ route('user.profile') }}";
        };
    </script>

</body>
</html>