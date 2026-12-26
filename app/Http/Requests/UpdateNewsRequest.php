<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul'            => 'required|string|min:5|max:255',
            'news_category_id' => 'required|exists:news_categories,id',
            'ringkasan'        => 'nullable|string|max:255',
            'isi'              => 'required|string|min:20',
            'foto_utama'       => 'nullable|image|mimes:jpeg,jpg,png,webp|max:10240',
            'status'           => 'required|in:draft,published,archived',
            'published_at'     => 'nullable|date',
        ];
    }

    public function messages(): array
    {
        return [
            'judul.required'            => 'Judul berita wajib diisi.',
            'judul.min'                 => 'Judul berita minimal 5 karakter.',
            'news_category_id.required' => 'Silakan pilih kategori berita.',
            'news_category_id.exists'   => 'Kategori berita tidak valid.',
            'isi.required'              => 'Isi berita wajib diisi.',
            'isi.min'                   => 'Isi berita minimal 20 karakter.',
            'foto_utama.image'          => 'Berkas sampul harus berupa gambar.',
            'foto_utama.mimes'          => 'Format gambar yang diperbolehkan: JPG, PNG, atau WebP.',
            'foto_utama.max'            => 'Ukuran foto utama maksimal 10MB.',
        ];
    }
}
