<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Enums\UserRole;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UserController extends Controller
{
    // Upload Helper
    private function uploadAvatar(Request $request, $key = 'avatar'): ?string
    {
        if ($request->hasFile($key)) {
            $file = $request->file($key);
            $path = $file->store('avatars', 'public');
            return '/storage/' . $path;
        }
        return null;
    }

    // Delete Helper
    private function deleteAvatar($path): void
    {
        if ($path && str_starts_with($path, '/storage/')) {
            $relativePath = str_replace('/storage/', '', $path);
            Storage::disk('public')->delete($relativePath);
        }
    }

    // =============================================
    // 1. MANAJEMEN ADMINISTRATOR
    // =============================================
    public function administrator(): View
    {
        $administrators = User::where('role', UserRole::ADMINISTRATOR)
            ->latest()
            ->paginate(10);

        return view('admin.user.administrator', compact('administrators'));
    }

    public function storeAdministrator(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'username' => 'required|string|max:100|unique:users,username',
            'email' => 'required|email|max:150|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:30',
            'nik' => 'nullable|string|max:16|unique:users,nik',
            'jabatan' => 'nullable|string|max:100',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_active' => 'required|boolean',
        ]);

        $avatarPath = $this->uploadAvatar($request);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => UserRole::ADMINISTRATOR,
            'phone' => $request->phone,
            'nik' => $request->nik,
            'jabatan' => $request->jabatan,
            'avatar' => $avatarPath,
            'is_active' => $request->is_active,
        ]);

        $user->assignRole('administrator');

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Akun Administrator berhasil ditambahkan!'
        ]);
    }

    public function updateAdministrator(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'username' => ['required', 'string', 'max:100', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'email', 'max:150', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string|max:30',
            'nik' => ['nullable', 'string', 'max:16', Rule::unique('users')->ignore($user->id)],
            'jabatan' => 'nullable|string|max:100',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_active' => 'required|boolean',
        ]);

        if ($request->boolean('delete_avatar') && $user->avatar) {
            $this->deleteAvatar($user->avatar);
            $user->avatar = null;
        }

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                $this->deleteAvatar($user->avatar);
            }
            $user->avatar = $this->uploadAvatar($request);
        }

        $user->update([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'phone' => $request->phone,
            'nik' => $request->nik,
            'jabatan' => $request->jabatan,
            'is_active' => $request->is_active,
        ]);

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Akun Administrator berhasil diperbarui!'
        ]);
    }

    public function destroyAdministrator(User $user): RedirectResponse
    {
        if (auth()->id() === $user->id) {
            return redirect()->back()->with('toast', [
                'type' => 'error',
                'message' => 'Anda tidak dapat menghapus akun Anda sendiri!'
            ]);
        }

        $user->delete();

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Akun Administrator berhasil dihapus!'
        ]);
    }

    // =============================================
    // 2. MANAJEMEN PETUGAS
    // =============================================
    public function officer(): View
    {
        $officers = User::where('role', UserRole::TOURISM_OFFICER)
            ->latest()
            ->paginate(10);

        return view('admin.user.officer', compact('officers'));
    }

    public function storeOfficer(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'username' => 'required|string|max:100|unique:users,username',
            'email' => 'required|email|max:150|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:30',
            'nik' => 'nullable|string|max:16|unique:users,nik',
            'jabatan' => 'nullable|string|max:100',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_active' => 'required|boolean',
        ]);

        $avatarPath = $this->uploadAvatar($request);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => UserRole::TOURISM_OFFICER,
            'phone' => $request->phone,
            'nik' => $request->nik,
            'jabatan' => $request->jabatan,
            'avatar' => $avatarPath,
            'is_active' => $request->is_active,
        ]);

        $user->assignRole('tourism_officer');

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Akun Petugas Wisata berhasil ditambahkan!'
        ]);
    }

    public function updateOfficer(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'username' => ['required', 'string', 'max:100', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'email', 'max:150', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string|max:30',
            'nik' => ['nullable', 'string', 'max:16', Rule::unique('users')->ignore($user->id)],
            'jabatan' => 'nullable|string|max:100',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_active' => 'required|boolean',
        ]);

        if ($request->boolean('delete_avatar') && $user->avatar) {
            $this->deleteAvatar($user->avatar);
            $user->avatar = null;
        }

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                $this->deleteAvatar($user->avatar);
            }
            $user->avatar = $this->uploadAvatar($request);
        }

        $user->update([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'phone' => $request->phone,
            'nik' => $request->nik,
            'jabatan' => $request->jabatan,
            'is_active' => $request->is_active,
        ]);

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Akun Petugas Wisata berhasil diperbarui!'
        ]);
    }

    public function destroyOfficer(User $user): RedirectResponse
    {
        $user->delete();

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Akun Petugas Wisata berhasil dihapus!'
        ]);
    }

    // Reset Password Helper for Admin
    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Password pengguna berhasil diperbarui!'
        ]);
    }

    // =============================================
    // 3. ROLE & HAK AKSES
    // =============================================
    public function role(): View
    {
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all()->groupBy(function ($permission) {
            return explode('.', $permission->name)[0] ?? 'general';
        });

        return view('admin.user.role', compact('roles', 'permissions'));
    }

    public function updateRolePermissions(Request $request, Role $role): RedirectResponse
    {
        $request->validate([
            'permissions' => 'nullable|array',
            'permissions.*' => 'string|exists:permissions,name',
        ]);

        $role->syncPermissions($request->permissions ?? []);

        return redirect()->back()->with('toast', [
            'type' => 'success',
            'message' => 'Hak akses Role ' . ucfirst($role->name) . ' berhasil diperbarui!'
        ]);
    }

    // =============================================
    // 4. PROFIL PRIBADI PENGGUNA
    // =============================================
    public function profile(): View
    {
        $user = auth()->user();
        return view('profile.edit', compact('user'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:150',
            'username' => ['nullable', 'string', 'max:100', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'email', 'max:150', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string|max:30',
            'nik' => ['nullable', 'string', 'max:16', Rule::unique('users')->ignore($user->id)],
            'jabatan' => 'nullable|string|max:100',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'current_password' => 'nullable|required_with:new_password|current_password',
            'new_password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($request->boolean('delete_avatar') && $user->avatar) {
            $this->deleteAvatar($user->avatar);
            $user->avatar = null;
        }

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                $this->deleteAvatar($user->avatar);
            }
            $user->avatar = $this->uploadAvatar($request);
        }

        $user->name = $request->name;
        $user->username = $request->username ?? $user->username;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->nik = $request->nik;
        $user->jabatan = $request->jabatan;

        if ($request->filled('new_password')) {
            $user->password = Hash::make($request->new_password);
        }

        $user->save();

        return redirect()->back(fallback: '/profile')->with('toast', [
            'type' => 'success',
            'message' => 'Profil pribadi Anda berhasil diperbarui!'
        ]);
    }
}
