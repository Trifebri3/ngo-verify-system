<?php

namespace App\Services;

use App\Models\Document;
use setasign\Fpdi\Fpdi;
use Illuminate\Support\Facades\Log;
use App\Models\DocumentEncryption;

class PdfSignatureService
{
    // Kita buat property biar bisa diakses semua method
    protected $pdf;

    public function __construct()
    {
        // Inisialisasi FPDI
        $this->pdf = new Fpdi();
    }
/**
     * TAHAP 2: Apply Watermark Kriptografi & Simpan Final
     */
  public function applyKriptografiWatermark(Document $document, $tempPath)
{
    $this->pdf = new Fpdi();

    try {
        $pageCount = $this->pdf->setSourceFile($tempPath);

        for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
            $templateId = $this->pdf->importPage($pageNo);
            $size = $this->pdf->getTemplateSize($templateId);
            $orientation = $size['width'] > $size['height'] ? 'L' : 'P';
            $this->pdf->AddPage($orientation, [$size['width'], $size['height']]);
            $this->pdf->useTemplate($templateId, 0, 0, $size['width'], $size['height']);
            // Kosongkan bagian teks jika tidak mau ada watermark sama sekali
        }

        $finalName = 'ULTRA_SECRET_' . $document->id . '_' . time() . '.pdf';
        $finalPath = 'documents/final/' . $finalName;
        $fullPath = storage_path('app/public/' . $finalPath);

        if (!is_dir(dirname($fullPath))) mkdir(dirname($fullPath), 0775, true);

        $this->pdf->Output($fullPath, 'F');

        // Update database
        $document->update([
            'signed_file_path' => $finalPath,
            'status' => 'ultra_secret'
        ]);

        // Fix error 'original_hash' dengan mengambil data lama jika ada
        $oldEncryption = DocumentEncryption::where('document_id', $document->id)->first();

        DocumentEncryption::updateOrCreate(
            ['document_id' => $document->id],
            [
                'original_hash' => $oldEncryption->original_hash ?? hash_file('sha256', $tempPath),
                'sealed_hash'   => hash_file('sha256', $fullPath),
                'sealed_at'     => now(),
            ]
        );

        return $document;

    } catch (\Exception $e) {
        throw $e;
    }
}




    public function signDocument(Document $document)
    {
        // Gunakan FPDI
        $pdf = new Fpdi();

        $sourcePath = storage_path('app/public/' . $document->original_file_path);
        if (!file_exists($sourcePath)) {
            throw new \Exception("File PDF tidak ditemukan: " . $sourcePath);
        }

        $pageCount = $pdf->setSourceFile($sourcePath);

        for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
            $templateId = $pdf->importPage($pageNo);
            $size = $pdf->getTemplateSize($templateId);

            /**
             * PERBAIKAN TOTAL:
             * Kita tidak boleh hanya percaya pada $size['orientation'].
             * Kita pakai array [width, height] secara eksplisit.
             * FPDF akan otomatis menentukan orientasi berdasarkan mana yang lebih besar.
             */
            $pdf->AddPage($size['width'] > $size['height'] ? 'L' : 'P', [$size['width'], $size['height']]);

            // Matikan auto margin agar template menempel sempurna di pojok 0,0
            $pdf->SetMargins(0, 0, 0);
            $pdf->SetAutoPageBreak(false);

            // Gunakan template dengan ukuran mengikuti canvas yang baru dibuat
            $pdf->useTemplate($templateId, 0, 0, $size['width'], $size['height'], true);

            // Terapkan segel hanya di halaman terakhir
            if ($pageNo == $pageCount) {
                $this->applyCryption($pdf, $document, $size['height'], $size['width']);
            }
        }

        $fileName = 'signed_' . $document->id . '_' . time() . '.pdf';
        $outputPath = 'documents/signed/' . $fileName;
        $fullPath = storage_path('app/public/' . $outputPath);

        if (!is_dir(dirname($fullPath))) mkdir(dirname($fullPath), 0775, true);

        $pdf->Output($fullPath, 'F');

        $document->update([
            'signed_file_path' => $outputPath,
            'hash_final' => hash_file('sha256', $fullPath),
            'status' => 'signed'
        ]);

        return $document;
    }

    private function applyCryption($pdf, $document, $pageHeight, $pageWidth)
    {
        $verifyUrl = route('verify', $document->verification_token);

        $qrSize = (float) ($document->qr_size ?? 45);
        $posX = (float) ($document->pos_x ?? 0);
        $posY = (float) ($document->pos_y ?? 0);

        try {
            $apiUrl = "https://api.qrserver.com/v1/create-qr-code/?size=400x400&data=" . urlencode($verifyUrl) . "&ecc=H";
            $qrImageData = @file_get_contents($apiUrl);

            if ($qrImageData) {
                $tempDir = storage_path('app/public/temp');
                if (!is_dir($tempDir)) mkdir($tempDir, 0775, true);

                $tempQr = $tempDir . '/qr_' . $document->id . '.png';
                file_put_contents($tempQr, $qrImageData);

                // Tempel QR Code
                $pdf->Image($tempQr, $posX, $posY, $qrSize, $qrSize, 'PNG');

                // Logo Overlay
                $logoPath = public_path('logo-yota.png');
                if (file_exists($logoPath)) {
                    $logoSize = $qrSize * 0.25;
                    $lX = $posX + ($qrSize / 2) - ($logoSize / 2);
                    $lY = $posY + ($qrSize / 2) - ($logoSize / 2);

                    $pdf->SetFillColor(255, 255, 255);
                    $pdf->Rect($lX - 0.2, $lY - 0.2, $logoSize + 0.4, $logoSize + 0.4, 'F');
                    $pdf->Image($logoPath, $lX, $lY, $logoSize, $logoSize);
                }

                if (file_exists($tempQr)) unlink($tempQr);
            }

            // Footer Adaptif: Posisinya mengikuti lebar halaman berapapun ukurannya
            $pdf->SetFont('Arial', 'I', 7);
            $pdf->SetTextColor(150);
            $pdf->SetXY(0, $pageHeight - 10);
            $pdf->Cell($pageWidth, 5, "Digitally Signed by YOTA Adiwidya Center", 0, 0, 'C');

        } catch (\Exception $e) {
            Log::error("Gagal Apply Cryption: " . $e->getMessage());
        }
    }

// Tambahkan di app/Services/PdfSignatureService.php

public function RotatedText($x, $y, $txt, $angle)
{
    // Teks miring untuk Watermark samar
    $pdf = $this->pdfInstance; // Pastikan instance FPDI bisa diakses
    $pdf->Rotate($angle, $x, $y);
    $pdf->Text($x, $y, $txt);
    $pdf->Rotate(0);
}

}
