<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Animal;
use App\Models\Dueno;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AnimalController extends Controller
{
    // LISTAR todos los animales
    public function index()
    {
        $animales = Animal::with('dueno')->get();

        return response()->json([
            'mensaje' => 'Lista de animales obtenida correctamente',
            'datos'   => $animales,
        ], 200);
    }

    // CREAR un nuevo animal
    public function store(Request $request)
    {
        try {
            $datos = $request->validate([
                'nombre'      => 'required|string|max:255',
                'tipo'        => 'required|in:perro,gato,hamster,conejo',
                'peso'        => 'required|numeric|min:0',
                'enfermedad'  => 'nullable|string|max:255',
                'comentarios' => 'nullable|string',
                'dueno_id'    => 'nullable|exists:duenos,id_persona',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'mensaje' => 'Error de validación',
                'errores' => $e->errors(),
            ], 422);
        }

        $animal = Animal::create($datos);

        return response()->json([
            'mensaje' => 'Animal creado correctamente',
            'datos'   => $animal->load('dueno'),
        ], 201);
    }

    // MOSTRAR un animal por su ID
    public function show(string $id)
    {
        $animal = Animal::with('dueno')->find($id);

        if (!$animal) {
            return response()->json([
                'mensaje' => 'Animal no encontrado',
            ], 404);
        }

        return response()->json([
            'mensaje' => 'Animal encontrado',
            'datos'   => $animal,
        ], 200);
    }

    // ACTUALIZAR un animal
    public function update(Request $request, string $id)
    {
        $animal = Animal::find($id);

        if (!$animal) {
            return response()->json([
                'mensaje' => 'Animal no encontrado',
            ], 404);
        }

        try {
            $datos = $request->validate([
                'nombre'      => 'required|string|max:255',
                'tipo'        => 'required|in:perro,gato,hamster,conejo',
                'peso'        => 'required|numeric|min:0',
                'enfermedad'  => 'nullable|string|max:255',
                'comentarios' => 'nullable|string',
                'dueno_id'    => 'nullable|exists:duenos,id_persona',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'mensaje' => 'Error de validación',
                'errores' => $e->errors(),
            ], 422);
        }

        $animal->update($datos);

        return response()->json([
            'mensaje' => 'Animal actualizado correctamente',
            'datos'   => $animal->load('dueno'),
        ], 200);
    }

    // ELIMINAR un animal
    public function destroy(string $id)
    {
        $animal = Animal::find($id);

        if (!$animal) {
            return response()->json([
                'mensaje' => 'Animal no encontrado',
            ], 404);
        }

        $animal->delete();

        return response()->json([
            'mensaje' => 'Animal eliminado correctamente',
        ], 200);
    }
}