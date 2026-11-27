<?php

namespace App\Http\Controllers;

use App\Models\Consulta;
use App\Models\Destino;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class ContactoController extends Controller
{
    public function store(Request $request, string $slug): RedirectResponse
    {
        $destino = Destino::porSlug($slug);
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'correo' => ['required', 'email', 'max:254'],
            'mensaje' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'required' => 'Completa este campo.',
            'email' => 'Escribe un correo válido.',
            'min' => 'Escribe al menos :min caracteres.',
            'max' => 'El límite es de :max caracteres.',
            'string' => 'Introduce texto.',
        ]);
        Consulta::guardar($slug, $datos);

        return redirect()->route('destinos.show', $slug)
            ->with('confirmacion', 'Recibimos tu consulta sobre '.$destino['titulo'].'.');
    }
}
