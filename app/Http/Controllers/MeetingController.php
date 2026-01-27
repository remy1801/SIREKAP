<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMeetingRequest;
use App\Http\Requests\UpdateMeetingRequest;
use App\Models\Meeting;
use App\Models\AttendanceLink;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpWord\TemplateProcessor;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MeetingController extends Controller
{
    /**
     * Mapping penandatangan -> jabatan + nama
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



    public function index(Request $request)
    {
        $search = $request->input('search');

        // sorting
        $sort = $request->get('sort', 'tanggal');
        $direction = $request->get('direction', 'desc');

        //whitelist kolom
        $allowedSorts = ['nomor_surat', 'judul', 'tanggal', 'tempat'];

        if (!in_array($sort, $allowedSorts)) {
            $sort = 'tanggal';
        }

        $meetings = Meeting::with('creator')
        ->when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('nomor_surat', 'like', "%{$search}%")
                  ->orWhere('tempat', 'like', "%{$search}%");
            });
        })
        ->orderBy($sort, $direction)
        ->paginate(20)
        ->withQueryString();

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

        // ------------------------------
        // Tambah penandatangan
        // ------------------------------
        if ($request->filled('penandatangan')) {
            $data['penandatangan'] = $request->penandatangan;
        }

        // Tagify audience parsing
        if ($request->filled('audience')) {
            $audienceRaw = $request->input('audience');
            $audDecoded = json_decode($audienceRaw, true);

            if (is_array($audDecoded) && isset($audDecoded[0]) && is_array($audDecoded[0]) && array_key_exists('value', $audDecoded[0])) {
                $audience = array_map(fn($a) => trim($a['value']), $audDecoded);
            } elseif (is_array($audDecoded)) {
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

        // AUTO GENERATE TOKEN ABSEN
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

        // ------------------------------
        // Tambah field penandatangan
        // ------------------------------
        if ($request->filled('penandatangan')) {
            $data['penandatangan'] = $request->penandatangan;
        }

        if ($request->filled('audience')) {
            $audDecoded = json_decode($request->input('audience'), true);

            if (is_array($audDecoded) && isset($audDecoded[0]) && is_array($audDecoded[0]) && array_key_exists('value', $audDecoded[0])) {
                $audience = array_map(fn($a) => trim($a['value']), $audDecoded);
            } elseif (is_array($audDecoded)) {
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
     * Preview HTML
     */
    public function preview(Meeting $meeting)
    {
        $sign = $this->getSign($meeting->penandatangan);

        return view('meetings.invitation_template', [
            'meeting' => $meeting,
            'sign' => $sign,
        ]);
    }



    /**
     * Export PDF
     */
    public function exportPdf(Meeting $meeting)
    {
        $sign = $this->getSign($meeting->penandatangan);

        $pdf = Pdf::loadView('meetings.invitation_template', [
            'meeting' => $meeting,
            'sign' => $sign,
        ])->setPaper('A4', 'portrait');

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
        $sign = $this->getSign($meeting->penandatangan);

        $template = new TemplateProcessor(resource_path('word_templates/invitation_template.docx'));

        $template->setValue('nomor_surat', $meeting->nomor_surat);
        $template->setValue('judul', $meeting->judul);
        $template->setValue('tanggal', $meeting->tanggal->format('d F Y'));
        $template->setValue('waktu', $meeting->waktu_mulai);
        $template->setValue('tempat', $meeting->tempat);
        $template->setValue('sifat', $meeting->sifat);
        $template->setValue('lampiran', $meeting->lampiran ?? '-');

        // Tambahkan penandatangan
        $template->setValue('sign_jabatan', $sign['jabatan']);
        $template->setValue('sign_nama', $sign['nama']);

        $filename = "invitations/undangan_{$meeting->id}.docx";
        $path = storage_path("app/public/{$filename}");

        $template->saveAs($path);

        return response()->download($path);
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
