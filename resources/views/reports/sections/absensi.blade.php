<h2 style="text-align:center; font-size:14pt; margin-bottom:15px;">
    REKAPITULASI ABSENSI RAPAT
</h2>

<table width="100%" border="1" cellspacing="0" cellpadding="6" style="border-collapse: collapse;">
    <thead>
        <tr>
            <th style="width:5%">No</th>
            <th>Nama</th>
            <th>Jabatan</th>
            <th>Status</th>
            <th>Waktu Hadir</th>
        </tr>
    </thead>
    <tbody>
        @foreach($attendances as $i => $a)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $a->user->nama }}</td>
            <td>{{ $a->user->jabatan ?? '-' }}</td>
            <td>{{ ucfirst($a->status) }}</td>
            <td>{{ $a->waktu_hadir }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
