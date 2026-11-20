<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNewsCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama'      => 'required|string|min:3|max:100|unique:news_categories,nama',
            'deskripsi' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama kategori berita wajib diisi.',
            'nama.min'      => 'Nama kategori minimal 3 karakter.',
            'nama.unique'   => 'Kategori berita dengan nama ini sudah ada.',
        ];
    }
}
