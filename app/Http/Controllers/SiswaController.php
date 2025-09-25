<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $siswas = User::where('role', 'siswa')->get();
        return view('dashboard.siswa.index', compact('siswas'));
    }

    public function edit(User $siswa)
    {
        if ($siswa->role !== 'siswa') {
            abort(403, 'Hanya data siswa yang bisa diedit');
        }
        return view('dashboard.siswa.edit', compact('siswa'));
    }

   public function update(Request $request, User $siswa)
{
    if ($siswa->role !== 'siswa') {
        abort(403, 'Hanya data siswa yang bisa diupdate');
    }

    $request->validate([
        'name'  => 'required|string',
        'email' => 'required|email|unique:users,email,' . $siswa->id,
        'password' => 'nullable|string|min:6', // password opsional
    ]);

    $data = [
        'name'  => $request->name,
        'email' => $request->email,
    ];

    // update password hanya jika diisi
    if ($request->filled('password')) {
        $data['password'] = bcrypt($request->password);
    }

    $siswa->update($data);

    return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui');
}


    public function destroy(User $siswa)
    {
        if ($siswa->role !== 'siswa') {
            abort(403, 'Hanya data siswa yang bisa dihapus');
        }

        $siswa->delete();
        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus');
    }

    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'nullable|email|unique:users,email',
        'role' => 'required|in:siswa,mentor',
        'password' => 'required|string|min:6',
    ]);

    \App\Models\User::create([
        'name' => $request->name,
        'email' => $request->email,
        'role' => $request->role,
        'password' => bcrypt($request->password), // password terenkripsi
    ]);

    return redirect()->route('siswa.index')->with('success', 'Siswa berhasil ditambahkan.');
}

public function create()
{
    return view('.dashboard.siswa.create'); // sesuaikan dengan lokasi blade
}


}
