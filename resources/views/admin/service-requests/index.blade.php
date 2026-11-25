@extends('layouts.admin')

@section('title', 'Permohonan Layanan')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Permohonan Layanan</h1>
        <p class="text-sm text-gray-500 mt-1">Kelola pengajuan layanan administrasi dari warga</p>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm">{{ session('success') }}</div>
    @endif

    {{-- Filter --}}
    <form method="GET" class="flex flex-wrap gap-3">
        <select name="status"
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-village-primary">
            <option value="">Semua Status</option>
            @foreach($statuses as $key => $label)
            <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit"
                class="px-4 py-2 bg-village-primary text-white rounded-lg text-sm font-medium hover:bg-village-secondary transition-colors">Filter</button>
        @if(request()->anyFilled(['status','layanan']))
        <a href="{{ route('admin.service-requests.index') }}"
           class="px-4 py-2 border border-gray-300 text-gray-600 rounded-lg text-sm hover:bg-gray-50 transition-colors">Reset</a>
        @endif
    </form>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-xs text-gray-600 uppercase tracking-wide">
                    <tr>
                        <th class="px-4 py-3">No. Tiket</th>
                        <th class="px-4 py-3">Pemohon</th>
                        <th class="px-4 py-3">Layanan</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($serviceRequests as $req)
                    @php
                        $statusColors = [
                            'menunggu'     => 'bg-yellow-100 text-yellow-700',
                            'diproses'     => 'bg-blue-100 text-blue-700',
                            'selesai'      => 'bg-green-100 text-green-700',
                            'ditolak'      => 'bg-red-100 text-red-700',
                            'perlu_revisi' => 'bg-orange-100 text-orange-700',
                        ];
                        $statusLabels = [
                            'menunggu'     => 'Menunggu',
                            'diproses'     => 'Diproses',
                            'selesai'      => 'Selesai',
                            'ditolak'      => 'Ditolak',
                            'perlu_revisi' => 'Perlu Revisi',
                        ];
                    @endphp
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 font-mono text-xs text-gray-700">{{ $req->nomor_tiket ?? '#' . $req->id }}</td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-gray-800">{{ $req->nama_pemohon }}</div>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $req->service->nama ?? '—' }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium {{ $statusColors[$req->status] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ $statusLabels[$req->status] ?? $req->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-xs text-gray-500">{{ $req->created_at->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-center">
                            <a href="{{ route('admin.service-requests.show', $req) }}"
                               class="inline-flex items-center gap-1 px-3 py-1.5 bg-village-primary text-white rounded-lg text-xs font-medium hover:bg-village-secondary transition-colors">
                                Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-gray-400">
                            Belum ada permohonan layanan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($serviceRequests->hasPages())
        <div class="px-4 py-3 border-t border-gray-100">{{ $serviceRequests->links() }}</div>
        @endif
    </div>
</div>
@endsection
