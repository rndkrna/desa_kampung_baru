<?php

namespace App\Observers;

use App\Models\Aspiration;
use App\Models\AuditLog;

class AspirationObserver
{
    /**
     * Handle the Aspiration "created" event.
     */
    public function created(Aspiration $aspiration): void
    {
        AuditLog::record(
            aksi: 'create',
            model: $aspiration,
            deskripsi: "Aspirasi warga masuk dengan No. Ref: {$aspiration->nomor_referensi}",
            perubahan: [
                'nomor_referensi' => $aspiration->nomor_referensi,
                'kategori'        => $aspiration->kategori,
                'status'          => $aspiration->status,
            ]
        );
    }

    /**
     * Handle the Aspiration "updated" event.
     */
    public function updated(Aspiration $aspiration): void
    {
        if ($aspiration->isDirty('status') || $aspiration->isDirty('balasan')) {
            $changes = [];
            if ($aspiration->isDirty('status')) {
                $changes['status'] = [
                    'from' => $aspiration->getOriginal('status'),
                    'to'   => $aspiration->status,
                ];
            }
            if ($aspiration->isDirty('balasan')) {
                $changes['balasan'] = 'Balasan admin diperbarui';
            }

            AuditLog::record(
                aksi: 'update_status',
                model: $aspiration,
                deskripsi: "Aspirasi {$aspiration->nomor_referensi} ditanggapi/diperbarui statusnya",
                perubahan: $changes
            );
        }
    }
}
