@extends('components.layouts.app')

@section('title', 'Detail Pemeriksaan')

@section('content')

    @php
        $periksa = $daftarPoli->periksa;
        $jadwal = $daftarPoli->jadwalPeriksa ?? $daftarPoli->jadwal;
        $dokter = $jadwal?->dokter;
        $poli = $dokter?->poli ?? $jadwal?->poli;
        $details = $periksa?->detailPeriksas ?? collect();
    @endphp

    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('pasien.riwayat.index') }}"
            class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200 transition">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h2 class="text-2xl font-bold text-slate-800">
            Detail Hasil Pemeriksaan
        </h2>
    </div>

    <div class="w-full flex flex-col gap-5">

        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h3 class="font-bold text-slate-800">Informasi Pendaftaran</h3>
                </div>
                <div class="px-6 py-5 flex flex-col gap-3 text-sm">
                    <div class="flex gap-2">
                        <span class="w-36 text-slate-500 font-medium">Poli</span>
                        <span class="text-slate-800 font-semibold">
                            {{ $poli?->nama_poli ?? $poli?->nama ?? '-' }}
                        </span>
                    </div>
                    <div class="flex gap-2">
                        <span class="w-36 text-slate-500 font-medium">Dokter</span>
                        <span class="text-slate-800">
                            {{ $dokter?->nama ?? $dokter?->name ?? '-' }}
                        </span>
                    </div>
                    <div class="flex gap-2">
                        <span class="w-36 text-slate-500 font-medium">No. Antrian</span>
                        <span class="text-slate-800">
                            {{ $daftarPoli->no_antrian ?? '-' }}
                        </span>
                    </div>
                    <div class="flex gap-2">
                        <span class="w-36 text-slate-500 font-medium">Keluhan</span>
                        <span class="text-slate-800">
                            {{ $daftarPoli->keluhan ?? '-' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h3 class="font-bold text-slate-800">Catatan Dokter, Obat & Total Biaya</h3>
                </div>
                <div class="px-6 py-5 flex flex-col gap-4 text-sm">
                    <div>
                        <div class="text-slate-500 font-medium mb-1">Catatan Dokter</div>
                        <div class="text-slate-800 bg-slate-50 p-3 rounded-xl border border-slate-100">
                            {{ $periksa?->catatan ?? '-' }}
                        </div>
                    </div>

                    <div>
                        <div class="text-slate-500 font-medium mb-1">Daftar Obat</div>
                        @if($details->count() > 0)
                            <ul class="list-disc pl-5 text-slate-800 space-y-1">
                                @foreach($details as $detail)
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
                            <div class="text-slate-400">Tidak ada obat yang diberikan.</div>
                        @endif
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-slate-500 font-medium">Total Biaya</span>
                        <span class="text-lg font-bold text-slate-800">
                            Rp {{ number_format($periksa?->biaya_periksa ?? 0, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection
