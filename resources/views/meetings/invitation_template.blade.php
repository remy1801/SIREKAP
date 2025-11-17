<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Undangan Rapat</title>

    <style>
        body {
            font-family: "Times New Roman", serif;
            line-height: 1.5;
            padding: 40px;
            font-size: 14pt;
        }

        .kop {
            text-align: center;
            margin-bottom: 30px;
        }

        .kop .instansi {
            font-size: 18pt;
            font-weight: bold;
        }

        .garis {
            border-top: 3px double #000;
            margin-top: 10px;
        }

        .judul {
            text-align: center;
            margin-top: 20px;
            font-weight: bold;
            font-size: 16pt;
            text-decoration: underline;
        }

        .info { margin-bottom: 8px; }
    </style>

</head>
<body>

    <div class="kop">
        <div class="instansi">MAHKAMAH AGUNG REPUBLIK INDONESIA</div>
        <div>PENGADILAN TINGGI AGAMA PEKANBARU</div>
        <div class="garis"></div>
    </div>

    <div class="judul">UNDANGAN RAPAT</div>

    <p>Nomor: {{ $meeting->nomor_surat }}</p>

    <p>Kepada Yth:<br>
       .........................................................<br>
       di Tempat</p>

    <p>Dengan hormat,</p>

    <p>Sehubungan dengan pelaksanaan kegiatan rapat, dengan ini diminta kehadiran Bapak/Ibu untuk mengikuti rapat yang akan dilaksanakan pada:</p>

    <table style="margin-left:20px;">
        <tr><td style="width:120px;">Hari/Tanggal</td><td>: {{ $meeting->tanggal }}</td></tr>
        <tr><td>Waktu</td><td>: {{ $meeting->waktu_mulai }}</td></tr>
        <tr><td>Tempat</td><td>: {{ $meeting->tempat }}</td></tr>
        <tr><td>Agenda</td><td>: {{ $meeting->judul }}</td></tr>
    </table>

    <p>Demikian disampaikan. Atas perhatian dan kehadirannya diucapkan terima kasih.</p>

    <br><br><br>

    <p style="text-align:right;">
        Pekanbaru, __________________ <br>
        Ketua Panitia<br><br><br>
        _______________________________
    </p>

</body>
</html>
