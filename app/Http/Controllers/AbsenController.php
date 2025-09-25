<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absen;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AbsenController extends Controller
{
    public function index()
    {
        // ambil riwayat absen user yang login
        $absens = Absen::where('user_id', Auth::id())
                    ->orderBy('tanggal', 'desc')
                    ->get();

        return view('dashboard.siswa', compact('absens'));
    }
    public function inputAbsen()
{
    // ambil riwayat absen user yang login
    $absens = Absen::where('user_id', Auth::id())
                ->orderBy('tanggal', 'desc')
                ->get();

    // panggil view dashboard/inputabsen/index.blade.php
    return view('inputabsen.index', compact('absens'));
}


    public function absenMasuk(Request $request)
    {
        $kantorLat = -7.845942390970147;
        $kantorLng = 110.36100721501431;

        $lat = $request->latitude;
        $lng = $request->longitude;

        // cek jarak
        $jarak = $this->haversine($kantorLat, $kantorLng, $lat, $lng);

        $lokasi = $jarak <= 2 ? 'KANTOR' : 'DILUAR KANTOR';

        // cek apakah sudah absen hari ini
        $sudahAbsen = Absen::where('user_id', Auth::id())
                        ->whereDate('tanggal', Carbon::today())
                        ->first();

        if ($sudahAbsen) {
            return back()->with('error', 'Anda sudah absen hari ini.');
        }

        Absen::create([
            'user_id' => Auth::id(),
            'tanggal' => Carbon::today()->format('Y-m-d'),
            'shift' => $request->shift,  // ambil dari form
            'jam_masuk' => Carbon::now()->format('H:i'),
            'lokasi' => $lokasi,
        ]);

        return back()->with('success', 'Absen masuk berhasil.');
    }

    public function absenPulang($id)
    {
        $absen = Absen::findOrFail($id);

        if ($absen->jam_keluar) {
            return back()->with('error', 'Anda sudah absen pulang.');
        }

        $absen->update([
            'jam_keluar' => Carbon::now()->format('H:i'),
        ]);

        return back()->with('success', 'Absen pulang berhasil.');
    }

    private function haversine($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // KM

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat/2) * sin($dLat/2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon/2) * sin($dLon/2);

        $c = 2 * atan2(sqrt($a), sqrt(1-$a));

        return $earthRadius * $c;
    }
}

