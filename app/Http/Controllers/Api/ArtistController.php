<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreArtistRequest;
use App\Http\Requests\UpdateArtistRequest;
use App\Models\Artist;
use Illuminate\Http\JsonResponse;

class ArtistController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Artist::all(), 200);
    }

    public function store(StoreArtistRequest $request): JsonResponse
    {
        $artist = Artist::create($request->validated());

        return response()->json($artist, 201);
    }

    public function show(Artist $artist): JsonResponse
    {
        return response()->json($artist, 200);
    }

    public function update(UpdateArtistRequest $request, Artist $artist): JsonResponse
    {
        $artist->update($request->validated());

        return response()->json($artist, 200);
    }

    public function destroy(Artist $artist): JsonResponse
    {
        $artist->delete();

        return response()->json([
            'message' => 'Artista eliminado correctamente',
        ], 200);
    }
}