<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMeetingRequest;
use App\Http\Requests\UpdateMeetingRequest;
use App\Models\Meeting;
use App\Models\AttendanceLink; // ← tambahan
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str; // ← tambahan
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpWord\TemplateProcessor;

class MeetingController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $search = $request->input('search');

        $meetings = Meeting::with('creator')
        ->when($search, function ($query) use ($search) {
            $query->where('judul', 'like', "%{$search}%")
                  ->orWhere('nomor_surat', 'like', "%{$search}%")
                  ->orWhere('tempat', 'like', "%{$search}%");
        })
        ->orderByDesc('tanggal')->paginate(20)->appends(['search' => $search]);;
        return view('meetings.index', compact('meetings'));
    }

    public function create()
    {
        return view('meetings.create');
    }

    public function store(StoreMeetingRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = Auth::user()->id;

        // Tagify audience parsing
        if ($request->filled('audience')) {
            $audienceRaw = $request->input('audience');
            $audDecoded = json_decode($audienceRaw, true);

            if (is_array($audDecoded) && isset($audDecoded[0]) && is_array($audDecoded[0]) && array_key_exists('value', $audDecoded[0])) {
                $audience = array_map(fn($a) => trim($a['value']), $audDecoded);
            } else if (is_array($audDecoded)) {
                $audience = array_map('trim', $audDecoded);
            } else {
                $audience = array_map('trim', explode(',', $audienceRaw));
            }

            $audience = array_values(array_filter(array_unique($audience)));
            $data['audience'] = $audience;
        } else {
            $data['audience'] = null;
        }

        // Create meeting
        $meeting = Meeting::create($data);

        // ======================================================
        // AUTO GENERATE TOKEN ABSENSI (SETIAP RAPAT 1 TOKEN)
        // ======================================================
        AttendanceLink::create([
            'meeting_id' => $meeting->id,
            'token'      => Str::random(64),
            'expired_at' => now()->addDays(3),
            'is_active'  => true,
        ]);

        return redirect()
            ->route('meetings.show', $meeting)
            ->with('success', 'Rapat berhasil dibuat.');
    }

    public function show(Meeting $meeting)
    {
        return view('meetings.show', compact('meeting'));
    }

    public function edit(Meeting $meeting)
    {
        return view('meetings.edit', compact('meeting'));
    }

    public function update(UpdateMeetingRequest $request, Meeting $meeting)
    {
        $data = $request->validated();

        if ($request->filled('audience')) {
            $audDecoded = json_decode($request->input('audience'), true);

            if (is_array($audDecoded) && isset($audDecoded[0]) && is_array($audDecoded[0]) && array_key_exists('value', $audDecoded[0])) {
                $audience = array_map(fn($a) => trim($a['value']), $audDecoded);
            } else if (is_array($audDecoded)) {
                $audience = array_map('trim', $audDecoded);
            } else {
                $audience = array_values(array_filter(array_unique(array_map('trim', explode(',', $request->input('audience'))))));
            }

            $data['audience'] = $audience;
        } else {
            $data['audience'] = null;
        }

        $meeting->update($data);

        return redirect()
            ->route('meetings.show', $meeting)
            ->with('success', 'Rapat berhasil diperbarui.');
    }

    public function destroy(Meeting $meeting)
    {
        $meeting->delete();

        return redirect()
            ->route('meetings.index')
            ->with('success', 'Rapat berhasil dihapus.');
    }

    /**
     * Preview HTML Template (Blade)
     */
    public function preview(Meeting $meeting)
    {
        return view('meetings.invitation_template', compact('meeting'));
    }

    /**
     * Generate & Download PDF
     */
    public function exportPdf(Meeting $meeting)
    {
        $pdf = Pdf::loadView('meetings.invitation_template', compact('meeting'))
            ->setPaper('A4', 'portrait');

        $filename = "invitations/undangan_{$meeting->id}.pdf";

        Storage::disk('public')->put($filename, $pdf->output());

        return $pdf->download("Undangan_Rapat_{$meeting->id}.pdf");
    }

    /**
     * Download stored PDF
     */
    public function downloadPdf(Meeting $meeting)
    {
        $path = "invitations/undangan_{$meeting->id}.pdf";

        if (Storage::disk('public')->exists($path)) {
            return response()->download(storage_path("app/public/{$path}"));
        }

        return $this->exportPdf($meeting);
    }

    /**
     * Export Word DOCX
     */
    public function exportWord(Meeting $meeting)
    {
        $template = new TemplateProcessor(resource_path('word_templates/invitation_template.docx'));

        $template->setValue('nomor_surat', $meeting->nomor_surat);
        $template->setValue('judul', $meeting->judul);
        $template->setValue('tanggal', $meeting->tanggal->format('d F Y'));
        $template->setValue('waktu', $meeting->waktu_mulai);
        $template->setValue('tempat', $meeting->tempat);
        $template->setValue('sifat', $meeting->sifat);
        $template->setValue('lampiran', $meeting->lampiran ?? '-');

        $filename = "invitations/undangan_{$meeting->id}.docx";
        $path = storage_path("app/public/{$filename}");

        $template->saveAs($path);

        return response()->download($path);
    }
}
