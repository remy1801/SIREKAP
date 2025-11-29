<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class MeetingReportController extends Controller
{
    public function download($id)
    {
        // Ambil meeting dengan relasi penting
        $meeting = Meeting::with([
            'attendances.user', // asumsi Attendance->user relation exists
            'minutes',          // asumsi minutes relation (hasOne/hasMany)
            'photos'            // meeting photos
        ])->findOrFail($id);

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
        ];

        // Load view blade: resources/views/meetings/report.blade.php
        $pdf = PDF::loadView('meetings.report', $data);

        // Optional: set paper & orientation
        $pdf->setPaper('A4', 'portrait');

        $filename = 'rekap_rapat_' . ($meeting->id ?? 'meeting') . '.pdf';

        return $pdf->download($filename);
    }
}
