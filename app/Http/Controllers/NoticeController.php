<?php

namespace App\Http\Controllers;

use App\Models\Notice;
use App\Models\TeacherNotice;
use Illuminate\Http\Request;

class NoticeController extends Controller
{
    /* ── Hardcoded fallback notices (read-only) ── */
    private function hardcodedNotices(): array
    {
        return [
            'h1' => [
                'id'        => 'h1',
                'title'     => 'Monthly Exam Routine',
                'date'      => '2026-05-21',
                'category'  => 'exam',
                'short'     => 'Exam routine published.',
                'details'   => 'Final exam routine for all classes...',
                'image'     => 'https://scontent.fbwa3-1.fna.fbcdn.net/v/t39.30808-6/642278892_122311264544065107_7050458478897958190_n.jpg?stp=dst-jpg_tt6&cstp=mx1468x2048&ctp=s1468x2048&_nc_cat=101&ccb=1-7&_nc_sid=833d8c&_nc_ohc=WzkhlAfphFsQ7kNvwG8bwjX&_nc_oc=AdpTubZTqg4gDFQWk9Wr6Qf_lHWuPefNCSVesM3XENXmZbnA8_T65x9h3p5Vu7zZZMc&_nc_zt=23&_nc_ht=scontent.fbwa3-1.fna&_nc_gid=zGRpucT1omdIuJbPI11EgA&_nc_ss=7b2a8&oh=00_Af-UIePphH6oFZf9vpbhvh_rQIhxNgUnJldTQJoTMz06_Q&oe=6A3522FA',
                'is_urgent' => false,
                'source'    => 'admin',
                'posted_by' => 'Administration',
            ],
            'h2' => [
                'id'        => 'h2',
                'title'     => 'Admission Open',
                'date'      => '2026-05-20',
                'category'  => 'admission',
                'short'     => '+2 Admission open for Science, Management & Technical.',
                'details'   => 'Admission open for 2026 session...',
                'image'     => 'https://scontent.fbwa3-1.fna.fbcdn.net/v/t39.30808-6/702570990_122322438806065107_5504176007873745719_n.jpg?stp=dst-jpg_tt6&cstp=mx1536x1024&ctp=s1536x1024&_nc_cat=103&ccb=1-7&_nc_sid=833d8c&_nc_ohc=cRNKdTavnhAQ7kNvwHBriGX&_nc_oc=Adqh7xJmDyWXN57F2waeKCWrCpecgA4MGuZRv8Pu3fzn3PYL91xEJiwtIAukADINmZ0&_nc_zt=23&_nc_ht=scontent.fbwa3-1.fna&_nc_gid=0FvJk-EueVR74HJYmLHv3g&_nc_ss=7b2a8&oh=00_Af8DhkEgl6r4jg4Xhki-194XMgTSsifAnzwQxquJzzTGWQ&oe=6A350BA0',
                'is_urgent' => false,
                'source'    => 'admin',
                'posted_by' => 'Administration',
            ],
            'h3' => [
                'id'        => 'h3',
                'title'     => 'Cleanliness Program',
                'date'      => '2026-05-29',
                'category'  => 'events',
                'short'     => 'Every Friday we organize a cleanliness program.',
                'details'   => 'A cleanliness program was organized to promote hygiene awareness...',
                'image'     => 'https://scontent.fbwa3-1.fna.fbcdn.net/v/t39.30808-6/703085189_122322323840065107_6444868536525479261_n.jpg?stp=dst-jpg_tt6&cstp=mx480x637&ctp=s480x637&_nc_cat=102&ccb=1-7&_nc_sid=833d8c&_nc_ohc=_R5HfNyWUp8Q7kNvwEcwlSB&_nc_oc=AdrTVjAl1OCxhoaGZZOtYOf47dzCGP76MNccZAH9LzEdinyHG1l5kXZdeDULP8ny4rE&_nc_zt=23&_nc_ht=scontent.fbwa3-1.fna&_nc_gid=5hwRGKGVg3oVSLkkMxdxYA&_nc_ss=7b2a8&oh=00_Af8pxjT8Z2fLj9HdqHqMwaxNOmf9VYXw2TpbJeUgAHsakg&oe=6A3522CC',
                'is_urgent' => false,
                'source'    => 'admin',
                'posted_by' => 'Administration',
            ],
        ];
    }

    /* ── Map teacher notice categories to notice page categories ── */
    private function mapCategory(string $cat): string
    {
        return match($cat) {
            'Urgent'   => 'exam',      // shows under exam filter (red)
            'Academic' => 'exam',
            'Event'    => 'events',
            'Holiday'  => 'holiday',
            default    => 'general',
        };
    }

    /* ── Public notices list ── */
    public function index()
    {
        // 1. Hardcoded notices
        $hardcoded = array_values($this->hardcodedNotices());

        // 2. DB admin notices
        $dbNotices = [];
        try {
            $dbNotices = Notice::latest()->get()->map(fn($n) => [
                'id'        => $n->id,
                'title'     => $n->title,
                'date'      => $n->date ?? $n->created_at->toDateString(),
                'category'  => $n->category ?? 'general',
                'short'     => $n->short ?? '',
                'details'   => $n->details ?? '',
                'image'     => $n->image ?? null,
                'is_urgent' => $n->is_urgent ?? false,
                'source'    => 'admin',
                'posted_by' => 'Administration',
            ])->toArray();
        } catch (\Exception $e) {
            $dbNotices = [];
        }

        // 3. Approved teacher notices
        $teacherNotices = [];
        try {
            $teacherNotices = TeacherNotice::with('teacher')
                ->where('status', 'approved')
                ->latest('approved_at')
                ->get()
                ->map(fn($n) => [
                    'id'        => 't_' . $n->id,
                    'title'     => $n->title,
                    'date'      => ($n->approved_at ?? $n->created_at)->toDateString(),
                    'category'  => $this->mapCategory($n->category),
                    'short'     => \Illuminate\Support\Str::limit($n->body, 120),
                    'details'   => $n->body,
                    'image'     => null,
                    'is_urgent' => $n->category === 'Urgent',
                    'source'    => 'teacher',
                    'posted_by' => $n->teacher->name ?? 'Teacher',
                ])->toArray();
        } catch (\Exception $e) {
            $teacherNotices = [];
        }

        // 4. Merge all — DB admin first, then teacher, then hardcoded
        $notices = array_merge($dbNotices, $teacherNotices, $hardcoded);

        // Sort by date descending
        usort($notices, fn($a, $b) => strcmp($b['date'], $a['date']));

        return view('notices', compact('notices'));
    }

    /* ── Public notice detail ── */
    public function show($id)
    {
        // Teacher notice
        if (str_starts_with((string)$id, 't_')) {
            $tid = (int) str_replace('t_', '', $id);
            try {
                $n = TeacherNotice::with('teacher')->where('status','approved')->findOrFail($tid);
                return view('notice-details', ['notice' => [
                    'id'        => $id,
                    'title'     => $n->title,
                    'date'      => ($n->approved_at ?? $n->created_at)->toDateString(),
                    'category'  => $this->mapCategory($n->category),
                    'short'     => \Illuminate\Support\Str::limit($n->body, 120),
                    'details'   => $n->body,
                    'image'     => null,
                    'is_urgent' => $n->category === 'Urgent',
                    'source'    => 'teacher',
                    'posted_by' => $n->teacher->name ?? 'Teacher',
                ]]);
            } catch (\Exception $e) {
                abort(404);
            }
        }

        // Hardcoded notice
        if (str_starts_with((string)$id, 'h')) {
            $hardcoded = $this->hardcodedNotices();
            if (!isset($hardcoded[$id])) abort(404);
            return view('notice-details', ['notice' => $hardcoded[$id]]);
        }

        // DB notice
        try {
            $n = Notice::findOrFail($id);
            return view('notice-details', ['notice' => [
                'id'        => $n->id,
                'title'     => $n->title,
                'date'      => $n->date ?? $n->created_at->toDateString(),
                'category'  => $n->category ?? 'general',
                'short'     => $n->short ?? '',
                'details'   => $n->details ?? '',
                'image'     => $n->image ?? null,
                'is_urgent' => $n->is_urgent ?? false,
                'source'    => 'admin',
                'posted_by' => 'Administration',
            ]]);
        } catch (\Exception $e) {
            abort(404);
        }
    }

    /* ── Admin: notice management page ── */
    public function create()
    {
        $notices       = Notice::latest()->get();
        $urgentNotices = Notice::urgent()->get();
        return view('admin.notices.create', compact('notices', 'urgentNotices'));
    }

    /* ── Admin: store new notice ── */
    public function store(Request $request)
    {
        $request->validate([
            'title'     => 'required|string|max:255',
            'category'  => 'required|string',
            'short'     => 'required|string|max:500',
            'details'   => 'required|string',
            'date'      => 'required|date',
            'image'     => 'nullable|url',
            'is_urgent' => 'nullable|boolean',
        ]);

        Notice::create([
            'title'     => $request->title,
            'category'  => $request->category,
            'short'     => $request->short,
            'details'   => $request->details,
            'date'      => $request->date,
            'image'     => $request->image,
            'is_urgent' => $request->boolean('is_urgent'),
        ]);

        return redirect()->route('admin.notices.create')
                         ->with('success', 'Notice posted successfully!');
    }

    /* ── Admin: edit form ── */
    public function edit($id)
    {
        $notice        = Notice::findOrFail($id);
        $notices       = Notice::latest()->get();
        $urgentNotices = Notice::urgent()->get();
        return view('admin.notices.create', compact('notice', 'notices', 'urgentNotices'));
    }

    /* ── Admin: update ── */
    public function update(Request $request, $id)
    {
        $notice = Notice::findOrFail($id);

        $request->validate([
            'title'     => 'required|string|max:255',
            'category'  => 'required|string',
            'short'     => 'required|string|max:500',
            'details'   => 'required|string',
            'date'      => 'required|date',
            'image'     => 'nullable|url',
            'is_urgent' => 'nullable|boolean',
        ]);

        $notice->update([
            'title'     => $request->title,
            'category'  => $request->category,
            'short'     => $request->short,
            'details'   => $request->details,
            'date'      => $request->date,
            'image'     => $request->image,
            'is_urgent' => $request->boolean('is_urgent'),
        ]);

        return redirect()->route('admin.notices.create')
                         ->with('success', 'Notice updated successfully!');
    }

    /* ── Admin: delete ── */
    public function destroy($id)
    {
        Notice::findOrFail($id)->delete();
        return redirect()->route('admin.notices.create')
                         ->with('success', 'Notice deleted successfully!');
    }

    /* ── Admin: quick toggle urgent flag ── */
    public function toggleUrgent(Request $request, $id)
    {
        $notice = Notice::findOrFail($id);
        $notice->update(['is_urgent' => !$notice->is_urgent]);

        $state = $notice->is_urgent ? 'marked as urgent popup' : 'removed from urgent popup';
        return redirect()->route('admin.notices.create')
                         ->with('success', "Notice \"{$notice->title}\" {$state}.");
    }
}
