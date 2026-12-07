<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Participante;
use Illuminate\Http\Request;

class ParticipanteApiController extends Controller
{
    public function index()
    {
        return response()->json(Participante::all(), 200);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre'      => 'required|string|max:100',
            'apellido'    => 'nullable|string|max:100',
            'rut'         => 'nullable|string|max:20',
            'correo'      => 'nullable|email|max:120',
            'numero_rifa' => 'required|integer|min:1',
        ]);

        foreach (Participante::all() as $p) {
            if ((int) $p['numero_rifa'] === (int) $datos['numero_rifa']) {
                return response()->json(['error' => 'El número de rifa ya está ocupado'], 422);
            }
        }

        $creado = Participante::create($datos);
        return response()->json($creado, 201);
    }

    public function show(string $id)
    {
        $participante = Participante::find($id);
        if (!$participante) {
            return response()->json(['error' => 'Participante no encontrado'], 404);
        }
        return response()->json($participante, 200);
    }

    public function update(Request $request, string $id)
    {
        $datos = $request->validate([
            'nombre'      => 'required|string|max:100',
            'apellido'    => 'nullable|string|max:100',
            'rut'         => 'nullable|string|max:20',
            'correo'      => 'nullable|email|max:120',
            'numero_rifa' => 'required|integer|min:1',
        ]);

        foreach (Participante::all() as $p) {
            if ((int) $p['numero_rifa'] === (int) $datos['numero_rifa'] && (string) $p['id'] !== (string) $id) {
                return response()->json(['error' => 'El número de rifa ya está ocupado por otro participante'], 422);
            }
        }

        $actualizado = Participante::update($id, $datos);
        if (!$actualizado) {
            return response()->json(['error' => 'Participante no encontrado'], 404);
        }
        return response()->json($actualizado, 200);
    }

    public function destroy(string $id)
    {
        if (!Participante::delete($id)) {
            return response()->json(['error' => 'Participante no encontrado'], 404);
        }
        return response()->json(['mensaje' => 'Participante eliminado'], 200);
    }

    public function sortear()
    {
        $ganador = Participante::sortear();
        if (!$ganador) {
            return response()->json(['error' => 'No hay participantes registrados'], 400);
        }
        return response()->json(['mensaje' => 'Ganador seleccionado', 'ganador' => $ganador], 200);
    }
}