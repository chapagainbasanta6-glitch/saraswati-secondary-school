<?php

// ╔══════════════════════════════════════════════════════════════════════════╗
// ║  FILE 1: app/Http/Controllers/Admin/AdminStudentController.php          ║
// ║  Replace your entire existing file with this.                           ║
// ╚══════════════════════════════════════════════════════════════════════════╝

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminStudentController extends Controller
{
    // ── LIST ──────────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = User::where('role', 'student');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name',          'like', "%$s%")
                  ->orWhere('email',        'like', "%$s%")
                  ->orWhere('student_code', 'like', "%$s%")
                  ->orWhere('roll_no',      'like', "%$s%");
            });
        }

        if ($request->filled('class'))  $query->where('class',  $request->class);
        if ($request->filled('stream')) $query->where('stream', $request->stream);

        $students = $query->orderBy('class')->orderBy('roll_no')->paginate(20)->withQueryString();

        return view('admin.students.index', compact('students'));
    }

    // ── DETAIL PAGE ───────────────────────────────────────────────────────
    public function show($id)
    {
        $student = User::where('role', 'student')->findOrFail($id);
        return view('admin.students.detail', compact('student'));
    }

    // ── ADD FORM ──────────────────────────────────────────────────────────
    public function create()
    {
        return view('admin.students.add');
    }

    // ── STORE ─────────────────────────────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => 'required|email|unique:users,email',
            'parent_phone'     => 'required|string|max:20',
            'class'            => 'required|in:9,10,11,12',
            'stream'           => 'required|in:technical,general',
            'subject'          => 'nullable|string|max:255',
            'callmebot_apikey' => 'nullable|string|max:255',
            'whatsapp_status'  => 'nullable|in:active,inactive',
        ]);

        $nextRoll = (User::where('role', 'student')
                        ->where('class',  $request->class)
                        ->where('stream', $request->stream)
                        ->max('roll_no') ?? 0) + 1;

        $studentCode   = self::makeStudentCode();
        $plainPassword = Str::random(8);

        User::create([
            'name'             => $request->name,
            'email'            => $request->email,
            'password'         => Hash::make($plainPassword),
            'role'             => 'student',
            'class'            => $request->class,
            'stream'           => $request->stream,
            'parent_phone'     => $request->parent_phone,
            'subject'          => $request->subject,
            'callmebot_apikey' => $request->callmebot_apikey,
            'whatsapp_status'  => $request->whatsapp_status ?? 'active',
            'roll_no'          => $nextRoll,
            'student_code'     => $studentCode,
            'plain_password'   => $plainPassword,
        ]);

        return redirect()->route('admin.students.index')
                         ->with('success', "Student added! Code: {$studentCode} | Password: {$plainPassword}");
    }

    // ── GENERATE / REGENERATE credentials ────────────────────────────────
    public function generateCredentials($id)
    {
        $student = User::where('role', 'student')->findOrFail($id);

        $studentCode   = self::makeStudentCode();
        $plainPassword = Str::random(8);

        $student->update([
            'student_code'   => $studentCode,
            'plain_password' => $plainPassword,
            'password'       => Hash::make($plainPassword),
        ]);

        return back()
            ->with('cred_id',       $student->id)
            ->with('cred_code',     $studentCode)
            ->with('cred_password', $plainPassword)
            ->with('cred_name',     $student->name)
            ->with('success',       "Credentials regenerated for {$student->name}");
    }

    // ── CHANGE PASSWORD (admin sets custom password) ──────────────────────
    public function changePassword(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|string|min:6|confirmed',
        ]);

        $student = User::where('role', 'student')->findOrFail($id);

        $student->update([
            'password'       => Hash::make($request->password),
            'plain_password' => null, // clear plain text — custom password set
        ]);

        return redirect()->route('admin.students.show', $id)
                         ->with('success', "Password updated successfully for {$student->name}. Student can now log in with the new password.");
    }

    // ── DELETE ────────────────────────────────────────────────────────────
    public function destroy($id)
    {
        $student = User::where('role', 'student')->findOrFail($id);
        $name    = $student->name;
        $student->delete();

        return redirect()->route('admin.students.index')
                         ->with('success', "Student '{$name}' has been deleted.");
    }

    // ── AJAX next roll number ─────────────────────────────────────────────
    public function nextRoll(Request $request)
    {
        $request->validate([
            'class'  => 'required|in:9,10,11,12',
            'stream' => 'required|in:technical,general',
        ]);

        $next = (User::where('role', 'student')
                     ->where('class',  $request->class)
                     ->where('stream', $request->stream)
                     ->max('roll_no') ?? 0) + 1;

        return response()->json(['roll_no' => $next]);
    }

    // ── Helper ────────────────────────────────────────────────────────────
    private static function makeStudentCode(): string
    {
        do {
            $code = 'SCH-' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
        } while (User::where('student_code', $code)->exists());

        return $code;
    }
}
