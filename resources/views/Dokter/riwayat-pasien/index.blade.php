@extends('components.layouts.app')

@section('title', 'Riwayat Pasien')

@section('content')

    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Riwayat Pasien
        </h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success mb-4 rounded-xl">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="card bg-base-100 shadow-md rounded-2xl border">
        <div class="card-body p-0">

            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">

                    <thead class="bg-slate-100 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4">No</th>
                            <th class="px-6 py-4">No Antrian</th>
                            <th class="px-6 py-4">Nama Pasien</th>
                            <th class="px-6 py-4">Keluhan</th>
                            <th class="px-6 py-4">Tanggal Periksa</th>
                            <th class="px-6 py-4">Biaya</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($riwayatPasien as $riwayat)
                        <tr class="hover:bg-slate-50 transition">

                            <td class="px-6 py-4 text-slate-500">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-6 py-4 text-slate-500">
                                {{ $riwayat->daftarPoli?->no_antrian ?? '-' }}
                            </td>

                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ $riwayat->daftarPoli?->pasien?->nama ?? $riwayat->daftarPoli?->pasien?->name ?? '-' }}
                            </td>

                            <td class="px-6 py-4 text-slate-500">
                                {{ $riwayat->daftarPoli?->keluhan ?? '-' }}
                            </td>

                            <td class="px-6 py-4 text-slate-500">
                                {{ $riwayat->tgl_periksa ? \Carbon\Carbon::parse($riwayat->tgl_periksa)->format('d/m/Y') : '-' }}
                            </td>

                            <td class="px-6 py-4 text-slate-500">
                                Rp {{ number_format($riwayat->biaya_periksa ?? 0, 0, ',', '.') }}
                            </td>

                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center justify-end gap-2">
                                    <a href="{{ route('dokter.riwayat-pasien.show', $riwayat->id) }}"
                                        class="btn btn-sm bg-blue-500 hover:bg-blue-600 text-white border-none rounded-lg px-3">
                                        <i class="fas fa-eye"></i>
                                        Detail
                                    </a>

                                    <form action="{{ route('dokter.riwayat-pasien.destroy', $riwayat->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus riwayat pasien ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="btn btn-sm bg-red-500 hover:bg-red-600 text-white border-none rounded-lg px-3">
                                            <i class="fas fa-trash"></i>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-14 text-slate-400">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <i class="fas fa-inbox text-3xl"></i>
                                    <span>Belum ada riwayat pemeriksaan</span>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

@endsection
