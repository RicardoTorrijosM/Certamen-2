<?php

namespace App\Models;

use Illuminate\Support\Facades\Storage;

class Participante
{
    private static string $archivo = 'participantes.json';
    public const PRECIO_NUMERO = 2000;

    public static function all(): array
    {
        if (!Storage::exists(self::$archivo)) {
            Storage::put(self::$archivo, json_encode([], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            return [];
        }

        $lista = json_decode(Storage::get(self::$archivo), true) ?? [];

        // Normalizar registros antiguos para que siempre tengan numeros_rifa, cantidad y total
        foreach ($lista as &$p) {
            if (!isset($p['numeros_rifa'])) {
                $p['numeros_rifa'] = isset($p['numero_rifa']) ? [(int) $p['numero_rifa']] : [];
            }
            $p['cantidad_numeros'] = count($p['numeros_rifa']);
            $p['total_pagar']      = $p['cantidad_numeros'] * self::PRECIO_NUMERO;
        }
        unset($p);

        return $lista;
    }

    public static function find(string $id): ?array
    {
        foreach (self::all() as $p) {
            if ((string) $p['id'] === (string) $id) {
                return $p;
            }
        }
        return null;
    }

    public static function parsearNumeros(string|int $entrada): array
    {
        $partes = explode(',', (string) $entrada);
        $numeros = [];

        foreach ($partes as $parte) {
            $parte = trim($parte);
            if (preg_match('/^(\d+)\s*-\s*(\d+)$/', $parte, $m)) {
                $inicio = min((int) $m[1], (int) $m[2]);
                $fin    = max((int) $m[1], (int) $m[2]);
                for ($i = $inicio; $i <= $fin; $i++) {
                    if ($i >= 1) {
                        $numeros[] = $i;
                    }
                }
            } elseif (is_numeric($parte) && (int) $parte >= 1) {
                $numeros[] = (int) $parte;
            }
        }

        $numeros = array_values(array_unique($numeros));
        sort($numeros);
        return $numeros;
    }

    public static function obtenerOcupados(?string $ignorarId = null): array
    {
        $ocupados = [];
        foreach (self::all() as $p) {
            if ((string) $p['id'] === (string) $ignorarId) {
                continue;
            }
            foreach ($p['numeros_rifa'] as $n) {
                $ocupados[] = (int) $n;
            }
        }
        return $ocupados;
    }

    public static function create(array $datos): array
    {
        $lista = self::all();
        $numeros = is_array($datos['numeros_rifa'] ?? null)
            ? $datos['numeros_rifa']
            : self::parsearNumeros($datos['numeros_rifa'] ?? $datos['numero_rifa'] ?? '');

        $cantidad = count($numeros);

        $nuevo = [
            'id'               => uniqid(),
            'nombre'           => $datos['nombre'],
            'apellido'         => $datos['apellido'] ?? '',
            'rut'              => $datos['rut'] ?? '',
            'correo'           => $datos['correo'] ?? '',
            'numero_rifa'      => $numeros[0] ?? 0,
            'numeros_rifa'     => $numeros,
            'cantidad_numeros' => $cantidad,
            'total_pagar'      => $cantidad * self::PRECIO_NUMERO,
            'ganador'          => false,
        ];

        $lista[] = $nuevo;
        self::saveAll($lista);

        return $nuevo;
    }

    public static function update(string $id, array $datos): ?array
    {
        $lista = self::all();
        foreach ($lista as &$p) {
            if ((string) $p['id'] === (string) $id) {
                $p['nombre']   = $datos['nombre'] ?? $p['nombre'];
                $p['apellido'] = $datos['apellido'] ?? ($p['apellido'] ?? '');
                $p['rut']      = $datos['rut'] ?? ($p['rut'] ?? '');
                $p['correo']   = $datos['correo'] ?? ($p['correo'] ?? '');

                if (isset($datos['numeros_rifa']) || isset($datos['numero_rifa'])) {
                    $numeros = is_array($datos['numeros_rifa'] ?? null)
                        ? $datos['numeros_rifa']
                        : self::parsearNumeros($datos['numeros_rifa'] ?? $datos['numero_rifa']);
                    $p['numeros_rifa']     = $numeros;
                    $p['numero_rifa']      = $numeros[0] ?? 0;
                    $p['cantidad_numeros'] = count($numeros);
                    $p['total_pagar']      = count($numeros) * self::PRECIO_NUMERO;
                }

                self::saveAll($lista);
                return $p;
            }
        }
        return null;
    }

    public static function delete(string $id): bool
    {
        $lista = self::all();
        $filtrada = array_values(array_filter($lista, fn ($p) => (string) $p['id'] !== (string) $id));
        if (count($lista) === count($filtrada)) {
            return false;
        }
        self::saveAll($filtrada);
        return true;
    }

    public static function sortear(): ?array
    {
        $lista = self::all();
        if (empty($lista)) {
            return null;
        }

        $bombo = [];
        foreach ($lista as $idx => $p) {
            $lista[$idx]['ganador'] = false;
            foreach ($p['numeros_rifa'] as $num) {
                $bombo[] = ['indice' => $idx, 'numero' => $num];
            }
        }

        if (empty($bombo)) {
            return null;
        }

        $elegido = $bombo[array_rand($bombo)];
        $lista[$elegido['indice']]['ganador'] = true;
        $lista[$elegido['indice']]['numero_ganador'] = $elegido['numero'];
        self::saveAll($lista);

        return $lista[$elegido['indice']];
    }

    private static function saveAll(array $lista): void
    {
        Storage::put(self::$archivo, json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}