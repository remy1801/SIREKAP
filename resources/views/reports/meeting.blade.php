<!DOCTYPE html>
<html lang="id">
<head>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h1, h2 { margin-bottom: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        td, th { border: 1px solid #aaa; padding: 6px; }
        .section { margin-top: 25px; }
    </style>
</head>
<body>

    {{-- UNDANGAN --}}
    <h2>Undangan Rapat</h2>
    <p><strong>Judul:</strong> {{ $meeting->judul }}</p>
    <p><strong>Waktu:</strong> {{ $meeting->tanggal }} {{ $meeting->jam }}</p>
    <p><strong>Tempat:</strong> {{ $meeting->tempat }}</p>

    <div class="section">
        <h2>Rekap Absensi</h2>
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>Status</th>
                    <th>Waktu Hadir</th>
                </tr>
            </thead>
            <tbody>
                @foreach($attendances as $att)
                <tr>
                    <td>{{ $att->user->nama }}</td>
                    <td>{{ $att->user->jabatan ?? '-' }}</td>
                    <td>{{ ucfirst($att->status) }}</td>
                    <td>{{ $att->waktu_hadir }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <h2>Notulensi</h2>
        <div style="white-space: pre-line;">
            {{ $notulen ?? 'Belum diisi' }}
        </div>
    </div>

    <div class="section">
        <h2>Dokumentasi</h2>

        @if($dokumentasi && count($dokumentasi))
            @foreach($dokumentasi as $foto)
                <img src="{{ public_path('storage/'.$foto) }}" 
                     style="width: 100%; margin-bottom:15px;">
            @endforeach
        @else
            <p>Tidak ada dokumentasi.</p>
        @endif
    </div>

</body>
</html>
