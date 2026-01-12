<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Rapat - {{ $meeting->judul }}</title>

    <style>
        body {
            font-family: "Times New Roman", serif;
            font-size: 12pt;
            line-height: 1.4;
            padding: 30px;
        }

        .center { text-align: center; }

        /* PAGE BREAK */
        .page-break { page-break-before: always; }

        /* COVER */
        .cover-title {
            font-size: 30px;
            margin-top: 20px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .cover-sub {
            margin-top: 12px;
            font-size: 16px;
            color: #444;
        }
        .logo {
            width: 120px;
            margin-bottom: 15px;
        }

        /* SECTION TITLE */
        .section-title {
            border-bottom: 2px solid #ccc;
            padding-bottom: 6px;
            margin-bottom: 12px;
            font-size: 20px;
            text-transform: uppercase;
            font-weight: bold;
        }

        /* TABLE GLOBAL (ABSENSI & LAINNYA) */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }
        th {
            background: #f3f3f3;
            border: 1px solid #444;
            padding: 6px;
            font-size: 11pt;
        }
        td {
            border: 1px solid #444;
            padding: 6px;
            font-size: 11pt;
        }

        /* REMOVE BORDER FOR UNDANGAN TABLE */
        .no-border-table td,
        .no-border-table th,
        .no-border-table tr,
        .no-border-table {
            border: none !important;
        }

        /* FOTO GALERI (3 kolom) */
        .gallery {
            display: block;
            margin-top: 10px;
        }
        .gallery-item {
            width: 32%;
            display: inline-block;
            vertical-align: top;
            margin-right: 1%;
            margin-bottom: 10px;
        }
        .gallery-item:nth-child(3n) { margin-right: 0; }
        .gallery-item img {
            width: 100%;
            height: 160px;
            object-fit: cover;
            border: 1px solid #ddd;
            padding: 3px;
        }

        .muted { color: #666; font-size: 10pt; }
    </style>
</head>
<body>

    <!-- ================= COVER PAGE ================= -->
    <div class="center" style="margin-top: 120px;">
        <img src="{{ public_path('logo_pta.png') }}" class="logo">

        <div class="cover-title">Laporan Rapat</div>

        <h2 style="margin-top: 30px; font-size: 26px;">
            {{ $meeting->judul }}
        </h2>

        <div class="cover-sub">
            <div><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($meeting->tanggal)->locale('id')->translatedFormat('d F Y') }}</div>
            <div><strong>Tempat:</strong> {{ $meeting->tempat }}</div>
        </div>
    </div>

    <div class="page-break"></div>


    <!-- ================= UNDANGAN RAPAT ================= -->
    <div class="section">
        <div class="section-title">Undangan Rapat</div>

        <div class="no-border-table">
            @includeIf('meetings.invitation_template', [
                'meeting' => $meeting,
                'noBorder' => true
            ])
        </div>
    </div>

    <div class="page-break"></div>


    <!-- ================= REKAP ABSENSI ================= -->
    <div class="section">
        <div class="section-title">Rekap Absensi</div>

        <table>
            <thead>
                <tr>
                    <th style="width:5%;">#</th>
                    <th>Nama</th>
                    <th>NIP / Identitas</th>
                    <th>Waktu Hadir</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $index => $a)
                    <tr>
                        <td class="center">{{ $index + 1 }}</td>
                        <td>{{ $a->user->nama ?? $a->name ?? '-' }}</td>
                        <td>{{ $a->user->nip ?? '-' }}</td>
                        <td>
                            {{ optional($a->waktu_hadir)->format('d-m-Y H:i') ?? '-' }}
                        </td>
                        <td>{{ ucfirst($a->status ?? '-') }}</td>
                        <td>{{ $a->keterangan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="center">Belum ada data absensi</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="page-break"></div>


    <!-- ================= NOTULENSI ================= -->
    <div class="section">
        <div class="section-title">Notulensi Rapat</div>

        <div class="no-border-table">
            @includeIf('meetings.notulensi-pdf', [
                'meeting' => $meeting,
                'minutes' => $minutes,
                'notulis' => $notulis,
                'sign' => $sign,
                'noBorder' => true
            ])
        </div>

        {{-- @if($minutes && ($minutes->ringkasan ?? false))
            <div style="white-space: pre-wrap; font-size: 12pt;">
                {!! nl2br(e($minutes->ringkasan)) !!}
            </div>
        @else
            <p class="muted">Belum ada notulensi yang tersimpan.</p>
        @endif

        @if($minutes && ($minutes->file_path ?? false))
            <p class="small">Lampiran notulensi: {{ $minutes->file_path }}</p>
        @endif --}}
    </div>

    <div class="page-break"></div>


    <!-- ================= DOKUMENTASI ================= -->
    <div class="section">
        <div class="section-title">Dokumentasi Foto</div>

        @if($photos->count() === 0)
            <p class="muted">Tidak ada foto dokumentasi.</p>
        @else
            <div class="gallery">
                @foreach($photos as $photo)
                    @php
                        $imgPath = public_path('storage/' . ltrim($photo->filename, '/'));
                        if (!file_exists($imgPath)) {
                            try {
                                $diskPath = Storage::disk('public')->path($photo->filename);
                                if (file_exists($diskPath)) $imgPath = $diskPath;
                            } catch (\Throwable $e) {}
                        }
                    @endphp

                    <div class="gallery-item">
                        @if(file_exists($imgPath))
                            <img src="{{ $imgPath }}" alt="Foto rapat">
                        @else
                            <div class="muted">Foto tidak ditemukan</div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</body>
</html>
