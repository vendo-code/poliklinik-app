@extends('components.layouts.app')

@section('title', 'Pendaftaran Poli')

@section('content')
<div class="w-full max-w-6xl mx-auto px-4 py-6">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Pendaftaran Poli</h2>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white p-6 rounded-xl shadow-md mb-8">
        <form action="{{ route('pasien.daftar-poli.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="font-semibold block mb-1 text-gray-700">Nomor Rekam Medis</label>
                <input type="text"
                       value="{{ Auth::user()->no_rm ?? '202610-001' }}"
                       class="w-full border border-gray-300 rounded-lg p-2.5 bg-gray-100"
                       disabled>
            </div>

            <div class="mb-4">
                <label for="poliSelect" class="font-semibold block mb-1 text-gray-700">Pilih Poli</label>
                <select id="poliSelect" class="w-full border border-gray-300 rounded-lg p-2.5 bg-white">
                    <option value="">-- Semua Poli --</option>
                    @foreach($polis as $poli)
                        <option value="{{ $poli->id }}" @selected(old('id_poli') == $poli->id)>
                            {{ $poli->nama_poli }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label for="jadwalSelect" class="font-semibold block mb-1 text-gray-700">Pilih Jadwal Periksa</label>
                <select name="id_jadwal" id="jadwalSelect" class="w-full border border-gray-300 rounded-lg p-2.5 bg-white" required>
                    <option value="">-- Pilih Jadwal --</option>
                    @foreach($jadwals as $jadwal)
                        @php
                            $poliId = $jadwal->id_poli ?? $jadwal->poli?->id ?? $jadwal->dokter?->poli?->id;
                            $namaPoli = $jadwal->poli?->nama_poli ?? $jadwal->dokter?->poli?->nama_poli ?? '-';
                            $namaDokter = $jadwal->dokter?->nama ?? $jadwal->dokter?->name ?? '-';
                        @endphp
                        <option value="{{ $jadwal->id }}"
                                data-poli-id="{{ $poliId }}"
                                @selected(old('id_jadwal') == $jadwal->id)>
                            {{ $namaPoli }} | {{ $jadwal->hari }} | {{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }} | {{ $namaDokter }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label for="keluhan" class="font-semibold block mb-1 text-gray-700">Keluhan</label>
                <textarea id="keluhan"
                          name="keluhan"
                          class="w-full border border-gray-300 rounded-lg p-2.5"
                          rows="3"
                          placeholder="Tuliskan keluhan Anda..."
                          required>{{ old('keluhan') }}</textarea>
            </div>

            <button type="submit"
                    class="bg-blue-600 text-white px-5 py-2.5 rounded-lg font-semibold hover:bg-blue-700 transition">
                Daftar
            </button>
        </form>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-md">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-xl font-bold text-gray-800">Riwayat Pendaftaran Poli</h3>
            <a href="{{ route('pasien.riwayat.index') }}" class="text-sm font-medium text-blue-600 hover:underline">
                Riwayat Lengkap
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse border border-gray-200 text-left">
                <thead>
                    <tr class="bg-gray-100 text-gray-700">
                        <th class="border border-gray-200 p-3 text-center">No</th>
                        <th class="border border-gray-200 p-3">Poli</th>
                        <th class="border border-gray-200 p-3">Dokter</th>
                        <th class="border border-gray-200 p-3">Hari / Jam</th>
                        <th class="border border-gray-200 p-3 text-center">Antrean</th>
                        <th class="border border-gray-200 p-3 text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($daftarPolis as $index => $dp)
                        @php
                            $jadwal = $dp->jadwal;
                            $poli = $jadwal?->poli ?? $jadwal?->dokter?->poli;
                            $dokter = $jadwal?->dokter;
                            $namaDokter = $dokter?->nama ?? $dokter?->name ?? '-';
                        @endphp
                        <tr>
                            <td class="border border-gray-200 p-3 text-center">{{ $index + 1 }}</td>
                            <td class="border border-gray-200 p-3">{{ $poli?->nama_poli ?? '-' }}</td>
                            <td class="border border-gray-200 p-3">{{ $namaDokter }}</td>
                            <td class="border border-gray-200 p-3">
                                @if($jadwal)
                                    {{ $jadwal->hari }} ({{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }})
                                @else
                                    -
                                @endif
                            </td>
                            <td class="border border-gray-200 p-3 text-center font-bold text-blue-600">
                                {{ $dp->no_antrian ?? '-' }}
                            </td>
                            <td class="border border-gray-200 p-3 text-center">
                                @if($dp->periksa)
                                    <span class="px-2 py-1 rounded text-sm bg-green-100 text-green-800 font-medium">
                                        Sudah Diperiksa
                                    </span>
                                @else
                                    <span class="px-2 py-1 rounded text-sm bg-yellow-100 text-yellow-800 font-medium">
                                        Menunggu
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center p-4 text-gray-500">
                                Belum ada riwayat pendaftaran poli.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const poliSelect = document.getElementById('poliSelect');
    const jadwalSelect = document.getElementById('jadwalSelect');
    if (!poliSelect || !jadwalSelect) return;

    function filterJadwal() {
        const selectedPoli = poliSelect.value;
        const options = jadwalSelect.querySelectorAll('option[data-poli-id]');

        options.forEach(opt => {
            const match = !selectedPoli || opt.dataset.poliId === selectedPoli;
            opt.hidden = !match;
            opt.disabled = !match;
        });

        const currentSelected = jadwalSelect.selectedOptions[0];
        if (currentSelected && currentSelected.disabled) {
            jadwalSelect.value = '';
        }
    }

    poliSelect.addEventListener('change', filterJadwal);
    filterJadwal();
});
</script>
@endsection
