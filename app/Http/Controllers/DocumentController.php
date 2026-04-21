<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;
use App\Models\Official;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function create()
    {
        $officials = Official::all();
        return view('admin.documents.create', compact('officials'));
    }

    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'title' => 'required|min:5|max:255',
            'official_id' => 'required|exists:officials,id',
            'doc_type' => 'required',
            'file' => 'required|file|mimetypes:application/pdf|max:20480',
        ]);

        try {
            $file = $request->file('file');

            // 2. Proteksi Duplikasi (Checksum)
            $checksum = hash_file('sha256', $file->getRealPath());
            $existing = Document::where('checksum', $checksum)->first();

            if ($existing) {
                return back()->withInput()->with('error', "File ini identik dengan dokumen '{$existing->title}' yang sudah ada!");
            }

            // 3. Simpan File Asli ke storage/app/public/documents/originals
            $path = $file->store('documents/originals', 'public');

            // 4. Buat Database Record
            $doc = Document::create([
                'official_id' => $request->official_id,
                'title' => $request->title,
                'doc_type' => $request->doc_type,
                'original_file_path' => $path,
                'checksum' => $checksum,
                'verification_token' => (string) Str::uuid(),
                'status' => 'pending',
                'pos_x' => 150, // Nilai default awal (tengah)
                'pos_y' => 200,
                'qr_size' => 45
            ]);

            // 5. REDIRECT KE EDITOR (Penting!)
            // Pastikan route 'pdf.editor' sudah terdaftar di web.php
            return redirect()->route('pdf.editor', $doc->id)
                             ->with('success', 'Dokumen berhasil diunggah. Silakan tentukan posisi segel.');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memproses dokumen: ' . $e->getMessage());
        }
    }
}
