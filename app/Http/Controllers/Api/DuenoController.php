<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dueno;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class DuenoController extends Controller
{
    // LISTAR todos los dueños
    public function index()
    {
        $duenos = Dueno::with('animales')->get();

        return response()->json([
            'mensaje' => 'Lista de dueños obtenida correctamente',
            'datos'   => $duenos,
        ], 200);
    }

    // CREAR un nuevo dueño
    public function store(Request $request)
    {
        try {
            $datos = $request->validate([
                'nombre'   => 'required|string|max:255',
                'apellido' => 'required|string|max:255',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'mensaje' => 'Error de validación',
                'errores' => $e->errors(),
            ], 422);
        }

        $dueno = Dueno::create($datos);

        return response()->json([
            'mensaje' => 'Dueño creado correctamente',
            'datos'   => $dueno,
        ], 201);
    }

    // MOSTRAR un dueño por su ID
    public function show(string $id)
    {
        $dueno = Dueno::with('animales')->find($id);

        if (!$dueno) {
            return response()->json([
                'mensaje' => 'Dueño no encontrado',
            ], 404);
        }

        return response()->json([
            'mensaje' => 'Dueño encontrado',
            'datos'   => $dueno,
        ], 200);
    }

    // ACTUALIZAR un dueño
    public function update(Request $request, string $id)
    {
        $dueno = Dueno::find($id);

        if (!$dueno) {
            return response()->json([
                'mensaje' => 'Dueño no encontrado',
            ], 404);
        }

        try {
            $datos = $request->validate([
                'nombre'   => 'required|string|max:255',
                'apellido' => 'required|string|max:255',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'mensaje' => 'Error de validación',
                'errores' => $e->errors(),
            ], 422);
        }

        $dueno->update($datos);

        return response()->json([
            'mensaje' => 'Dueño actualizado correctamente',
            'datos'   => $dueno,
        ], 200);
    }

    // ELIMINAR un dueño (sus animales se eliminan por CASCADE)
    public function destroy(string $id)
    {
        $dueno = Dueno::find($id);

        if (!$dueno) {
            return response()->json([
                'mensaje' => 'Dueño no encontrado',
            ], 404);
        }

        $dueno->delete();

        return response()->json([
            'mensaje' => 'Dueño eliminado correctamente. Sus animales asociados también fueron eliminados.',
        ], 200);
    }
}