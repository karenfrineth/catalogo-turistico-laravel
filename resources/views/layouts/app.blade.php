<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('titulo') · Rutas de El Salvador</title>
  <link rel="stylesheet" href="{{ asset('catalogo.css') }}">
</head>
<body>
<header><div class="barra"><a class="marca" href="{{ route('destinos.index') }}">Rutas de El Salvador</a><a href="{{ route('destinos.index') }}">Catálogo</a></div></header>
<main>@yield('contenido')</main>
<footer>Catálogo académico · Precios de ejemplo en USD.</footer>
</body>
</html>
