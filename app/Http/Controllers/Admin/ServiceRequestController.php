<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;

class ServiceRequestController extends Controller
{
    public function index(Request $request)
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
            'menunggu'    => 'Menunggu',
            'diproses'    => 'Diproses',
            'selesai'     => 'Selesai',
            'ditolak'     => 'Ditolak',
            'perlu_revisi'=> 'Perlu Revisi',
        ];

        return view('admin.service-requests.index', compact('serviceRequests', 'statuses'));
    }

    public function show(ServiceRequest $serviceRequest)
    {
        $serviceRequest->load(['service', 'user', 'files']);
        return view('admin.service-requests.show', compact('serviceRequest'));
    }

    public function update(Request $request, ServiceRequest $serviceRequest)
    {
        $validated = $request->validate([
            'status'    => 'required|in:menunggu,diproses,selesai,ditolak,perlu_revisi',
            'catatan'   => 'nullable|string|max:3000',
        ]);

        $serviceRequest->update($validated);

        return redirect()
            ->route('admin.service-requests.show', $serviceRequest)
            ->with('success', 'Status permohonan berhasil diperbarui.');
    }
}
