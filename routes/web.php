<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\Auth\AdminRegisterController;
use App\Http\Controllers\PegawaiAuthController;
use App\Http\Controllers\ProfileController;
use App\Models\Admin;
use App\Models\Pegawai;
use App\Models\Cuti;
use App\Models\Gaji;

/*
|--------------------------------------------------------------------------
| Auth Admin & Rute Publik
|--------------------------------------------------------------------------
*/
// Rute untuk login dan registrasi Admin
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout'); // Logout Admin

Route::get('/register', [AdminRegisterController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register', [AdminRegisterController::class, 'register'])->name('register');

/*
|--------------------------------------------------------------------------
| Auth Pegawai (Publik)
|--------------------------------------------------------------------------
*/
Route::prefix('pegawai')->group(function () {
    Route::get('/register', [PegawaiAuthController::class, 'showRegister'])->name('pegawai.register');
    Route::post('/register', [PegawaiAuthController::class, 'register'])->name('pegawai.register.submit');
    Route::get('/login', [PegawaiAuthController::class, 'showLogin'])->name('pegawai.login');
    Route::post('/login', [PegawaiAuthController::class, 'login'])->name('pegawai.login.submit');
    Route::post('/logout', [PegawaiAuthController::class, 'logout'])->name('pegawai.logout');
});

/*
|--------------------------------------------------------------------------
| Dashboard & Menu Pegawai
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:pegawai'])->prefix('pegawai')->group(function () {

    // Dashboard Pegawai
    Route::get('/dashboard', function () {
        $pegawai = Auth::guard('pegawai')->user();

        // Semua ajuan cuti milik pegawai login
        $cuti = Cuti::where('pegawai_id', $pegawai->id)
            ->orderBy('created_at', 'desc')
            ->get();


        return view('pegawai.dashboard', compact('pegawai', 'cuti'));
    })->name('pegawai.dashboard');

    // Routes cuti pegawai
    Route::prefix('cuti')->group(function () {
        Route::get('/', [App\Http\Controllers\CutiController::class, 'pegawaiIndex'])->name('pegawai.cuti.index');
        Route::get('/create', [App\Http\Controllers\CutiController::class, 'create'])->name('pegawai.cuti.create');
        Route::post('/store', [App\Http\Controllers\CutiController::class, 'store'])->name('pegawai.cuti.store');
        Route::get('/{cuti}', [App\Http\Controllers\CutiController::class, 'show'])->name('pegawai.cuti.show');
        Route::delete('/{cuti}', [App\Http\Controllers\CutiController::class, 'destroy'])->name('pegawai.cuti.destroy');
    });

    // Routes gaji pegawai
    Route::prefix('gaji')->group(function () {
        Route::get('/', [App\Http\Controllers\GajiController::class, 'pegawaiIndex'])->name('pegawai.gaji.index');
        Route::get('/{gaji}/cetak', [App\Http\Controllers\GajiController::class, 'cetakSlipGaji'])->name('pegawai.gaji.cetak');
    });
});

/*
|--------------------------------------------------------------------------
| Dashboard & CRUD Admin (Protected)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // 🔹 Dashboard utama admin
    Route::get('/', function () {
        $pegawais = Pegawai::latest()->get();
        $totalPegawai   = Pegawai::count();
        $totalAdmin     = Admin::count();
        $pegawaiPerJabatan = Pegawai::select('jabatan')
            ->selectRaw('COUNT(*) as jumlah')
            ->groupBy('jabatan')
            ->pluck('jumlah', 'jabatan')
            ->toArray();

        return view('admindashboard', compact(
            'pegawais',
            'totalPegawai',
            'totalAdmin',
            'pegawaiPerJabatan'
        ));
    })->name('home');

    // CRUD Pegawai
    Route::prefix('pegawai')->group(function () {
        Route::get('/', [PegawaiController::class, 'index'])->name('pegawai.index');
        Route::get('/create', [PegawaiController::class, 'create'])->name('pegawai.create');
        Route::post('/store', [PegawaiController::class, 'store'])->name('pegawai.store');
        Route::get('/{id}/edit', [PegawaiController::class, 'edit'])->name('pegawai.edit');
        Route::put('/{id}', [PegawaiController::class, 'update'])->name('pegawai.update');
        Route::delete('/{id}', [PegawaiController::class, 'destroy'])->name('pegawai.destroy');
        Route::get('/cetak', [PegawaiController::class, 'cetakPdf'])->name('pegawai.cetak');
        Route::get('/cetak-excel', [PegawaiController::class, 'cetakExcel'])->name('pegawai.cetakexcel');
    });

    // Manajemen cuti (admin)
    Route::prefix('admin/cuti')->group(function () {
        Route::get('/', [App\Http\Controllers\CutiController::class, 'index'])->name('admin.cuti.index');
        Route::get('/{cuti}', [App\Http\Controllers\CutiController::class, 'show'])->name('admin.cuti.show');
        Route::patch('/{cuti}/status', [App\Http\Controllers\CutiController::class, 'updateStatus'])->name('admin.cuti.updateStatus');
        Route::delete('/{cuti}', [App\Http\Controllers\CutiController::class, 'destroy'])->name('admin.cuti.destroy');
    });

    // Manajemen gaji (admin)
    Route::prefix('admin/gaji')->group(function () {
        Route::get('/', [App\Http\Controllers\GajiController::class, 'index'])->name('admin.gaji.index');
        Route::get('/create', [App\Http\Controllers\GajiController::class, 'create'])->name('admin.gaji.create');
        Route::post('/store', [App\Http\Controllers\GajiController::class, 'store'])->name('admin.gaji.store');
        Route::get('/{gaji}/edit', [App\Http\Controllers\GajiController::class, 'edit'])->name('admin.gaji.edit');
        Route::put('/{gaji}', [App\Http\Controllers\GajiController::class, 'update'])->name('admin.gaji.update');
        Route::delete('/{gaji}', [App\Http\Controllers\GajiController::class, 'destroy'])->name('admin.gaji.destroy');
        Route::get('/{gaji}/cetak', [App\Http\Controllers\GajiController::class, 'cetakSlipGaji'])->name('admin.gaji.cetak');
        Route::get('/available-pegawai', [App\Http\Controllers\GajiController::class, 'getAvailablePegawai'])->name('admin.gaji.available-pegawai');
          Route::post('/import', [App\Http\Controllers\GajiController::class, 'import'])->name('admin.gaji.import');
    });

    // Profil admin
    Route::get('/admin', function () {
        $admin = Auth::user();
        return view('admin', compact('admin'));
    })->name('admin.profile');

    // Ganti password
    Route::get('/ganti-password', [ProfileController::class, 'showChangePasswordForm'])->name('password.change');
    Route::post('/ganti-password', [ProfileController::class, 'changePassword'])->name('password.update');
});
