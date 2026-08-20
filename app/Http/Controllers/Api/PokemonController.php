<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePokemonRequest;
use App\Services\PokemonService;

class PokemonController extends Controller
{
    protected $service;

    public function __construct(PokemonService $service) {
        $this->service = $service;
    }

    public function index() {
        return response()->json($this->service->getAll(), 200);
    }

    public function store(StorePokemonRequest $request) {
        $pokemon = $this->service->store($request->validated());
        return response()->json($pokemon, 201);
    }

    public function destroy($id) {
        $this->service->delete($id);
        return response()->json(['message' => 'Eliminado correctamente'], 200);
    }
}
