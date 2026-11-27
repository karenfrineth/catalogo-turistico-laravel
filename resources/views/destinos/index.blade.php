@extends('layouts.app')
@section('titulo', 'Catálogo')
@section('contenido')
<h1>Destinos de El Salvador</h1>
<p class="intro">Explora un lago volcánico, una ciudad histórica y un sitio arqueológico.</p>
<div class="grid">
@foreach ($destinos as $d)
<article class="tarjeta">
  <a href="{{ route('destinos.show', $d['slug']) }}">
    <img src="{{ asset('img/'.$d['imagen']) }}" alt="{{ $d['titulo'] }}">
    <div class="ficha"><p class="meta">{{ $d['categoria'] }} · {{ $d['departamento'] }}</p>
    <h2>{{ $d['titulo'] }}</h2><p>{{ $d['experiencia'] }}</p><strong>Ver destino →</strong></div>
  </a>
</article>
@endforeach
</div>
@endsection
