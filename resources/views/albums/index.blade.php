@extends('layouts.app')

@section('content')
<div class="grid md:grid-cols-3 gap-6">
    <div class="bg-zinc-900 border border-zinc-800 rounded-xl p-5 h-fit">
        <h2 class="text-lg font-semibold mb-4">
            {{ $editingAlbum ? 'Editar Álbum' : 'Nuevo Álbum' }}
        </h2>

        <form method="POST" action="{{ $editingAlbum ? route('web.albums.update', $editingAlbum) : route('web.albums.store') }}" class="space-y-4">
            @csrf
            @if ($editingAlbum)
                @method('PUT')
            @endif

            <div>
                <label class="block text-sm text-zinc-400 mb-1">Título del Álbum</label>
                <input type="text" name="title" value="{{ old('title', $editingAlbum->title ?? '') }}" required
                       class="w-full rounded-lg bg-zinc-800 border border-zinc-700 px-3 py-2 text-white">
            </div>

            <div>
                <label class="block text-sm text-zinc-400 mb-1">Género</label>
                <input type="text" name="genre" value="{{ old('genre', $editingAlbum->genre ?? '') }}" required
                       class="w-full rounded-lg bg-zinc-800 border border-zinc-700 px-3 py-2 text-white">
            </div>

            <div>
                <label class="block text-sm text-zinc-400 mb-1">Año de Lanzamiento</label>
                <input type="number" name="release_year" min="1900" max="2027" value="{{ old('release_year', $editingAlbum->release_year ?? 2024) }}" required
                       class="w-full rounded-lg bg-zinc-800 border border-zinc-700 px-3 py-2 text-white">
            </div>

            <div>
                <label class="block text-sm text-zinc-400 mb-1">Artista</label>
                <select name="artist_id" required class="w-full rounded-lg bg-zinc-800 border border-zinc-700 px-3 py-2 text-white">
                    <option value="">Selecciona un artista...</option>
                    @foreach ($artists as $artist)
                        <option value="{{ $artist->id }}" @selected(old('artist_id', $editingAlbum->artist_id ?? '') == $artist->id)>
                            {{ $artist->name }} ({{ $artist->country }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-semibold py-2 px-4 rounded-lg">
                    {{ $editingAlbum ? 'Actualizar' : 'Guardar' }}
                </button>
                @if ($editingAlbum)
                    <a href="{{ route('web.albums.index') }}" class="bg-zinc-700 hover:bg-zinc-600 text-white py-2 px-4 rounded-lg text-center">
                        Cancelar
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="md:col-span-2 bg-zinc-900 border border-zinc-800 rounded-xl overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-zinc-800/70 text-zinc-400 text-sm">
                <tr>
                    <th class="p-4">Álbum</th>
                    <th class="p-4">Género</th>
                    <th class="p-4">Año</th>
                    <th class="p-4">Artista</th>
                    <th class="p-4 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800">
                @forelse ($albums as $album)
                    <tr>
                        <td class="p-4 font-medium">{{ $album->title }}</td>
                        <td class="p-4 text-zinc-300">{{ $album->genre }}</td>
                        <td class="p-4 text-zinc-300">{{ $album->release_year }}</td>
                        <td class="p-4 text-zinc-300">
                            {{ $album->artist ? $album->artist->name . ' (' . $album->artist->country . ')' : 'Artista eliminado' }}
                        </td>
                        <td class="p-4 text-right space-x-2">
                            <a href="{{ route('web.albums.edit', $album) }}" class="text-amber-400 hover:underline text-sm">Editar</a>
                            <form method="POST" action="{{ route('web.albums.destroy', $album) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-400 hover:underline text-sm" onclick="return confirm('¿Eliminar álbum?')">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-6 text-center text-zinc-500">No hay álbumes registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection