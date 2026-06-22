<?php

namespace App\Http\Controllers;

use App\Models\Result;
use App\Models\ResultPublishSchedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /* ─────────────────────────────────────────
     |  CLASS + SUBJECT CONFIG
     ───────────────────────────────────────── */
    public static function classConfig(): array
    {
        return [
            'general' => [
                'Nursery' => ['subjects' => ['English','Nepali','Maths','EVS','Drawing','GK','Rhymes','Moral Science','Activity']],
                'KG'      => ['subjects' => ['English','Nepali','Maths','EVS','Drawing','GK','Rhymes','Moral Science','Activity']],
                '1'  => ['subjects' => ['English','Nepali','Maths','EVS','Drawing','GK','Moral Science','Social Studies','Health']],
                '2'  => ['subjects' => ['English','Nepali','Maths','EVS','Drawing','GK','Moral Science','Social Studies','Health']],
                '3'  => ['subjects' => ['English','Nepali','Maths','Science','Social Studies','Drawing','GK','Moral Science','Health']],
                '4'  => ['subjects' => ['English','Nepali','Maths','Science','Social Studies','Drawing','GK','Moral Science','Health']],
                '5'  => ['subjects' => ['English','Nepali','Maths','Science','Social Studies','Drawing','GK','Moral Science','Health']],
                '6'  => ['subjects' => ['English','Nepali','Maths','Science','Social Studies','Optional Maths','GK','Moral Science','Health']],
                '7'  => ['subjects' => ['English','Nepali','Maths','Science','Social Studies','Optional Maths','GK','Moral Science','Health']],
                '8'  => ['subjects' => ['English','Nepali','Maths','Science','Social Studies','Optional Maths','GK','Moral Science','Health']],
                '9'  => ['subjects' => ['English','Nepali','Maths','Science','Social Studies','Optional Maths','Health','Moral Science','GK']],
                '10' => ['subjects' => ['English','Nepali','Maths','Science','Social Studies','Optional Maths','Health','Moral Science','GK']],
                '11' => ['subjects' => ['English','Nepali','Maths','Physics','Chemistry','Biology','Social Studies','Health','GK']],
                '12' => ['subjects' => ['English','Nepali','Maths','Physics','Chemistry','Biology','Social Studies','Health','GK']],
            ],
            'technical' => [
                '9'  => ['subjects' => ['Mathematics','English','Nepali','Science','Optional Mathematics','C Programming','Electro-System','Computer Fundamentals & Applications','Website Design']],
                '10' => ['subjects' => ['Mathematics','English','Nepali','Science','Optional Mathematics','C++','DBMS','mp','Computer Hardware']],
                '11' => ['subjects' => ['Mathematics','English','Nepali','Physics','Chemistry','Java Programming','Operating System','Computer Organization & Architecture','Web & Mobile App Development']],
                '12' => ['subjects' => ['Mathematics','English','Nepali','Physics','Chemistry','Visual Programming','Computer Network','Contemporary Technology','Software Engineering & Project']],
            ],
        ];
    }

    /* ─────────────────────────────────────────
     |  AUTH
     ───────────────────────────────────────── */
    public function showLogin()
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt([
            'email'    => $request->email,
            'password' => $request->password,
            'role'     => 'admin',
        ])) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['email' => 'Invalid credentials.'])
                     ->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }

    /* ─────────────────────────────────────────
     |  DASHBOARD
     ───────────────────────────────────────── */
    public function dashboard()
    {
        $config    = self::classConfig();
        $schedules = ResultPublishSchedule::all()->keyBy(fn($s) => $s->stream . '_' . $s->class);

        $data = [
            'teachers' => User::where('role', 'teacher')->count(),
            'students' => User::where('role', 'student')->count(),
        ];

        return view('admin.dashboard', compact('data', 'config', 'schedules'));
    }

    /* ─────────────────────────────────────────
     |  RESULT SCHEDULER PAGE
     ───────────────────────────────────────── */
    public function resultScheduler()
    {
        $config    = self::classConfig();
        $schedules = ResultPublishSchedule::all()->keyBy(fn($s) => $s->stream . '_' . $s->class);

        // Upload progress per class
        $progress = [];
        foreach ($config as $stream => $classes) {
            foreach ($classes as $class => $cfg) {
                $total    = count($cfg['subjects']);
                $uploaded = Result::where('stream', $stream)
                                  ->where('class', $class)
                                  ->distinct('subject')
                                  ->count('subject');
                $progress["{$stream}_{$class}"] = [
                    'uploaded' => $uploaded,
                    'total'    => $total,
                ];
            }
        }

        return view('admin.result-scheduler', compact('config', 'schedules', 'progress'));
    }

    /* ─────────────────────────────────────────
     |  SET SCHEDULE — one class
     ───────────────────────────────────────── */
    public function setPublishSchedule(Request $request)
    {
        $request->validate([
            'stream'     => 'required|string',
            'class'      => 'required|string',
            'publish_on' => 'required|date',
        ]);

        ResultPublishSchedule::updateOrCreate(
            ['stream' => $request->stream, 'class' => $request->class],
            [
                'publish_on' => $request->publish_on,
                'executed'   => false,
                'stopped'    => false,
            ]
        );

        $formatted = Carbon::parse($request->publish_on)->format('d M Y');
        return back()->with('schedule_success', "Class {$request->class} scheduled for {$formatted}.");
    }

    /* ─────────────────────────────────────────
     |  APPLY DATE TO ALL CLASSES
     ───────────────────────────────────────── */
    public function applyScheduleAll(Request $request)
    {
        $request->validate([
            'stream'     => 'required|string',
            'publish_on' => 'required|date',
        ]);

        $config  = self::classConfig();
        $classes = array_keys($config[$request->stream] ?? []);

        foreach ($classes as $cls) {
            $alreadyLive = Result::where('stream', $request->stream)
                ->where('class', $cls)
                ->where('published', true)
                ->exists();

            if (!$alreadyLive) {
                ResultPublishSchedule::updateOrCreate(
                    ['stream' => $request->stream, 'class' => $cls],
                    [
                        'publish_on' => $request->publish_on,
                        'executed'   => false,
                        'stopped'    => false,
                    ]
                );
            }
        }

        $formatted = Carbon::parse($request->publish_on)->format('d M Y');
        return back()->with('schedule_success', "All pending classes scheduled for {$formatted}.");
    }

    /* ─────────────────────────────────────────
     |  PUBLISH NOW — immediate
     ───────────────────────────────────────── */
    public function publishNow(Request $request, $stream, $class)
    {
        Result::where('stream', $stream)
              ->where('class', $class)
              ->update(['published' => true]);

        ResultPublishSchedule::updateOrCreate(
            ['stream' => $stream, 'class' => $class],
            [
                'publish_on' => now()->toDateString(),
                'executed'   => true,
                'stopped'    => false,
            ]
        );

        return back()->with('schedule_success', "Class {$class} results are now live.");
    }

    /* ─────────────────────────────────────────
     |  STOP / UNPUBLISH
     ───────────────────────────────────────── */
    public function stopResult(Request $request, $stream, $class)
    {
        Result::where('stream', $stream)
              ->where('class', $class)
              ->update(['published' => false]);

        ResultPublishSchedule::updateOrCreate(
            ['stream' => $stream, 'class' => $class],
            [
                'executed' => false,
                'stopped'  => true,
            ]
        );

        return back()->with('schedule_success', "Class {$class} results have been hidden from students.");
    }

    /* ─────────────────────────────────────────
     |  CLEAR SCHEDULE
     ───────────────────────────────────────── */
    public function clearSchedule(Request $request, $stream, $class)
    {
        ResultPublishSchedule::where('stream', $stream)
            ->where('class', $class)
            ->delete();

        return back()->with('schedule_success', "Schedule cleared for Class {$class}.");
    }
}
