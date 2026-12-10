<?php

namespace App\Http\Controllers;

use App\Models\MediaItem;
use Illuminate\Http\Request;

class MediaLogController extends Controller
{
    public function store(Request $request, MediaItem $media)
    {
        $validated = $request->validate([
            'progress_label' => 'required|string|max:120',
            'logged_at'      => 'required|date',
            'notes'          => 'nullable|string',
        ]);

        $media->logs()->create($validated);

        return back()->with('success', 'Riwayat sesi berhasil ditambahkan.');
    }

    public function show(MediaItem $media)
    {
    $media->load('logs');
    return view('media.show', compact('media'));
    }
}