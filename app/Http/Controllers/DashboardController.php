<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMeetings = Meeting::count();
        $monthlyMeetings = Meeting::whereMonth('tanggal', Carbon::now()->month)
        ->whereYear('tanggal', Carbon::now()->year)
        ->count();
        $recentMeetings = Meeting::orderBy('tanggal','desc')->take(5)->get();

        return view('dashboard', compact(
            'totalMeetings',
            'monthlyMeetings',
            'recentMeetings'
        ));
    }
}
