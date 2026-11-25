@extends('layouts.admin')

@section('title', 'Log Aktivitas Sistem')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Log Aktivitas Sistem</h1>
        <p class="text-sm text-gray-500 mt-1">Audit jejak keamanan, perubahan data, dan operasional staf desa (Read-Only)</p>
    </div>

    {{-- Filter Bar --}}
    <form method="GET" class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5">
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Pengguna</label>
            <select name="user_id" class="w-full border border-gray-300 rounded-xl px-3 py-2 text-xs focus:ring-2 focus:ring-village-primary">
                <option value="">Semua Pengguna</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Aksi</label>
            <select name="aksi" class="w-full border border-gray-300 rounded-xl px-3 py-2 text-xs focus:ring-2 focus:ring-village-primary">
                <option value="">Semua Aksi</option>
                @foreach($actions as $act)
                    <option value="{{ $act }}" {{ request('aksi') === $act ? 'selected' : '' }}>{{ strtoupper($act) }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Dari Tanggal</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}"
                   class="w-full border border-gray-300 rounded-xl px-3 py-2 text-xs focus:ring-2 focus:ring-village-primary">
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}"
                   class="w-full border border-gray-300 rounded-xl px-3 py-2 text-xs focus:ring-2 focus:ring-village-primary">
        </div>

        <div class="flex items-end gap-2">
            <button type="submit" class="flex-1 bg-village-primary hover:bg-village-secondary text-white py-2 px-3 rounded-xl text-xs font-semibold transition-colors">
                Terapkan Filter
            </button>
            @if(request()->anyFilled(['user_id', 'aksi', 'start_date', 'end_date']))
            <a href="{{ route('admin.audit-logs.index') }}" class="px-3 py-2 border border-gray-300 text-gray-600 rounded-xl text-xs hover:bg-gray-50 transition-colors">
                Reset
            </a>
            @endif
        </div>
    </form>

    {{-- Tabel Log --}}
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-xs text-gray-600 uppercase tracking-wider">
                    <tr>
                        <th class="px-5 py-3.5">Waktu</th>
                        <th class="px-5 py-3.5">Pengguna</th>
                        <th class="px-5 py-3.5">Aksi</th>
                        <th class="px-5 py-3.5">Deskripsi Aktivitas</th>
                        <th class="px-5 py-3.5">IP Address</th>
                        <th class="px-5 py-3.5 text-center">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($logs as $log)
                    @php
                        $badgeAksi = match($log->aksi) {
                            'create' => 'bg-green-100 text-green-800',
                            'update', 'update_status' => 'bg-blue-100 text-blue-800',
                            'delete' => 'bg-red-100 text-red-800',
                            'publish' => 'bg-purple-100 text-purple-800',
                            'download_file' => 'bg-amber-100 text-amber-800',
                            default => 'bg-gray-100 text-gray-700',
                        };
                    @endphp
                    <tr class="hover:bg-gray-50/80 transition-colors">
                        <td class="px-5 py-3.5 text-xs text-gray-500 whitespace-nowrap font-mono">
                            {{ $log->created_at->format('d/m/Y H:i:s') }}
                        </td>
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            @if($log->user)
                                <span class="font-medium text-gray-800">{{ $log->user->name }}</span>
                            @else
                                <span class="text-xs text-gray-400 italic">Sistem / Warga</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            <span class="inline-flex px-2 py-0.5 rounded text-[11px] font-bold uppercase {{ $badgeAksi }}">
                                {{ $log->aksi }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-xs text-gray-700 max-w-[320px]">
                            <p class="line-clamp-2 leading-relaxed">{{ $log->deskripsi }}</p>
                        </td>
                        <td class="px-5 py-3.5 text-xs text-gray-400 font-mono whitespace-nowrap">
                            {{ $log->ip_address ?? '-' }}
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <a href="{{ route('admin.audit-logs.show', $log) }}"
                               class="inline-flex items-center gap-1 text-xs text-village-primary font-semibold hover:underline">
                                Lihat
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-gray-400">
                            Belum ada riwayat aktivitas yang tercatat.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
        <div class="px-5 py-3.5 border-t border-gray-100">
            {{ $logs->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
