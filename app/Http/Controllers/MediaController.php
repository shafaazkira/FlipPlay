<?php

namespace App\Http\Controllers;

use App\Models\Media;
use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    // 1. Index (Tampil semua + fitur search)
    public function index(Request $request)
    {
        $query = Media::query();
        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        $medias = $query->with('users')->get();
        return MediaResource::collection($medias);
    }

    // 2. Store (Tambah media)
    public function store(StoreMediaRequest $request)
    {
        $media = Media::create($request->validated());
        $media->load('users'); // Tambahkan ini agar relasi siap
        return new MediaResource($media);
    }

    // 3. Show (Detail 1 media)
    public function show(Media $media)
    {
        $media->load('users');
        return new MediaResource($media);
    }

    // 4. Update
    public function update(StoreMediaRequest $request, Media $media)
    {
        $media->update($request->validated());
        $media->load('users'); // Tambahkan ini agar relasi siap
        return new MediaResource($media);
    }

    // 5. Destroy
    public function destroy(Media $media)
    {
        $media->delete();
        return response()->json(['message' => 'Media berhasil dihapus']);
    }
}