@extends('layouts.app')
@section('titulo', $destino['titulo'])
@section('contenido')
<a class="volver" href="{{ route('destinos.index') }}">← Todos los destinos</a>
@if(session('confirmacion'))<p class="aviso" role="status">{{ session('confirmacion') }}</p>@endif
<div class="detalle">
  <img src="{{ asset('img/'.$destino['imagen']) }}" alt="{{ $destino['titulo'] }}">
  <section><p class="meta">{{ $destino['categoria'] }} · {{ $destino['departamento'] }}</p>
  <h1>{{ $destino['titulo'] }}</h1><p>{{ $destino['descripcion'] }}</p>
  <dl><dt>Precio de ejemplo por persona</dt><dd>USD {{ number_format($destino['precio'], 2) }}</dd>
  <dt>Duración sugerida</dt><dd>{{ $destino['duracion'] }}</dd></dl>
  </section>
</div>
<section class="contacto"><div><h2>Solicita información</h2><p>¿Qué te gustaría saber sobre {{ $destino['titulo'] }}?</p></div>
<form method="post" action="{{ route('contacto.store', $destino['slug']) }}">@csrf
@foreach (['nombre' => 'Nombre', 'correo' => 'Correo electrónico'] as $campo => $etiqueta)
<label for="{{ $campo }}">{{ $etiqueta }}</label>
<input id="{{ $campo }}" name="{{ $campo }}" type="{{ $campo === 'correo' ? 'email' : 'text' }}" maxlength="{{ $campo === 'correo' ? 254 : 100 }}" required value="{{ old($campo) }}">
@error($campo)<p class="error">{{ $message }}</p>@enderror
@endforeach
<label for="mensaje">Tu consulta</label><textarea id="mensaje" name="mensaje" required minlength="10" maxlength="2000" rows="3">{{ old('mensaje') }}</textarea>
@error('mensaje')<p class="error">{{ $message }}</p>@enderror
<button>Enviar consulta</button></form></section>
@endsection
