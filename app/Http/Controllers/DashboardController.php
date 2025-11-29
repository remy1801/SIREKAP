<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMeetings = Meeting::count();
        $monthlyMeetings = Meeting::whereMonth('created_at', Carbon::now()->month)->count();
        $recentMeetings = Meeting::latest()->take(5)->get();

        return view('dashboard', compact(
            'totalMeetings',
            'monthlyMeetings',
            'recentMeetings'
        ));
    }
}
