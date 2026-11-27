# Rutas de El Salvador

Catálogo turístico desarrollado para el módulo de Backend con PHP y Laravel de KODIGO Academy. La portada permite explorar tres lugares y abrir sus fichas. Cada ficha incluye departamento, categoría, descripción, duración, precio de ejemplo en dólares y un formulario para solicitar información.

## Instalación local

Usar PHP 8.4 con las extensiones habituales de Laravel (entre ellas mbstring, DOM, XML, ctype, fileinfo, PDO, OpenSSL y tokenizer) y Composer 2. Abrir una terminal en la carpeta que contiene `artisan` y ejecutar:

```bash
composer install
php -r "copy('.env.example', '.env');"
php artisan key:generate
php artisan serve
```

El comando de copia corresponde a la primera instalación. Abrir http://127.0.0.1:8000. El proyecto incluye el CSS y las fotografías en `public/`. Las sesiones y la caché usan archivos. El usuario que ejecuta PHP necesita permiso de escritura en `storage/` y `bootstrap/cache/`.

## Recorrido de una petición

Al pulsar **Ver destino** en la tarjeta de Suchitoto, el navegador pide `GET /destinos/suchitoto`. Laravel entra por `public/index.php`, carga la aplicación y pasa la petición por los middleware. El enrutador encuentra la ruta y entrega el valor `suchitoto` al controlador. La respuesta regresa por los middleware al navegador.

| Petición | Controlador y modelo | Respuesta |
| --- | --- | --- |
| `GET /` | `DestinoController@index` llama a `Destino::todos()`, que lee y decodifica el catálogo JSON. | La vista Blade `destinos.index` recorre los registros y genera las tarjetas. |
| `GET /destinos/{slug}` | `DestinoController@show` pide a `Destino::porSlug()` el registro solicitado. | `destinos.show` genera la ficha y el formulario. Un identificador desconocido devuelve HTTP 404. |
| `POST /destinos/{slug}/contacto` | El middleware verifica el token CSRF. `ContactoController@store` comprueba el destino y valida los campos. `Consulta::guardar()` escribe un JSON privado con identificador único. | Una redirección abre de nuevo la ficha y muestra la confirmación. Ante datos inválidos, Laravel devuelve al formulario los errores y los valores anteriores. |

La regla de negocio del catálogo vive en los modelos PHP. Los controladores coordinan las operaciones y las plantillas Blade reciben los datos ya preparados. La plantilla común `layouts.app` comparte la navegación y el pie de página.

## Archivos y datos

- `routes/web.php` define las tres rutas.
- `app/Http/Controllers/` contiene los controladores de destinos y contacto.
- `app/Models/` contiene los modelos de datos basados en archivos.
- `resources/data/destinos.json` es la fuente de los tres destinos. Los importes y las duraciones son ilustrativos.
- `resources/views/` contiene las vistas de catálogo, detalle y formulario.
- `storage/app/private/consultas/` se crea tras el primer envío. Cada solicitud se guarda en un archivo independiente. El formulario registra el mensaje localmente; la entrega por correo queda fuera del alcance de esta versión.
- `.gitignore` excluye la configuración local, las dependencias instaladas y los datos privados generados.

## Capturas del sistema funcionando

### Catálogo y navegación
![Catálogo con tres destinos de El Salvador](docs/capturas/catalogo.png)

### Ficha de Coatepeque y formulario
![Detalle del lago con su precio, duración y formulario de contacto](docs/capturas/destino.png)

### Confirmación del envío
![Mensaje de confirmación tras registrar una consulta](docs/capturas/confirmacion.png)

## Cómo comprobar el recorrido

1. Abrir la portada y visitar las tres fichas. Comprobar los títulos y precios contra el JSON.
2. Enviar una consulta con nombre, un correo válido y un mensaje de al menos diez caracteres.
3. Verificar la confirmación y abrir el JSON nuevo en la carpeta privada. Debe incluir el destino, la fecha y el mensaje.
4. Visitar `/destinos/no-existe` para comprobar la respuesta 404.

[Créditos de las fotografías](CREDITOS.md) · [Ciclo de vida de una petición en Laravel](https://laravel.com/docs/12.x/lifecycle)
