<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Services\PdfSignatureService;
use Illuminate\Http\Request;
use setasign\Fpdi\Fpdi;

class PdfSignController extends Controller
{
    public function edit($id)
    {
        $document = Document::findOrFail($id);
        $path = storage_path('app/public/' . $document->original_file_path);

        // Auto-detect dimensi asli halaman pertama
        $pdf = new Fpdi();
        $pdf->setSourceFile($path);
        $size = $pdf->getTemplateSize($pdf->importPage(1));

        return view('admin.pdf.editor', [
            'document' => $document,
            'width' => $size['width'],
            'height' => $size['height']
        ]);
    }

public function process(Request $request, $id)
{
    $document = Document::findOrFail($id);

    // Simpan koordinat DAN ukuran segel dari slider editor
    $document->update([
        'pos_x' => $request->pos_x,
        'pos_y' => $request->pos_y,
        'qr_size' => $request->qr_size, // Nilai dari input-s di Blade
    ]);

    // Panggil service untuk proses cetak PDF
    $service = app(\App\Services\PdfSignatureService::class);
    $service->signDocument($document);

    return redirect()->route('admin.arsip')->with('success', 'Segel berhasil diterbitkan!');
}
}
