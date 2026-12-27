<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Obat</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        th { background: #f1f5f9; }
    </style>
</head>
<body>
    <h3>Laporan Data Obat</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Obat</th>
                <th>Kemasan</th>
                <th>Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse($obats as $obat)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $obat->nama_obat ?? $obat->nama ?? '-' }}</td>
                    <td>{{ $obat->kemasan ?? '-' }}</td>
                    <td>Rp {{ number_format($obat->harga ?? 0, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Tidak ada data obat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
