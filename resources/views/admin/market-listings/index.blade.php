@extends('layouts.admin')

@section('title', 'Lapak UMKM')
@section('page_title', 'Lapak UMKM')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Lapak UMKM</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola direktori usaha dan produk UMKM warga desa</p>
        </div>
        <a href="{{ route('admin.market-listings.create') }}"
           class="inline-flex items-center gap-2 bg-village-primary hover:bg-village-secondary text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Lapak
        </a>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-xs text-gray-600 uppercase tracking-wide">
                    <tr>
                        <th class="px-4 py-3">Foto</th>
                        <th class="px-4 py-3">Nama Usaha</th>
                        <th class="px-4 py-3">Pemilik</th>
                        <th class="px-4 py-3">Kategori & Harga</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($listings as $listing)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 w-14">
                            @if($listing->foto)
                            <img src="{{ Storage::url($listing->foto) }}" alt="{{ $listing->nama_usaha }}"
                                 onerror="this.onerror=null; this.src='{{ asset('images/default-product.jpg') }}';"
                                 class="w-10 h-10 object-cover rounded-lg">
                            @else
                            <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center text-gray-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-gray-800">{{ $listing->nama_usaha }}</div>
                            @if($listing->alamat)
                            <div class="text-xs text-gray-400 mt-0.5 line-clamp-1">{{ $listing->alamat }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-600">
                            <div>{{ $listing->nama_pemilik ?? '—' }}</div>
                            @if($listing->kontak_wa)
                            <div class="text-xs text-gray-400 font-mono">{{ $listing->kontak_wa }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if($listing->kategori)
                            <span class="inline-flex px-2 py-0.5 bg-village-accent/20 text-village-primary rounded-full text-xs font-medium">
                                {{ $listing->kategori }}
                            </span>
                            @endif
                            @if($listing->harga_info)
                            <div class="text-xs text-gray-500 mt-1">{{ $listing->harga_info }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            <form method="POST" action="{{ route('admin.market-listings.toggle-publish', $listing) }}">
                                @csrf @method('PATCH')
                                <button type="submit"
                                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium transition-colors {{ $listing->is_published ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                                    {{ $listing->is_published ? '✓ Dipublikasi' : '○ Draft' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.market-listings.edit', $listing) }}"
                                   class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>
                                <form method="POST" action="{{ route('admin.market-listings.destroy', $listing) }}"
                                      onsubmit="return confirm('Hapus lapak {{ $listing->nama_usaha }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-gray-400">Belum ada lapak UMKM terdaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($listings->hasPages())
        <div class="px-4 py-3 border-t border-gray-100">{{ $listings->links() }}</div>
        @endif
    </div>
</div>
@endsection
