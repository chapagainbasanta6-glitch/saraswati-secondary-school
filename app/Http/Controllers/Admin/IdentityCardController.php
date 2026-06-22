<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\IdentityCardSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class IdentityCardController extends Controller
{
    /* ─────────────────────────────
     |  INDEX
     ───────────────────────────── */
    public function index(Request $request)
    {
        $settings = IdentityCardSetting::current();

        $role   = $request->get('role', 'student');
        $stream = $request->get('stream', 'all');
        $class  = $request->get('class');

        $query = User::where('role', $role)
            ->orderBy('class')
            ->orderBy('roll_no');

        if ($stream !== 'all') {
            $query->where('stream', $stream);
        }

        if ($class) {
            $query->where('class', $class);
        }

        $users   = $query->get();
        $byClass = $users->groupBy('class');

        $streams = User::where('role', 'student')
            ->whereNotNull('stream')
            ->distinct()
            ->pluck('stream');

        $classes = User::where('role', $role)
            ->when($stream !== 'all', fn($q) => $q->where('stream', $stream))
            ->whereNotNull('class')
            ->distinct()
            ->orderBy('class')
            ->pluck('class');

        $usersJson = $users->map(fn($u) => [
            'id'           => $u->id,
            'name'         => $u->name,
            'role'         => $u->role,
            'class'        => $u->class        ?? '',
            'stream'       => $u->stream       ?? '',
            'roll_no'      => $u->roll_no      ?? '',
            'iemis'        => $u->iemis        ?? '',
            'guardian_name'=> $u->guardian_name?? '',
            'parent_phone' => $u->parent_phone ?? '',
            'address'      => $u->address      ?? '',
            'subject'      => $u->subject      ?? '',
            'email'        => $u->email        ?? '',
            'student_code' => $u->student_code ?? '',
            'photo'        => $u->photo ? asset('storage/'.$u->photo) : null,
        ]);

        return view('admin.identity-cards.index', compact(
            'users', 'usersJson', 'byClass', 'settings',
            'role', 'stream', 'class', 'streams', 'classes'
        ));
    }
public function staffIndex(Request $request, $role)
{
    // 1. Map URL slug to your database 'role' value
    $roleMap = [
        'teaching'     => 'teacher',
        'non-teaching' => 'non-teaching',
        'management'   => 'management'
    ];

    $dbRole = $roleMap[$role] ?? 'teacher';
    $settings = IdentityCardSetting::current();

    // 2. Fetch users for this specific role
    $users = User::where('role', $dbRole)
                 ->orderBy('name')
                 ->get();

    // 3. Prepare data for the view
    return view('admin.identity-cards.index', [
        'users'    => $users,
        'settings' => $settings,
        'role'     => $dbRole,
        'isStaff'  => true, // Optional flag for your view
    ]);
}
    /* ─────────────────────────────
     |  SHOW (single card)
     ───────────────────────────── */
    public function show($id)
    {
        $user     = User::findOrFail($id);
        $settings = IdentityCardSetting::current();

        return view('admin.identity-cards.card', compact('user', 'settings'));
    }

    /* ─────────────────────────────
     |  BULK (print page)
     ───────────────────────────── */
    public function bulk(Request $request)
    {
        $query = User::where('role', $request->get('role', 'student'))
            ->orderBy('class')
            ->orderBy('roll_no');

        if ($request->stream && $request->stream !== 'all') {
            $query->where('stream', $request->stream);
        }

        if ($request->class) {
            $query->where('class', $request->class);
        }

        $users    = $query->get();
        $settings = IdentityCardSetting::current();

        return view('admin.identity-cards.card', [
            'users'    => $users,
            'settings' => $settings,
            'bulk'     => true,
        ]);
    }

    /* ─────────────────────────────
     |  SETTINGS (show form)
     ───────────────────────────── */
    public function settings()
    {
        return view('admin.identity-cards.settings', [
            'settings' => IdentityCardSetting::current(),
        ]);
    }

    /* ─────────────────────────────
     |  SAVE SETTINGS
     ───────────────────────────── */
    public function saveSettings(Request $request)
    {
        $request->validate([
            'school_name'   => 'required|string|max:200',
            'primary_color' => 'required|string|max:7',
            'accent_color'  => 'required|string|max:7',
            'card_design'   => 'required',
            'card_shape'    => 'required',
            'card_size'     => 'required',
        ]);

        $settings = IdentityCardSetting::current();

        $data = $request->only([
            'school_name', 'school_address', 'school_phone',
            'school_email', 'school_website',
            'card_design', 'card_shape', 'card_size',
            'primary_color', 'accent_color', 'text_color', 'bg_color',
            'valid_from', 'valid_until', 'principal_name',
        ]);

        $data['show_barcode'] = $request->boolean('show_barcode');
        $data['show_photo']   = $request->boolean('show_photo', true);

        foreach (['logo', 'principal_signature', 'stamp'] as $file) {
            if ($request->hasFile($file)) {
                $oldKey = $file . '_path';
                if ($settings->$oldKey) {
                    Storage::disk('public')->delete($settings->$oldKey);
                }
                $data[$oldKey] = $request->file($file)->store('id-card', 'public');
            }
        }

        $settings->update($data);

        return back()->with('success', 'Settings updated successfully.');
    }

    /* ─────────────────────────────
     |  UPDATE (edit modal)
     ───────────────────────────── */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $data = $request->only([
            'name', 'role', 'class', 'stream', 'roll_no', 'iemis',
            'guardian_name', 'parent_phone', 'address', 'subject', 'email',
        ]);

        // Remove nulls so we don't overwrite existing values with blank
        $data = array_filter($data, fn($v) => $v !== null);

        if ($request->hasFile('photo')) {
            if ($user->photo) {
                Storage::disk('public')->delete($user->photo);
            }
            $data['photo'] = $request->file('photo')->store('student-photos', 'public');
        }

        $user->update($data);

        if ($request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return response()->json([
                'success' => true,
                'photo'   => $user->photo ? asset('storage/'.$user->photo) : null,
            ]);
        }

        return back()->with('success', 'Card updated successfully.');
    }

    /* ─────────────────────────────
     |  UPLOAD PHOTO
     |  Handles both:
     |    - multipart file (camera blob / file input)
     |    - base64 JSON fallback (legacy)
     ───────────────────────────── */
    public function uploadPhoto(Request $request, $id)
    {
        $user = User::findOrFail($id);

        /* ── Case 1: real file upload (camera blob or file <input>) ── */
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');

            if (! $file->isValid()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Uploaded file is invalid or corrupted.',
                ], 422);
            }

            // Delete old photo first
            if ($user->photo) {
                Storage::disk('public')->delete($user->photo);
            }

            $path = $file->store('student-photos', 'public');
            $user->update(['photo' => $path]);

            return response()->json([
                'success' => true,
                'photo'   => asset('storage/'.$path),
            ]);
        }

        /* ── Case 2: base64 JSON (legacy fallback) ── */
        $raw = $request->input('photo');
        if ($raw && str_starts_with($raw, 'data:image/')) {
            $base64 = preg_replace('#^data:image/\w+;base64,#i', '', $raw);
            $base64 = str_replace(' ', '+', $base64);
            $decoded = base64_decode($base64, strict: true);

            if ($decoded === false) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid base64 image data.',
                ], 422);
            }

            // Delete old photo first
            if ($user->photo) {
                Storage::disk('public')->delete($user->photo);
            }

            $fileName = 'student-photos/' . time() . '_' . $user->id . '.jpg';
            Storage::disk('public')->put($fileName, $decoded);
            $user->update(['photo' => $fileName]);

            return response()->json([
                'success' => true,
                'photo'   => asset('storage/'.$fileName),
            ]);
        }

        /* ── Neither case matched ── */
        return response()->json([
            'success' => false,
            'message' => 'No valid photo received. Expected a file upload or base64 data URI.',
        ], 422);
    }
}
