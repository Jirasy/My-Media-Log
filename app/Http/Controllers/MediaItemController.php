<?php

namespace App\Http\Controllers;

use App\Models\MediaItem;
use Illuminate\Http\Request;

class MediaItemController extends Controller
{
    public function index()
    {
        $items = MediaItem::withCount('logs')->latest()->get();
    return view('media.index', compact('items'));
    }

    public function create()
    {
        return view('media.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'    => 'required|string|max:255',
            'category' => 'required|in:film,anime,game',
            'status'   => 'required|in:wishlist,watching,completed',
            'rating'   => 'nullable|integer|min:1|max:10',
            'notes'    => 'nullable|string',
        ]);

        MediaItem::create($validated);

        return redirect()->route('media.index')
            ->with('success', 'Item berhasil ditambahkan ke watchlist!');
    }

    public function show(MediaItem $media)
    {
        $media->load('logs');
        return view('media.show', compact('media'));
    }   

    public function edit(MediaItem $media)
    {
    return view('media.edit', compact('media'));
    }

     function update(Request $request, MediaItem $media)
    {
    $validated = $request->validate([
        'title'    => 'required|string|max:255',
        'category' => 'required|in:film,anime,game',
        'status'   => 'required|in:wishlist,watching,completed',
        'rating'   => 'nullable|integer|min:1|max:10',
        'notes'    => 'nullable|string',
    ]);

    $media->update($validated);

    return redirect()->route('media.index')
        ->with('success', 'Data berhasil diperbarui!');
    }  

    public function destroy(MediaItem $media)
    {
    $media->delete();

    return redirect()->route('media.index')
        ->with('success', 'Data berhasil dihapus.');
    }
}