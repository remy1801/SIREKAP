<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceLink;
use App\Models\Meeting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    // 1. Handle when user opens token link
    public function handleToken($token)
    {
        $attendanceLink = AttendanceLink::where('token', $token)
            ->where('is_active', true)
            ->first();

        if (!$attendanceLink) {
            abort(404, 'Link absensi tidak valid.');
        }

        // Check expired
        if ($attendanceLink->expired_at && $attendanceLink->expired_at->isPast()) {
            abort(403, 'Link absensi sudah kedaluwarsa.');
        }

        // Save meeting id for redirect
        session(['attendance_meeting_id' => $attendanceLink->meeting_id]);

        // If not logged in → go to login
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Already logged in → go directly to form
        return redirect()->route('attendance.form', $attendanceLink->meeting_id);
    }


    // 2. Show attendance form
    public function showForm($meetingId)
    {
        $meeting = Meeting::findOrFail($meetingId);
        $user = Auth::user();

        return view('attendances.form', compact('meeting', 'user'));
    }


    // 3. Store attendance
    public function store($meetingId)
    {
        $user = Auth::user();

        // Check if already submitted
        $existing = Attendance::where('meeting_id', $meetingId)
            ->where('user_id', $user->id)
            ->first();

        if ($existing) {
            return back()->with('message', 'Anda sudah melakukan absensi sebelumnya.');
        }

        Attendance::create([
            'meeting_id' => $meetingId,
            'user_id' => $user->id,
            'waktu_hadir' => now(),
            'status' => 'hadir',
            'keterangan' => null,
        ]);

        return back()->with('success', 'Absensi berhasil disimpan!');
    }
}
