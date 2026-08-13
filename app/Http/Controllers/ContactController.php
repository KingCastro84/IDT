<?php

namespace App\Http\Controllers;

use App\Models\RateLimit;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function submit(Request $request): JsonResponse
    {
        $ip = $request->ip();

        $recent = RateLimit::where('ip_address', '=', $ip)
            ->where('endpoint', '=', 'contact')
            ->where('request_at', '>=', now()->subMinutes(5))
            ->count();

        if ($recent >= 5) {
            return response()->json([
                'success' => false,
                'message' => 'Too many messages. Please try again later.',
            ], 429);
        }

        RateLimit::create([
            'ip_address' => $ip,
            'endpoint' => 'contact',
            'request_at' => now(),
        ]);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:2000',
        ]);

        try {
            Mail::raw(
                "Name: {$validated['name']}\nEmail: {$validated['email']}\nSubject: {$validated['subject']}\n\n{$validated['message']}",
                function ($message) use ($validated) {
                    $message->to('support@idready.go.ke')
                        ->subject('IDReady Contact: ' . $validated['subject'])
                        ->replyTo($validated['email']);
                }
            );
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send message. Please try again later.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Your message has been sent. We will get back to you soon.',
        ]);
    }
}
