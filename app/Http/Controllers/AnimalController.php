<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use Illuminate\Http\Request;

class AnimalController extends Controller
{
    public function index()
    {
        return Animal::with('dueno')->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'tipo' => 'required|in:perro,gato,ardilla,conejo,oveja',
            'peso' => 'required|numeric',
            'id_persona' => 'required|exists:duenos,id_persona'
        ]);

        return Animal::create($request->all());
    }

    public function show($id)
    {
        return Animal::with('dueno')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $animal = Animal::findOrFail($id);

        $request->validate([
            'tipo' => 'in:perro,gato,ardilla,conejo,oveja',
            'peso' => 'numeric'
        ]);

        $animal->update($request->all());
        return $animal;
    }

    public function destroy($id)
    {
        $animal = Animal::findOrFail($id);
        $animal->delete();

        return ['message' => 'Animal eliminado'];
    }
}
