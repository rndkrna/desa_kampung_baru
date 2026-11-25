<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

class FileUploadValidator
{
    /**
     * Whitelist MIME Types yang diizinkan untuk keamanan server desa.
     */
    protected const ALLOWED_MIME_TYPES = [
        'image/jpeg',
        'image/png',
        'image/webp',
        'application/pdf',
    ];

    /**
     * Ukuran maksimal berkas (dalam Kilobytes).
     */
    protected const MAX_IMAGE_SIZE_KB = 2048;  // 2 MB
    protected const MAX_PDF_SIZE_KB   = 10240; // 10 MB

    /**
     * Validasi berkas menggunakan PHP finfo (MIME inspection nyata, bukan sekadar ekstensi).
     *
     * @param UploadedFile $file
     * @param array $allowedMimes
     * @param int|null $maxKilobytes
     * @return bool
     * @throws InvalidArgumentException
     */
    public static function validate(UploadedFile $file, array $allowedMimes = self::ALLOWED_MIME_TYPES, ?int $maxKilobytes = null): bool
    {
        if (!$file->isValid()) {
            throw new InvalidArgumentException('Berkas yang diunggah tidak valid atau korup.');
        }

        // 1. Verifikasi MIME type menggunakan finfo PHP
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $realMime = $finfo->file($file->getRealPath());

        if (!in_array($realMime, $allowedMimes, true)) {
            throw new InvalidArgumentException("Tipe berkas '{$realMime}' tidak diizinkan demi alasan keamanan.");
        }

        // 2. Verifikasi Batas Ukuran
        $maxAllowed = $maxKilobytes ?? (
            $realMime === 'application/pdf' ? self::MAX_PDF_SIZE_KB : self::MAX_IMAGE_SIZE_KB
        );

        $fileSizeKb = (int) ceil($file->getSize() / 1024);
        if ($fileSizeKb > $maxAllowed) {
            throw new InvalidArgumentException("Ukuran berkas ({$fileSizeKb} KB) melebihi batas maksimal {$maxAllowed} KB.");
        }

        return true;
    }

    /**
     * Simpan berkas publik dengan nama acak aman (UUID) untuk mencegah directory traversal & execution.
     *
     * @param UploadedFile $file
     * @param string $directory
     * @param string $disk
     * @return string Path relatif berkas yang tersimpan
     */
    public static function storeSafe(UploadedFile $file, string $directory = 'uploads', string $disk = 'public'): string
    {
        self::validate($file);

        $extension = $file->guessExtension() ?? $file->getClientOriginalExtension();
        $safeFileName = Str::uuid()->toString() . '.' . strtolower($extension);

        return $file->storeAs($directory, $safeFileName, $disk);
    }

    /**
     * Simpan dokumen rahasia warga di disk PRIVATE (storage/app/private).
     * TIDAK PERNAH dapat diakses via URL publik / HTTP biasa!
     *
     * @param UploadedFile $file
     * @param string $directory
     * @return string
     */
    public static function storePrivate(UploadedFile $file, string $directory = 'private_documents'): string
    {
        self::validate($file, ['application/pdf', 'image/jpeg', 'image/png'], 5120);

        $extension = $file->guessExtension() ?? $file->getClientOriginalExtension();
        $safeFileName = Str::uuid()->toString() . '.' . strtolower($extension);

        return $file->storeAs($directory, $safeFileName, 'private');
    }
}
