<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Api\AttendanceController;
use App\Models\Teacher;

/*
|--------------------------------------------------------------------------
| Attendance API — used by the React teacher attendance portal
| No auth required (portal uses its own credential system)
|--------------------------------------------------------------------------
*/
Route::post('/attendance/save',   [AttendanceController::class, 'save']);
Route::get('/attendance/monthly', [AttendanceController::class, 'monthlyReport']);
Route::get('/attendance/summary', [AttendanceController::class, 'summary']);
use App\Http\Controllers\Admin\PopupNotificationController;

Route::get('/notifications/active', [PopupNotificationController::class, 'activeJson']);
/*
|--------------------------------------------------------------------------
| Teacher Auth — kept for future mobile / API use
|--------------------------------------------------------------------------
*/
Route::post('/teacher/login', function (Request $request) {
    $request->validate([
        'username' => 'required|string',
        'password' => 'required|string',
    ]);

    $teacher = Teacher::where('email', $request->username)->first();

    if (!$teacher || !Hash::check($request->password, $teacher->password)) {
        return response()->json(['message' => 'Invalid credentials.'], 401);
    }

    return response()->json([
        'teacher' => [
            'id'      => $teacher->id,
            'name'    => $teacher->name,
            'stream'  => $teacher->stream ?? 'general',
            'classes' => $teacher->class ? [$teacher->class] : [],
        ],
    ]);

});
