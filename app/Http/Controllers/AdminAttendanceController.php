<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\Attendance;

class AdminAttendanceController extends Controller
{
    public function rekap($meetingId)
    {
        $meeting = Meeting::findOrFail($meetingId);

        // Ambil data absensi + relasi user
        $attendances = Attendance::where('meeting_id', $meetingId)
            ->with('user')
            ->get();

        return view('admin.meetings.rekap', compact('meeting', 'attendances'));
    }
}
