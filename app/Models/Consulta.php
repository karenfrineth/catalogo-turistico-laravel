<?php

namespace App\Models;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

final class Consulta
{
    public static function guardar(string $destino, array $datos): void
    {
        $directorio = storage_path('app/private/consultas');
        File::ensureDirectoryExists($directorio);
        $id = (string) Str::uuid();
        $registro = [
            'id' => $id,
            'destino' => $destino,
            'creada' => now()->toIso8601String(),
            ...$datos,
        ];
        File::replace($directorio.'/'.$id.'.json', json_encode(
            $registro, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
        ));
    }
}
