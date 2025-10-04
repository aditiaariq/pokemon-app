<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ ucfirst($pokemon['name']) }} - Pokédex</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-b from-red-50 to-gray-100 flex flex-col items-center justify-center min-h-screen">

    <div class="bg-white rounded-2xl shadow-xl p-10 text-center w-full max-w-md">
        <h1 class="text-4xl font-bold capitalize text-red-600 mb-6">{{ $pokemon['name'] }}</h1>

        {{-- Gambar Pokémon --}}
        <img src="{{ $pokemon['sprites']['other']['official-artwork']['front_default'] ?? $pokemon['sprites']['front_default'] }}"
             alt="{{ $pokemon['name'] }}"
             class="mx-auto mb-6 w-64 h-64 object-contain">

        {{-- Info dasar --}}
        <div class="space-y-2 text-lg text-gray-700 mb-6">
            <p><strong>Height:</strong> {{ $pokemon['height'] }}</p>
            <p><strong>Weight:</strong> {{ $pokemon['weight'] }}</p>
            <p><strong>Types:</strong>
                @foreach($pokemon['types'] as $type)
                    <span class="inline-block bg-yellow-200 px-3 py-1 rounded-full text-sm font-semibold text-gray-800">
                        {{ ucfirst($type['type']['name']) }}
                    </span>
                @endforeach
            </p>
        </div>

        {{-- Deskripsi --}}
        <div class="bg-gray-50 rounded-xl p-4 mb-6 shadow-inner">
            <h2 class="text-xl font-semibold text-gray-800 mb-2">Description</h2>
            <p class="text-gray-600 text-sm leading-relaxed">{{ $description }}</p>
        </div>

        {{-- Abilities --}}
        <div class="bg-gray-50 rounded-xl p-4 mb-6 shadow-inner">
            <h2 class="text-xl font-semibold text-gray-800 mb-2">Abilities</h2>
            <ul class="text-gray-700 text-sm space-y-1">
                @foreach($abilities as $ability)
                    <li class="bg-green-200 px-3 py-1 rounded-full inline-block font-medium">
                        🌟 {{ ucfirst($ability['ability']['name']) }}
                    </li>
                @endforeach
            </ul>
        </div>



        <a href="/" class="mt-4 inline-block bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition">
            ⬅ Back to Pokédex
        </a>
    </div>

</body>
</html>
