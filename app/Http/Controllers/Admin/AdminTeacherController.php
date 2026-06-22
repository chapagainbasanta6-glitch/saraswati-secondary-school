<?php

namespace App\Http\Controllers\Admin;
use App\Models\Teacher;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminTeacherController extends Controller
{
    // ================= LIST TEACHERS =================
    public function index(Request $request)
    {
        // Scope queries strictly to users registered with the 'teacher' role
        $query = User::where('role', 'teacher');

        // Search filter (Name, Email, or Subject Specialization)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%')
                  ->orWhere('subject', 'like', '%' . $search . '%');
            });
        }

        // Filter by WhatsApp Active/Inactive Status
        if ($request->filled('whatsapp_status')) {
            $query->where('whatsapp_status', $request->whatsapp_status);
        }

        $teachers = $query->latest()->paginate(10);

        return view('admin.teachers.index', compact('teachers'));
    }

    // ================= CREATE FORM =================
    public function create()
    {
        return view('admin.teachers.add');
    }

    // ================= SHOW PROFILE DETAIL =================
    public function show($id)
    {
        $teacher = User::where('role', 'teacher')->findOrFail($id);

        return view('admin.teachers.detail', compact('teacher'));
    }

    // ================= STORE TEACHER =================
    public function store(Request $request)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'email'             => 'required|email|unique:users,email',
            'password'          => 'required|min:8',
            'phone'             => 'required|string|max:20',
            'subject'           => 'required|string|max:255',
            'whatsapp_status'   => 'nullable|in:active,inactive',
            'callmebot_apikey'  => 'nullable|string|max:255',
        ]);

        User::create([
            'name'             => $request->name,
            'email'            => $request->email,
            'password'         => Hash::make($request->password),
            'plain_password'   => $request->password, // Directly saved plain text fallback
            'role'             => 'teacher',
            'phone'            => $request->phone,
            'subject'          => $request->subject,
            'whatsapp_status'  => $request->input('whatsapp_status', 'active'),
            'callmebot_apikey' => $request->callmebot_apikey,
        ]);

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Teacher profile successfully registered into database.');
    }

    // ================= REGENERATE CREDENTIALS =================
    public function generateCredentials($id)
    {
        $teacher = User::where('role', 'teacher')->findOrFail($id);

        // Generate clean random 10-character password string
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789@#';
        $newPassword = substr(str_shuffle($chars), 0, 10);

        // Directly hash and persist changes inside database fields
        $teacher->update([
            'plain_password' => $newPassword,
            'password'       => Hash::make($newPassword),
        ]);

        return redirect()->back()->with('success', 'New secure password successfully generated and saved into database.');
    }

    // ================= SET CUSTOM PROTECTED PASSWORD =================
    public function changePassword(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|string|min:6|confirmed',
        ]);

        $teacher = User::where('role', 'teacher')->findOrFail($id);

        $teacher->update([
            'password'       => Hash::make($request->password),
            'plain_password' => null, // Clear plain-text since this is an explicit custom override
        ]);

        return redirect()->back()->with('success', 'Custom protected password updated successfully!');
    }

    // ================= RESET PASSWORD (FOR MODAL ACTION) =================
    public function resetPassword($id)
    {
        $teacher = User::where('role', 'teacher')->findOrFail($id);

        $newPassword = 'Tea@' . rand(10000, 99999);

        // Directly updates the fields
        $teacher->update([
            'password'       => Hash::make($newPassword),
            'plain_password' => $newPassword,
        ]);

        return back()->with([
            'success'      => 'Password reset successfully',
            'new_password' => $newPassword,
            'reset_name'   => $teacher->name,
        ]);
    }


   public function edit($id)
{
    $teacher = User::where('role', 'teacher')->findOrFail($id);

    // We pass the teacher data to the 'add' view
    return view('admin.teachers.add', compact('teacher'));
}
    // ================= DELETE TEACHER =================
    public function destroy($id)
    {
        $teacher = User::where('role', 'teacher')->findOrFail($id);
        $name = $teacher->name;

        $teacher->delete();

        return back()->with('success', "Teacher '{$name}' deleted successfully");
    }
}
