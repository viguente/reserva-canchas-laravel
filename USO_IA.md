# Declaración de uso de inteligencia artificial

**Proyecto:** API de reserva de canchas (Back-End en Laravel)

**Integrantes:** Martin Castillo, Vicente Salazar

## Herramientas utilizadas

- GitHub Copilot en VS Code (chat y autocompletado).

## Participación estimada por archivo

Los porcentajes son estimaciones declaradas por el equipo; no son mediciones automáticas ni resultados de detectores de IA.

| Archivo | Uso estimado de IA | Descripción |
|---|---:|---|
| `app/Models/` (`Cancha`, `Cliente`, `Reserva`) | 30 % | Orientación sobre los campos de cada entidad y sus relaciones (`hasMany` y `belongsTo`). |
| `database/migrations/` (clientes y reservas) | 30 % | Sugerencias de tipos de columnas, claves foráneas (`foreignId()->constrained()`) e índice por cancha y fecha. |
| `app/Http/Controllers/ReservaController.php` | 20 % | Propuestas para registrar reservas, calcular la hora de término y detectar horarios ocupados. |
| `app/Http/Controllers/CanchaController.php` | 20 % | Apoyo en el CRUD de canchas y sus respuestas JSON. |
| Validaciones (`$request->validate()`) | 30 % | Sugerencias de reglas como `exists:canchas,id`, `date_format:H:i`, `after_or_equal:today` y `min:0`. |
| `routes/api.php` | 10 % | Consulta de sintaxis de rutas de API. |
| Pruebas de endpoints (Thunder Client) | 60 % | Propuesta inicial de casos de prueba: crear una reserva, rechazar un horario ocupado y consultar reservas. |
| `README.md` | 80 % | Propuesta de estructura, instrucciones de instalación y documentación de endpoints. |

## Reflexión del equipo

### ¿En qué aspectos del proyecto utilizamos IA?

La utilizamos como apoyo para interpretar los requisitos, planificar los modelos y migraciones, implementar los endpoints de reservas, sugerir validaciones y proponer casos de prueba y documentación.

### ¿Qué partes del código desarrollamos principalmente nosotros?

Creamos los modelos, las migraciones y las rutas del proyecto, integramos y adaptamos las sugerencias, ejecutamos los comandos de Artisan y probamos la API con Thunder Client. También definimos las reglas de negocio de las reservas:

- Cada reserva dura exactamente una hora, de acuerdo con los horarios del Front-End.
- Solo se puede reservar una hora que esté en los `horariosDisponibles` de la cancha.
- No se puede reservar una cancha en un horario que se cruce con otra reserva activa.
- El precio total de la reserva se toma del `precioHora` de la cancha.
- No se puede eliminar una cancha que tenga reservas; en ese caso la API responde `409 Conflict`.

### ¿Qué errores o problemas encontramos en las respuestas generadas por IA?

- Inicialmente se sugirió permitir reservas en bloques de 30 minutos, pero eso no coincidía con las reglas del proyecto. Lo corregimos para usar bloques de una hora (`hora_fin` = `hora_inicio` + 1 hora).
- En algunas sugerencias se suponían los IDs de las canchas. Comprobamos que debían obtenerse de la base de datos, por eso se valida con `exists:canchas,id`.

### ¿Cómo verificamos que el código sugerido funcionaba correctamente?

Ejecutamos las migraciones con `php artisan migrate` y probamos los endpoints con Thunder Client, revisando el código de estado y el JSON de cada respuesta:

| Petición | Caso | Resultado esperado | Resultado obtenido |
|---|---|---|---|
| `GET /api/canchas` | Listar canchas | 200 OK | 200 OK |
| `POST /api/reservas` | Horario libre | 201 Created | 201 Created |
| `POST /api/reservas` | Mismo horario repetido | 422 Unprocessable Content | 422 Unprocessable Content |
| `POST /api/reservas` | Datos inválidos o faltantes | 422 Unprocessable Content | 422 Unprocessable Content |
| `GET /api/reservas?cancha_id=1&fecha=AAAA-MM-DD` | Consulta filtrada | 200 OK con la lista | 200 OK |
| `PATCH /api/canchas/1` | Actualizar nombre de una cancha | 200 OK | 200 OK |
| `GET /api/canchas/1` | Comprobar que el cambio quedó guardado | 200 OK con el nombre nuevo | 200 OK |
| `DELETE /api/canchas/2` | Eliminar una cancha sin reservas | 200 OK | 200 OK |
| `DELETE /api/canchas/1` | Eliminar una cancha con reservas | 409 Conflict | 409 Conflict |

Las capturas de estas pruebas están en la carpeta [`evidencias/`](evidencias/):

1. [Listar canchas (200)](evidencias/01-listar-canchas-200.png)
2. [Crear reserva (201)](evidencias/02-crear-reserva-201.png)
3. [Reserva duplicada rechazada (422)](evidencias/03-reserva-duplicada-422.png)
4. [Datos inválidos o faltantes (422)](evidencias/04-datos-invalidos-422.png)
5. [Consultar reservas filtradas (200)](evidencias/05-consultar-reservas-200.png)
6. [Actualizar cancha con PATCH (200)](evidencias/06-actualizar-cancha-200.png)
7. [Consultar la cancha actualizada (200)](evidencias/07-cancha-actualizada-200.png)
8. [Eliminar cancha sin reservas (200)](evidencias/08-eliminar-cancha-200.png)
9. [Rechazo al eliminar cancha con reservas (409)](evidencias/09-eliminar-cancha-con-reservas-409.png)

Además, ejecutamos las pruebas automáticas de Laravel con `php artisan test` y todas pasaron (8 en total). Las 6 pruebas de `tests/Feature/ReservaApiTest.php` comprueban que se cree una reserva de una hora, que se rechacen horarios ya reservados o no disponibles, que la consulta de reservas no exponga datos del cliente, que no se pueda eliminar una cancha con reservas y que el `PATCH` actualice el nombre de la cancha.

### ¿Qué conocimientos adquirimos durante el desarrollo?

Aprendimos a crear y ejecutar migraciones, relacionar modelos de Eloquent con claves foráneas, validar solicitudes, aplicar reglas de negocio en un controlador, registrar reservas mediante una API REST y comprobar respuestas HTTP con una herramienta de pruebas. También aprendimos que las sugerencias de la IA deben revisarse contra los requisitos del proyecto antes de usarlas.
