@extends('layouts.admin')

@section('title', 'Kelola Agenda Kegiatan')
@section('page_title', 'Agenda & Kegiatan Desa')

@section('content')
<div class="space-y-6" x-data="{
    deleteModal: false,
    deleteAction: '',
    deleteTitle: '',
    openDelete(url, title) {
        this.deleteAction = url;
        this.deleteTitle = title;
        this.deleteModal = true;
    }
}">
    <!-- Header Aksi & Penjelasan -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-heading font-extrabold text-xl text-village-primary">
                Jadwal Agenda Kegiatan Desa
            </h2>
            <p class="text-xs text-village-muted mt-0.5">
                Kelola jadwal musyawarah, posyandu, gotong royong, dan acara kemasyarakatan.
            </p>
        </div>
        <div>
            <a href="{{ route('admin.events.create') }}" 
               class="inline-flex items-center gap-2 px-4 py-2 bg-village-primary hover:bg-village-secondary text-white text-xs font-semibold rounded-xl shadow-sm transition-colors">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tambah Agenda Baru</span>
            </a>
        </div>
    </div>

    <!-- Alert Sukses / Error -->
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" @click="$el.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
                <i data-lucide="x" class="w-3.5 h-3.5"></i>
            </button>
        </div>
    @endif

    <!-- Filter & Pencarian -->
    <div class="bg-white rounded-2xl border border-village-border p-4 shadow-xs">
        <form method="GET" action="{{ route('admin.events.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            <div class="sm:col-span-7 relative">
                <i data-lucide="search" class="w-4 h-4 text-village-muted absolute left-3 top-1/2 -translate-y-1/2"></i>
                <input type="text" 
                       name="q" 
                       value="{{ request('q') }}"
                       placeholder="Cari berdasarkan nama kegiatan, lokasi, atau penyelenggara..." 
                       class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
            </div>

            <div class="sm:col-span-3">
                <select name="status" class="w-full py-2 px-3 text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
                    <option value="">Semua Status</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Dipublikasikan</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft / Sembunyi</option>
                </select>
            </div>

            <div class="sm:col-span-2 flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 px-3 bg-village-primary text-white text-xs font-semibold rounded-xl hover:bg-village-secondary transition-colors text-center">
                    Filter
                </button>
                @if(request()->hasAny(['q', 'status']))
                    <a href="{{ route('admin.events.index') }}" class="py-2 px-3 bg-gray-100 hover:bg-gray-200 text-village-muted text-xs font-semibold rounded-xl transition-colors">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Agenda -->
    <div class="bg-white rounded-2xl border border-village-border shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-village-bg/60 text-village-muted uppercase tracking-wider text-[10px] border-b border-village-border font-semibold">
                    <tr>
                        <th class="py-3.5 px-4">Nama Kegiatan & Penyelenggara</th>
                        <th class="py-3.5 px-4">Tanggal Pelaksanaan</th>
                        <th class="py-3.5 px-4">Waktu</th>
                        <th class="py-3.5 px-4">Lokasi Acara</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-village-border">
                    @forelse($events as $item)
                        <tr class="hover:bg-village-bg/40 transition-colors">
                            <td class="py-3 px-4 max-w-xs">
                                <a href="{{ route('admin.events.edit', $item) }}" class="font-bold text-village-dark hover:text-village-primary line-clamp-1">
                                    {{ $item->judul }}
                                </a>
                                <span class="text-[10px] text-village-muted block mt-0.5">
                                    Penyelenggara: {{ $item->penyelenggara ?: 'Pemerintah Desa' }}
                                </span>
                            </td>

                            <td class="py-3 px-4 whitespace-nowrap">
                                <span class="font-semibold text-village-dark">
                                    {{ $item->formatted_date }}
                                </span>
                                @if($item->is_past)
                                    <span class="inline-block ml-1 px-1.5 py-0.2 rounded text-[9px] bg-gray-100 text-gray-600">Selesai</span>
                                @else
                                    <span class="inline-block ml-1 px-1.5 py-0.2 rounded text-[9px] bg-emerald-100 text-emerald-700">Mendatang</span>
                                @endif
                            </td>

                            <td class="py-3 px-4 whitespace-nowrap text-village-muted">
                                @if($item->jam_mulai)
                                    {{ substr($item->jam_mulai, 0, 5) }} {{ $item->jam_selesai ? '- ' . substr($item->jam_selesai, 0, 5) : 'WIB' }}
                                @else
                                    <span class="text-gray-400">Tentatif</span>
                                @endif
                            </td>

                            <td class="py-3 px-4 text-village-muted max-w-[180px] truncate">
                                <i data-lucide="map-pin" class="w-3 h-3 inline text-village-secondary mr-1"></i>
                                {{ $item->lokasi }}
                            </td>

                            <td class="py-3 px-4 whitespace-nowrap">
                                @if($item->is_published)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        Published
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-gray-100 text-gray-700 border border-gray-300">
                                        <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                                        Draft
                                    </span>
                                @endif
                            </td>

                            <td class="py-3 px-4 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-1">
                                    <!-- Toggle Publish Form -->
                                    <form method="POST" action="{{ route('admin.events.toggle-publish', $item) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" 
                                                title="{{ $item->is_published ? 'Sembunyikan dari portal' : 'Publikasikan ke portal' }}"
                                                class="p-1.5 rounded-lg {{ $item->is_published ? 'text-amber-600 hover:bg-amber-50' : 'text-emerald-600 hover:bg-emerald-50' }} transition-colors">
                                            <i data-lucide="{{ $item->is_published ? 'eye-off' : 'eye' }}" class="w-4 h-4"></i>
                                        </button>
                                    </form>

                                    <!-- Edit Link -->
                                    <a href="{{ route('admin.events.edit', $item) }}" 
                                       title="Edit Agenda"
                                       class="p-1.5 rounded-lg text-village-secondary hover:bg-emerald-50 transition-colors">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </a>

                                    <!-- Delete Button -->
                                    <button type="button" 
                                            @click="openDelete('{{ route('admin.events.destroy', $item) }}', '{{ addslashes($item->judul) }}')"
                                            title="Hapus Agenda"
                                            class="p-1.5 rounded-lg text-red-500 hover:bg-red-50 transition-colors">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-village-muted">
                                <div class="w-12 h-12 mx-auto rounded-full bg-village-bg flex items-center justify-center mb-3">
                                    <i data-lucide="calendar" class="w-6 h-6 text-village-muted"></i>
                                </div>
                                <p class="text-sm font-semibold text-village-dark">Belum ada agenda kegiatan</p>
                                <p class="text-xs text-village-muted mt-0.5">Tambahkan rencana acara atau kegiatan masyarakat desa.</p>
                                <a href="{{ route('admin.events.create') }}" class="inline-flex items-center gap-2 mt-4 px-4 py-2 bg-village-primary text-white text-xs font-semibold rounded-xl hover:bg-village-secondary">
                                    <i data-lucide="plus" class="w-4 h-4"></i>
                                    <span>Tambah Agenda Pertama</span>
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($events->hasPages())
            <div class="p-4 border-t border-village-border">
                {{ $events->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div x-show="deleteModal" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto" 
         aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 text-center sm:block sm:p-0">
            <div x-show="deleteModal" 
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" 
                 @click="deleteModal = false"></div>

            <div x-show="deleteModal" 
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md w-full p-6">
                
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-full bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                        <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-bold text-sm text-village-dark">Hapus Agenda Ini?</h3>
                        <p class="text-xs text-village-muted">Agenda akan dihapus secara permanen dari basis data.</p>
                    </div>
                </div>

                <p class="text-xs text-village-dark bg-village-bg p-3 rounded-xl border border-village-border mb-6">
                    Kegiatan: <strong x-text="deleteTitle"></strong>
                </p>

                <form :action="deleteAction" method="POST" class="flex items-center justify-end gap-3">
                    @csrf
                    @method('DELETE')
                    <button type="button" 
                            @click="deleteModal = false"
                            class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-village-dark text-xs font-semibold rounded-xl transition-colors">
                        Batal
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-xl transition-colors">
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
