<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ServiceRequest;
use App\Models\ServiceRequestFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileDownloadController extends Controller
{
    /**
     * Download or preview a private service request file through authenticated route.
     * NEVER exposes the raw storage path to the client.
     */
    public function download(Request $httpRequest, ServiceRequest $request, ServiceRequestFile $file): StreamedResponse
    {
        // Pastikan file benar-benar milik permohonan yang diminta (IDOR protection)
        abort_if((int) $file->service_request_id !== (int) $request->id, 404);

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('private');
        abort_unless($file->path_privat && $disk->exists($file->path_privat), 404, 'File tidak ditemukan.');

        $filename = $file->nama_asli ?? basename($file->path_privat);

        if ($httpRequest->boolean('preview')) {
            return $disk->response($file->path_privat, $filename, [
                'Content-Type' => $file->mime_type ?: 'application/octet-stream',
            ]);
        }

        AuditLog::record(
            aksi: 'download_file',
            model: $file,
            deskripsi: 'Download file permohonan: ' . $filename
        );

        return $disk->download($file->path_privat, $filename);
    }
}
