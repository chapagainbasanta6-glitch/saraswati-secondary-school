<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grievance;
use App\Services\FonnteService;
use Illuminate\Http\Request;

class AdminGrievanceController extends Controller
{
    // List all grievances
    public function index(Request $request)
    {
        $query = Grievance::latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('parent_name', 'like', "%$search%")
                  ->orWhere('student_name', 'like', "%$search%")
                  ->orWhere('contact_number', 'like', "%$search%");
            });
        }

        $grievances = $query->paginate(15);
        $categories = Grievance::categories();

        $counts = [
            'total'     => Grievance::count(),
            'pending'   => Grievance::where('status', 'pending')->count(),
            'in_review' => Grievance::where('status', 'in_review')->count(),
            'resolved'  => Grievance::where('status', 'resolved')->count(),
        ];

        return view('admin.grievances.index', compact('grievances', 'categories', 'counts'));
    }

    // View single grievance — auto moves to in_review
    public function show(Grievance $grievance)
    {
        if ($grievance->status === 'pending') {
            $grievance->update(['status' => 'in_review']);
        }

        $categories = Grievance::categories();
        return view('admin.grievances.show', compact('grievance', 'categories'));
    }

    // Respond / update status + send WhatsApp
    public function respond(Request $request, Grievance $grievance)
    {
        $request->validate([
            'status'         => 'required|in:pending,in_review,resolved,closed',
            'admin_response' => 'nullable|string|max:2000',
        ]);

        $grievance->update([
            'status'         => $request->status,
            'admin_response' => $request->admin_response,
            'responded_at'   => now(),
        ]);

        // WhatsApp notification to parent
        $statusLabels = [
            'pending'   => 'is pending review',
            'in_review' => 'is currently being reviewed by our administration',
            'resolved'  => 'has been resolved',
            'closed'    => 'has been closed',
        ];

        $statusText = $statusLabels[$request->status] ?? 'has been updated';

        $message = "🏫 *Saraswati Secondary School*\n\n"
                 . "Dear *{$grievance->parent_name}*,\n\n"
                 . "Your grievance regarding *{$grievance->categoryLabel()}* "
                 . "submitted for student *{$grievance->student_name}* "
                 . "{$statusText}.\n\n"
                 . ($request->admin_response
                     ? "📋 *Admin Note:*\n{$request->admin_response}\n\n"
                     : "")
                 . "For further queries, please contact us:\n"
                 . "📞 023-570620 | 9852675320\n"
                 . "🏫 Damak-9, Itabhatta, Jhapa, Nepal";

        (new FonnteService())->send($grievance->contact_number, $message);

        return back()->with('success', 'Grievance updated and WhatsApp notification sent. ✅');
    }

    // Delete grievance
    public function destroy(Grievance $grievance)
    {
        if ($grievance->attachment) {
            \Storage::disk('public')->delete($grievance->attachment);
        }

        $grievance->delete();

        return redirect()->route('admin.grievances.index')
                         ->with('success', 'Grievance deleted successfully.');
    }
}
