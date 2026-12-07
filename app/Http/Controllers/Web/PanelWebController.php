<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Participante;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PanelWebController extends Controller
{
    public function index()
    {
        return view('panel.index');
    }

    // 2. Resumen total de números reservados ($2.000 c/u desde participantes.json)
    public function reserva()
    {
        $participantes = Participante::all();
        $cantidad = collect($participantes)->sum('cantidad_numeros');
        $precioUnitario = Participante::PRECIO_NUMERO;
        $total = $cantidad * $precioUnitario;

        return view('panel.reserva', compact('participantes', 'cantidad', 'precioUnitario', 'total'));
    }

    // 3. Búsqueda vinculada directamente a participantes.json (Método GET)
    public function buscar(Request $request)
    {
        $participantes = Participante::all();
        $resultado = null;
        $encontrados = [];

        if ($request->anyFilled(['nombre', 'apellido', 'numero_rifa'])) {
            foreach ($participantes as $p) {
                $coincideNombre = !$request->filled('nombre') ||
                    stripos($p['nombre'] ?? '', trim($request->nombre)) !== false;

                $coincideApellido = !$request->filled('apellido') ||
                    stripos($p['apellido'] ?? '', trim($request->apellido)) !== false;

                $numerosParticipante = $p['numeros_rifa'] ?? (isset($p['numero_rifa']) ? [(int) $p['numero_rifa']] : []);
                $coincideNumero = !$request->filled('numero_rifa') ||
                    in_array((int) $request->numero_rifa, $numerosParticipante, true);

                if ($coincideNombre && $coincideApellido && $coincideNumero) {
                    $encontrados[] = $p;
                }
            }

            $resultado = count($encontrados) > 0
                ? 'Participante encontrado'
                : 'Participante no encontrado';
        }

        return view('panel.buscar', compact('participantes', 'resultado', 'encontrados'));
    }

    // 4. Subir y visualizar comprobantes
    public function comprobantes()
    {
        Storage::disk('public')->makeDirectory('comprobantes');
        $archivos = Storage::disk('public')->files('comprobantes');

        return view('panel.comprobantes', compact('archivos'));
    }

    public function subirComprobante(Request $request)
    {
        $request->validate([
            'comprobante' => 'required|file|max:5120',
        ]);

        $archivo = $request->file('comprobante');
        $nombreOriginal = time() . '_' . $archivo->getClientOriginalName();
        $archivo->storeAs('comprobantes', $nombreOriginal, 'public');

        return back()->with('mensaje', 'Comprobante subido correctamente: ' . $nombreOriginal);
    }
}