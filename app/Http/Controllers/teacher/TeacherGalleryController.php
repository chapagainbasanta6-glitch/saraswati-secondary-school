<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeacherGalleryController extends Controller
{
    // Show upload form + teacher's own uploads
    public function create()
    {
        $myUploads = GalleryItem::where('uploaded_by', auth()->id())
                                ->latest()
                                ->get();
        return view('teacher.gallery.create', compact('myUploads'));
    }

    // Store
    public function store(Request $request)
    {
        $request->validate([
            'type'      => 'required|in:image,video',
            'album'     => 'nullable|string|max:100',
            'title'     => 'nullable|string|max:200',
            'file'      => 'required_if:type,image|nullable|file|mimes:jpg,jpeg,png,webp,gif|max:5120',
            'video_url' => 'required_if:type,video|nullable|url',
        ]);

        if ($request->type === 'image') {
            $path = $request->file('file')->store('gallery', 'public');
            $file = $path;
        } else {
            $file = $request->video_url;
        }

        GalleryItem::create([
            'type'        => $request->type,
            'album'       => $request->album,
            'title'       => $request->title,
            'file'        => $file,
            'uploaded_by' => auth()->id(),
        ]);

        return back()->with('gallery_success', 'Uploaded successfully!');
    }

    // Delete own upload only
    public function destroy(GalleryItem $galleryItem)
    {
        abort_unless($galleryItem->uploaded_by === auth()->id(), 403);

        if ($galleryItem->type === 'image') {
            Storage::disk('public')->delete($galleryItem->file);
        }

        $galleryItem->delete();
        return back()->with('gallery_success', 'Item deleted.');
    }
}
