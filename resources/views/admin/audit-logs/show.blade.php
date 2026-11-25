@extends('layouts.admin')

@section('title', 'Detail Log Aktivitas #' . $auditLog->id)

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.audit-logs.index') }}" class="text-gray-400 hover:text-gray-600 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Detail Log Aktivitas</h1>
            <p class="text-xs text-gray-500 font-mono">ID: #{{ $auditLog->id }} &bull; Waktu: {{ $auditLog->created_at->format('d F Y, H:i:s') }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-6 space-y-6 shadow-sm">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold">Pelaku / Pengguna</p>
                <p class="font-medium text-gray-900 mt-1">
                    {{ $auditLog->user ? $auditLog->user->name . ' (' . $auditLog->user->email . ')' : 'Sistem / Anonim' }}
                </p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold">Jenis Aksi</p>
                <p class="mt-1">
                    <span class="inline-flex px-2.5 py-0.5 rounded text-xs font-bold uppercase bg-gray-100 text-gray-800">
                        {{ $auditLog->aksi }}
                    </span>
                </p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold">Model Terkait</p>
                <p class="font-mono text-xs text-gray-700 mt-1">
                    {{ $auditLog->model_type ? class_basename($auditLog->model_type) . ' (#' . $auditLog->model_id . ')' : '-' }}
                </p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold">IP Address & User Agent</p>
                <p class="font-mono text-xs text-gray-700 mt-1">{{ $auditLog->ip_address ?? '-' }}</p>
                <p class="text-[11px] text-gray-400 truncate mt-0.5" title="{{ $auditLog->user_agent }}">{{ $auditLog->user_agent ?? '-' }}</p>
            </div>
            <div class="sm:col-span-2 border-t border-gray-100 pt-3">
                <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-1">Deskripsi Lengkap</p>
                <p class="text-gray-800 leading-relaxed">{{ $auditLog->deskripsi }}</p>
            </div>
        </div>

        {{-- Perubahan Data JSON --}}
        @if($auditLog->perubahan)
        <div class="border-t border-gray-100 pt-4">
            <h3 class="text-sm font-bold text-gray-900 mb-2">Payload Perubahan Data</h3>
            <div class="bg-gray-900 text-gray-100 rounded-xl p-4 overflow-x-auto text-xs font-mono">
                <pre>{{ json_encode($auditLog->perubahan, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) }}</pre>
            </div>
        </div>
        @endif
    </div>

    <div class="flex justify-end">
        <a href="{{ route('admin.audit-logs.index') }}"
           class="px-5 py-2.5 bg-gray-100 text-gray-700 hover:bg-gray-200 rounded-xl text-sm font-medium transition-colors">
            Kembali ke Daftar Log
        </a>
    </div>
</div>
@endsection
