<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VerifyController;
use App\Http\Controllers\PublicVerificationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\SecurityDoubleCheckController;
use Livewire\Volt\Volt; // WAJIB ADA INIPublicVerificationController.php

// --- PUBLIC ROUTES (Tanpa Login) ---
Route::get('/', function () {
    return view('welcome');
});

// Route Verifikasi QR
Route::get('/verify/{token}', [VerifyController::class, 'check'])->name('verify');


// --- PROTECTED ROUTES (Harus Login) ---
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard Utama
    Route::view('dashboard', 'dashboard')->name('dashboard');

    // Grouping Fitur Administrasi Surat
    Route::prefix('surat')->group(function () {

        // 1. Daftar Arsip (Menggunakan Volt::route)
        // Path: resources/views/livewire/pages/surat/arsip-surat.blade.php
        Volt::route('/arsip', 'pages.surat.arsip-surat')->name('admin.arsip');

        // 2. Buat Surat & Atur Posisi (Hanya Admin & Otoritas)
        Route::middleware(['can:access-signature'])->group(function () {

            // Path: resources/views/livewire/pages/surat/buat-surat.blade.php
            Volt::route('/buat', 'pages.surat.buat-surat')->name('surat.buat');

            // Path: resources/views/livewire/pages/surat/atur-posisi.blade.php
            Volt::route('/atur-posisi/{document}', 'pages.surat.atur-posisi')->name('surat.atur-posisi');
        });
    });


    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

use App\Http\Controllers\Admin\PdfSignController;

Route::get('/pdf-editor/{id}', [PdfSignController::class, 'edit'])->name('pdf.editor');
Route::post('/pdf-sign/{id}', [PdfSignController::class, 'process'])->name('pdf.process');


use App\Http\Controllers\DocumentController;

Route::get('/documents/create', [DocumentController::class, 'create'])->name('documents.create');
Route::post('/documents/store', [DocumentController::class, 'store'])->name('documents.store');




Route::middleware(['auth'])->group(function () {
    // Halaman Upload Ulang untuk Double Check
    Route::get('/verify-step-2/{document}', [SecurityDoubleCheckController::class, 'show'])->name('documents.double-check');
    Route::post('/verify-step-2/{document}', [SecurityDoubleCheckController::class, 'verifyAndWatermark'])->name('documents.process-step-2');
});



// Jangan masukkan ke dalam middleware 'auth'
Route::get('/verify/{token}', [PublicVerificationController::class, 'verify'])->name('verify.public');
// Route untuk proses upload file PDF dan compare hash
Route::post('/verify/file-check/{token}', [PublicVerificationController::class, 'checkFileIntegrity'])->name('verify.file-check');

// Pastikan namanya pas 'verify'
Route::get('/verify/{token}', [PublicVerificationController::class, 'verify'])->name('verify');

// Route post untuk upload file yang kita buat tadi
Route::post('/verify/file-check/{token}', [PublicVerificationController::class, 'checkFileIntegrity'])->name('verify.file-check');



require __DIR__.'/auth.php';
