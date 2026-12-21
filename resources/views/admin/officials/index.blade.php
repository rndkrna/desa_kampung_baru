@extends('layouts.admin')

@section('title', 'Kelola Perangkat & Pejabat Desa')
@section('page_title', 'Aparatur & Lembaga Desa')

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
                Aparatur Pemerintah & Lembaga Desa
            </h2>
            <p class="text-xs text-village-muted mt-0.5">
                Struktur organisasi Pemerintah Desa, Pengurus Dusun, BPD, LPM, dan PKK.
            </p>
        </div>
        <div>
            <a href="{{ route('admin.officials.create') }}" 
               class="inline-flex items-center gap-2 px-4 py-2 bg-village-primary hover:bg-village-secondary text-white text-xs font-semibold rounded-xl shadow-sm transition-colors">
                <i data-lucide="user-plus" class="w-4 h-4"></i>
                <span>Tambah Aparatur Baru</span>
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

    <!-- Filter Kategori & Pencarian -->
    <div class="bg-white rounded-2xl border border-village-border p-4 shadow-xs">
        <form method="GET" action="{{ route('admin.officials.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            <div class="sm:col-span-7 relative">
                <i data-lucide="search" class="w-4 h-4 text-village-muted absolute left-3 top-1/2 -translate-y-1/2"></i>
                <input type="text" 
                       name="q" 
                       value="{{ request('q') }}"
                       placeholder="Cari berdasarkan nama, jabatan, atau NIP..." 
                       class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
            </div>

            <div class="sm:col-span-3">
                <select name="kategori" class="w-full py-2 px-3 text-xs rounded-xl border-village-border focus:ring-village-accent focus:border-village-accent">
                    <option value="">Semua Kelompok Lembaga</option>
                    <option value="perangkat" {{ request('kategori') === 'perangkat' ? 'selected' : '' }}>Perangkat Desa</option>
                    <option value="bpd" {{ request('kategori') === 'bpd' ? 'selected' : '' }}>Badan Permusyawaratan Desa (BPD)</option>
                    <option value="lpm" {{ request('kategori') === 'lpm' ? 'selected' : '' }}>Lembaga Pemberdayaan Masyarakat (LPM)</option>
                    <option value="pkk" {{ request('kategori') === 'pkk' ? 'selected' : '' }}>Tim Penggerak PKK</option>
                    <option value="rtrw" {{ request('kategori') === 'rtrw' ? 'selected' : '' }}>Pengurus Dusun</option>
                </select>
            </div>

            <div class="sm:col-span-2 flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 px-3 bg-village-primary text-white text-xs font-semibold rounded-xl hover:bg-village-secondary transition-colors text-center">
                    Filter
                </button>
                @if(request()->hasAny(['q', 'kategori']))
                    <a href="{{ route('admin.officials.index') }}" class="py-2 px-3 bg-gray-100 hover:bg-gray-200 text-village-muted text-xs font-semibold rounded-xl transition-colors">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Aparatur Desa -->
    <div class="bg-white rounded-2xl border border-village-border shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-village-bg/60 text-village-muted uppercase tracking-wider text-[10px] border-b border-village-border font-semibold">
                    <tr>
                        <th class="py-3.5 px-4 w-20 text-center">Urutan</th>
                        <th class="py-3.5 px-4 w-14">Foto</th>
                        <th class="py-3.5 px-4">Nama & NIP</th>
                        <th class="py-3.5 px-4">Jabatan</th>
                        <th class="py-3.5 px-4">Lembaga</th>
                        <th class="py-3.5 px-4">Periode</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-village-border">
                    @forelse($officials as $item)
                        <tr class="hover:bg-village-bg/40 transition-colors">
                            <!-- Tombol Naik / Turun Urutan -->
                            <td class="py-3 px-4 text-center">
                                <div class="inline-flex items-center gap-1">
                                    <form action="{{ route('admin.officials.move', $item) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="direction" value="up">
                                        <button type="submit" 
                                                title="Geser ke atas"
                                                class="p-1 rounded bg-village-bg hover:bg-village-border/60 text-village-dark transition-colors">
                                            <i data-lucide="chevron-up" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </form>
                                    <span class="text-[11px] font-mono font-bold text-village-muted px-1">{{ $item->urutan_tampil }}</span>
                                    <form action="{{ route('admin.officials.move', $item) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="direction" value="down">
                                        <button type="submit" 
                                                title="Geser ke bawah"
                                                class="p-1 rounded bg-village-bg hover:bg-village-border/60 text-village-dark transition-colors">
                                            <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>

                            <!-- Foto Avatar -->
                            <td class="py-3 px-4">
                                <div class="w-10 h-10 rounded-full overflow-hidden bg-village-border/50 border border-village-border shrink-0">
                                    <img src="{{ $item->foto_url }}" alt="{{ $item->nama }}" class="w-full h-full object-cover">
                                </div>
                            </td>

                            <!-- Nama & NIP -->
                            <td class="py-3 px-4">
                                <span class="font-bold text-village-dark block">{{ $item->nama }}</span>
                                @if($item->nip)
                                    <span class="text-[10px] text-village-muted font-mono block">NIP: {{ $item->nip }}</span>
                                @endif
                            </td>

                            <!-- Jabatan -->
                            <td class="py-3 px-4 font-semibold text-village-secondary">
                                {{ $item->jabatan }}
                            </td>

                            <!-- Kategori Lembaga -->
                            <td class="py-3 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-medium bg-village-bg border border-village-border text-village-dark uppercase">
                                    {{ $item->kategori }}
                                </span>
                            </td>

                            <!-- Periode Jabatan -->
                            <td class="py-3 px-4 whitespace-nowrap text-village-muted">
                                {{ $item->periode_mulai ?: '-' }} {{ $item->periode_selesai ? ' s/d ' . $item->periode_selesai : '' }}
                            </td>

                            <!-- Status Aktif Toggle -->
                            <td class="py-3 px-4 whitespace-nowrap">
                                <form action="{{ route('admin.officials.toggle-active', $item) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" 
                                            title="Klik untuk ubah status aktif"
                                            class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-semibold border transition-colors {{ $item->is_active ? 'bg-emerald-100 text-emerald-800 border-emerald-200' : 'bg-gray-100 text-gray-600 border-gray-300' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $item->is_active ? 'bg-emerald-600' : 'bg-gray-400' }}"></span>
                                        {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>

                            <!-- Aksi -->
                            <td class="py-3 px-4 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-1">
                                    <a href="{{ route('admin.officials.edit', $item) }}" 
                                       title="Edit Data"
                                       class="p-1.5 rounded-lg text-village-secondary hover:bg-emerald-50 transition-colors">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </a>

                                    <button type="button" 
                                            @click="openDelete('{{ route('admin.officials.destroy', $item) }}', '{{ addslashes($item->nama) }}')"
                                            title="Hapus Data"
                                            class="p-1.5 rounded-lg text-red-500 hover:bg-red-50 transition-colors">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-village-muted">
                                <div class="w-12 h-12 mx-auto rounded-full bg-village-bg flex items-center justify-center mb-3">
                                    <i data-lucide="users" class="w-6 h-6 text-village-muted"></i>
                                </div>
                                <p class="text-sm font-semibold text-village-dark">Belum ada aparatur terdaftar</p>
                                <p class="text-xs text-village-muted mt-0.5">Tambahkan struktur pemerintahan dan kelembagaan desa.</p>
                                <a href="{{ route('admin.officials.create') }}" class="inline-flex items-center gap-2 mt-4 px-4 py-2 bg-village-primary text-white text-xs font-semibold rounded-xl hover:bg-village-secondary">
                                    <i data-lucide="user-plus" class="w-4 h-4"></i>
                                    <span>Tambah Aparatur Pertama</span>
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($officials->hasPages())
            <div class="p-4 border-t border-village-border">
                {{ $officials->links() }}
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
                        <h3 class="font-heading font-bold text-sm text-village-dark">Hapus Data Aparatur?</h3>
                        <p class="text-xs text-village-muted">Data aparatur/pejabat akan dihapus permanen.</p>
                    </div>
                </div>

                <p class="text-xs text-village-dark bg-village-bg p-3 rounded-xl border border-village-border mb-6">
                    Nama: <strong x-text="deleteTitle"></strong>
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
                        Ya, Hapus Data
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
