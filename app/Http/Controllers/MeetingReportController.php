<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\MeetingReport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MeetingReportController extends Controller
{
    public function generate(Meeting $meeting)
    {
        // Data yang dibutuhkan
        $attendances = $meeting->attendances()->with('user')->get();
        $notulen = $meeting->notulen; // jika sudah ada
        $dokumentasi = $meeting->dokumentasi; // array foto?

        // Render PDF
        $pdf = Pdf::loadView('reports.pdf_master', [
            'meeting' => $meeting,
            'attendances' => $attendances,
            'notulen' => $notulen,
            'dokumentasi' => $dokumentasi,
        ])->setPaper('A4');

        // Nama file
        $filename = 'Rekap-Rapat-'.$meeting->id.'.pdf';

        // Simpan ke storage
        $path = 'reports/'.$filename;
        Storage::disk('public')->put($path, $pdf->output());

        // Catat ke tabel meeting_reports
        MeetingReport::create([
            'meeting_id' => $meeting->id,
            'file_path' => $path,
            'generated_by' => Auth::user()->id,
            'generated_at' => now(),
        ]);

        // Download langsung
        return $pdf->download($filename);
    }
}
