<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    /**
     * Daftar Log Aktivitas Sistem (Read-Only)
     */
    public function index(Request $request): View
    {
        $query = AuditLog::with('user')->latest();

        // Filter User
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter Aksi
        if ($request->filled('aksi')) {
            $query->where('aksi', $request->aksi);
        }

        // Filter Model
        if ($request->filled('model_type')) {
            $query->where('model_type', 'like', "%{$request->model_type}%");
        }

        // Filter Tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $logs = $query->paginate(50)->withQueryString();
        $users = User::orderBy('name')->get();

        $actions = AuditLog::select('aksi')->distinct()->pluck('aksi')->filter();

        return view('admin.audit-logs.index', compact('logs', 'users', 'actions'));
    }

    /**
     * Detail Satu Log Aktivitas (Inspeksi Perubahan)
     */
    public function show(AuditLog $auditLog): View
    {
        $auditLog->load('user');
        return view('admin.audit-logs.show', compact('auditLog'));
    }
}
