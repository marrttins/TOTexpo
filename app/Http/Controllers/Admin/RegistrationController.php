<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function index(Request $request)
    {
        $query = Registration::latest();
        if ($request->filled('ticket_type') && $request->ticket_type !== 'all') {
            $query->where('ticket_type', $request->ticket_type);
        }
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        $registrations = $query->paginate(20)->withQueryString();

        return view('admin.registrations.index', compact('registrations'));
    }

    public function updateStatus(Request $request, Registration $registration)
    {
        $data = $request->validate([
            'status' => ['required', 'in:confirmed,pending,cancelled'],
        ]);
        $registration->update($data);

        return back()->with('success', 'Registration status updated.');
    }

    public function destroy(Registration $registration)
    {
        $registration->delete();
        return back()->with('success', 'Registration deleted.');
    }

    public function exportCsv()
    {
        $rows = Registration::latest()->get();
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="totexpo-registrations.csv"',
        ];

        return response()->stream(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Reference', 'Full Name', 'Email', 'Phone', 'Organization', 'Job Title', 'Ticket Type', 'Status', 'Notes', 'Created At']);
            foreach ($rows as $r) {
                fputcsv($out, [
                    $r->reference_code,
                    $r->full_name,
                    $r->email,
                    $r->phone,
                    $r->organization,
                    $r->job_title,
                    $r->ticket_type,
                    $r->status,
                    $r->notes,
                    $r->created_at,
                ]);
            }
            fclose($out);
        }, 200, $headers);
    }
}
