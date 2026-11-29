<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Discography Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-zinc-950 text-zinc-100 min-h-screen">
    <nav class="bg-zinc-900 border-b border-zinc-800 px-6 py-4">
        <div class="max-w-5xl mx-auto flex items-center justify-between">
            <span class="text-lg font-bold text-emerald-400">DiscographyAPI Web</span>
            <div class="space-x-6">
                <a href="{{ route('web.albums.index') }}" class="hover:text-emerald-400 font-medium">Álbumes</a>
                <a href="{{ route('web.artists.index') }}" class="hover:text-emerald-400 font-medium">Artistas</a>
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto p-6">
        @if (session('success'))
            <div class="mb-4 rounded-lg bg-emerald-900/50 border border-emerald-600 px-4 py-3 text-emerald-200">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-900/50 border border-red-600 px-4 py-3 text-red-200">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>