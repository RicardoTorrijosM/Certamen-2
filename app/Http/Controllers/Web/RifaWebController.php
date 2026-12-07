<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Participante;
use Illuminate\Http\Request;

class RifaWebController extends Controller
{
    public function index()
    {
        $participantes = Participante::all();
        $ganador = collect($participantes)->firstWhere('ganador', true);

        return view('rifa.index', compact('participantes', 'ganador'));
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

        // Evitar números de rifa duplicados
        foreach (Participante::all() as $p) {
            if ((int) $p['numero_rifa'] === (int) $datos['numero_rifa']) {
                return back()->withErrors(['numero_rifa' => 'Ese número de rifa ya está asignado.'])->withInput();
            }
        }

        Participante::create($datos);

        return redirect()->route('rifa.index')->with('mensaje', 'Participante agregado correctamente.');
    }

    public function destroy(string $id)
    {
        Participante::delete($id);
        return redirect()->route('rifa.index')->with('mensaje', 'Participante eliminado.');
    }

    public function sortear()
    {
        $ganador = Participante::sortear();

        if (!$ganador) {
            return redirect()->route('rifa.index')->withErrors(['sorteo' => 'No hay participantes registrados para sortear.']);
        }

        return redirect()->route('rifa.index')->with('mensaje', '¡Sorteo realizado! Ganador: ' . $ganador['nombre'] . ' (N° ' . $ganador['numero_rifa'] . ')');
    }
}