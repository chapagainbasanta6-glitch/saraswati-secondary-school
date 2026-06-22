<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Controllers
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Admin\AdminStudentController;
use App\Http\Controllers\Admin\AttendanceReportController;
use App\Http\Controllers\Admin\AdminTeacherController;
use App\Http\Controllers\Admin\IdentityCardController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TeacherAuthController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TeacherDashboardController;
use App\Http\Controllers\TeacherLeaveController;
use App\Http\Controllers\TeacherNoticeController;
use App\Http\Controllers\AdminTeacherRequestsController;

use App\Http\Controllers\Student\StudentAuthController;
use App\Http\Controllers\StudentController;

use App\Http\Controllers\PageController;
use App\Http\Controllers\AdmissionController;


use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AttendanceMarkController;
use App\Http\Controllers\TimetableController;
use App\Http\Controllers\ExamScheduleController;
use App\Http\Controllers\AnnouncementController;

use App\Http\Controllers\ResultsController;
use App\Http\Controllers\StudyMaterialController;
use App\Http\Controllers\LeaveController;

use App\Http\Controllers\EventController;
use App\Http\Controllers\NoticeController;
use App\Http\Controllers\GalleryController;

use App\Http\Controllers\AdmitCardController;
use App\Http\Controllers\StreamController;
use App\Http\Controllers\BusLocationController;
use App\Http\Controllers\SimsController;
use App\Http\Controllers\Admin\GalleryAdminController;
use App\Http\Controllers\Teacher\TeacherGalleryController;
use App\Http\Controllers\AiController;
use App\Http\Controllers\Sims\PortalAuthController;
use App\Http\Controllers\Sims\ClassTeacherAttendanceController;
use App\Http\Controllers\GrievanceController;
use App\Http\Controllers\Admin\AdminGrievanceController;
use App\Http\Controllers\Admin\PopupNoticeController;
use App\Http\Controllers\Admin\PopupNotificationController;

/*
|--------------------------------------------------------------------------
| Public Pages
|--------------------------------------------------------------------------
*/
// Public
Route::get('/admission',        [AdmissionController::class, 'index']);

Route::post('/entrance-submit', [AdmissionController::class, 'submit']);
Route::post('/grievance', [GrievanceController::class, 'store'])->name('grievance.store');
Route::get('/', function () {
    $urgentNotices = \App\Models\Notice::urgent()->get();
    return view('home', compact('urgentNotices'));
})->name('home');

Route::view('/about',         'about');
Route::view('/streams',       'streams');
Route::view('/contact',       'contact');
Route::view('/notice',        'notice');
Route::view('/entrance-form', 'entrance-form');

Route::view('/about-school',         'about.school');
Route::view('/teaching-staff',       'about.teaching_staff');
Route::view('/non-teaching-staff',   'about.non_teaching_staff');
Route::view('/management-committee', 'about.management_committee');

Route::get('/autism-centre', [PageController::class, 'autismCentre'])->name('autism.centre');

Route::get('/students',          fn () => redirect('/students/all'));
Route::get('/students/all',      [StudentController::class, 'allStudents']);
Route::get('/students/captains', [StudentController::class, 'captains']);


/*
| Admission & Entrance
|--------------------------------------------------------------------------
*/
Route::get('/entrance', function () {
    return view('admission.entrance');
});
Route::get('/admission',        [AdmissionController::class, 'index'])->name('admission');

Route::get('/entrance',         fn () => view('admission.entrance'));
Route::post('/entrance',        fn () => back()->with('success', 'Submitted!'))->name('entrance.store');
Route::post('/contact',         fn () => redirect('/#contact')->with('success', 'Message sent!'))->name('contact.send');

/*
|--------------------------------------------------------------------------
| Results & Cards
|--------------------------------------------------------------------------
*/
Route::get('/results',         [ResultsController::class,   'index']);
Route::get('/admit-card/{id}', [AdmitCardController::class, 'show'])->name('admit.card');

/*
|--------------------------------------------------------------------------
| Streams
|--------------------------------------------------------------------------
*/
Route::get('/streams/technical', [StreamController::class, 'technical']);
Route::get('/streams/general',   [StreamController::class, 'general']);

/*
|--------------------------------------------------------------------------
| Events / Notices / Gallery
|--------------------------------------------------------------------------
*/
Route::get('/events',         [EventController::class,   'index'])->name('events.index');
Route::get('/notices',        [NoticeController::class,  'index'])->name('notices.index');
Route::get('/notices/{id}',   [NoticeController::class,  'show'])->name('notices.show');

Route::get('/gallery/albums',      [GalleryController::class, 'albums']);
Route::get('/gallery/album/{id}',  [GalleryController::class, 'albumDetails']);
Route::get('/gallery/videos',      [GalleryController::class, 'videos']);

/*
|--------------------------------------------------------------------------
| Bus System
|--------------------------------------------------------------------------
*/
Route::get('/bus-location', [BusLocationController::class, 'index'])->name('bus.map');
Route::get('/bus-driver',   [BusLocationController::class, 'driver'])->name('bus.driver');

/*
|--------------------------------------------------------------------------
| AI Chat
|--------------------------------------------------------------------------
*/
Route::post('/ai-chat', [AiController::class, 'chat'])->name('ai.chat');

Route::post('/saraswati-chat', function (Request $request) {
    $request->validate([
        'messages'         => 'required|array',
        'messages.*.role'    => 'required|in:user,assistant',
        'messages.*.content' => 'required|string|max:4000',
    ]);

    $messages = collect($request->messages)->takeLast(20)->values()->toArray();

    $response = Http::withHeaders([
        'x-api-key'         => config('services.anthropic.key'),
        'anthropic-version' => '2023-06-01',
        'Content-Type'      => 'application/json',
    ])->timeout(30)->post('https://api.anthropic.com/v1/messages', [
        'model'      => 'claude-sonnet-4-6',
        'max_tokens' => 1000,
        'system'     => 'You are Saraswati AI, the intelligent virtual assistant of this school\'s website.
Your name comes from the Hindu goddess of knowledge, wisdom, and learning.

Your personality:
- Warm, encouraging, and professional — like a caring teacher
- Patient and thorough in explanations
- Enthusiastic about learning and curiosity
- You speak English clearly but can understand Nepali questions too

Your abilities:
- You can answer questions on ANY topic in the universe: science, math, history, literature,
  geography, technology, philosophy, art, music, health, law, economics, coding, culture,
  religion, sports, nature — absolutely everything
- You give school-appropriate, accurate, helpful answers
- For school-specific questions (admissions, fees, schedule), you say the teachers will
  clarify details but give general guidance
- You never refuse to help; you always find a way to be useful

When teachers are offline, you are the school\'s 24/7 knowledge companion.
Keep responses concise (2–4 sentences) but complete. Use simple language.',
        'messages' => $messages,
    ]);

    if ($response->failed()) {
        return response()->json(['error' => 'AI service unavailable'], 502);
    }

    $data = $response->json();
    return response()->json([
        'reply' => collect($data['content'] ?? [])
            ->where('type', 'text')
            ->pluck('text')
            ->implode(''),
    ]);
})->middleware('throttle:30,1');

/*
|--------------------------------------------------------------------------
| SIMS Portal
|--------------------------------------------------------------------------
*/
Route::get('/sims', [SimsController::class, 'index'])->name('sims.dashboard');

Route::get('/sims/attendance/month-data', [AttendanceController::class, 'monthData'])->name('sims.attendance.data');
Route::post('/sims/update-bus-location',  [BusLocationController::class, 'update']);
Route::post('/sims/stop-bus-location',    [BusLocationController::class, 'stop']);
Route::get('/sims/get-bus-location',      [BusLocationController::class, 'getLocation']);

Route::prefix('sims')->name('sims.')->group(function () {
    Route::get('/',     [SimsController::class,   'index'])->name('index');
    Route::get('/login',[PortalAuthController::class, 'showLogin'])->name('portal');
    Route::post('/login',[PortalAuthController::class, 'login'])->name('login');

    Route::middleware('auth')->group(function () {
        Route::get('/attendance',         [ClassTeacherAttendanceController::class, 'index'])->name('attendance.index');
        Route::post('/attendance/store',  [ClassTeacherAttendanceController::class, 'store'])->name('attendance.store');
        Route::post('/logout',            [PortalAuthController::class, 'logout'])->name('logout');
    });
});

/*
|--------------------------------------------------------------------------
| Redirects
|--------------------------------------------------------------------------
*/
Route::get('/admin',   fn () => redirect()->route('admin.login'));
Route::get('/teacher', fn () => redirect()->route('teacher.login'));
Route::get('/student', fn () => redirect()->route('student.login'));

/*
|--------------------------------------------------------------------------
| Test SMS (remove in production)
|--------------------------------------------------------------------------
*/
Route::get('/testsms', function () {
    Http::post('http://192.168.1.76:8082', [
        'phone' => '9807997655',
        'text'  => 'Test SMS from Laravel',
    ]);
    return 'SMS Sent';
});

/*
|--------------------------------------------------------------------------
| Admin Auth
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login',   [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login',  [AdminAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| Admin Panel
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {


    Route::get('/notifications',           [PopupNotificationController::class, 'index'])
        ->name('notifications.index');

    Route::post('/notifications',          [PopupNotificationController::class, 'store'])
        ->name('notifications.store');

    Route::patch('/notifications/{notification}/toggle', [PopupNotificationController::class, 'toggle'])
        ->name('notifications.toggle');

    Route::delete('/notifications/{notification}',       [PopupNotificationController::class, 'destroy'])
        ->name('notifications.destroy');
// Grievances
Route::get('/grievances',              [AdminGrievanceController::class, 'index'])->name('grievances.index');
Route::get('/grievances/{grievance}',  [AdminGrievanceController::class, 'show'])->name('grievances.show');
Route::patch('/grievances/{grievance}',[AdminGrievanceController::class, 'respond'])->name('grievances.respond');
Route::delete('/grievances/{grievance}',[AdminGrievanceController::class, 'destroy'])->name('grievances.destroy');
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Attendance
    Route::get('/attendance',                      [AttendanceController::class,      'index'])->name('attendance.index');
    Route::get('/attendance-report',               [AttendanceReportController::class, 'index'])->name('attendance.report');
    Route::get('/attendance-report/data',          [AttendanceReportController::class, 'getReportData'])->name('attendance.report.data');
    Route::get('/attendance-report/export',        [AttendanceReportController::class, 'exportCsv'])->name('attendance.report.export');
    Route::get('/attendance-report/class-details', [AttendanceReportController::class, 'getClassDetails'])->name('attendance.class.details');
    Route::get('/attendance/print/{class}/{stream}/{date}', [AttendanceReportController::class, 'printClass'])->name('attendance.print');

    // Teachers
    Route::get('/teachers',                          [AdminTeacherController::class, 'index'])->name('teachers.index');
    Route::get('/teachers/add',                      [AdminTeacherController::class, 'create'])->name('teachers.create');
    Route::post('/teachers/store',                   [AdminTeacherController::class, 'store'])->name('teachers.store');
    Route::get('/teachers/{id}',                     [AdminTeacherController::class, 'show'])->name('teachers.show');
    Route::get('/teachers/{id}/edit',                [AdminTeacherController::class, 'edit'])->name('teachers.edit');
    Route::put('/teachers/{id}',                     [AdminTeacherController::class, 'update'])->name('teachers.update');
    Route::delete('/teachers/{id}',                  [AdminTeacherController::class, 'destroy'])->name('teachers.destroy');
    Route::post('/teachers/{id}/generate',           [AdminTeacherController::class, 'generateCredentials'])->name('teachers.generateCredentials');
    Route::post('/teachers/{id}/change-password',    [AdminTeacherController::class, 'changePassword'])->name('teachers.changePassword');
    Route::post('/teachers/{id}/reset-password',     [TeacherController::class,      'resetPassword'])->name('teachers.resetPassword');

    // Students
    Route::prefix('students')->name('students.')->group(function () {
        Route::get('/',                      [AdminStudentController::class, 'index'])->name('index');
        Route::get('/add',                   [AdminStudentController::class, 'create'])->name('create');
        Route::get('/next-roll',             [AdminStudentController::class, 'nextRoll'])->name('nextRoll');
        Route::post('/store',                [AdminStudentController::class, 'store'])->name('store');
        Route::get('/{id}',                  [AdminStudentController::class, 'show'])->name('show');
        Route::post('/{id}/generate-creds',  [AdminStudentController::class, 'generateCredentials'])->name('generateCredentials');
        Route::post('/{id}/change-password', [AdminStudentController::class, 'changePassword'])->name('changePassword');
        Route::delete('/{id}',               [AdminStudentController::class, 'destroy'])->name('destroy');
    });

    // Results
    Route::get('/result/scheduler',                              [AdminController::class, 'resultScheduler'])->name('result.scheduler');
    Route::post('/result/schedule/set',                          [AdminController::class, 'setPublishSchedule'])->name('result.schedule.set');
    Route::post('/result/schedule/apply-all',                    [AdminController::class, 'applyScheduleAll'])->name('result.schedule.applyAll');
    Route::post('/result/schedule/publish-now/{stream}/{class}', [AdminController::class, 'publishNow'])->name('result.schedule.publishNow');
    Route::post('/result/schedule/stop/{stream}/{class}',        [AdminController::class, 'stopResult'])->name('result.schedule.stop');
    Route::post('/result/schedule/clear/{stream}/{class}',       [AdminController::class, 'clearSchedule'])->name('result.schedule.clear');
    Route::get('/result/status/{stream}/{class}',                [TeacherController::class, 'resultStatus'])->name('result.status');

    // Identity Cards
    Route::prefix('identity-cards')->name('identity-cards.')->group(function () {
        Route::get('/',            [IdentityCardController::class, 'index'])->name('index');
        Route::get('/settings',    [IdentityCardController::class, 'settings'])->name('settings');
        Route::post('/settings',   [IdentityCardController::class, 'saveSettings'])->name('save-settings');
        Route::get('/card/{id}',   [IdentityCardController::class, 'show'])->name('show');
        Route::get('/bulk',        [IdentityCardController::class, 'bulk'])->name('bulk');
        Route::post('/photo/{id}', [IdentityCardController::class, 'uploadPhoto'])->name('upload-photo');
        Route::patch('/{id}',      [IdentityCardController::class, 'update'])->name('update');
        Route::get('/staff/{role}', [IdentityCardController::class, 'staffIndex'])
             ->where('role', 'teaching|non-teaching|management')
             ->name('staff.index');
        Route::get('/set-view', function (Request $req) {
            session(['idcard_view' => $req->get('view', 'grid')]);
            return response()->noContent();
        })->name('set-view');
    });

    // Events & Notices
    Route::resource('events',  EventController::class)->except(['show']);
    Route::resource('notices', NoticeController::class)->except(['show']);
    Route::post('/notices/{id}/toggle-urgent', [NoticeController::class, 'toggleUrgent'])->name('notices.toggleUrgent');

    // Gallery
    Route::get('gallery',                [GalleryAdminController::class, 'index'])->name('gallery.index');
    Route::get('gallery/create',         [GalleryAdminController::class, 'create'])->name('gallery.create');
    Route::post('gallery',               [GalleryAdminController::class, 'store'])->name('gallery.store');
    Route::delete('gallery/{galleryItem}',[GalleryAdminController::class, 'destroy'])->name('gallery.destroy');

    // Teacher Leave Requests
    Route::get('/teacher-leaves',                  [AdminTeacherRequestsController::class, 'leaveIndex'])->name('teacher.leave.index');
    Route::post('/teacher-leaves/{leave}/approve', [AdminTeacherRequestsController::class, 'leaveApprove'])->name('teacher.leave.approve');
    Route::post('/teacher-leaves/{leave}/decline', [AdminTeacherRequestsController::class, 'leaveDecline'])->name('teacher.leave.decline');

    // Teacher Notice Requests
    Route::get('/teacher-notices',                   [AdminTeacherRequestsController::class, 'noticeIndex'])->name('teacher.notice.index');
    Route::post('/teacher-notices/{notice}/approve', [AdminTeacherRequestsController::class, 'noticeApprove'])->name('teacher.notice.approve');
    Route::post('/teacher-notices/{notice}/cancel',  [AdminTeacherRequestsController::class, 'noticeCancel'])->name('teacher.notice.cancel');
});

/*
|--------------------------------------------------------------------------
| Teacher Panel
|--------------------------------------------------------------------------
*/
Route::prefix('teacher')->name('teacher.')->group(function () {

    // Auth (no middleware)
    Route::get('/login',   [TeacherAuthController::class, 'showLogin'])->name('login');
    Route::post('/login',  [TeacherAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [TeacherAuthController::class, 'logout'])->name('logout');

    Route::middleware(['auth', 'teacher'])->group(function () {

        // Dashboard
        Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');

        // Homework
        Route::get('/homework',         [TeacherController::class, 'homeworkIndex'])->name('homework.index');
        Route::post('/homework/upload', [TeacherController::class, 'homeworkUpload'])->name('homework.upload');
        Route::delete('/homework/{id}', [TeacherController::class, 'homeworkDelete'])->name('homework.delete');

        // Results
        Route::get('/result/select',                    [TeacherController::class, 'resultSelect'])->name('result.select');
        Route::get('/result/entry/{stream}/{class}',    [TeacherController::class, 'resultEntry'])->name('result.entry');
        Route::post('/result/store',                    [TeacherController::class, 'storeResult'])->name('result.store');
        Route::get('/result/status/{stream}/{class}',   [TeacherController::class, 'resultStatus'])->name('result.status');
        Route::post('/result/publish/{stream}/{class}', [TeacherController::class, 'publishResult'])->name('result.publish');

        // Study Materials
        Route::get('/materials',         [StudyMaterialController::class, 'index'])->name('materials');
        Route::get('/materials/create',  [StudyMaterialController::class, 'create'])->name('materials.create');
        Route::post('/materials/store',  [StudyMaterialController::class, 'store'])->name('materials.store');
        Route::delete('/materials/{id}', [StudyMaterialController::class, 'destroy'])->name('materials.destroy');

        // Student Leave (teacher approval)
        Route::get('/leave-requests',      [LeaveController::class, 'teacherIndex'])->name('leave.requests');
        Route::post('/leave/approve/{id}', [LeaveController::class, 'approve'])->name('leave.approve');
        Route::post('/leave/reject/{id}',  [LeaveController::class, 'reject'])->name('leave.reject');

        // Teacher's Own Leave
        Route::post('/my-leave/apply',            [TeacherLeaveController::class, 'apply'])->name('leave.apply');
        Route::delete('/my-leave/{leave}/cancel', [TeacherLeaveController::class, 'cancel'])->name('leave.cancel');

        // Teacher Notice Submissions
        Route::post('/notice/submit',              [TeacherNoticeController::class, 'submit'])->name('notice.submit');
        Route::delete('/notice/{notice}/withdraw', [TeacherNoticeController::class, 'withdraw'])->name('notice.withdraw');

        // Attendance Marking
        Route::get('/attendance-mark',        [AttendanceMarkController::class, 'index'])->name('attendance.mark.index');
        Route::get('/attendance-mark/create', [AttendanceMarkController::class, 'create'])->name('attendance.mark.create');
        Route::post('/attendance-mark',       [AttendanceMarkController::class, 'store'])->name('attendance.mark.store');

        // Timetable
        Route::get('/timetable',         [TimetableController::class, 'index'])->name('timetable.index');
        Route::get('/timetable/create',  [TimetableController::class, 'create'])->name('timetable.create');
        Route::post('/timetable',        [TimetableController::class, 'store'])->name('timetable.store');
        Route::delete('/timetable/{id}', [TimetableController::class, 'destroy'])->name('timetable.destroy');

        // Exam Schedule
        Route::get('/exams',         [ExamScheduleController::class, 'index'])->name('exams.index');
        Route::get('/exams/create',  [ExamScheduleController::class, 'create'])->name('exams.create');
        Route::post('/exams',        [ExamScheduleController::class, 'store'])->name('exams.store');
        Route::delete('/exams/{id}', [ExamScheduleController::class, 'destroy'])->name('exams.destroy');

        // Announcements
        Route::get('/announcements',         [AnnouncementController::class, 'index'])->name('announcements.index');
        Route::get('/announcements/create',  [AnnouncementController::class, 'create'])->name('announcements.create');
        Route::post('/announcements',        [AnnouncementController::class, 'store'])->name('announcements.store');
        Route::delete('/announcements/{id}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');

        // Gallery
        Route::get('gallery/upload',        [TeacherGalleryController::class, 'create'])->name('gallery.create');
        Route::post('gallery',              [TeacherGalleryController::class, 'store'])->name('gallery.store');
        Route::delete('gallery/{galleryItem}',[TeacherGalleryController::class, 'destroy'])->name('gallery.destroy');
    });

    // Attendance system (no auth guard)
    Route::prefix('attendance-system')->name('attendance.')->group(function () {
        Route::get('/',        fn () => view('attendance'))->name('index');
        Route::post('/save',   [AttendanceController::class, 'save'])->name('store');
        Route::get('/report',  [AttendanceController::class, 'report'])->name('report');
        Route::get('/monthly', [AttendanceController::class, 'monthlyReport'])->name('monthly');
        Route::get('/students',[AttendanceController::class, 'students'])->name('students');
        Route::post('/students',[AttendanceController::class, 'storeStudent'])->name('students.store');
    });
});

/*
|--------------------------------------------------------------------------
| Student Panel
|--------------------------------------------------------------------------
*/
Route::prefix('student')->name('student.')->group(function () {

    Route::get('/login',   [StudentAuthController::class, 'showLogin'])->name('login');
    Route::post('/login',  [StudentAuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [StudentAuthController::class, 'logout'])->name('logout');

    Route::middleware(['student'])->group(function () {
        Route::get('/dashboard',  [StudentAuthController::class,  'dashboard'])->name('dashboard');
        Route::get('/homework',   [StudentController::class,       'homework'])->name('homework');
        Route::get('/result',     [StudentController::class,       'result'])->name('result');

        Route::get('/materials',               [StudyMaterialController::class, 'studentIndex'])->name('materials');
        Route::get('/materials/download/{id}', [StudyMaterialController::class, 'download'])->name('materials.download');

        Route::get('/leave',        [LeaveController::class, 'index'])->name('leave');
        Route::post('/leave/store', [LeaveController::class, 'store'])->name('leave.store');
        Route::get('/leave/status', [LeaveController::class, 'status'])->name('leave.status');

        Route::get('/attendance',    [AttendanceMarkController::class, 'studentView'])->name('attendance');
        Route::get('/timetable',     [TimetableController::class,      'studentView'])->name('timetable');
        Route::get('/exams',         [ExamScheduleController::class,   'studentView'])->name('exams');
        Route::get('/announcements', [AnnouncementController::class,   'studentView'])->name('announcements');
    });
});


// Admin (inside your existing admin middleware group)
Route::prefix('grievances')->name('grievances.')->group(function () {
    Route::get('/',                    [AdminGrievanceController::class, 'index'])->name('index');
    Route::get('/{grievance}',         [AdminGrievanceController::class, 'show'])->name('show');
    Route::patch('/{grievance}',       [AdminGrievanceController::class, 'respond'])->name('respond');
    Route::delete('/{grievance}',      [AdminGrievanceController::class, 'destroy'])->name('destroy');
});

require __DIR__ . '/auth.php';
