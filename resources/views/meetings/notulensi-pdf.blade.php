<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Notulensi Rapat</title>
    <style>
        @page {
            margin: 1cm 2cm 2.5cm 3cm;
        }

        body {
            font-family: "Times New Roman", serif;
            font-size: 12pt;
            line-height: 1.6;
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
            width: 80px;
        }

        .kop-title {
            text-align: center;
            font-size: 14pt;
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        td {
            vertical-align: top;
            padding: 4px 0;
        }

        .label {
            width: 22px;
        }

        .field {
            width: 135px;
        }

        .colon {
            width: 10px;
        }

        .content {
            padding-left: 4px;
        }

        .ringkasan {
            margin-top: 10px;
            text-align: justify;
            text-indent: 1.25cm;
            line-height: 1.7;
        }   

        .ttd {
            width: 100%;
            margin-top: 50px;
        }

        .ttd td {
            padding-top: 0px;
            line-height: 1;
        }
    </style>
</head>
<body>

    @php
    function formatHari($tanggal) {
        $hari = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu'
        ];

        return $hari[date('l', strtotime($tanggal))];
    }

    function formatTanggal($tanggal) {
        $bulan = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        $tgl = date('j', strtotime($tanggal));
        $bln = $bulan[date('n', strtotime($tanggal))];
        $thn = date('Y', strtotime($tanggal));

        return "$tgl $bln $thn";
    }
    @endphp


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
                        Jalan Jenderal Sudirman Nomor 198, Telp. (0761) 32548, Fax <br>
                        Pekanbaru, Riau 29292 • www.pta-pekanbaru.go.id • info@pta-pekanbaru.go.id
                    </div>
                </td>
            </tr>
        </table>

        <div class="garis-tebal"></div>
        <div class="garis-tipis"></div>
    </div>

    {{-- ISI --}}
    <table>
        <tr>
            <td class="label">A.</td>
            <td class="field">Dasar</td>
            <td>:</td>
            <td>-</td>
        </tr>
        <tr>
            <td class="label">B.</td>
            <td class="field">Hari</td>
            <td>:</td>
            <td>{{ formatHari($meeting->tanggal) }}</td>
        </tr>
        <tr>
            <td class="label">C.</td>
            <td class="field">Tanggal</td>
            <td>:</td>
            <td>{{ formatTanggal($meeting->tanggal) }}</td>
        </tr>
        <tr>
            <td class="label">D.</td>
            <td class="field">Waktu</td>
            <td>:</td>
            <td>{{ date('H:i', strtotime($meeting->waktu_mulai)) }} WIB s.d. selesai</td>
        </tr>
        <tr>
            <td class="label">E.</td>
            <td class="field">Tempat</td>
            <td>:</td>
            <td>{{ $meeting->tempat }}</td>
        </tr>
        <tr>
            <td class="label">F.</td>
            <td class="field">Acara</td>
            <td>:</td>
            <td>{{ $meeting->judul }}</td>
        </tr>
        <tr>
            <td class="label">G.</td>
            <td class="field">Peserta Rapat</td>
            <td>:</td>
            <td>
                @foreach($meeting->audience as $aud)
                    - {{ $aud }}<br>
                @endforeach
            </td>
        </tr>
        <tr>
            <td class="label">H.</td>
            <td class="field">Jalannya Rapat</td>
            <td>:</td>
            <td></td>
        </tr>
    </table>
    <div style="margin-top: 15px; text-align: justify;">
        {!! nl2br(e($minutes->ringkasan)) !!}
    </div>

    {{-- TANDA TANGAN --}}
    <table class="ttd">
    <!-- BARIS 1: MENGETAHUI (KANAN SAJA) -->
    <tr>
        <td width="50%"></td>
        <td width="50%" style="text-align:center;">
            Mengetahui,
        </td>
    </tr>

    <!-- BARIS 2: JABATAN -->
    <tr>
        <td width="50%">
            Notulis,
        </td>
        <td width="50%" style="text-align:center;">
            Pemimpin Rapat
        </td>
    </tr>

    <!-- BARIS 3: JARAK TANDA TANGAN -->
    <tr>
        <td colspan="2" style="height:60px;"></td>
    </tr>

    <!-- BARIS 4: NAMA -->
    <tr>
        <td>
            <strong>{{ $notulis->nama }}</strong>
        </td>
        <td style="text-align:center;">
            <strong>{{ $sign['namaj'] }}</strong><br>
        </td>
    </tr>
    </table>
</body>
</html>
