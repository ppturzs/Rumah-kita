<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Memastikan pengguna adalah admin
    private function checkAdmin(Request $request)
    {
        abort_unless(
            $request->user() && $request->user()->role === 'admin',
            403,
            'Anda tidak memiliki akses sebagai admin.'
        );
    }

    // Menampilkan daftar seluruh pengguna
    public function index(Request $request)
    {
        $this->checkAdmin($request);

        $users = User::select(
            'id',
            'name',
            'email',
            'role',
            'created_at'
        )
            ->latest()
            ->paginate(15);

        return response()->json($users);
    }

    // Menampilkan detail pengguna
    public function show(Request $request, $id)
    {
        $this->checkAdmin($request);

        $user = User::select(
            'id',
            'name',
            'email',
            'role',
            'created_at'
        )->findOrFail($id);

        return response()->json($user);
    }

    // Mengubah role pengguna
    public function updateRole(Request $request, $id)
    {
        $this->checkAdmin($request);

        $validated = $request->validate([
            'role' => 'required|in:admin,developer,seller,buyer',
        ]);

        $user = User::findOrFail($id);

        // Admin tidak boleh mengubah role akun sendiri
        if ((int) $user->id === (int) $request->user()->id) {
            return response()->json([
                'message' => 'Anda tidak dapat mengubah role akun sendiri.'
            ], 403);
        }

        $user->update([
            'role' => $validated['role']
        ]);

        $user->refresh();

        return response()->json([
            'message' => 'Role pengguna berhasil diperbarui.',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ]
        ]);
    }
}
