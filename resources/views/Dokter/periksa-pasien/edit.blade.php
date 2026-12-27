@extends('components.layouts.app')

@section('content')
@php
    $periksa = $daftarPoli->periksa;
    $detailPeriksas = $periksa?->detailPeriksas ?? collect();
    $selectedObatIds = collect(
        old('obat_ids', $detailPeriksas->pluck('id_obat')->all())
    )->map(fn ($id) => (int) $id)->all();
@endphp


<div class="container mx-auto p-6 max-w-3xl">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-2xl font-bold">Periksa Pasien</h2>
        <a href="{{ route('dokter.periksa-pasien.index') }}"
           class="px-3.5 py-2 rounded-lg bg-slate-200 text-slate-700 text-sm font-semibold hover:bg-slate-300 transition">
            ← Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('dokter.periksa-pasien.update', $daftarPoli->id) }}" method="POST" class="bg-white rounded-xl shadow-md p-6">
        @csrf
        @method('PUT')

        <!-- Nama Pasien -->
        <div class="mb-4">
            <label class="font-semibold block mb-1">Nama Pasien</label>
            <input type="text"
                   value="{{ $daftarPoli->pasien?->nama ?? $daftarPoli->pasien?->name ?? '-' }}"
                   class="w-full border-2 rounded-lg p-2 bg-gray-100"
                   disabled>
        </div>

        <!-- Keluhan -->
        <div class="mb-4">
            <label class="font-semibold block mb-1">Keluhan</label>
            <textarea class="w-full border-2 rounded-lg p-2 bg-gray-100" rows="2" disabled>{{ $daftarPoli->keluhan }}</textarea>
        </div>

        <!-- Catatan / Pemeriksaan -->
        <div class="mb-4">
            <label class="font-semibold block mb-1">Catatan / Pemeriksaan</label>
            <textarea name="catatan"
                      class="w-full border-2 rounded-lg p-2 @error('catatan') border-red-400 @enderror"
                      rows="3"
                      placeholder="Masukkan catatan pemeriksaan..."
                      required>{{ old('catatan', $periksa?->catatan) }}</textarea>
            @error('catatan')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Pilihan Obat -->
        <div class="mb-4">
            <label class="font-semibold block mb-1">Obat yang Diberikan</label>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-60 overflow-y-auto border-2 rounded-lg p-3 bg-slate-50">
                @forelse($obats as $obat)
                    <label class="flex items-start gap-2 text-sm text-slate-700 cursor-pointer bg-white border border-slate-200 rounded-lg p-2.5 hover:border-blue-400 transition">
                        <input type="checkbox"
                               name="obat_ids[]"
                               value="{{ $obat->id }}"
                               @checked(in_array((int) $obat->id, $selectedObatIds, true))
                               class="mt-0.5 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="leading-snug">
                            <span class="font-medium text-slate-900">{{ $obat->nama_obat }}</span>
                            @if(!empty($obat->kemasan))
                                <span class="text-slate-500">({{ $obat->kemasan }})</span>
                            @endif
                            <span class="block text-xs text-slate-600">
                                Rp {{ number_format($obat->harga, 0, ',', '.') }}
                            </span>
                        </span>
                    </label>
                @empty
                    <p class="text-sm text-slate-500 col-span-2">Belum ada data obat di master data.</p>
                @endforelse
            </div>
            @error('obat_ids')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
            @error('obat_ids.*')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Biaya Periksa -->
        <div class="mb-6">
            <label class="font-semibold block mb-1">Biaya Periksa</label>
            <input type="number"
                   name="biaya_periksa"
                   value="{{ old('biaya_periksa', $periksa?->biaya_periksa ?? 150000) }}"
                   min="0"
                   step="1"
                   class="w-full border-2 rounded-lg p-2 @error('biaya_periksa') border-red-400 @enderror"
                   required>
            @error('biaya_periksa')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="bg-blue-600 text-white px-5 py-2.5 rounded-lg font-semibold hover:bg-blue-700 transition">
            Simpan Pemeriksaan
        </button>
    </form>
</div>
@endsection
