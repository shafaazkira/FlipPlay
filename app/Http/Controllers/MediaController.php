<?php

namespace App\Http\Controllers;

use App\Models\Media;
use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\UpdateMediaRequest;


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
    public function store(Request $request) // Ganti StoreMediaRequest jadi Request dulu
{
    $request->validate([
        'title' => 'required|unique:media,title',
        'type' => 'required',
        'genre' => 'required',
        'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Validasi File
    ]);

    $data = $request->all();

    if ($request->hasFile('thumbnail')) {
        // Simpan file ke folder 'thumbnails' di public disk
        $path = $request->file('thumbnail')->store('thumbnails', 'public');
        $data['thumbnail'] = $path;
    }

    $media = Media::create($data);
    return new MediaResource($media);
}

        // 3. Show (Detail 1 media)
    public function show($id) // <--- Ubah jadi $id
    {
        // Cari manual pakai find()
        $media = Media::with('users')->find($id); 

        if (!$media) {
            return response()->json(['message' => 'Media tidak ditemukan'], 404);
        }

        return new MediaResource($media);
    }

    // 4. Update
    public function update(UpdateMediaRequest $request, Media $media)
{
    // 1. Ambil data yang sudah divalidasi
    $data = $request->validated();

    // 2. Cek apakah user mengunggah file thumbnail baru
    if ($request->hasFile('thumbnail')) {
        
        // Hapus file lama dari storage jika ada
        if ($media->thumbnail && Storage::disk('public')->exists($media->thumbnail)) {
            Storage::disk('public')->delete($media->thumbnail);
        }

        // Simpan file baru
        $path = $request->file('thumbnail')->store('thumbnails', 'public');
        $data['thumbnail'] = $path;
    }

    // 3. Update data di database
    $media->update($data);

    // 4. Kembalikan response
    return new MediaResource($media);
}

    // 5. Destroy
        public function destroy(Media $media)
    {
        // 1. Hapus file gambar (thumbnail) dari storage jika ada
        // Ini penting agar file sampah tidak menumpuk di server
        if ($media->thumbnail && Storage::disk('public')->exists($media->thumbnail)) {
            Storage::disk('public')->delete($media->thumbnail);
        }

        // 2. Hapus data dari database
        $media->delete();

        // 3. Kembalikan response JSON
        return response()->json([
            'message' => 'Media berhasil dihapus beserta gambarnya'
        ], 200);
    }
}