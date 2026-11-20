<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    /**
     * Katalog Layanan Surat & Dokumen Administrasi
     */
    public function index(): View
    {
        $services = Service::active()->orderBy('nama_layanan', 'asc')->get();
        return view('public.service.index', compact('services'));
    }

    /**
     * Detail Persyaratan Layanan
     */
    public function show(string $slug): View
    {
        $service = Service::where('slug', $slug)->active()->firstOrFail();
        return view('public.service.show', compact('service'));
    }

    /**
     * Cek Progres / Status Pengajuan Surat via Nomor Tiket
     */
    public function checkStatus(Request $request): View
    {
        $requestData = null;
        $searched = false;

        if ($request->filled('tiket')) {
            $searched = true;
            $requestData = ServiceRequest::where('nomor_tiket', trim($request->tiket))
                ->with('service')
                ->first();
        }

        return view('public.service.check', compact('requestData', 'searched'));
    }
}
