<?php

namespace App\Http\Controllers;

use App\Models\Grievance;
use Illuminate\Http\Request;

class GrievanceController extends Controller
{
    // -------------------------------------------------------
    // Public: Show form (handled inline in home.blade.php)
    // -------------------------------------------------------

    // Public: Submit grievance
    public function store(Request $request)
    {
        $validated = $request->validate([
            'parent_name'    => 'required|string|max:100',
            'student_name'   => 'required|string|max:100',
            'class'          => 'required|string|max:20',
            'contact_number' => 'required|string|max:20',
            'email'          => 'nullable|email|max:100',
            'category'       => 'required|string|in:' . implode(',', array_keys(Grievance::categories())),
            'message'        => 'required|string|min:20|max:2000',
            'attachment'     => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        // Handle file upload
        if ($request->hasFile('attachment')) {
            $validated['attachment'] = $request->file('attachment')
                ->store('grievances', 'public');
        }

        Grievance::create($validated);

        return back()->with('grievance_success', 'Your grievance has been submitted successfully. We will contact you within 2–3 working days.');
    }


}
