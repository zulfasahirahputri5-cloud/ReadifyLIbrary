<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tata Tertib & Ketentuan — Readify</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Syne:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --green-dark:   #1a2310;
            --green-dark-2: #2D3B1F;
            --green-main:   #546B41;
            --green-light:  #7A9E62;
            --green-pale:   #C8D9A3;
            --green-mist:   #EAF0DC;
            --cream:        #F8F6F0;
            --white:        #FFFFFF;
            --shadow:       0 12px 40px rgba(28,36,18,0.06);
            --transition:   all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Syne', sans-serif; background-color: var(--cream); color: var(--green-dark); min-height: 100vh; padding: 50px 8%; display: flex; flex-direction: column; align-items: center; }
        
        .back-bar { width: 100%; max-width: 750px; margin-bottom: 30px; display: flex; justify-content: flex-start; }
        .btn-back { display: inline-flex; align-items: center; gap: 8px; text-decoration: none; color: var(--green-dark); font-weight: 700; font-size: 14px; transition: var(--transition); background: var(--white); padding: 12px 24px; border-radius: 50px; box-shadow: var(--shadow); }
        .btn-back:hover { background: var(--green-dark); color: var(--cream); transform: translateX(-4px); }

        /* Container Dokumen Aturan (Sesuai Figma Lembar Aturan) */
        .document-card { background-color: var(--green-mist); width: 100%; max-width: 750px; padding: 60px 50px; border-radius: 24px; box-shadow: var(--shadow); border: 1px solid rgba(84,107,65,0.08); }
        
        .doc-header { text-align: center; margin-bottom: 45px; }
        .doc-header h1 { font-family: 'Playfair Display', serif; font-size: 32px; font-weight: 900; color: var(--green-dark); margin-bottom: 6px; }
        .doc-header p { font-size: 11px; font-weight: 700; color: var(--green-main); text-transform: uppercase; letter-spacing: 1px; }

        .doc-section { margin-bottom: 30px; }
        .doc-section h2 { font-size: 16px; font-weight: 700; color: var(--green-dark); margin-bottom: 14px; display: flex; align-items: center; gap: 8px; }
        
        .doc-list { list-style: none; padding-left: 12px; }
        .doc-list li { font-size: 14px; line-height: 1.6; color: var(--green-dark-2); margin-bottom: 12px; position: relative; padding-left: 15px; font-weight: 500; }
        .doc-list li::before { content: "•"; color: var(--green-light); font-weight: bold; font-size: 18px; position: absolute; left: 0; top: -2px; }

        @media (max-width: 768px) {
            body { padding: 30px 4%; }
            .document-card { padding: 40px 24px; }
            .doc-header h1 { font-size: 26px; }
        }
    </style>
</head>
<body>

    <div class="back-bar">
        <a href="{{ url('/home') }}" class="btn-back">&larr; kembali ke halaman sebelumnya</a>
    </div>

    <div class="document-card">
        <div class="doc-header">
            <h1>Tata Tertib & Ketentuan</h1>
            <p>Harap dibaca dengan teliti demi kenyamanan bersama</p>
        </div>

        <div class="doc-section">
            <h2>1. Prosedur Peminjaman</h2>
            <ul class="doc-list">
                <li>Peminjaman buku dilakukan secara mandiri melalui form peminjaman yang tersedia.</li>
                <li>Setiap pengguna hanya diperbolehkan meminjam maksimal 2 (dua) buku dalam satu kali pengisian form peminjaman.</li>
                <li>Jika ingin meminjam buku tambahan, pastikan buku sebelumnya sudah dikembalikan atau status peminjaman sudah selesai.</li>
            </ul>
        </div>

        <div class="doc-section">
            <h2>2. Durasi & Pengembalian</h2>
            <ul class="doc-list">
                <li>Durasi peminjaman buku adalah sesuai dengan tanggal yang ditentukan pada sistem.</li>
                <li>Buku wajib dikembalikan tepat waktu agar tersedia bagi anggota perpustakaan lainnya.</li>
            </ul>
        </div>

        <div class="doc-section">
            <h2>3. Sanksi Pelanggaran</h2>
            <ul class="doc-list">
                <li>Keterlambatan atau kelalaian dalam mengembalikan buku merupakan pelanggaran serius.</li>
                <li>Apabila buku yang dipinjam tidak dikembalikan, sistem secara otomatis akan memberlakukan BANNED AKUN (Pemblokiran Akun Permanen).</li>
                <li>Akun yang telah terkena sanksi banned tidak akan dapat mengakses layanan peminjaman di Readify Library kembali.</li>
            </ul>
        </div>

        <div class="doc-section">
            <h2>4. Etika Anggota</h2>
            <ul class="doc-list">
                <li>Dilarang menyebarluaskan file buku secara ilegal untuk menghormati hak cipta penulis.</li>
                <li>Berikan ulasan buku yang sopan, objektif, dan tidak mengandung unsur SARA atau ujaran kebencian.</li>
            </ul>
        </div>
    </div>

</body>
</html>