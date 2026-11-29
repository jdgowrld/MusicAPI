<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAlbumRequest;
use App\Http\Requests\UpdateAlbumRequest;
use App\Models\Album;
use Illuminate\Http\JsonResponse;

class AlbumController extends Controller
{
    public function index(): JsonResponse
    {
        $albums = Album::with('artist')->get();

        return response()->json($albums, 200);
    }

    public function store(StoreAlbumRequest $request): JsonResponse
    {
        $album = Album::create($request->validated());
        $album->load('artist');

        return response()->json($album, 201);
    }

    public function show(Album $album): JsonResponse
    {
        $album->load('artist');

        return response()->json($album, 200);
    }

    public function update(UpdateAlbumRequest $request, Album $album): JsonResponse
    {
        $album->update($request->validated());
        $album->load('artist');

        return response()->json($album, 200);
    }

    public function destroy(Album $album): JsonResponse
    {
        $album->delete();

        return response()->json([
            'message' => 'Álbum eliminado correctamente',
        ], 200);
    }
}