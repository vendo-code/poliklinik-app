@extends('components.layouts.app')

@section('title', 'Detail Riwayat Pasien')

@section('content')

    {{-- Header --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('dokter.riwayat-pasien.index') }}"
            class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200 transition">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h2 class="text-2xl font-bold text-slate-800">
            Detail Riwayat Pasien
        </h2>
    </div>

    <div class="w-full flex flex-col gap-5">

        {{-- Informasi Pasien --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">

                <div class="px-6 py-4 border-b border-slate-200">
                    <h3 class="font-bold text-slate-800">Informasi Pasien</h3>
                </div>

                <div class="px-6 py-5 flex flex-col gap-3 text-sm">
                    <div class="flex gap-2">
                        <span class="w-36 text-slate-500 font-medium">Nama Pasien</span>
                        <span class="text-slate-800 font-semibold">
                            {{ $periksa->daftarPoli?->pasien?->nama ?? $periksa->daftarPoli?->pasien?->name ?? '-' }}
                        </span>
                    </div>

                    <div class="flex gap-2">
                        <span class="w-36 text-slate-500 font-medium">No. Antrian</span>
                        <span class="text-slate-800">
                            {{ $periksa->daftarPoli?->no_antrian ?? '-' }}
                        </span>
                    </div>

                    <div class="flex gap-2">
                        <span class="w-36 text-slate-500 font-medium">Keluhan</span>
                        <span class="text-slate-800">
                            {{ $periksa->daftarPoli?->keluhan ?? '-' }}
                        </span>
                    </div>

                                      <div class="flex gap-2">
                        <span class="w-36 text-slate-500 font-medium">Poli</span>
                        <span class="text-slate-800">
                            {{ $periksa->daftarPoli?->jadwalPeriksa?->dokter?->poli?->nama_poli
                               ?? $periksa->daftarPoli?->jadwalPeriksa?->dokter?->poli?->nama
                               ?? $periksa->daftarPoli?->jadwalPeriksa?->poli?->nama_poli
                               ?? '-' }}
                        </span>
                    </div>

                    <div class="flex gap-2">
                        <span class="w-36 text-slate-500 font-medium">Dokter</span>
                        <span class="text-slate-800">
                            {{ $periksa->daftarPoli?->jadwalPeriksa?->dokter?->nama
                               ?? $periksa->daftarPoli?->jadwalPeriksa?->dokter?->name
                               ?? '-' }}
                        </span>
                    </div>

                </div>

            </div>
        </div>

        {{-- Hasil Pemeriksaan, Obat & Biaya --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">

                <div class="px-6 py-4 border-b border-slate-200">
                    <h3 class="font-bold text-slate-800">Hasil Pemeriksaan & Obat</h3>
                </div>

                <div class="px-6 py-5 flex flex-col gap-4 text-sm">
                    <div class="flex gap-2">
                        <span class="w-36 text-slate-500 font-medium">Tanggal Periksa</span>
                        <span class="text-slate-800">
                            {{ $periksa->tgl_periksa ? \Carbon\Carbon::parse($periksa->tgl_periksa)->format('d/m/Y H:i') : '-' }}
                        </span>
                    </div>

                    <div class="flex gap-2">
                        <span class="w-36 text-slate-500 font-medium">Catatan</span>
                        <span class="text-slate-800">
                            {{ $periksa->catatan ?? '-' }}
                        </span>
                    </div>

                    <div class="flex gap-2">
                        <span class="w-36 text-slate-500 font-medium">Biaya Periksa</span>
                        <span class="text-slate-800 font-semibold">
                            Rp {{ number_format($periksa->biaya_periksa ?? 0, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex flex-col gap-2 pt-2 border-t border-slate-100">
                        <span class="text-slate-500 font-medium">Obat Diberikan</span>
                        @if($periksa->detailPeriksas && $periksa->detailPeriksas->count() > 0)
                            <ul class="list-disc pl-5 text-slate-800 space-y-1">
                                @foreach($periksa->detailPeriksas as $detail)
                                    <li>
                                        {{ $detail->obat?->nama_obat ?? $detail->obat?->nama ?? '-' }}
                                        @if(!empty($detail->obat?->harga))
                                            <span class="text-slate-500">
                                                (Rp {{ number_format($detail->obat->harga, 0, ',', '.') }})
                                            </span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <span class="text-slate-400">Tidak ada obat yang dicatat.</span>
                        @endif
                    </div>
                </div>

            </div>
        </div>

    </div>

@endsection
