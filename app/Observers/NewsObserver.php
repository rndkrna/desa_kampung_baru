<?php

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\News;

class NewsObserver
{
    /**
     * Handle the News "created" event.
     */
    public function created(News $news): void
    {
        AuditLog::record(
            aksi: 'create',
            model: $news,
            deskripsi: "Berita baru dibuat: '{$news->judul}' (Status: {$news->status})",
            perubahan: [
                'judul'  => $news->judul,
                'status' => $news->status,
            ]
        );
    }

    /**
     * Handle the News "updated" event.
     */
    public function updated(News $news): void
    {
        if ($news->isDirty('status')) {
            $oldStatus = $news->getOriginal('status');
            $newStatus = $news->status;

            AuditLog::record(
                aksi: $newStatus === 'published' ? 'publish' : 'update_status',
                model: $news,
                deskripsi: "Status berita '{$news->judul}' diubah dari '{$oldStatus}' menjadi '{$newStatus}'",
                perubahan: [
                    'old' => ['status' => $oldStatus],
                    'new' => ['status' => $newStatus],
                ]
            );
        }
    }

    /**
     * Handle the News "deleted" event.
     */
    public function deleted(News $news): void
    {
        AuditLog::record(
            aksi: 'delete',
            model: $news,
            deskripsi: "Berita dihapus: '{$news->judul}'",
            perubahan: ['id' => $news->id, 'judul' => $news->judul]
        );
    }
}
