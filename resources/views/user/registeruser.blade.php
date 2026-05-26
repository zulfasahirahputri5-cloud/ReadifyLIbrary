<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — Readify Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Syne:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --green-dark: #1a2310; --green-pale: #C8D9A3;
            --cream: #F8F6F0; --ink: #1C2412;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Syne', sans-serif; background: var(--cream);
            height: 100vh; display: flex; align-items: center; justify-content: center; color: var(--ink);
        }
        .auth-card {
            background: white; padding: 48px; border-radius: 28px; width: 100%; max-width: 450px;
            box-shadow: 0 20px 60px rgba(45,59,31,0.08); border: 1px solid rgba(84,107,65,0.06);
        }
        .auth-header { text-align: center; margin-bottom: 32px; }
        .auth-header h2 { font-family: 'Playfair Display', serif; font-size: 32px; margin-bottom: 8px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 13px; font-weight: 700; margin-bottom: 8px; text-transform: uppercase; color: #546B41; }
        .form-control {
            width: 100%; padding: 14px 20px; border-radius: 12px; border: 1px solid rgba(84,107,65,0.15);
            font-family: 'Syne', sans-serif; font-size: 14px; background: #FBFBF9; outline: none; transition: all 0.3s;
        }
        .form-control:focus { border-color: #546B41; background: white; }
        .btn-auth {
            width: 100%; padding: 16px; border-radius: 12px; background: var(--green-dark);
            color: white; border: none; font-weight: 700; font-size: 15px; cursor: pointer; margin-top: 10px; transition: all 0.3s;
        }
        .btn-auth:hover { background: #2D3B1F; transform: translateY(-2px); }
        .auth-footer { text-align: center; margin-top: 24px; font-size: 14px; color: #6B7F56; }
        .auth-footer a { color: var(--green-dark); font-weight: 700; text-decoration: none; }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="auth-header">
            <h2>Sign Up</h2>
            <p style="color: #6B7F56; font-size: 14px;">Mulai petualangan membacamu di sini!</p>
        </div>

        {{-- Wadah untuk menampilkan alasan kenapa registrasi gagal/kembali ke halaman ini --}}
        @if($errors->any())
            <div style="background: #FDF2F2; border: 1px solid #FDE8E8; border-radius: 12px; padding: 12px; margin-bottom: 15px;">
                @foreach($errors->all() as $error)
                    <p style="color: #E02424; font-size: 13px; text-align: center; font-weight: 500;">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register.submit') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" class="form-control" placeholder="Nama Anda" value="{{ old('name') }}" required>
            </div>
            
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="nama@email.com" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label>Alamat Lengkap</label>
                <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat rumah lengkap Anda..." style="resize: none; height: auto;" required>{{ old('alamat') }}</textarea>
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>

            {{-- PERBAIKAN UTAMA: Menambahkan input konfirmasi password agar lolos validasi 'confirmed' dari Laravel --}}
            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-auth">Daftar Akun</button>
        </form>

        <div class="auth-footer">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
        </div>
    </div>
</body>
</html>