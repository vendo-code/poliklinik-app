<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Dokter</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        th { background: #f1f5f9; }
    </style>
</head>
<body>
    <h3>Laporan Data Dokter</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>No KTP</th>
                <th>Poli</th>
                <th>No HP</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dokters as $dokter)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $dokter->nama ?? $dokter->name ?? '-' }}</td>
                    <td>{{ $dokter->email ?? '-' }}</td>
                    <td>{{ $dokter->no_ktp ?? '-' }}</td>
                    <td>{{ $dokter->poli->nama_poli ?? $dokter->poli->nama ?? '-' }}</td>
                    <td>{{ $dokter->no_hp ?? '-' }}</td>
                    <td>{{ $dokter->alamat ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">Tidak ada data dokter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
