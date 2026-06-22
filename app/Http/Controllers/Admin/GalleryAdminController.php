<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryAdminController extends Controller
{
    // List all items
    public function index()
    {
        $items = GalleryItem::latest()->paginate(20);
        return view('admin.gallery.index', compact('items'));
    }

    // Show upload form
    public function create()
    {
        return view('admin.gallery.create');
    }

    // Store uploaded file
    public function store(Request $request)
    {
        $request->validate([
            'type'  => 'required|in:image,video',
            'album' => 'nullable|string|max:100',
            'title' => 'nullable|string|max:200',
            'file'  => 'required_if:type,image|nullable|file|mimes:jpg,jpeg,png,webp,gif|max:5120',
            'video_url' => 'required_if:type,video|nullable|url',
        ]);

        if ($request->type === 'image') {
            $path = $request->file('file')->store('gallery', 'public');
            $file = $path;
        } else {
            $file = $request->video_url;
        }

        GalleryItem::create([
            'type'  => $request->type,
            'album' => $request->album,
            'title' => $request->title,
            'file'  => $file,
        ]);

        return redirect()->route('admin.gallery.index')
                         ->with('success', 'Item added successfully!');
    }

    // Delete item
    public function destroy(GalleryItem $galleryItem)
    {
        // Delete file from disk if image
        if ($galleryItem->type === 'image') {
            Storage::disk('public')->delete($galleryItem->file);
        }

        $galleryItem->delete();

        return back()->with('success', 'Item deleted.');
    }
}
