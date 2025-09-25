<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Izin;
use Illuminate\Support\Facades\Auth;

class IzinController extends Controller
{
    public function index()
    {
        $izins = Izin::where('user_id', Auth::id())
                    ->orderBy('created_at', 'desc')
                    ->get();
        return view('dashboard.izin.index', compact('izins'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'durasi' => 'required',
            'tanggal_mulai' => 'required|date',
            'jenis' => 'required',
            'keterangan' => 'nullable|string',
        ]);

        Izin::create([
            'user_id' => Auth::id(),
            'durasi' => $request->durasi,
            'tanggal_mulai' => $request->tanggal_mulai,
            'jenis' => $request->jenis,
            'keterangan' => $request->keterangan,
        ]);

        return back()->with('success', 'Pengajuan izin berhasil dikirim.');
    }

     public function setujui($id)
    {
        $izin = Izin::findOrFail($id);
        $izin->update(['status' => 'Disetujui']);
        return back()->with('success', 'Pengajuan disetujui.');
    }

    public function tolak($id)
    {
        $izin = Izin::findOrFail($id);
        $izin->update(['status' => 'Ditolak']);
        return back()->with('success', 'Pengajuan ditolak.');
    }

    public function izinMentor()
{
    $izins = Izin::with('user')->orderBy('tanggal_mulai', 'desc')->get();
    return view('dashboard.izin.izinmentor', compact('izins'));

}


}
