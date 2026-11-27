<?php

namespace App\Http\Controllers;

use App\Models\Destino;
use Illuminate\View\View;

final class DestinoController extends Controller
{
    public function index(): View
    {
        return view('destinos.index', ['destinos' => Destino::todos()]);
    }

    public function show(string $slug): View
    {
        return view('destinos.show', ['destino' => Destino::porSlug($slug)]);
    }
}
