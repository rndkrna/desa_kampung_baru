<?php

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\ServiceRequest;

class ServiceRequestObserver
{
    /**
     * Handle the ServiceRequest "created" event.
     */
    public function created(ServiceRequest $serviceRequest): void
    {
        AuditLog::record(
            aksi: 'create',
            model: $serviceRequest,
            deskripsi: "Pengajuan permohonan layanan baru: " . ($serviceRequest->nomor_tiket ?? '#' . $serviceRequest->id),
            perubahan: [
                'nomor_tiket' => $serviceRequest->nomor_tiket,
                'service_id'  => $serviceRequest->service_id,
                'status'      => $serviceRequest->status,
            ]
        );
    }

    /**
     * Handle the ServiceRequest "updated" event.
     */
    public function updated(ServiceRequest $serviceRequest): void
    {
        if ($serviceRequest->isDirty('status') || $serviceRequest->isDirty('catatan')) {
            $changes = [];
            if ($serviceRequest->isDirty('status')) {
                $changes['status'] = [
                    'from' => $serviceRequest->getOriginal('status'),
                    'to'   => $serviceRequest->status,
                ];
            }
            if ($serviceRequest->isDirty('catatan')) {
                $changes['catatan'] = 'Catatan petugas diperbarui';
            }

            AuditLog::record(
                aksi: 'update_status',
                model: $serviceRequest,
                deskripsi: "Status permohonan " . ($serviceRequest->nomor_tiket ?? '#' . $serviceRequest->id) . " diubah ke {$serviceRequest->status}",
                perubahan: $changes
            );
        }
    }
}
