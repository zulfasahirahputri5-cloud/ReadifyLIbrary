<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; 
use App\Http\Controllers\LoginController; 
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;

// ==========================================
// 1. GUEST AREA (Hanya Untuk yang BELUM Login)
// ==========================================
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
    Route::get('/register', function () { return view('user.registeruser'); })->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');
});

// FIX: Mengeluarkan /homelogin dari grup guest agar tidak memicu tabrakan/looping session
Route::get('/homelogin', function() {
    if (Auth::check()) {
        return redirect()->route('welcome');
    }
    return redirect()->route('login');
})->name('homelogin');


// ==========================================
// 2. AUTH AREA (Wajib Login - Global)
// ==========================================
Route::middleware(['auth'])->group(function () {
    
    // Jika mengakses halaman root '/' setelah login, arahkan otomatis berdasarkan role
    Route::get('/', [LoginController::class, 'redirectUserByRole'])->name('welcome');
    
    // Rute khusus Developer/Testing untuk pindah role secara instan tanpa logout
    Route::get('/switch-role/{target_role}', [LoginController::class, 'switchRole'])->name('auth.switch');
    
    // Rute Buku & Transaksi Umum (Dapat diakses semua user yang terautentikasi)
    Route::get('/buku/detail/{id}', [UserController::class, 'show'])->name('user.buku.detail');
    Route::get('/buku/show/{id}', [UserController::class, 'show'])->name('user.buku.show'); 
    Route::post('/buku/pinjam/{id}', [UserController::class, 'pinjamBuku'])->name('user.buku.pinjam');
    Route::get('/buku/bukti/{id}', [UserController::class, 'cetakBukti'])->name('user.buku.bukti');
    Route::get('/buku/cetak/{id}', [UserController::class, 'cetakBukti'])->name('user.buku.cetak'); 
    Route::post('/peminjam/simpan', [AdminController::class, 'peminjamStore'])->name('peminjam.store');

    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/login')->with('success', 'Berhasil logout.'); 
    })->name('logout');

    // ==========================================
    // 3. USER AREA (Khusus Member / Siswa)
    // ==========================================
    Route::middleware(['role:user'])->group(function () {
        Route::get('/home', [UserController::class, 'index'])->name('user.home');
        Route::get('/koleksi', [UserController::class, 'koleksi'])->name('user.koleksi');
        Route::get('/profile', [UserController::class, 'profile'])->name('user.profile');
        Route::get('/peraturan', function () { return view('user.peraturan'); })->name('user.peraturan');
        Route::post('/buku/kembali/{id}', [UserController::class, 'kembalikanBukuUser'])->name('user.buku.kembalikan');
        Route::post('/ulasan/store', [UserController::class, 'ulasanStore'])->name('user.ulasan.store');
        Route::post('/buku/bookmark/{id}', [UserController::class, 'toggleBookmark'])->name('user.buku.bookmark');

        Route::post('/notifikasi/baca', function() {
            auth()->user()->unreadNotifications->markAsRead();
            return back()->with('success', 'Semua notifikasi telah ditandai dibaca.');
        })->name('user.notifikasi.baca');
    });

    // ==========================================
    // 4. ADMIN & PETUGAS SHARED ROUTE (Proteksi Ketat Terpisah)
    // ==========================================
    // Loop memetakan prefix, name, DAN middleware secara dinamis agar tidak saling bobol
    foreach (['admin', 'petugas'] as $role) {
        Route::middleware(['role:' . $role])->prefix($role)->name($role . '.')->group(function () {
            Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
            
            // Kategori
            Route::get('/kategori', [AdminController::class, 'kategori'])->name('kategori');
            Route::get('/kategori/tambah', [AdminController::class, 'kategoriCreate'])->name('kategori.create');
            Route::post('/kategori/simpan', [AdminController::class, 'kategoriStore'])->name('kategori.store');
            Route::get('/kategori/edit/{id}', [AdminController::class, 'kategoriEdit'])->name('kategori.edit');
            Route::put('/kategori/update/{id}', [AdminController::class, 'kategoriUpdate'])->name('kategori.update');
            Route::delete('/kategori/delete/{id}', [AdminController::class, 'kategoriDelete'])->name('kategori.delete');
            
            // Buku
            Route::get('/buku', [AdminController::class, 'buku'])->name('buku');
            Route::get('/buku/tambah', [AdminController::class, 'bukuCreate'])->name('buku.create');
            Route::post('/buku/simpan', [AdminController::class, 'bukuStore'])->name('buku.store');
            Route::get('/buku/edit/{id}', [AdminController::class, 'bukuEdit'])->name('buku.edit');
            Route::put('/buku/update/{id}', [AdminController::class, 'bukuUpdate'])->name('buku.update');
            Route::delete('/buku/delete/{id}', [AdminController::class, 'bukuDelete'])->name('buku.delete');
            
            // Peminjaman
            Route::get('/peminjam', [AdminController::class, 'peminjam'])->name('peminjam');
            Route::put('/peminjam/update/{id}', [AdminController::class, 'updatePeminjam'])->name('peminjam.update');
            
            // Pusat Cetak Laporan Berbagai Dokumen
            Route::get('/laporan', [AdminController::class, 'laporan'])->name('laporan');
            Route::get('/laporan/cetak', [AdminController::class, 'cetakLaporan'])->name('laporan.cetak');
        });
    }

    // ==========================================
    // 5. EXCLUSIVE ADMIN AREA (Hanya Eksklusif Admin)
    // ==========================================
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        
        // Kelola Akun Petugas
        Route::get('/petugas', [AdminController::class, 'petugas'])->name('petugas');
        Route::get('/petugas/tambah', [AdminController::class, 'petugasCreate'])->name('petugas.create');
        Route::post('/petugas/store', [AdminController::class, 'petugasStore'])->name('petugas.store');
        Route::delete('/petugas/delete/{id}', [AdminController::class, 'petugasDelete'])->name('petugas.delete');
        
        // Kelola Pengguna Umum
        Route::get('/user', [AdminController::class, 'user'])->name('user');
        Route::get('/user/edit/{id}', [AdminController::class, 'userEdit'])->name('user.edit');
        Route::put('/user/update/{id}', [AdminController::class, 'userUpdate'])->name('user.update'); 
        Route::delete('/user/delete/{id}', [AdminController::class, 'userDelete'])->name('user.delete');
        Route::get('/peminjam/banned/{id}', [AdminController::class, 'bannedUser'])->name('user.banned');
        
        // Kelola Komentar / Ulasan
        Route::get('/ulasan', [AdminController::class, 'ulasan'])->name('ulasan');
        Route::delete('/ulasan/delete/{id}', [AdminController::class, 'ulasanDelete'])->name('ulasan.delete'); 
    });

});