<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\GalleryPhoto;
use App\Models\GalleryVideo;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::with('category', 'photos', 'videos')
            ->latest()
            ->paginate(12);

        return view('admin.galleries.index', compact('galleries'));
    }

    public function create()
    {
        $categories = Category::byType('galeri')->get();

        return view('admin.galleries.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'photos' => 'nullable|array',
            'photos.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'captions' => 'nullable|array',
            'captions.*' => 'nullable|string|max:255',
            'videos' => 'nullable|array',
            'videos.*' => 'file|mimes:mp4,webm|max:51200',
            'video_captions' => 'nullable|array',
            'video_captions.*' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('galleries', 'public');
        }

        $gallery = Gallery::create([
            'title' => $validated['title'],
            'category_id' => $validated['category_id'],
            'description' => $validated['description'] ?? null,
            'cover_image' => $validated['cover_image'] ?? null,
        ]);

        if ($request->hasFile('photos')) {
            $photos = $request->file('photos');
            $captions = $request->input('captions', []);

            foreach ($photos as $index => $photo) {
                $gallery->photos()->create([
                    'image_path' => $photo->store('gallery-photos', 'public'),
                    'caption' => $captions[$index] ?? null,
                    'sort_order' => $index,
                ]);
            }
        }

        if ($request->hasFile('videos')) {
            $videos = $request->file('videos');
            $videoCaptions = $request->input('video_captions', []);
            $existingCount = $gallery->videos()->count();

            foreach ($videos as $index => $video) {
                $gallery->videos()->create([
                    'video_path' => $video->store('gallery-videos', 'public'),
                    'caption' => $videoCaptions[$index] ?? null,
                    'sort_order' => $existingCount + $index,
                ]);
            }
        }

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Galeri berhasil dibuat.');
    }

    public function edit(Gallery $gallery)
    {
        $gallery->load('photos', 'videos');
        $categories = Category::byType('galeri')->get();

        return view('admin.galleries.edit', compact('gallery', 'categories'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'photos' => 'nullable|array',
            'photos.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'captions' => 'nullable|array',
            'captions.*' => 'nullable|string|max:255',
            'videos' => 'nullable|array',
            'videos.*' => 'file|mimes:mp4,webm|max:51200',
            'video_captions' => 'nullable|array',
            'video_captions.*' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('cover_image')) {
            $oldCover = $gallery->cover_image;
            $validated['cover_image'] = $request->file('cover_image')->store('galleries', 'public');
            if ($oldCover && \Storage::disk('public')->exists($oldCover)) {
                \Storage::disk('public')->delete($oldCover);
            }
        }

        $gallery->update([
            'title' => $validated['title'],
            'category_id' => $validated['category_id'],
            'description' => $validated['description'] ?? null,
            'cover_image' => $validated['cover_image'] ?? $gallery->cover_image,
        ]);

        if ($request->hasFile('photos')) {
            $photos = $request->file('photos');
            $captions = $request->input('captions', []);
            $existingCount = $gallery->photos()->count();

            foreach ($photos as $index => $photo) {
                $gallery->photos()->create([
                    'image_path' => $photo->store('gallery-photos', 'public'),
                    'caption' => $captions[$index] ?? null,
                    'sort_order' => $existingCount + $index,
                ]);
            }
        }

        if ($request->hasFile('videos')) {
            $videos = $request->file('videos');
            $videoCaptions = $request->input('video_captions', []);
            $existingCount = $gallery->videos()->count();

            foreach ($videos as $index => $video) {
                $gallery->videos()->create([
                    'video_path' => $video->store('gallery-videos', 'public'),
                    'caption' => $videoCaptions[$index] ?? null,
                    'sort_order' => $existingCount + $index,
                ]);
            }
        }

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery)
    {
        $gallery->photos()->delete();
        $gallery->videos()->delete();
        $gallery->delete();

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Galeri berhasil dihapus.');
    }

    public function destroyPhoto(Gallery $gallery, GalleryPhoto $photo)
    {
        if ($photo->image_path && \Storage::disk('public')->exists($photo->image_path)) {
            \Storage::disk('public')->delete($photo->image_path);
        }
        $photo->delete();

        return redirect()->route('admin.galleries.edit', $gallery)
            ->with('success', 'Foto berhasil dihapus.');
    }

    public function destroyVideo(Gallery $gallery, GalleryVideo $video)
    {
        if ($video->video_path && \Storage::disk('public')->exists($video->video_path)) {
            \Storage::disk('public')->delete($video->video_path);
        }
        $video->delete();

        return redirect()->route('admin.galleries.edit', $gallery)
            ->with('success', 'Video berhasil dihapus.');
    }
}
