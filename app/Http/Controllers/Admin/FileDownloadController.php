<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ServiceRequest;
use App\Models\ServiceRequestFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileDownloadController extends Controller
{
    /**
     * Download a private service request file through authenticated route.
     * NEVER exposes the raw storage path to the client.
     */
    public function download(ServiceRequest $request, ServiceRequestFile $file): StreamedResponse
    {
        // Pastikan file benar-benar milik permohonan yang diminta (IDOR protection)
        abort_if((int) $file->service_request_id !== (int) $request->id, 404);

        $disk = Storage::disk('private');
        abort_unless($file->path_privat && $disk->exists($file->path_privat), 404, 'File tidak ditemukan.');

        AuditLog::record(
            aksi: 'download_file',
            model: $file,
            deskripsi: 'Download file permohonan: ' . ($file->nama_asli ?? basename($file->path_privat))
        );

        return $disk->download(
            $file->path_privat,
            $file->nama_asli ?? basename($file->path_privat)
        );
    }
}
