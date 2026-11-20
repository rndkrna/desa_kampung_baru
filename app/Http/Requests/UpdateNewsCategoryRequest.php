<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateNewsCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $categoryId = $this->route('kategori_beritum')?->id ?? $this->route('kategori_berita')?->id ?? $this->route('category')?->id ?? $this->route('id');

        return [
            'nama'      => ['required', 'string', 'min:3', 'max:100', Rule::unique('news_categories', 'nama')->ignore($categoryId)],
            'deskripsi' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama kategori berita wajib diisi.',
            'nama.min'      => 'Nama kategori minimal 3 karakter.',
            'nama.unique'   => 'Kategori berita dengan nama ini sudah digunakan.',
        ];
    }
}
