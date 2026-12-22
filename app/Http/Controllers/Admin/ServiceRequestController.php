<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Official;
use App\Models\ServiceRequest;
use App\Models\VillageProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceRequestController extends Controller
{
    public function index(Request $request): View
    {
        $query = ServiceRequest::with(['service', 'user'])->latest();

        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        if ($request->filled('layanan')) {
            $query->where('service_id', $request->layanan);
        }

        $serviceRequests = $query->paginate(15)->withQueryString();

        $statuses = [
            'diajukan'        => 'Diajukan',
            'verifikasi'      => 'Dalam Verifikasi',
            'diproses'        => 'Sedang Diproses',
            'perlu_perbaikan' => 'Perlu Perbaikan',
            'selesai'         => 'Selesai',
            'ditolak'         => 'Ditolak',
        ];

        return view('admin.service-requests.index', compact('serviceRequests', 'statuses'));
    }

    public function show(ServiceRequest $serviceRequest): View
    {
        $serviceRequest->load(['service', 'user', 'files']);
        return view('admin.service-requests.show', compact('serviceRequest'));
    }

    public function update(Request $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        $validated = $request->validate([
            'status'           => 'required|in:diajukan,verifikasi,diproses,perlu_perbaikan,selesai,ditolak',
            'catatan_operator' => 'nullable|string|max:3000',
        ]);

        if ($validated['status'] === 'selesai' && !$serviceRequest->completed_at) {
            $validated['completed_at'] = now();
        } elseif ($validated['status'] !== 'selesai') {
            $validated['completed_at'] = null;
        }

        $serviceRequest->update($validated);
        AuditLog::record('update', $serviceRequest, "Memperbarui status permohonan {$serviceRequest->nomor_tiket} menjadi {$serviceRequest->status}");

        return redirect()
            ->route('admin.service-requests.show', $serviceRequest)
            ->with('success', 'Status permohonan berhasil diperbarui.');
    }

    public function printLetter(ServiceRequest $serviceRequest): View
    {
        $serviceRequest->load(['service']);
        $profile = VillageProfile::current();
        $kepalaDesa = Official::active()
            ->where(function ($q) {
                $q->whereRaw('LOWER(jabatan) LIKE ?', ['%kepala desa%'])
                  ->orWhereRaw('LOWER(jabatan) LIKE ?', ['%keuchik%'])
                  ->orWhereRaw('LOWER(jabatan) LIKE ?', ['%kepala kampung%'])
                  ->orWhereRaw('LOWER(jabatan) LIKE ?', ['%kades%']);
            })
            ->orderBy('urutan_tampil')
            ->first();

        AuditLog::record('print', $serviceRequest, "Mencetak surat pengantar untuk permohonan {$serviceRequest->nomor_tiket}");

        return view('admin.service-requests.print', compact('serviceRequest', 'profile', 'kepalaDesa'));
    }
}
