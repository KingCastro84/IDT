<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class RecordController extends Controller
{
    public function index(Request $request)
    {
        $query = Applicant::query();

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('national_id_number', 'like', "%{$search}%")
                    ->orWhere('applicant_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $applicants = $query->latest()->paginate(20);

        return view('admin.records', compact('applicants'));
    }

    public function create()
    {
        return view('admin.records-form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'national_id_number' => 'required|string|max:20|unique:applicants',
            'applicant_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:100',
            'phone_number' => 'nullable|string|max:15',
            'registration_center' => 'required|string|max:255',
            'application_date' => 'required|date',
            'status' => 'required|in:pending,approved,processing,ready,collected,rejected',
            'collection_location' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $applicant = Applicant::create($validated);

        ActivityLog::create([
            'admin_id' => auth()->id(),
            'action' => 'create_record',
            'resource_type' => 'applicant',
            'resource_id' => $applicant->id,
            'details' => ['national_id' => $applicant->national_id_number],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.records')->with('success', 'Record created successfully.');
    }

    public function edit(Applicant $applicant)
    {
        return view('admin.records-form', compact('applicant'));
    }

    public function update(Request $request, Applicant $applicant)
    {
        $validated = $request->validate([
            'national_id_number' => 'required|string|max:20|unique:applicants,national_id_number,' . $applicant->id,
            'applicant_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:100',
            'phone_number' => 'nullable|string|max:15',
            'registration_center' => 'required|string|max:255',
            'application_date' => 'required|date',
            'status' => 'required|in:pending,approved,processing,ready,collected,rejected',
            'collection_location' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $applicant->update($validated);

        ActivityLog::create([
            'admin_id' => auth()->id(),
            'action' => 'update_record',
            'resource_type' => 'applicant',
            'resource_id' => $applicant->id,
            'details' => ['national_id' => $applicant->national_id_number, 'new_status' => $validated['status']],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.records')->with('success', 'Record updated successfully.');
    }

    public function destroy(Request $request, Applicant $applicant)
    {
        $applicant->delete();

        ActivityLog::create([
            'admin_id' => auth()->id(),
            'action' => 'delete_record',
            'resource_type' => 'applicant',
            'resource_id' => $applicant->id,
            'details' => ['national_id' => $applicant->national_id_number],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.records')->with('success', 'Record deleted successfully.');
    }
}
