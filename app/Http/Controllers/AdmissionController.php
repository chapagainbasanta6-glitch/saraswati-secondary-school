<?php

namespace App\Http\Controllers;

use App\Mail\AdmissionFormMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class AdmissionController extends Controller
{
    public function submit(Request $request)
    {
        // 1. Validation
        $request->validate([
            'name'      => 'required|string|max:255',
            'dob'       => 'required|date',
            'gender'    => 'required|in:Male,Female,Other',
            'stream'    => 'nullable|string',
            'grade'     => 'required|string',
            'photo'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'documents' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        // 2. Store uploaded files
        $photoPath = null;
        $docPath   = null;

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('admissions/photos', 'local');
        }

        if ($request->hasFile('documents')) {
            $docPath = $request->file('documents')->store('admissions/documents', 'local');
        }

        // 3. Send email
        try {
            Mail::to('saraswatitechschool@gmail.com')
                ->send(new AdmissionFormMail($request->except(['_token', 'photo', 'documents']), $photoPath, $docPath));

            return back()->with('success', '✅ Application submitted successfully! We will contact you soon.');
        } catch (\Exception $e) {
            Log::error('Admission Mail Error: ' . $e->getMessage());
            return back()->with('error', '❌ Failed to send your application. Please try again later.');
        }
    }
}
