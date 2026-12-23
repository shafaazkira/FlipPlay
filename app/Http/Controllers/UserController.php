<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Media;
use Illuminate\Http\Request;
use App\Http\Resources\UserResource;
use Illuminate\Routing\Controller;

class UserController extends Controller
{
        // Menampilkan seluruh data user
    public function index()
    {
        // Ambil semua user
        $users = User::all(); 
        
        // Kembalikan response menggunakan UserResource
        return UserResource::collection($users);
    }
    
    // Tambah media ke koleksi
    public function addToCollection(Request $request, User $user)
    {
        $request->validate(['media_id' => 'required|exists:media,id']);
        
        if ($user->media()->where('media_id', $request->media_id)->exists()) {
            return response()->json(['message' => 'Media sudah ada di koleksi Anda.'], 409);
        }

        $user->media()->attach($request->media_id);
        return response()->json(['message' => 'Media berhasil ditambahkan ke koleksi'], 201);
    }

    // Hapus media dari koleksi
    public function removeFromCollection(User $user, Media $media)
    {
        $user->media()->detach($media->id);
        return response()->json(['message' => 'Media berhasil dihapus dari koleksi'], 200);
    }

    // Lihat koleksi
    public function showCollection($id)
    {
        $user = User::with('media')->find($id);
        
        if (!$user) {
            return response()->json(['message' => 'User tidak ditemukan'], 404);
        }

        return new UserResource($user);
    }
}