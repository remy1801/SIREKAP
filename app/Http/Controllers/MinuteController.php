<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\Minute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MinuteController extends Controller
{
    // =========================
    // SHOW PAGE (READ)
    // =========================
    public function show(Meeting $meeting)
    {
        $minute = $meeting->minute; // one-to-one
        $meeting->load(['minute', 'photos']); 
        return view('minutes.show', compact('meeting', 'minute'));
    }

    // =========================
    // CREATE FORM
    // =========================
    public function create(Meeting $meeting)
    {
        // cegah 2 notulen
        if ($meeting->minute) {
            return redirect()
                ->route('minutes.edit', $meeting)
                ->with('info', 'Notulen sudah ada, silakan edit.');
        }

        return view('minutes.create', compact('meeting'));
    }

    // =========================
    // STORE NEW
    // =========================
    public function store(Request $request, Meeting $meeting)
    {
        $request->validate([
            'ringkasan' => 'required|string',
        ]);

        Minute::create([
            'meeting_id' => $meeting->id,
            'ringkasan' => $request->ringkasan,
            'uploaded_by' => Auth::user()->id,
            'uploaded_at' => now(),
        ]);

        return redirect()
            ->route('minutes.show', $meeting)
            ->with('success', 'Notulen berhasil dibuat.');
    }

    // =========================
    // EDIT FORM
    // =========================
    public function edit(Meeting $meeting)
    {
        $minute = $meeting->minute;

        if (!$minute) {
            return redirect()
                ->route('minutes.create', $meeting)
                ->with('warning', 'Notulen belum dibuat.');
        }

        return view('minutes.edit', compact('meeting', 'minute'));
    }

    // =========================
    // UPDATE
    // =========================
    public function update(Request $request, Meeting $meeting)
    {
        $request->validate([
            'ringkasan' => 'required|string',
        ]);

        $minute = $meeting->minute;

        $minute->update([
            'ringkasan' => $request->ringkasan,
            'uploaded_by' => Auth::user()->id,
            'uploaded_at' => now(),
        ]);

        return redirect()
            ->route('minutes.show', $meeting)
            ->with('success', 'Notulen berhasil diperbarui.');
    }
}
