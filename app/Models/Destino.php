<?php

namespace App\Models;

use Illuminate\Support\Facades\File;

final class Destino
{
    public static function todos(): array
    {
        return json_decode(File::get(resource_path('data/destinos.json')), true, flags: JSON_THROW_ON_ERROR);
    }

    public static function porSlug(string $slug): array
    {
        $destino = collect(self::todos())->firstWhere('slug', $slug);
        abort_if($destino === null, 404);

        return $destino;
    }
}
