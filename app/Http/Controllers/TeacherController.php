<?php

namespace App\Http\Controllers;
 use Illuminate\Support\Facades\Hash;
use App\Models\Result;
use App\Models\User;
use App\Models\Homework;
use Illuminate\Http\Request;
use Illuminate\Support\Str;


class TeacherController extends Controller
{
public function generateCredentials(User $teacher)
{
    $password = Str::random(10);

    $teacher->update([
        'password' => Hash::make($password),
        'plain_password' => $password,
    ]);

    return back()->with('success', 'New password generated.');
}
public function changePassword(Request $request, User $teacher)
{
    $request->validate([
        'password' => 'required|min:6|confirmed',
    ]);

    $teacher->update([
        'password' => Hash::make($request->password),
        'plain_password' => $request->password,
    ]);

    return back()->with('success', 'Password updated successfully.');
}

    /* ================= UPDATE TEACHER DETAILS ================= */

    public function update(Request $request, User $teacher)
    {
        $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => 'required|email|unique:users,email,' . $teacher->id,
            'subject'          => 'nullable|string|max:255',
            'class'            => 'nullable|string|max:10',
            'stream'           => 'nullable|in:technical,general',
            'parent_phone'     => 'nullable|string|max:20',
            'whatsapp_status'  => 'nullable|in:active,inactive',
        ]);

        $teacher->update([
            'name'            => $request->name,
            'email'           => $request->email,
            'subject'         => $request->subject,
            'class'           => $request->class,
            'stream'          => $request->stream,
            'parent_phone'    => $request->parent_phone,
            'whatsapp_status' => $request->whatsapp_status ?? 'inactive',
        ]);

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Teacher details updated successfully.');
    }

    /* ================= DASHBOARD ================= */

    public function dashboard()
    {
        $teacher = auth()->user();

        $allData = \App\Helpers\StudentData::all();

        $count = function ($stream, $class) use ($allData) {
            return count($allData[$stream][$class] ?? []);
        };

        $stats = [
            'homework_count' => Homework::where('teacher_id', $teacher->id)->count(),
            'students_9'     => $count('general', '9'),
            'students_10'    => $count('general', '10'),
            'students_11'    => $count('general', '11'),
            'students_12'    => $count('general', '12'),
        ];

        return view('teacher.dashboard', compact('stats', 'teacher'));
    }

    /* ================= RESULT SELECT ================= */

    public function resultSelect()
    {
        $teacher = auth()->user();
        return redirect('/teacher/result/entry/' . $teacher->stream . '/' . $teacher->class);
    }

    public function selectClass(Request $request)
    {
        return redirect('/teacher/result/entry/' . $request->stream . '/' . $request->class);
    }

    /* ================= RESULT ENTRY PAGE ================= */

    public function resultEntry($stream, $class)
    {
        $allData  = \App\Helpers\StudentData::all();
        $names    = $allData[$stream][$class] ?? [];

        $students = User::where('role', 'student')
            ->where('class', $class)
            ->where('stream', $stream)
            ->orderBy('name')
            ->get();

        if ($students->isEmpty()) {
            $students = collect($names)->map(fn($name, $i) => (object)[
                'id'   => $i,
                'name' => $name,
            ]);
        }

        $subject = auth()->user()->subject;

        $existingResults = Result::where('subject', $subject)
            ->where('class', $class)
            ->where('stream', $stream)
            ->pluck('theory', 'student_id')
            ->toArray();

        $existingPractical = Result::where('subject', $subject)
            ->where('class', $class)
            ->where('stream', $stream)
            ->pluck('practical', 'student_id')
            ->toArray();

        return view('teacher.result.entry', compact(
            'students',
            'stream',
            'class',
            'subject',
            'existingResults',
            'existingPractical'
        ));
    }

    /* ================= STORE RESULT ================= */

    public function storeResult(Request $request)
    {
        $teacher = auth()->user();

        foreach ($request->marks as $studentId => $mark) {

            $student   = User::find($studentId);
            $theory    = $mark['theory']    ?? 0;
            $practical = $mark['practical'] ?? 0;
            $total     = $theory + $practical;

            $grade = match (true) {
                $total >= 90 => 'A+',
                $total >= 80 => 'A',
                $total >= 70 => 'B+',
                $total >= 60 => 'B',
                $total >= 50 => 'C+',
                $total >= 40 => 'C',
                $total >= 35 => 'D',
                default      => 'NG',
            };

            $gpa = match ($grade) {
                'A+'    => 4.0,
                'A'     => 3.6,
                'B+'    => 3.2,
                'B'     => 2.8,
                'C+'    => 2.4,
                'C'     => 2.0,
                'D'     => 1.6,
                default => 0.0,
            };

            Result::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'subject'    => $teacher->subject,
                ],
                [
                    'student_name' => $student?->name,
                    'teacher_name' => $teacher->name,
                    'class'        => $student?->class,
                    'stream'       => $student?->stream,
                    'subject'      => $teacher->subject,
                    'theory'       => $theory,
                    'practical'    => $practical,
                    'total'        => $total,
                    'grade'        => $grade,
                    'gpa'          => $gpa,
                    'remarks'      => $total >= 35 ? 'Pass' : 'Fail',
                ]
            );
        }

        return back()->with('success', 'Results saved successfully!');
    }

    /* ================= RESULT EDIT / UPDATE ================= */

    public function resultEdit($studentId)
    {
        $teacher = auth()->user();
        $student = User::findOrFail($studentId);
        $result  = Result::where('student_id', $studentId)
            ->where('subject', $teacher->subject)
            ->first();

        return view('teacher.result.edit', compact('student', 'result'));
    }

    public function resultUpdate(Request $request, $studentId)
    {
        $teacher   = auth()->user();
        $student   = User::findOrFail($studentId);
        $theory    = $request->theory    ?? 0;
        $practical = $request->practical ?? 0;
        $total     = $theory + $practical;

        $grade = match (true) {
            $total >= 90 => 'A+',
            $total >= 80 => 'A',
            $total >= 70 => 'B+',
            $total >= 60 => 'B',
            $total >= 50 => 'C+',
            $total >= 40 => 'C',
            $total >= 35 => 'D',
            default      => 'NG',
        };

        $gpa = match ($grade) {
            'A+'    => 4.0,
            'A'     => 3.6,
            'B+'    => 3.2,
            'B'     => 2.8,
            'C+'    => 2.4,
            'C'     => 2.0,
            'D'     => 1.6,
            default => 0.0,
        };

        Result::updateOrCreate(
            ['student_id' => $studentId, 'subject' => $teacher->subject],
            [
                'theory'    => $theory,
                'practical' => $practical,
                'total'     => $total,
                'grade'     => $grade,
                'gpa'       => $gpa,
                'remarks'   => $total >= 35 ? 'Pass' : 'Fail',
            ]
        );

        return back()->with('success', 'Result updated!');
    }

    /* ================= HOMEWORK ================= */

    public function homeworkIndex()
    {
        $teacher   = auth()->user();
        $homeworks = Homework::where('teacher_id', $teacher->id)->latest()->get();
        return view('teacher.homework.index', compact('homeworks'));
    }

    public function homeworkUpload(Request $request)
    {
        $request->validate([
            'title'   => 'required',
            'stream'  => 'required',
            'class'   => 'required',
            'subject' => 'required',
        ]);

        $filePaths = [];

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path        = $file->store('homework', 'public');
                $filePaths[] = $path;
            }
        }

        Homework::create([
            'teacher_id'  => auth()->id(),
            'title'       => $request->title,
            'description' => $request->description,
            'class'       => $request->class,
            'stream'      => $request->stream,
            'subject'     => $request->subject,
            'due_date'    => $request->due_date,
            'file'        => !empty($filePaths) ? json_encode($filePaths) : null,
        ]);

        return back()->with('success', 'Homework uploaded successfully!');
    }

    public function homeworkDelete($id)
    {
        Homework::findOrFail($id)->delete();
        return back()->with('success', 'Homework deleted successfully!');
    }

    /* ================= RESULT STATUS ================= */

    public function resultStatus($stream, $class)
    {
        $allSubjects = [
            'technical' => [
                '9'  => ['Mathematics','English','Nepali','Science','Optional Mathematics','C Programming','Electro-System','Computer Fundamentals & Applications','Website Design'],
                '10' => ['Mathematics','English','Nepali','Science','Optional Mathematics','C++','DBMS','mp','Computer Hardware'],
                '11' => ['Mathematics','English','Nepali','Physics','Chemistry','Java Programming','Operating System','Computer Organization & Architecture','Web & Mobile App Development'],
                '12' => ['Mathematics','English','Nepali','Physics','Chemistry','Visual Programming','Computer Network','Contemporary Technology','Software Engineering & Project'],
            ],
        ];

        $subjects = $allSubjects[$stream][$class] ?? [];

        $uploadedSubjects = Result::where('stream', $stream)
            ->where('class', $class)
            ->distinct()
            ->pluck('subject')
            ->toArray();

        $allUploaded = count($subjects) > 0 && count(array_diff($subjects, $uploadedSubjects)) === 0;

        $isPublished = Result::where('stream', $stream)
            ->where('class', $class)
            ->where('published', true)
            ->exists();

        return view('teacher.result.status', compact(
            'stream',
            'class',
            'subjects',
            'uploadedSubjects',
            'allUploaded',
            'isPublished'
        ));
    }

    /* ================= PUBLISH RESULT ================= */

    public function publishResult(Request $request, $stream, $class)
    {
        Result::where('stream', $stream)
            ->where('class', $class)
            ->update(['published' => true]);

        return back()->with('success', 'Results published successfully! Students can now view their results.');
    }

public function resetPassword(Request $request, $id)
{
    $teacher = User::findOrFail($id);

    $teacher->password = Hash::make($request->new_password);
    $teacher->plain_password = $request->new_password; // if you store it
    $teacher->save();

    return redirect()->back()->with([
        'success' => 'Password reset successfully',
        'new_password' => $request->new_password,
        'reset_name' => $teacher->name
    ]);
}
}
