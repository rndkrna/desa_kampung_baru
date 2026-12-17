<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::orderBy('nama_layanan', 'asc')->paginate(15);
        return view('admin.services.index', compact('services'));
    }

    public function create(): View
    {
        return view('admin.services.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_layanan'  => 'required|string|max:255',
            'slug'          => 'nullable|string|max:190|unique:services,slug',
            'deskripsi'     => 'nullable|string',
            'persyaratan'   => 'nullable|string',
            'estimasi_hari' => 'nullable|integer|min:0|max:365',
            'biaya'         => 'nullable|string|max:100',
            'is_active'     => 'nullable|boolean',
            'is_online'     => 'nullable|boolean',
        ], [
            'nama_layanan.required' => 'Nama layanan wajib diisi.',
        ]);

        $slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['nama_layanan']);
        $baseSlug = $slug ?: 'layanan';
        $counter = 2;
        while (Service::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $validated['slug']          = $slug;
        $validated['estimasi_hari'] = $validated['estimasi_hari'] ?? 1;
        $validated['biaya']         = $validated['biaya'] ?: 'Gratis';
        $validated['is_active']     = $request->boolean('is_active');
        $validated['is_online']     = $request->boolean('is_online');

        $service = Service::create($validated);
        AuditLog::record('create', $service, "Menambahkan layanan administrasi: {$service->nama_layanan}");

        return redirect()->route('admin.admin-services.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $request->validate([
            'nama_layanan'  => 'required|string|max:255',
            'slug'          => 'nullable|string|max:190|unique:services,slug,' . $service->id,
            'deskripsi'     => 'nullable|string',
            'persyaratan'   => 'nullable|string',
            'estimasi_hari' => 'nullable|integer|min:0|max:365',
            'biaya'         => 'nullable|string|max:100',
            'is_active'     => 'nullable|boolean',
            'is_online'     => 'nullable|boolean',
        ], [
            'nama_layanan.required' => 'Nama layanan wajib diisi.',
        ]);

        $slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['nama_layanan']);
        $baseSlug = $slug ?: 'layanan';
        $counter = 2;
        while (Service::where('slug', $slug)->where('id', '!=', $service->id)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $validated['slug']          = $slug;
        $validated['estimasi_hari'] = $validated['estimasi_hari'] ?? 1;
        $validated['biaya']         = $validated['biaya'] ?: 'Gratis';
        $validated['is_active']     = $request->boolean('is_active');
        $validated['is_online']     = $request->boolean('is_online');

        $service->update($validated);
        AuditLog::record('update', $service, "Memperbarui layanan administrasi: {$service->nama_layanan}");

        return redirect()->route('admin.admin-services.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $nama = $service->nama_layanan;
        AuditLog::record('delete', $service, "Menghapus layanan administrasi: {$nama}");
        $service->delete();

        return redirect()->route('admin.admin-services.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }
}
