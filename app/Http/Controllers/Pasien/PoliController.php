<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PoliController extends Controller
{
    public function dashboard()
    {
        return view('pasien.dashboard');
    }

       public function index()
    {
        $polis = Poli::all();
        $jadwals = JadwalPeriksa::with('dokter.poli')
            ->where('aktif', 'Y')
            ->get();

        $daftarPolis = DaftarPoli::where('id_pasien', Auth::id())
            ->with(['jadwal.dokter.poli', 'periksa'])
            ->latest('id')
            ->get();

        return view('pasien.daftar', compact('polis', 'jadwals', 'daftarPolis'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'id_jadwal' => 'required|exists:jadwal_periksa,id',
            'keluhan' => 'required|string',
        ]);

        $daftar = DB::transaction(function () use ($request) {
            $lastAntrian = DaftarPoli::where('id_jadwal', $request->id_jadwal)
                ->lockForUpdate()
                ->max('no_antrian') ?? 0;

            return DaftarPoli::create([
                'id_pasien' => Auth::id(),
                'id_jadwal' => $request->id_jadwal,
                'keluhan' => $request->keluhan,
                'no_antrian' => $lastAntrian + 1,
            ]);
        });

        return redirect()
            ->route('pasien.daftar-poli.index')
            ->with('success', 'Berhasil mendaftar poli! No. Antrian Anda: ' . $daftar->no_antrian);
    }

    public function riwayat()
    {
        $riwayatPendaftaran = DaftarPoli::with([
            'jadwal.dokter.poli',
            'periksa.detailPeriksas.obat',
        ])
            ->where('id_pasien', Auth::id())
            ->orderByDesc('id')
            ->get();

        return view('pasien.riwayat.index', [
            'riwayatPendaftaran' => $riwayatPendaftaran,
            'riwayatPerJadwal' => $riwayatPendaftaran->groupBy('id_jadwal'),
        ]);
    }

    public function detailRiwayat($id)
    {
        $daftarPoli = DaftarPoli::with([
            'jadwal.dokter.poli',
            'periksa.detailPeriksas.obat',
        ])
            ->where('id_pasien', Auth::id())
            ->findOrFail($id);

        abort_unless($daftarPoli->periksa, 404, 'Pemeriksaan belum tersedia.');

        return view('pasien.riwayat.show', compact('daftarPoli'));
    }
}
