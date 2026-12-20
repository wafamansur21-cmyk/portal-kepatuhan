<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Temuan Keamanan - PT DevSecOps</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #111; margin: 32px; }
        h1 { font-size: 18px; margin: 0; }
        .meta { color: #555; margin: 4px 0 16px; }
        form { margin-bottom: 16px; }
        input { padding: 4px 8px; width: 260px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 6px; vertical-align: top; text-align: left; }
        th { background: #eee; }
        .desk { color: #444; margin-top: 4px; }
        @media print { form, .tombol { display: none; } body { margin: 0; } }
    </style>
</head>
<body>
    <h1>Laporan Temuan Keamanan</h1>
    <div class="meta">PT DevSecOps · dicetak {{ $dicetak->format('d M Y H:i') }} oleh {{ auth()->user()->name }}</div>

    <form method="get">
        <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari judul temuan">
        <button type="submit">Cari</button>
        <button type="button" class="tombol" onclick="window.print()">Cetak</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>#</th><th>Temuan</th><th>Aset</th><th>Tingkat</th><th>Status</th><th>Penanggung jawab</th><th>Tenggat</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($baris as $b)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    <strong>{{ $b->judul }}</strong>
                    @if ($b->deskripsi)
                        <div class="desk">{!! nl2br($b->(e(deskripsi)) !!}</div>
                    @endif
                </td>
                <td>{{ $b->aset ?? '-' }}</td>
                <td>{{ $b->tingkat->getLabel() }}</td>
                <td>{{ $b->status->getLabel() }}</td>
                <td>{{ $b->penanggung_jawab ?? '-' }}</td>
                <td>{{ $b->tenggat ? \Illuminate\Support\Carbon::parse($b->tenggat)->format('d M Y') : '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="7">Tidak ada temuan.</td></tr>
        @endforelse
        </tbody>
    </table>
</body>
</html>
