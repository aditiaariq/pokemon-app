<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pokédex</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center p-6">

    <h1 class="text-4xl font-bold mb-6 text-red-600">Pokédex</h1>

    <form method="GET" action="/" class="mb-8 flex gap-2">
        <input type="text" name="search" placeholder="Search Pokémon..." class="border rounded p-2 w-64" required>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Search</button>
    </form>


    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
        @foreach($pokemons as $pokemon)
            @php
                // Ambil ID Pokémon dari URL API
                $id = basename(rtrim($pokemon['url'], '/'));
                $img = "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/{$id}.png";
            @endphp

            <a href="/pokemon/{{ $id }}" class="bg-white rounded-xl shadow hover:shadow-lg p-4 flex flex-col items-center transform hover:-translate-y-1 transition">
                <img src="{{ $img }}" alt="{{ $pokemon['name'] }}" class="w-24 h-24 mb-2">
                <h2 class="capitalize font-semibold text-gray-800">{{ $pokemon['name'] }}</h2>
            </a>
        @endforeach
    </div>

</body>
</html>
