<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pokemon extends Model
{
    protected $table = 'pokemons';
    protected $fillable = ['pokemon_id', 'name', 'image', 'type', 'height', 'weight'];
}
