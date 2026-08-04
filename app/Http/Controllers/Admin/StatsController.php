<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\ActivityLog;
use Illuminate\Http\JsonResponse;

class StatsController extends Controller
{
    public function index(): JsonResponse
    {
        $today = now()->startOfDay();

        $records = [
            'total' => Applicant::count(),
            'pending' => Applicant::where('status', 'pending')->count(),
            'processing' => Applicant::where('status', 'processing')->count(),
            'ready' => Applicant::where('status', 'ready')->count(),
            'collected' => Applicant::where('status', 'collected')->count(),
            'rejected' => Applicant::where('status', 'rejected')->count(),
        ];

        $todayCount = Applicant::where('created_at', '>=', $today)->count();
        $recentActions = ActivityLog::where('created_at', '>=', $today)->count();

        return response()->json([
            'success' => true,
            'data' => [
                'records' => $records,
                'total_records' => $records['total'],
                'ready_for_collection' => $records['ready'],
                'today_new' => $todayCount,
                'today_actions' => $recentActions,
                'updated_at' => now()->toIso8601String(),
            ],
        ]);
    }
}
