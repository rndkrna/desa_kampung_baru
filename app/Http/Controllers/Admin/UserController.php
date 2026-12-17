<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /**
     * Tampilkan daftar akun pengguna sistem & role
     */
    public function index(Request $request): View
    {
        $query = User::with('roles')->latest();

        if ($request->filled('role')) {
            $query->role($request->role);
        }

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        $users = $query->paginate(15)->withQueryString();
        $roles = Role::all();

        return view('admin.users.index', compact('users', 'roles'));
    }

    /**
     * Form penambahan akun staf/admin baru
     */
    public function create(): View
    {
        $roles = Role::all();
        return view('admin.users.create', compact('roles'));
    }

    /**
     * Simpan pengguna baru & assign role
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:150',
            'email'    => 'required|string|email|max:190|unique:users,email',
            'password' => ['required', 'confirmed', Password::min(8)],
            'role'     => 'required|string|exists:roles,name',
        ], [
            'name.required'     => 'Nama pengguna wajib diisi.',
            'email.unique'      => 'Alamat email ini sudah terdaftar.',
            'password.min'      => 'Kata sandi minimal 8 karakter.',
            'password.confirmed'=> 'Konfirmasi kata sandi tidak cocok.',
            'role.required'     => 'Silakan pilih peran (role) untuk pengguna.',
        ]);

        $user = User::create([
            'name'              => $validated['name'],
            'email'             => $validated['email'],
            'password'          => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);

        $user->assignRole($validated['role']);

        AuditLog::record(
            aksi: 'create',
            model: $user,
            deskripsi: "Menambahkan pengguna baru: {$user->name} ({$user->email}) dengan peran {$validated['role']}"
        );

        return redirect()->route('admin.users.index')
            ->with('success', "Pengguna {$user->name} berhasil ditambahkan.");
    }

    /**
     * Form edit profil & peran pengguna
     */
    public function edit(User $pengguna): View
    {
        $roles = Role::all();
        $user = $pengguna;
        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Update akun pengguna
     */
    public function update(Request $request, User $pengguna): RedirectResponse
    {
        $user = $pengguna;

        $validated = $request->validate([
            'name'     => 'required|string|max:150',
            'email'    => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'confirmed', Password::min(8)],
            'role'     => 'required|string|exists:roles,name',
        ]);

        // Proteksi: Super admin terakhir tidak boleh didowngrade
        if ($user->hasRole('super_admin') && $validated['role'] !== 'super_admin') {
            if (auth()->id() === $user->id) {
                return back()->withErrors(['role' => 'Anda tidak dapat menghapus hak akses Super Admin dari akun Anda sendiri.']);
            }
            if (User::role('super_admin')->count() <= 1) {
                return back()->withErrors(['role' => 'Minimal harus ada satu pengguna dengan peran Super Admin.']);
            }
        }

        $dataToUpdate = [
            'name'  => $validated['name'],
            'email' => $validated['email'],
        ];

        if (!empty($validated['password'])) {
            $dataToUpdate['password'] = Hash::make($validated['password']);
        }

        $user->update($dataToUpdate);
        $user->syncRoles([$validated['role']]);

        AuditLog::record(
            aksi: 'update',
            model: $user,
            deskripsi: "Memperbarui akun pengguna {$user->name} (Peran: {$validated['role']})"
        );

        return redirect()->route('admin.users.index')
            ->with('success', "Data pengguna {$user->name} berhasil diperbarui.");
    }

    /**
     * Hapus pengguna (Proteksi: tidak bisa menghapus diri sendiri)
     */
    public function destroy(User $pengguna): RedirectResponse
    {
        $user = $pengguna;

        if (auth()->id() === $user->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->hasRole('super_admin') && User::role('super_admin')->count() <= 1) {
            return back()->with('error', 'Tidak dapat menghapus Super Admin terakhir di sistem.');
        }

        $userName = $user->name;
        $user->delete();

        AuditLog::record(
            aksi: 'delete',
            model: $user,
            deskripsi: "Menghapus akun pengguna {$userName}"
        );

        return redirect()->route('admin.users.index')
            ->with('success', "Pengguna {$userName} berhasil dihapus.");
    }
}
