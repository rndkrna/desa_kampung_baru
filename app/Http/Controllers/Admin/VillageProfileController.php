<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\VillageProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class VillageProfileController extends Controller
{
    /**
     * Tampilkan Halaman Edit Profil Desa (Singleton)
     */
    public function edit(): View
    {
        $profile = VillageProfile::current();
        return view('admin.profile.edit', compact('profile'));
    }

    /**
     * Simpan Perubahan Profil Desa
     */
    public function update(Request $request): RedirectResponse
    {
        $profile = VillageProfile::current();

        $validated = $request->validate([
            'nama_desa'         => 'required|string|max:150',
            'kecamatan'         => 'required|string|max:100',
            'kabupaten'         => 'required|string|max:100',
            'provinsi'          => 'required|string|max:100',
            'kode_pos'          => 'required|string|max:10',
            'alamat_kantor'     => 'required|string|max:255',
            'telepon'           => 'nullable|string|max:30',
            'whatsapp'          => 'nullable|string|max:30',
            'email'             => 'nullable|email|max:100',
            'jam_pelayanan'     => 'nullable|string|max:150',
            'sejarah'           => 'nullable|string',
            'visi'              => 'nullable|string',
            'misi'              => 'nullable|string',
            'kondisi_geografis' => 'nullable|string',
            'potensi_desa'      => 'nullable|string',
            'program_kerja'     => 'nullable|string',
            'nama_kades'        => 'nullable|string|max:150',
            'periode_kades'     => 'nullable|string|max:100',
            'sambutan_kades'    => 'nullable|string',
            'latitude'          => 'nullable|numeric|between:-90,90',
            'longitude'         => 'nullable|numeric|between:-180,180',
            'zoom_level'        => 'nullable|integer|between:1,20',
            'logo'              => 'nullable|image|mimes:jpeg,jpg,png,webp|max:10240',
            'foto_kantor'       => 'nullable|image|mimes:jpeg,jpg,png,webp|max:10240',
            'foto_kades'        => 'nullable|image|mimes:jpeg,jpg,png,webp|max:10240',
        ], [
            'nama_desa.required'     => 'Nama desa wajib diisi.',
            'kecamatan.required'     => 'Nama kecamatan wajib diisi.',
            'kabupaten.required'     => 'Nama kabupaten wajib diisi.',
            'provinsi.required'      => 'Nama provinsi wajib diisi.',
            'kode_pos.required'      => 'Kode pos wajib diisi.',
            'alamat_kantor.required' => 'Alamat kantor desa wajib diisi.',
            'logo.image'             => 'Logo harus berupa berkas gambar.',
            'foto_kantor.image'      => 'Foto kantor desa harus berupa berkas gambar.',
            'foto_kades.image'       => 'Foto kepala desa harus berupa berkas gambar.',
        ]);

        // Upload Logo
        if ($request->hasFile('logo')) {
            if (
                $profile->logo
                && $profile->logo !== 'logo/logo-aceh-singkil.png'
                && Storage::disk('public')->exists($profile->logo)
            ) {
                Storage::disk('public')->delete($profile->logo);
            }
            $validated['logo'] = $request->file('logo')->store('profile', 'public');
        }

        // Upload Foto Kantor
        if ($request->hasFile('foto_kantor')) {
            if ($profile->foto_kantor && Storage::disk('public')->exists($profile->foto_kantor)) {
                Storage::disk('public')->delete($profile->foto_kantor);
            }
            $validated['foto_kantor'] = $request->file('foto_kantor')->store('profile', 'public');
        }

        // Upload Foto Kepala Desa
        if ($request->hasFile('foto_kades')) {
            if ($profile->foto_kades && Storage::disk('public')->exists($profile->foto_kades)) {
                Storage::disk('public')->delete($profile->foto_kades);
            }
            $validated['foto_kades'] = $request->file('foto_kades')->store('profile', 'public');
        }

        // Simpan / update singleton record
        if ($profile->exists) {
            $profile->update($validated);
        } else {
            $profile = VillageProfile::create($validated);
        }

        AuditLog::record('update', $profile, "Memperbarui profil desa, visi-misi, dan kontak");

        return redirect()->route('admin.profile.edit')
            ->with('success', 'Informasi profil Desa Kampung Baru berhasil diperbarui.');
    }
}
