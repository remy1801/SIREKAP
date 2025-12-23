<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class MeetingReportController extends Controller
{
    private function getSign($key)
    {
        $pejabat = [
            'ketua' => [
                'jabatan' => 'Ketua Pengadilan Tinggi Agama Pekanbaru',
                'namaj' => 'Dr. H. M. Sutomo, S.H., M.H.'
            ],
            'wakil' => [
                'jabatan' => 'Wakil Ketua Pengadilan Tinggi Agama Pekanbaru',
                'namaj' => 'Dr. Syaifuddin, S.H., M.Hum.'
            ],
            'sekretaris' => [
                'jabatan' => 'Sekretaris Pengadilan Tinggi Agama Pekanbaru',
                'namaj' => 'Dr. Mukti Ali, S.Ag., M.H.'
            ],
            'panitera' => [
                'jabatan' => 'Panitera Pengadilan Tinggi Agama Pekanbaru',
                'namaj' => 'Drs. Fakhrurazi, M.H.'
            ],
        ];

        return $pejabat[$key] ?? ['jabatan' => '', 'namaj' => ''];
    }

    public function download($id)
    {
        // Ambil meeting dengan relasi penting
        $meeting = Meeting::with([
            'attendances.user', // asumsi Attendance->user relation exists
            'minutes',          // asumsi minutes relation (hasOne/hasMany)
            'photos'            // meeting photos
        ])->findOrFail($id);

        $sign = $this->getSign($meeting->penandatangan);

        // Normalisasi: ambil minutes pertama jika ada
        $minutes = null;
        if ($meeting->relationLoaded('minutes')) {
            // jika hasOne dinamai minute, fallback logic
            $minutes = $meeting->minutes instanceof \Illuminate\Database\Eloquent\Collection
                ? $meeting->minutes->first()
                : $meeting->minutes;
        }

        // Siapkan data untuk view
        $data = [
            'meeting' => $meeting,
            'attendances' => $meeting->attendances ?? collect(),
            'minutes' => $minutes,
            'photos' => $meeting->photos ?? collect(),
            'sign' => $sign,
        ];

        // Load view blade: resources/views/meetings/report.blade.php
        $pdf = PDF::loadView('meetings.report', $data);

        // Optional: set paper & orientation
        $pdf->setPaper('A4', 'portrait');

        $filename = 'rekap_rapat_' . ($meeting->id ?? 'meeting') . '.pdf';

        return $pdf->download($filename);
    }

    public function notulensiPdf(Meeting $meeting)
    {
        // Load relasi
        $meeting->load('minutes.uploader');

        $minutes = $meeting->minutes;

        if (!$minutes) {
            abort(404, 'Notulensi belum dibuat');
        }

        $notulis = $minutes->uploader;

        $hari = Carbon::parse($meeting->tanggal)
            ->locale('id')
            ->dayName;

        $tanggal = Carbon::parse($meeting->tanggal)
            ->translatedFormat('d F Y');

        $sign = $this->getSign($meeting->penandatangan);

        $pdf = Pdf::loadView(
            'meetings.notulensi-pdf',
            compact(
                'meeting',
                'minutes',
                'notulis',
                'hari',
                'tanggal',
                'sign'
            )
        );

        return $pdf->stream('notulensi-rapat.pdf');
    }
}
