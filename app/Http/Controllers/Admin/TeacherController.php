<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::all();
        return view('admin.class-teachers.index', compact('teachers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:teachers,username|max:255',
            'stream' => 'required|in:General,Technical',
            'classes' => 'required|array',
        ]);

        // Auto-generate clear plain-text password for visual copy-paste confirmation
        $plainPassword = Str::random(8);

        Teacher::create([
            'name' => $request->name,
            'username' => strtolower($request->username),
            'password' => Hash::make($plainPassword),
            'stream' => $request->stream,
            'classes' => $request->classes,
        ]);

        return redirect()->back()
            ->with('generated_password', $plainPassword)
            ->with('status', 'Class Teacher registration context created successfully.');
    }

    public function regeneratePassword($id)
    {
        $teacher = Teacher::findOrFail($id);
        $plainPassword = Str::random(8);

        $teacher->update([
            'password' => Hash::make($plainPassword)
        ]);

        return redirect()->back()
            ->with('generated_password', $plainPassword)
            ->with('status', "Credentials successfully reset for Account: {$teacher->username}");
    }
}
