@extends('layouts.admin')

@section('title', 'Manajemen Pengguna & Peran')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Pengguna & Hak Akses</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola akun staf perangkat desa dan pembagian peran akses</p>
        </div>
        <a href="{{ route('admin.users.create') }}"
           class="inline-flex items-center gap-2 bg-village-primary hover:bg-village-secondary text-white px-4 py-2.5 rounded-xl text-sm font-medium transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Pengguna
        </a>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl text-sm flex items-center justify-between">
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm flex items-center justify-between">
        <span>{{ session('error') }}</span>
    </div>
    @endif

    {{-- Filter & Search --}}
    <form method="GET" class="flex flex-wrap gap-3">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email..."
               class="border border-gray-300 rounded-xl px-3.5 py-2 text-sm focus:ring-2 focus:ring-village-primary focus:border-transparent min-w-[220px]">
        <select name="role" class="border border-gray-300 rounded-xl px-3.5 py-2 text-sm focus:ring-2 focus:ring-village-primary">
            <option value="">Semua Peran</option>
            @foreach($roles as $r)
                <option value="{{ $r->name }}" {{ request('role') === $r->name ? 'selected' : '' }}>{{ ucwords(str_replace('_', ' ', $r->name)) }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 bg-village-primary text-white rounded-xl text-sm font-medium hover:bg-village-secondary transition-colors">
            Filter
        </button>
        @if(request()->anyFilled(['q', 'role']))
        <a href="{{ route('admin.users.index') }}" class="px-4 py-2 border border-gray-300 text-gray-600 rounded-xl text-sm hover:bg-gray-50 transition-colors">
            Reset
        </a>
        @endif
    </form>

    {{-- Tabel Pengguna --}}
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-xs text-gray-600 uppercase tracking-wider">
                    <tr>
                        <th class="px-5 py-3.5">Nama & Email</th>
                        <th class="px-5 py-3.5">Peran (Role)</th>
                        <th class="px-5 py-3.5">Status Akun</th>
                        <th class="px-5 py-3.5">Terdaftar Sejak</th>
                        <th class="px-5 py-3.5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($users as $u)
                    <tr class="hover:bg-gray-50/80 transition-colors">
                        <td class="px-5 py-3.5">
                            <div class="font-semibold text-gray-900 flex items-center gap-2">
                                <span>{{ $u->name }}</span>
                                @if(auth()->id() === $u->id)
                                    <span class="px-1.5 py-0.5 text-[10px] bg-village-accent/20 text-village-primary rounded font-bold">Anda</span>
                                @endif
                            </div>
                            <div class="text-xs text-gray-400 mt-0.5">{{ $u->email }}</div>
                        </td>
                        <td class="px-5 py-3.5">
                            @foreach($u->roles as $role)
                                @php
                                    $badgeColor = match($role->name) {
                                        'super_admin' => 'bg-purple-100 text-purple-800 border-purple-200',
                                        'admin_desa'  => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                        'operator_layanan' => 'bg-blue-100 text-blue-800 border-blue-200',
                                        default => 'bg-gray-100 text-gray-700 border-gray-200',
                                    };
                                @endphp
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold border {{ $badgeColor }}">
                                    {{ ucwords(str_replace('_', ' ', $role->name)) }}
                                </span>
                            @endforeach
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-xs text-gray-500">
                            {{ $u->created_at->format('d M Y') }}
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.users.edit', $u) }}"
                                   class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>

                                @if(auth()->id() !== $u->id)
                                <form method="POST" action="{{ route('admin.users.destroy', $u) }}"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun {{ $u->name }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-5 py-10 text-center text-gray-400">
                            Tidak ada data pengguna yang sesuai.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
        <div class="px-5 py-3 border-t border-gray-100">
            {{ $users->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
