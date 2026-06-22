<?php

namespace App\Http\Controllers;

use App\Models\GalleryItem;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    // ALBUMS PAGE — show distinct albums with cover + count
    public function albums()
    {
        $albums = GalleryItem::where('type', 'image')
            ->whereNotNull('album')
            ->get()
            ->groupBy('album')
            ->map(function ($items, $albumName) {
                return [
                    'name'   => $albumName,
                    'cover'  => asset('storage/' . $items->first()->file),
                    'photos' => $items->count(),
                    'items'  => $items,
                ];
            });

        return view('gallery.albums', compact('albums'));
    }

    // SINGLE ALBUM
    public function albumDetails($album)
    {
        $images = GalleryItem::where('type', 'image')
            ->where('album', $album)
            ->latest()
            ->get();

        return view('gallery.album-details', compact('images', 'album'));
    }

    // VIDEOS PAGE
    public function videos()
    {
        $videos = GalleryItem::where('type', 'video')->latest()->get();
        return view('gallery.videos', compact('videos'));
    }
}
