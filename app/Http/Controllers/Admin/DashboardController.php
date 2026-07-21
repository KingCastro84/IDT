<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\ActivityLog;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total' => Applicant::count(),
            'pending' => Applicant::where('status', 'pending')->count(),
            'processing' => Applicant::where('status', 'processing')->count(),
            'ready' => Applicant::where('status', 'ready')->count(),
            'collected' => Applicant::where('status', 'collected')->count(),
            'rejected' => Applicant::where('status', 'rejected')->count(),
        ];

        $recentLogs = ActivityLog::with('admin')
            ->latest()
            ->take(10)
            ->get();

        $recentApplicants = Applicant::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentLogs', 'recentApplicants'));
    }
}
