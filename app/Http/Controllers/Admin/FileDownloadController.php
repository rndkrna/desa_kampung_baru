<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ServiceRequestFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileDownloadController extends Controller
{
    /**
     * Download a private service request file through authenticated route.
     * NEVER exposes the raw storage path to the client.
     */
    public function download(ServiceRequestFile $file): StreamedResponse
    {
        // Abort if file path is missing or file doesn't exist
        abort_unless($file->path && Storage::disk('private')->exists($file->path), 404, 'File tidak ditemukan.');

        // Write audit log
        AuditLog::create([
            'user_id'    => auth()->id(),
            'action'     => 'download_file',
            'model_type' => ServiceRequestFile::class,
            'model_id'   => $file->id,
            'keterangan' => 'Download file permohonan: ' . $file->nama_file,
            'ip_address' => request()->ip(),
        ]);

        return Storage::disk('private')->download(
            $file->path,
            $file->nama_file ?? basename($file->path)
        );
    }
}
