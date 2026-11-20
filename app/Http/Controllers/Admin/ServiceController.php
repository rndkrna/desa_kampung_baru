<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('urutan_tampil')->orderBy('nama')->paginate(15);
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'          => 'required|string|max:255',
            'slug'          => 'nullable|string|max:190|unique:services,slug',
            'deskripsi'     => 'nullable|string',
            'persyaratan'   => 'nullable|string',
            'ikon'          => 'nullable|string|max:100',
            'is_active'     => 'boolean',
            'is_online'     => 'boolean',
            'urutan_tampil' => 'integer|min:0',
        ]);

        $validated['slug']       = $validated['slug'] ?? Str::slug($validated['nama']);
        $validated['is_active']  = $request->boolean('is_active');
        $validated['is_online']  = $request->boolean('is_online');

        Service::create($validated);

        return redirect()->route('admin.admin-services.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'nama'          => 'required|string|max:255',
            'slug'          => 'nullable|string|max:190|unique:services,slug,' . $service->id,
            'deskripsi'     => 'nullable|string',
            'persyaratan'   => 'nullable|string',
            'ikon'          => 'nullable|string|max:100',
            'is_active'     => 'boolean',
            'is_online'     => 'boolean',
            'urutan_tampil' => 'integer|min:0',
        ]);

        $validated['slug']       = $validated['slug'] ?? Str::slug($validated['nama']);
        $validated['is_active']  = $request->boolean('is_active');
        $validated['is_online']  = $request->boolean('is_online');

        $service->update($validated);

        return redirect()->route('admin.admin-services.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('admin.admin-services.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }
}
