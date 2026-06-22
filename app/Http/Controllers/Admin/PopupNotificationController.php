<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PopupNotification;
use Illuminate\Http\Request;

class PopupNotificationController extends Controller
{
    public function index()
    {
        $notifications = PopupNotification::latest()->paginate(15);
        return view('admin.notifications.index', compact('notifications'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:100',
            'message'      => 'required|string|max:500',
            'type'         => 'required|in:holiday,event,exam,general',
            'holiday_kind' => 'nullable|required_if:type,holiday|in:full,partial',
            'date_from'    => 'nullable|date',
            'date_to'      => 'nullable|date|after_or_equal:date_from',
            'is_active'    => 'boolean',
        ]);

        // holiday_kind only makes sense for holiday type
        if ($validated['type'] !== 'holiday') {
            $validated['holiday_kind'] = null;
        }

        $validated['is_active'] = $request->boolean('is_active', true);

        PopupNotification::create($validated);

        return redirect()->route('admin.notifications.index')
            ->with('success', 'Notification sent successfully!');
    }

    public function toggle(PopupNotification $notification)
    {
        $notification->update(['is_active' => !$notification->is_active]);

        return back()->with('success', 'Notification status updated.');
    }

    public function destroy(PopupNotification $notification)
    {
        $notification->delete();

        return back()->with('success', 'Notification deleted.');
    }

    /**
     * API endpoint — used by the homepage JS to fetch active popups
     * and determine office status.
     */
    public function activeJson()
    {
        $active = PopupNotification::active()->latest()->get();

        // Determine office/school status from active holiday notifications
        $fullHoliday    = $active->contains(fn($n) => $n->isFullAdminHoliday());
        $partialHoliday = !$fullHoliday && $active->contains(fn($n) => $n->isPartialHoliday());

        return response()->json([
            'notifications'   => $active->values(),
            'full_holiday'    => $fullHoliday,
            'partial_holiday' => $partialHoliday,
            // convenience flag consumed by header live-status
            'office_status'   => $fullHoliday
                ? 'closed'
                : ($partialHoliday ? 'admin_open' : 'open'),
        ]);
    }
}
