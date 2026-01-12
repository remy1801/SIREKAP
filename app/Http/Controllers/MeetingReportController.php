<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class MeetingReportController extends Controller
{
    /**
     * Mapping penandatangan
     */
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

    /**
     * Download laporan rapat (PDF)
     */
    public function download($id)
    {
        // ===============================
        // LOAD MEETING + RELASI
        // ===============================
        $meeting = Meeting::with([
            'attendances.user',
            'minutes.uploader',
            'photos',
        ])->findOrFail($id);

        // ===============================
        // DATA UTAMA
        // ===============================
        $sign = $this->getSign($meeting->penandatangan);

        // Minutes (aman untuk hasOne / hasMany)
        $minutes = null;
        if ($meeting->minutes) {
            $minutes = $meeting->minutes instanceof \Illuminate\Database\Eloquent\Collection
                ? $meeting->minutes->first()
                : $meeting->minutes;
        }

        // NOTULIS (INI YANG SEBELUMNYA HILANG)
        $notulis = $minutes?->uploader;

        // ===============================
        // DATA UNTUK VIEW
        // ===============================
        $data = [
            'meeting'     => $meeting,
            'attendances' => $meeting->attendances ?? collect(),
            'minutes'     => $minutes,
            'notulis'     => $notulis, // 🔑 WAJIB
            'photos'      => $meeting->photos ?? collect(),
            'sign'        => $sign,
        ];

        // ===============================
        // GENERATE PDF
        // ===============================
        $pdf = Pdf::loadView('meetings.report', $data)
            ->setPaper('A4', 'portrait');

        $filename = 'rekap_rapat_' . $meeting->id . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Download notulensi saja (opsional, konsistensi)
     */
    public function notulensiPdf(Meeting $meeting)
    {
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
