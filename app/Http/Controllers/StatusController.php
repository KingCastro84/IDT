<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\RateLimit;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class StatusController extends Controller
{
    public function check(Request $request): JsonResponse
    {
        $ip = $request->ip();
        $endpoint = 'check-status';

        $recent = RateLimit::where('ip_address', $ip)
            ->where('endpoint', $endpoint)
            ->where('request_at', '>=', now()->subMinutes(5))
            ->count();

        if ($recent >= 10) {
            return response()->json([
                'success' => false,
                'message' => 'Too many requests. Please try again later.',
            ], 429);
        }

        RateLimit::create([
            'ip_address' => $ip,
            'endpoint' => $endpoint,
            'request_at' => now(),
        ]);

        $request->validate([
            'national_id' => 'required|string|max:20',
        ]);

        $nationalId = strtoupper(trim($request->national_id));

        $record = Applicant::whereIn('national_id_number', array_unique([
            $nationalId,
            preg_replace('/[^A-Z0-9-]/', '', $nationalId),
        ]))
        ->orWhereRaw('REPLACE(national_id_number, \'-\', \'\') = ?', [preg_replace('/[^A-Z0-9]/', '', $nationalId)])
        ->first();

        if (!$record) {
            return response()->json([
                'success' => true,
                'data' => [
                    'status' => 'not_found',
                    'message' => 'No record found for the provided ID number. Please verify and try again.',
                ],
            ]);
        }

        $statusLabels = [
            'pending' => 'Your application is pending review.',
            'approved' => 'Your application has been approved and is being processed.',
            'processing' => 'Your ID is currently being processed.',
            'ready' => 'Your National ID is ready for collection!',
            'collected' => 'This ID has already been collected.',
            'rejected' => 'Your application was not approved. Please contact your registration center.',
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'status' => $record->status,
                'message' => $statusLabels[$record->status] ?? 'Status unknown.',
                'applicant_name' => $record->applicant_name,
                'registration_center' => $record->registration_center,
                'application_date' => $record->application_date?->format('d M Y'),
                'collection_location' => $record->collection_location,
                'last_updated' => $record->updated_at?->format('d M Y, H:i'),
            ],
        ]);
    }
}
