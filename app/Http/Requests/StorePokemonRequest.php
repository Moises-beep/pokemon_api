<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StorePokemonRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'pokemon_id' => 'required|integer|unique:pokemons,pokemon_id',
            'name' => 'required|string',
            'image' => 'required|string',
            'type' => 'required|string',
            'height' => 'required|integer',
            'weight' => 'required|integer',
        ];
    }
}
