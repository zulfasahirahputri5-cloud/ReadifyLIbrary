<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan {{ ucfirst($jenis) }} - Readify</title>
    <style>
        body { font-family: Arial, sans-serif; color: #333; padding: 20px; font-size: 12px; line-height: 1.4; }
        .header { text-align: center; border-bottom: 3px double #222; padding-bottom: 10px; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 24px; text-transform: uppercase; letter-spacing: 1px; }
        .header p { margin: 5px 0 0 0; font-size: 12px; color: #666; }
        
        .title-box { text-align: center; margin-bottom: 20px; }
        .title-box h2 { margin: 0; font-size: 16px; border-bottom: 1px solid #333; display: inline-block; padding-bottom: 3px; }
        .title-box p { margin: 5px 0 0 0; font-size: 11px; font-style: italic; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        table th { background-color: #f2f2f2; border: 1px solid #333; padding: 8px; text-align: left; font-size: 11px; text-transform: uppercase; }
        table td { border: 1px solid #333; padding: 7px 8px; font-size: 11px; }
        
        .badge { font-weight: bold; text-transform: uppercase; font-size: 10px; }

        /* TANDA TANGAN SECTION */
        .ttd-container { float: right; width: 250px; text-align: center; margin-top: 40px; page-break-inside: avoid; }
        .ttd-container .tanggal { margin-bottom: 50px; }
        .ttd-container .nama-ttd { font-weight: bold; text-decoration: underline; }
        .ttd-container .jabatan { color: #555; font-size: 11px; }

        @media print {
            body { padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print();">

    <div class="header">
        <h1>📚 PERPUSTAKAAN READIFY</h1>
        <p>Jl. Pendidikan No. 45, Gunung Putri, Jawa Barat | Email: support@readify.com</p>
    </div>

    <div class="title-box">
        <h2>LAPORAN DATA {{ strtoupper($jenis == 'anggota' ? 'anggota / user' : $jenis) }}</h2>
        <p>Dicetak otomatis oleh Sistem Utama pada: {{ date('d F Y H:i') }} WIB</p>
    </div>

    <table>
        <thead>
            <tr>
                @if($jenis == 'buku')
                    <th width="5%">NO</th>
                    <th width="45%">Judul Buku</th>
                    <th width="25%">Kategori</th>
                    <th width="25%">Penerbit / Penulis</th>
                @elseif($jenis == 'peminjaman' || $jenis == 'pengembalian')
                    <th width="5%">NO</th>
                    <th width="20%">Nama Peminjam</th>
                    <th width="35%">Judul Buku</th>
                    <th width="15%">Tgl Pinjam</th>
                    <th width="15%">Jatuh Tempo</th>
                    <th width="10%">Status</th>
                @elseif($jenis == 'anggota' || $jenis == 'petugas')
                    <th width="5%">NO</th>
                    <th width="35%">Nama Lengkap</th>
                    <th width="40%">Alamat Email</th>
                    <th width="20%">Status Akun</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($data as $index => $item)
                <tr>
                    @if($jenis == 'buku')
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $item->judul }}</strong></td>
                        <td>{{ $item->kategori->nama_kategori ?? 'Umum' }}</td>
                        <td>{{ $item->penulis ?? '-' }}</td>
                    @elseif($jenis == 'peminjaman' || $jenis == 'pengembalian')
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->user }}</td>
                        <td><strong>{{ $item->buku }}</strong></td>
                        <td>{{ \Carbon\Carbon::parse($item->tgl_pinjam)->format('d/m/Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->jatuh_tempo)->format('d/m/Y') }}</td>
                        <td><span class="badge">{{ $item->status }}</span></td>
                    @elseif($jenis == 'anggota' || $jenis == 'petugas')
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $item->name }}</strong></td>
                        <td>{{ $item->email }}</td>
                        <td>{{ ucfirst($item->status) }}</td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 20px; font-style: italic;">Tidak ada rekaman data dokumen pada laporan ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- AREA TANDA TANGAN (TTD) KONSISTEN SEPERTI CONTOH --}}
    <div class="ttd-container">
        <div class="tanggal">Bogor, {{ date('d F Y') }}</div>
        <div class="nama-ttd">{{ auth()->user()->name }}</div>
        <div class="jabatan">Kepala Staf Perpustakaan</div>
    </div>

</body>
</html>