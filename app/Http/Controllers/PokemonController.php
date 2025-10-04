<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PokemonController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        if ($search) {
            $name = strtolower($search);
            $details = $this->getPokemonDetails($name);

            if ($details['success']) {
                return view('pokemon.show', [
                    'pokemon'     => $details['pokemon'],
                    'description' => $details['description'],
                    'abilities'       => $details['abilities'],
                ]);
            } else {
                return view('pokemon.notfound', ['name' => $search]);
            }
        } else {
            // Buat nampilin daftar Pokémon
            $response = Http::get('https://pokeapi.co/api/v2/pokemon?limit=12');
            if ($response->successful()) {
                $data = $response->json();
                return view('pokemon.index', ['pokemons' => $data['results']]);
            } else {
                // fallback jika API gagal
                return view('pokemon.index', ['pokemons' => []]);
            }
        }
    }

    public function show($name)
    {
        $details = $this->getPokemonDetails($name);

        if ($details['success']) {
            return view('pokemon.show', [
                'pokemon'     => $details['pokemon'],
                'description' => $details['description'],
                'abilities'       => $details['abilities'],
            ]);
        } else {
            return view('pokemon.notfound', ['name' => $name]);
        }
    }


    private function getPokemonDetails($name)
    {
        $response = Http::get("https://pokeapi.co/api/v2/pokemon/{$name}");

        if (!$response->successful()) {
            return ['success' => false];
        }

        $pokemon = $response->json();

        // Default description
        $description = "Deskripsi tidak tersedia.";

        // Ambil species untuk flavor text (deskripsi)
        $speciesResponse = Http::get("https://pokeapi.co/api/v2/pokemon-species/{$name}");
        if ($speciesResponse->successful()) {
            $species = $speciesResponse->json();
            if (isset($species['flavor_text_entries']) && is_array($species['flavor_text_entries'])) {
                foreach ($species['flavor_text_entries'] as $entry) {
                    if (isset($entry['language']['name']) && $entry['language']['name'] === 'en') {
                        $description = str_replace(["\n", "\f"], ' ', $entry['flavor_text']);
                        $description = trim($description);
                        break;
                    }
                }
            }
        }

        // Ambil abilities
    $abilities = [];
    if (isset($pokemon['abilities']) && is_array($pokemon['abilities'])) {
        $abilities = $pokemon['abilities'];
        }

        return [
            'success'     => true,
            'pokemon'     => $pokemon,
            'description' => $description,
            'abilities'       => $abilities,
        ];
    }
}
