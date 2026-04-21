<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Document extends Model
{
    protected $fillable = [
        'official_id',
        'title',
        'doc_type',
        'original_file_path',
        'signed_file_path',
        'checksum',           // Hash file asli
        'hash_final',         // Hash setelah TTD (Kriptografi)
        'verification_token', // Digunakan di QR Code
        'pos_x',
        'pos_y',
        'qr_size',
        'watermark_text',
        'status'              // pending, ready_to_sign, signed, rejected
    ];

    /**
     * Boot function untuk generate token verifikasi otomatis saat membuat dokumen baru
     */
    protected static function booted()
    {
        static::creating(function ($document) {
            $document->verification_token = Str::uuid()->toString();
        });
    }

    /**
     * Relasi ke pejabat penandatangan
     */
    public function official()
    {
        return $this->belongsTo(Official::class);
    }

    /**
     * Helper untuk mengecek apakah dokumen sudah dimodifikasi (Integritas)
     */
    public function isValid()
    {
        if (!$this->signed_file_path) return false;

        $currentHash = hash_file('sha256', storage_path('app/public/' . $this->signed_file_path));
        return $currentHash === $this->hash_final;
    }
    public function encryption()
{
    return $this->hasOne(DocumentEncryption::class);
}

/**
 * Helper untuk mengecek apakah dokumen sudah disegel secara kriptografi.
 */
public function isSealed(): bool
{
    return $this->encryption()->exists();
}
}
