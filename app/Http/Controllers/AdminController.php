<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; // Diperlukan untuk hashing password

class AdminController extends Controller
{
    /**
     * Menampilkan daftar Admin/Petugas.
     */
    public function index()
    {
        $admins = Admin::latest()->paginate(10);
        return view('admin.index', compact('admins'));
    }

    /**
     * Menampilkan form tambah Admin baru.
     */
    public function create()
    {
        return view('admin.create');
    }

    /**
     * Menyimpan data Admin baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|max:100',
            'username' => 'required|unique:admin,username|max:50',
            'password' => 'required|min:6|confirmed', // 'confirmed' butuh field password_confirmation
            'level' => 'required|in:admin,petugas',
        ]);

        $data = $request->except('password', 'password_confirmation');
        $data['password'] = Hash::make($request->password); // Hashing password
        $data['id_admin'] = (string) \Illuminate\Support\Str::uuid(); // Generate UUID jika diperlukan

        Admin::create($data);
        return redirect()->route('admin.index')->with('success', 'Data Admin berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit Admin.
     */
    public function edit(Admin $admin)
    {
        return view('admin.edit', compact('admin'));
    }

    /**
     * Memperbarui data Admin di database.
     */
    public function update(Request $request, Admin $admin)
    {
        $request->validate([
            'nama' => 'required|max:100',
            // Abaikan username unik untuk data yang sedang diedit
            'username' => 'required|max:50|unique:admin,username,' . $admin->id_admin . ',id_admin',
            'level' => 'required|in:admin,petugas',
            'password' => 'nullable|min:6|confirmed', // Password opsional saat update
        ]);

        $data = $request->except('password', 'password_confirmation');

        // HASHING password jika field password diisi
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        } else {
            // Hapus field password dari data jika kosong agar tidak menimpa password lama
            unset($data['password']);
        }

        $admin->update($data);
        return redirect()->route('admin.index')->with('success', 'Data Admin berhasil diperbarui.');
    }

    /**
     * Menghapus data Admin dari database.
     */
    public function destroy(Admin $admin)
    {
        $admin->delete();
        return redirect()->route('admin.index')->with('success', 'Data Admin berhasil dihapus.');
    }
}
