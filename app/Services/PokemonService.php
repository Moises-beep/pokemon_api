<?php

namespace App\Services;

use App\Models\Pokemon;

class PokemonService
{
    public function getAll() {
        return Pokemon::all();
    }

    public function store(array $data) {
        return Pokemon::create($data);
    }

    public function delete($pokemonId) {
        return Pokemon::where('pokemon_id', $pokemonId)->delete();
    }
}
