<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PeriksaPasienController extends Controller
{
    public function index()
    {
        $dokterId = Auth::id();

        $daftarPolis = DaftarPoli::with([
            'pasien',
            'jadwal.dokter.poli',
        ])
            ->whereDoesntHave('periksa')
            ->whereHas('jadwal', function ($q) use ($dokterId) {
                $q->where('id_dokter', $dokterId);
            })
            ->orderBy('no_antrian')
            ->get();

        $viewName = view()->exists('dokter.periksa-pasien.index')
            ? 'dokter.periksa-pasien.index'
            : 'Dokter.periksa-pasien.index';

        return view($viewName, compact('daftarPolis'));
    }

    public function store(Request $request, $id)
    {
        return $this->simpanPemeriksaan($request, (int) $id);
    }

    public function edit($id)
    {
        $dokterId = Auth::id();

        $daftarPoli = DaftarPoli::with([
            'pasien',
            'jadwal.dokter.poli',
            'periksa.detailPeriksas.obat',
        ])
            ->whereHas('jadwal', function ($q) use ($dokterId) {
                $q->where('id_dokter', $dokterId);
            })
            ->findOrFail($id);

        $obats = Obat::orderBy('nama_obat')->get();

        $viewName = view()->exists('dokter.periksa-pasien.edit')
            ? 'dokter.periksa-pasien.edit'
            : 'Dokter.periksa-pasien.edit';

        return view($viewName, compact('daftarPoli', 'obats'));
    }

    public function update(Request $request, $id)
    {
        return $this->simpanPemeriksaan($request, (int) $id);
    }

        private function simpanPemeriksaan(Request $request, int $idDaftarPoli)
    {
        $dokterId = Auth::id();

        $request->validate([
            'catatan' => 'required|string',
            'biaya_jasa' => 'nullable|numeric|min:0',
            'biaya_periksa' => 'nullable|numeric|min:0',
            'obat_ids' => 'nullable|array',
            'obat_ids.*' => 'exists:obat,id',
        ]);

        $daftarPoli = DaftarPoli::whereHas('jadwal', function ($q) use ($dokterId) {
            $q->where('id_dokter', $dokterId);
        })->findOrFail($idDaftarPoli);

        $obatIds = array_values(array_unique($request->input('obat_ids', [])));
        $totalObat = !empty($obatIds)
            ? (int) Obat::whereIn('id', $obatIds)->sum('harga')
            : 0;

        // Jika form mengirim biaya_jasa terpisah, pakai itu; kalau tidak, pakai biaya_periksa sebagai jasa dasar
        $biayaJasa = $request->filled('biaya_jasa')
            ? (int) $request->input('biaya_jasa')
            : (int) $request->input('biaya_periksa', 0);

        $totalBiaya = $biayaJasa + $totalObat;

        DB::transaction(function () use ($request, $daftarPoli, $totalBiaya, $obatIds) {
            $periksa = Periksa::updateOrCreate(
                ['id_daftar_poli' => $daftarPoli->id],
                [
                    'tgl_periksa' => now(),
                    'catatan' => $request->catatan,
                    'biaya_periksa' => $totalBiaya,
                ]
            );

            // Selalu sinkronkan detail_periksa (termasuk jika semua obat di-uncheck)
            DetailPeriksa::where('id_periksa', $periksa->id)->delete();

            foreach ($obatIds as $obatId) {
                DetailPeriksa::create([
                    'id_periksa' => $periksa->id,
                    'id_obat' => $obatId,
                ]);
            }
        });

        return redirect()
            ->route('dokter.periksa-pasien.index')
            ->with('success', 'Pemeriksaan pasien berhasil disimpan!');
    }


    public function riwayat()
    {
        $user = Auth::user();

        $riwayatPendaftaran = DaftarPoli::with([
            'pasien',
            'jadwal.dokter.poli',
            'periksa.detailPeriksas.obat',
        ])
            ->whereHas('jadwal', function ($q) use ($user) {
                $q->where('id_dokter', $user->id);
            })
            ->orderByDesc('id')
            ->get();

        $riwayatPasien = $riwayatPendaftaran
            ->filter(fn ($item) => !is_null($item->periksa))
            ->map(function ($item) {
                $periksa = $item->periksa;
                $periksa->setRelation('daftarPoli', $item);
                return $periksa;
            })
            ->values();

        $riwayatPerJadwal = $riwayatPendaftaran->groupBy('id_jadwal');

        $viewName = view()->exists('dokter.riwayat-pasien.index')
            ? 'dokter.riwayat-pasien.index'
            : 'Dokter.riwayat-pasien.index';

        return view($viewName, compact('riwayatPasien', 'riwayatPendaftaran', 'riwayatPerJadwal'));
    }

    public function detailRiwayat($id)
    {
        $user = Auth::user();
        $hasJadwalRel = method_exists(DaftarPoli::class, 'jadwal');
        $hasJadwalPeriksaRel = method_exists(DaftarPoli::class, 'jadwalPeriksa');

        $relations = ['pasien', 'periksa.detailPeriksas.obat'];
        if ($hasJadwalRel) {
            $relations[] = 'jadwal.dokter.poli';
        } elseif ($hasJadwalPeriksaRel) {
            $relations[] = 'jadwalPeriksa.dokter.poli';
        }

        $query = DaftarPoli::with($relations);

        if ($hasJadwalRel || $hasJadwalPeriksaRel) {
            $relName = $hasJadwalRel ? 'jadwal' : 'jadwalPeriksa';
            $query->whereHas($relName, function ($q) use ($user) {
                $q->where(function ($sub) use ($user) {
                    $table = $sub->getModel()->getTable();
                    $hasCondition = false;

                    foreach (['id_dokter', 'dokter_id', 'user_id'] as $col) {
                        if (Schema::hasColumn($table, $col)) {
                            if (!$hasCondition) {
                                $sub->where($col, $user->id);
                                $hasCondition = true;
                            } else {
                                $sub->orWhere($col, $user->id);
                            }
                        }
                    }
                });
            });
        }

        $daftarPoli = $query->findOrFail($id);

        abort_unless($daftarPoli->periksa, 404, 'Pemeriksaan belum tersedia.');

        $viewName = view()->exists('dokter.riwayat-pasien.show')
            ? 'dokter.riwayat-pasien.show'
            : (view()->exists('Dokter.riwayat-pasien.show')
                ? 'Dokter.riwayat-pasien.show'
                : 'pasien.riwayat.show');

                $periksa = $daftarPoli->periksa;

return view($viewName, compact('daftarPoli', 'periksa'));


        return view($viewName, compact('daftarPoli'));
    }

    public function showRiwayat($id)
{
    return $this->detailRiwayat($id);
}


    public function destroyRiwayat($id)
    {
        $dokterId = Auth::id();

        $riwayat = Periksa::with('detailPeriksas')
            ->whereHas('daftarPoli.jadwal', function ($q) use ($dokterId) {
                $q->where('id_dokter', $dokterId);
            })
            ->findOrFail($id);

        DB::transaction(function () use ($riwayat) {
            $riwayat->detailPeriksas()->delete();
            $riwayat->delete();
        });

        return redirect()
            ->route('dokter.riwayat-pasien.index')
            ->with('success', 'Riwayat pemeriksaan berhasil dihapus.');
    }
}
