<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;

class PublicVerificationController extends Controller
{
public function verify($token)
{
    $document = Document::with(['official', 'encryption'])
        ->where('verification_token', $token)
        ->firstOrFail();

    // Tentukan Level Validasi
    // Level 2: Sudah Ultra Seal (status ultra_secret)
    // Level 1: Baru Tanda Tangan (status signed atau lainnya)
    $validationLevel = ($document->status === 'ultra_secret') ? 2 : 1;

    return view('public.verify-result', compact('document', 'validationLevel'));
}
public function checkFileIntegrity(Request $request, $token)
{
    $request->validate([
        'document_file' => 'required|mimes:pdf|max:10000',
    ]);

    // Ambil data dokumen beserta relasi enkripsinya
    $document = Document::with('encryption')->where('verification_token', $token)->firstOrFail();

    // 1. Hitung Hash dari file yang di-upload user
    $uploadedFileHash = hash_file('sha256', $request->file('document_file')->getRealPath());

    // 2. Tentukan Hash mana yang mau dibandingkan
    // Jika dokumen sudah Ultra Secret, bandingkan dengan sealed_hash
    // Jika baru Signed biasa, bandingkan dengan checksum bawaan (tabel documents kolom checksum)
    $originalHash = null;

    if ($document->status === 'ultra_secret' && $document->encryption) {
        $originalHash = $document->encryption->sealed_hash;
    } else {
        // Gunakan kolom 'checksum' dari tabel utama documents untuk pengecekan Level 1
        $originalHash = $document->checksum;
    }

    // 3. Bandingkan
    if ($originalHash && $uploadedFileHash === $originalHash) {
        return back()->with('integrity_status', 'match');
    } else {
        return back()->with('integrity_status', 'mismatch');
    }
}
}
