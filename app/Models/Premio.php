<?php

namespace App\Models;

use Illuminate\Support\Facades\Storage;

class Premio
{
    private static string $archivo = 'premios.json';

    public static function all(): array
    {
        if (!Storage::exists(self::$archivo)) {
            $iniciales = [
                [
                    'id' => 'p1',
                    'nombre_premio' => 'Notebook Gamer',
                    'descripcion' => 'Laptop 16GB RAM SSD 512GB',
                    'estado' => 'Disponible',
                ],
                [
                    'id' => 'p2',
                    'nombre_premio' => 'Audífonos Inalámbricos',
                    'descripcion' => 'Cancelación activa de ruido',
                    'estado' => 'Disponible',
                ],
            ];
            Storage::put(self::$archivo, json_encode($iniciales, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            return $iniciales;
        }

        return json_decode(Storage::get(self::$archivo), true) ?? [];
    }
} 