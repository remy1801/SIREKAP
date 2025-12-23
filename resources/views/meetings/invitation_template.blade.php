<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Undangan Rapat</title>

    <style>
        body {
            font-family: "Times New Roman", serif;
            line-height: 1.25;
            padding: 30px;
            font-size: 12pt;
        }

        .kop-container {
            width: 100%;
            text-align: center;
            margin-bottom: 3px;
        }

        .kop-table {
            width: 100%;
            border-collapse: collapse;
        }

        .kop-table td {
            vertical-align: middle;
        }

        .kop-logo {
            width: 90px;
        }

        .kop-title {
            text-align: center;
            font-size: 15pt;
            font-weight: bold;
            line-height: 1;
            margin-top: 0;
            margin-bottom: 0;
            white-space: nowrap;
        }

        .kop-subtitle {
            text-align: center;
            font-size: 10pt;
            line-height: 1.1;
            margin-top: 2px;
        }

        .garis-tebal {
            border-top: 3px solid #000;
            margin-top: 4px;
        }

        .garis-tipis {
            border-top: 1px solid #000;
            margin-top: 1px;
            margin-bottom: 10px;
        }

        .indent-table td {
            padding: 1px 0;
            font-size: 12pt;
        }

        .info-table td {
            padding: 1px 0;
        }

        p {
            margin: 6px 0;
        }
    </style>
</head>

<body>

    {{-- KOP --}}
    <div class="kop-container">
        <table class="kop-table">
            <tr>
                <td style="width:110px;">
                    <img src="{{ public_path('logo_pta2.png') }}" class="kop-logo">
                </td>
                <td>
                    <div class="kop-title">MAHKAMAH AGUNG REPUBLIK INDONESIA</div>
                    <div class="kop-title">DIREKTORAT JENDERAL BADAN PERADILAN AGAMA</div>
                    <div class="kop-title">PENGADILAN TINGGI AGAMA PEKANBARU</div>

                    <div class="kop-subtitle">
                        Jalan Jenderal Sudirman Nomor 198, Tangkerang Utara, Marpoyan Damai<br>
                        Pekanbaru, Riau 29292 • www.pta-pekanbaru.go.id • info@pta-pekanbaru.go.id
                    </div>
                </td>
            </tr>
        </table>

        <div class="garis-tebal"></div>
        <div class="garis-tipis"></div>
    </div>

    @php
        function formatTanggalIndo($tanggal) {
            $bulan = [
                1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
            ];
            $tgl = date('j', strtotime($tanggal));
            $bln = $bulan[date('n', strtotime($tanggal))];
            $thn = date('Y', strtotime($tanggal));
            return "$tgl $bln $thn";
        }

        function formatHariTanggalIndo($tanggal) {
            $hari = [
                'Sunday' => 'Minggu',
                'Monday' => 'Senin',
                'Tuesday' => 'Selasa',
                'Wednesday' => 'Rabu',
                'Thursday' => 'Kamis',
                'Friday' => 'Jumat',
                'Saturday' => 'Sabtu'
            ];

            $hariInggris = date('l', strtotime($tanggal));
            $hariIndo = $hari[$hariInggris];

            return $hariIndo . ', ' . formatTanggalIndo($tanggal);
        }
    @endphp

    {{-- NOMOR / SIFAT / LAMPIRAN / HAL --}}
    <table class="indent-table" style="margin-top:10px;">
        <tr>
            <td style="width:130px;">Nomor</td>
            <td>: {{ $meeting->nomor_surat }}</td>
        </tr>
        <tr>
            <td>Sifat</td>
            <td>: {{ $meeting->sifat }}</td>
        </tr>
        <tr>
            <td>Lampiran</td>
            <td>: {{ $meeting->lampiran ?? '-' }}</td>
        </tr>
        <tr>
            <td>Hal</td>
            <td>: {{ $meeting->judul }}</td>
        </tr>
    </table>

    <p style="margin-top:12px;">Kepada Yth.</p>

    @php
        $audienceList = [];
        if (!empty($meeting->audience) && is_array($meeting->audience)) {
            $audienceList = $meeting->audience;
        } elseif (isset($meeting->audiences)) {
            try { $audienceList = $meeting->audiences->pluck('name')->toArray(); }
            catch (\Throwable $e) {}
        }
    @endphp

    @if(count($audienceList) > 0)
        <ul style="margin-left: 20px; margin-top: -5px;">
            @foreach($audienceList as $aud)
                <li>{{ $aud }}</li>
            @endforeach
        </ul>
    @else
        <p>.........................................................</p>
    @endif

    <p>di Tempat</p>

    {{-- ISI --}}
    <p>Assalamu'alaikum, Wr. Wb.</p>

    <p>
        Sehubungan dengan pelaksanaan kegiatan rapat, dengan ini diminta kehadiran
        Bapak/Ibu untuk mengikuti rapat yang akan dilaksanakan pada:
    </p>

    <table class="info-table" style="margin-left:20px;">
        <tr>
            <td style="width:150px;">Hari/Tanggal</td>
            <td>: {{ formatHariTanggalIndo($meeting->tanggal) }}</td>
        </tr>
        <tr>
            <td>Waktu</td>
            <td>: {{ date('H:i', strtotime($meeting->waktu_mulai)) }} WIB s/d Selesai</td>
        </tr>
        <tr>
            <td>Tempat</td>
            <td>: {{ $meeting->tempat }}</td>
        </tr>
        <tr>
            <td>Agenda</td>
            <td>: {{ $meeting->judul }}</td>
        </tr>
    </table>

    <p style="margin-top: 12px;">
        Demikian disampaikan. Atas perhatian dan kehadirannya diucapkan terima kasih.
    </p>

    {{-- TANDA TANGAN --}}
    <br><br><br>

    <p style="text-align:right;">
        Pekanbaru, {{ formatTanggalIndo($meeting->tanggal) }}<br>
        {{ $sign['jabatan'] ?? '' }}<br><br><br><br>
        <span style="font-weight:bold; text-decoration:underline;">
            {{ $sign['namaj'] ?? '' }}
        </span>
    </p>


</body>
</html>
