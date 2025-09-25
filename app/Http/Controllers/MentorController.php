<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Absen;

class MentorController extends Controller
{
   // index.blade.php → daftar semua siswa
public function absensIndex()
{
    $siswa = User::where('role', 'siswa')->get();
    return view('dashboard.absens.index', compact('siswa'));
}

// detail.blade.php → riwayat absen per siswa
public function detailAbsen($id)
{
    $siswa = User::where('role', 'siswa')->findOrFail($id);
    $absens = Absen::where('user_id', $id)->orderBy('tanggal', 'desc')->get();

    return view('dashboard.absens.detail', compact('siswa', 'absens'));
}

}
