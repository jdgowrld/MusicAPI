<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreArtistRequest;
use App\Http\Requests\UpdateArtistRequest;
use App\Models\Artist;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ArtistWebController extends Controller
{
    public function index(): View
    {
        return view('artists.index', [
            'artists' => Artist::all(),
            'editingArtist' => null,
        ]);
    }

    public function store(StoreArtistRequest $request): RedirectResponse
    {
        Artist::create($request->validated());

        return redirect()->route('web.artists.index')
            ->with('success', 'Artista registrado correctamente.');
    }

    public function edit(Artist $artist): View
    {
        return view('artists.index', [
            'artists' => Artist::all(),
            'editingArtist' => $artist,
        ]);
    }

    public function update(UpdateArtistRequest $request, Artist $artist): RedirectResponse
    {
        $artist->update($request->validated());

        return redirect()->route('web.artists.index')
            ->with('success', 'Artista actualizado correctamente.');
    }

    public function destroy(Artist $artist): RedirectResponse
    {
        $artist->delete();

        return redirect()->route('web.artists.index')
            ->with('success', 'Artista eliminado correctamente.');
    }
}