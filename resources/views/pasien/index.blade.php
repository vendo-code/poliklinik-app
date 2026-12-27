@extends('components.layouts.app')

@section('title', 'Riwayat Pendaftaran Poli')

@section('content')
    @php
        $daftarRiwayat = $riwayatPendaftaran ?? collect();
    @endphp

    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Riwayat Pendaftaran Poli
        </h2>
    </div>

    <div class="bg-white shadow-sm rounded-2xl border border-slate-200 overflow-hidden">
        @if($daftarRiwayat->isEmpty())
            <div class="py-14 text-center text-slate-400">
                Belum ada riwayat pendaftaran poli
            </div>
        @else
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
                        @foreach($daftarRiwayat as $item)
                            @php
                                $jadwal = $item->jadwal ?? $item->jadwalPeriksa ?? null;
                                $dokter = $jadwal?->dokter ?? null;
                                $poli = $dokter?->poli ?? $jadwal?->poli ?? null;

                                $namaPoli = $poli?->nama_poli ?? $poli?->nama ?? '-';
                                $namaDokter = $dokter?->nama ?? $dokter?->name ?? '-';

                                $tglJadwal = $jadwal?->tanggal ?? $jadwal?->tgl_jadwal ?? $jadwal?->hari ?? '-';
                                if ($jadwal?->jam_mulai && $jadwal?->jam_selesai && $tglJadwal !== '-') {
                                    $tglJadwal .= ' (' . $jadwal->jam_mulai . ' - ' . $jadwal->jam_selesai . ')';
                                }

                                $sudahDiperiksa = !is_null($item->periksa);
                            @endphp
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-4 text-slate-500">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 font-semibold text-slate-800">{{ $namaPoli }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $namaDokter }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $tglJadwal }}</td>
                                <td class="px-6 py-4 font-semibold text-slate-700">{{ $item->no_antrian ?? '-' }}</td>
                                <td class="px-6 py-4">
                                    @if($sudahDiperiksa)
                                        <span class="badge badge-success text-white">Sudah Diperiksa</span>
                                    @else
                                        <span class="badge badge-warning text-slate-900">Menunggu Pemeriksaan</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @if($sudahDiperiksa)
                                        <a href="{{ route('pasien.riwayat.show', $item->id) }}"
                                           class="btn btn-sm bg-blue-500 hover:bg-blue-600 text-white border-none rounded-lg px-3">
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
        @endif
    </div>
@endsection
