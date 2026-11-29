<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAlbumRequest;
use App\Http\Requests\UpdateAlbumRequest;
use App\Models\Album;
use App\Models\Artist;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AlbumWebController extends Controller
{
    public function index(): View
    {
        return view('albums.index', [
            'albums' => Album::with('artist')->get(),
            'artists' => Artist::all(),
            'editingAlbum' => null,
        ]);
    }

    public function store(StoreAlbumRequest $request): RedirectResponse
    {
        Album::create($request->validated());

        return redirect()->route('web.albums.index')
            ->with('success', 'Álbum registrado correctamente.');
    }

    public function edit(Album $album): View
    {
        return view('albums.index', [
            'albums' => Album::with('artist')->get(),
            'artists' => Artist::all(),
            'editingAlbum' => $album,
        ]);
    }

    public function update(UpdateAlbumRequest $request, Album $album): RedirectResponse
    {
        $album->update($request->validated());

        return redirect()->route('web.albums.index')
            ->with('success', 'Álbum actualizado correctamente.');
    }

    public function destroy(Album $album): RedirectResponse
    {
        $album->delete();

        return redirect()->route('web.albums.index')
            ->with('success', 'Álbum eliminado correctamente.');
    }
}