@extends('layouts.app')

@section('content')
<div class="grid md:grid-cols-3 gap-6">
    <div class="bg-zinc-900 border border-zinc-800 rounded-xl p-5 h-fit">
        <h2 class="text-lg font-semibold mb-4">
            {{ $editingArtist ? 'Editar Artista' : 'Nuevo Artista' }}
        </h2>

        <form method="POST" action="{{ $editingArtist ? route('web.artists.update', $editingArtist) : route('web.artists.store') }}" class="space-y-4">
            @csrf
            @if ($editingArtist)
                @method('PUT')
            @endif

            <div>
                <label class="block text-sm text-zinc-400 mb-1">Nombre</label>
                <input type="text" name="name" value="{{ old('name', $editingArtist->name ?? '') }}" required
                       class="w-full rounded-lg bg-zinc-800 border border-zinc-700 px-3 py-2 text-white">
            </div>

            <div>
                <label class="block text-sm text-zinc-400 mb-1">País</label>
                <input type="text" name="country" value="{{ old('country', $editingArtist->country ?? '') }}" required
                       class="w-full rounded-lg bg-zinc-800 border border-zinc-700 px-3 py-2 text-white">
            </div>

            <div class="flex gap-2">
                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-semibold py-2 px-4 rounded-lg">
                    {{ $editingArtist ? 'Actualizar' : 'Guardar' }}
                </button>
                @if ($editingArtist)
                    <a href="{{ route('web.artists.index') }}" class="bg-zinc-700 hover:bg-zinc-600 text-white py-2 px-4 rounded-lg text-center">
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
                    <th class="p-4">ID</th>
                    <th class="p-4">Artista</th>
                    <th class="p-4">País</th>
                    <th class="p-4 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800">
                @forelse ($artists as $artist)
                    <tr>
                        <td class="p-4 text-zinc-400">{{ $artist->id }}</td>
                        <td class="p-4 font-medium">{{ $artist->name }}</td>
                        <td class="p-4 text-zinc-300">{{ $artist->country }}</td>
                        <td class="p-4 text-right space-x-2">
                            <a href="{{ route('web.artists.edit', $artist) }}" class="text-amber-400 hover:underline text-sm">Editar</a>
                            <form method="POST" action="{{ route('web.artists.destroy', $artist) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-400 hover:underline text-sm" onclick="return confirm('¿Eliminar artista?')">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-6 text-center text-zinc-500">No hay artistas registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection