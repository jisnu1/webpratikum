<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserController extends Controller
{
    /**
     * Display a listing of users with their media collection.
     */
    public function index(): AnonymousResourceCollection
    {
        $users = User::with('media')->get();

        return UserResource::collection($users);
    }

    /**
     * Display the specified user with their media collection.
     */
    public function show(User $user): UserResource
    {
        return new UserResource($user->load('media'));
    }

    /**
     * Custom Action: Add a media to user's collection / watchlist.
     * Duplicate check returns HTTP 409 Conflict.
     */
    public function addToCollection(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'media_id' => ['required', 'integer', 'exists:media,id'],
        ], [
            'media_id.required' => 'ID media wajib dikirimkan.',
            'media_id.exists' => 'Media yang dipilih tidak ditemukan.',
        ]);

        $mediaId = (int) $validated['media_id'];

        // Duplicate check (Modul 4 requirement: return 409 Conflict)
        if ($user->media()->where('media_id', $mediaId)->exists()) {
            return response()->json([
                'message' => 'Media ini sudah ada di dalam koleksi/watchlist pengguna.',
            ], 409);
        }

        $user->media()->attach($mediaId);

        return response()->json([
            'message' => 'Media berhasil ditambahkan ke koleksi pengguna.',
            'data' => new UserResource($user->load('media')),
        ], 201);
    }

    /**
     * Custom Action: Remove a media from user's collection / watchlist.
     */
    public function removeFromCollection(User $user, Media $media): JsonResponse
    {
        if (! $user->media()->where('media_id', $media->id)->exists()) {
            return response()->json([
                'message' => 'Media tidak ditemukan di dalam koleksi pengguna.',
            ], 404);
        }

        $user->media()->detach($media->id);

        return response()->json([
            'message' => 'Media berhasil dihapus dari koleksi pengguna.',
            'data' => new UserResource($user->load('media')),
        ], 200);
    }
}
