@extends('components.layouts.app')

@section('title', 'Riwayat Pendaftaran Poli')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Riwayat Pendaftaran Poli
        </h2>
    </div>

    <div class="space-y-6">
        @forelse(($riwayatPerJadwal ?? collect()) as $idJadwal => $items)
            @php
                $firstItem = $items->first();
                $jadwal = $firstItem?->jadwal ?? $firstItem?->jadwalPeriksa ?? null;
                $dokterHeader = $jadwal?->dokter ?? $jadwal?->user ?? null;
                $poliHeader = $jadwal?->poli ?? $dokterHeader?->poli ?? null;

                $namaPoliHeader = $poliHeader?->nama_poli
                    ?? $poliHeader?->nama
                    ?? $poliHeader?->name
                    ?? '-';

                $namaDokterHeader = $dokterHeader?->nama
                    ?? $dokterHeader?->name
                    ?? $dokterHeader?->nama_dokter
                    ?? '-';

                $tglJadwalHeader = $jadwal?->tanggal
                    ?? $jadwal?->tgl_jadwal
                    ?? $jadwal?->hari
                    ?? 'Jadwal #' . $idJadwal;

                if ($jadwal?->jam_mulai && $jadwal?->jam_selesai && $jadwal?->hari) {
                    $tglJadwalHeader = $jadwal->hari . ' (' . $jadwal->jam_mulai . ' - ' . $jadwal->jam_selesai . ')';
                }
            @endphp

            <div class="card bg-base-100 shadow-md rounded-2xl border">
                <div class="px-6 py-4 bg-slate-50 border-b rounded-t-2xl flex flex-wrap items-center justify-between gap-2">
                    <div class="font-bold text-slate-800">
                        {{ $tglJadwalHeader }}
                    </div>
                    <div class="text-xs text-slate-500">
                        Poli: <span class="font-semibold text-slate-700">{{ $namaPoliHeader }}</span>
                        &bull;
                        Dokter: <span class="font-semibold text-slate-700">{{ $namaDokterHeader }}</span>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="overflow-x-auto">
                        <table class="table table-zebra w-full">
                            <thead class="bg-slate-100 text-slate-500 text-xs uppercase tracking-wider">
                                <tr>
                                    <th class="px-6 py-4">No</th>
                                    <th class="px-6 py-4">Nama Poli</th>
                                    <th class="px-6 py-4">Nama Dokter</th>
                                    <th class="px-6 py-4">Tanggal Jadwal</th>
                                    <th class="px-6 py-4">No. Antrian</th>
                                    <th class="px-6 py-4">Status Pemeriksaan</th>
                                    <th class="px-6 py-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($items as $item)
                                    @php
                                        $rowJadwal = $item->jadwal ?? $item->jadwalPeriksa ?? null;
                                        $rowDokter = $rowJadwal?->dokter ?? $rowJadwal?->user ?? null;
                                        $rowPoli = $rowJadwal?->poli ?? $rowDokter?->poli ?? null;

                                        $namaPoli = $rowPoli?->nama_poli
                                            ?? $rowPoli?->nama
                                            ?? $rowPoli?->name
                                            ?? '-';

                                        $namaDokter = $rowDokter?->nama
                                            ?? $rowDokter?->name
                                            ?? $rowDokter?->nama_dokter
                                            ?? '-';

                                        $tglJadwal = $rowJadwal?->tanggal
                                            ?? $rowJadwal?->tgl_jadwal
                                            ?? $rowJadwal?->hari
                                            ?? '-';

                                        if ($rowJadwal?->jam_mulai && $rowJadwal?->jam_selesai && $tglJadwal !== '-') {
                                            $tglJadwal = $tglJadwal . ' (' . $rowJadwal->jam_mulai . ' - ' . $rowJadwal->jam_selesai . ')';
                                        }

                                        $sudahDiperiksa = !is_null($item->periksa);
                                    @endphp
                                    <tr class="hover:bg-slate-50 transition">
                                        <td class="px-6 py-4 text-slate-500">
                                            {{ $loop->iteration }}
                                        </td>
                                        <td class="px-6 py-4 font-semibold text-slate-800">
                                            {{ $namaPoli }}
                                        </td>
                                        <td class="px-6 py-4 text-slate-600">
                                            {{ $namaDokter }}
                                        </td>
                                        <td class="px-6 py-4 text-slate-600">
                                            {{ $tglJadwal }}
                                        </td>
                                        <td class="px-6 py-4 font-semibold text-slate-700">
                                            {{ $item->no_antrian ?? '-' }}
                                        </td>
                                        <td class="px-6 py-4">
                                            @if($sudahDiperiksa)
                                                <span class="badge badge-success text-white">Sudah Diperiksa</span>
                                            @else
                                                <span class="badge badge-warning">Menunggu Pemeriksaan</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            @if($sudahDiperiksa)
                                                <a href="{{ route('pasien.riwayat.show', $item->id) }}"
                                                    class="btn btn-sm bg-blue-500 hover:bg-blue-600 text-white border-none rounded-lg px-3">
                                                    <i class="fas fa-eye"></i>
                                                    Detail
                                                </a>
                                            @else
                                                <span class="text-xs text-slate-400">Belum diperiksa</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @empty
            <div class="card bg-base-100 shadow-md rounded-2xl border">
                <div class="card-body py-14 text-center text-slate-400">
                    <div class="flex flex-col items-center justify-center gap-2">
                        <i class="fas fa-inbox text-3xl"></i>
                        <span>Belum ada riwayat pendaftaran poli</span>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
@endsection
