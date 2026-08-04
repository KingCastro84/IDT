<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Applicant;
use App\Models\User;
use App\Services\SeederService;
use Illuminate\Http\Request;

class SeederController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::count(),
            'applicants' => Applicant::count(),
            'superadmins' => User::where('role', 'superadmin')->count(),
            'admins' => User::where('role', 'admin')->count(),
            'staff' => User::where('role', 'staff')->count(),
        ];

        $recentUsers = User::latest()->take(5)->get();

        return response()
            ->view('admin.seed', compact('stats', 'recentUsers'))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }

    public function storeUser(Request $request)
    {
        if (!auth()->user()->isSuperAdmin()) {
            return back()->with('error', 'Only a superadmin can create users via the web seeder.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username|regex:/^[a-zA-Z0-9_.-]+$/',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'password_confirmation' => 'required|same:password',
            'role' => 'required|in:superadmin,admin,staff',
        ]);

        $user = app(SeederService::class)->createUser($validated);

        ActivityLog::create([
            'admin_id' => auth()->id(),
            'action' => 'seed_user',
            'resource_type' => 'user',
            'resource_id' => $user->id,
            'details' => ['username' => $user->username, 'email' => $user->email, 'role' => $user->role],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.seed')
            ->with('success', "User '{$user->username}' ({$user->role}) created successfully.");
    }

    public function storeApplicants(Request $request)
    {
        $validated = $request->validate([
            'mode' => 'required|in:curated,random,both',
            'count' => 'nullable|integer|min:1|max:100',
        ]);

        $service = app(SeederService::class);
        $results = [];

        if (in_array($validated['mode'], ['curated', 'both'])) {
            $results['curated'] = $service->seedCuratedApplicants();
        }

        if (in_array($validated['mode'], ['random', 'both'])) {
            $count = (int) ($validated['count'] ?? 10);
            $results['random'] = $service->seedRandomApplicants($count);
        }

        ActivityLog::create([
            'admin_id' => auth()->id(),
            'action' => 'seed_applicants',
            'resource_type' => 'applicant',
            'details' => [
                'mode' => $validated['mode'],
                'results' => $results,
            ],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $message = 'Seeding complete: ';
        if (isset($results['curated'])) {
            $message .= "{$results['curated']} curated, ";
        }
        if (isset($results['random'])) {
            $message .= "{$results['random']} random";
        }
        $message = rtrim($message, ', ');

        return redirect()->route('admin.seed')->with('success', $message . '.');
    }
}
