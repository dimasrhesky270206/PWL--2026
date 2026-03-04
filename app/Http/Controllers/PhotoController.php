<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PhotoController extends Controller
{
    public function index(): View
    {
        $photos = Photo::all();
        return view('photos.index', compact('photos'));
    }

    public function create(): View
    {
        return view('photos.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image'
        ]);

        Photo::create($validated);

        return redirect()->route('photos.index')
                         ->with('success', 'Photo berhasil ditambahkan.');
    }

    public function show(string $id): View
    {
        $photo = Photo::findOrFail($id);
        return view('photos.show', compact('photo'));
    }

    public function edit(string $id): View
    {
        $photo = Photo::findOrFail($id);
        return view('photos.edit', compact('photo'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $photo = Photo::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image'
        ]);

        $photo->update($validated);

        return redirect()->route('photos.index')
                         ->with('success', 'Photo berhasil diperbarui.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $photo = Photo::findOrFail($id);
        $photo->delete();

        return redirect()->route('photos.index')
                         ->with('success', 'Photo berhasil dihapus.');
    }
}