# API de Reserva de Canchas

Backend REST desarrollado con Laravel para consultar canchas y gestionar reservas. Las reservas utilizan bloques de una hora y la API rechaza horarios que ya estén ocupados.

## Tecnologías

- PHP 8.2 o superior
- Laravel 12
- SQLite
- PHPUnit
- Thunder Client para probar los endpoints

## Modelos y relaciones

- **Cancha:** almacena los datos de una cancha deportiva. Tiene muchas reservas (`hasMany`).
- **Cliente:** almacena los datos de contacto de un cliente. Tiene muchas reservas (`hasMany`).
- **Reserva:** registra la fecha y el horario reservado. Pertenece a una cancha y a un cliente (`belongsTo`), mediante las claves foráneas `cancha_id` y `cliente_id`.

## Instalación y ejecución

Abre PowerShell en la carpeta del proyecto y ejecuta:

```powershell
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
if (-not (Test-Path database/database.sqlite)) { New-Item -ItemType File -Path database/database.sqlite }
php artisan key:generate
php artisan migrate
php artisan db:seed --class=CanchaSeeder
php artisan serve
```

La API queda disponible en `http://127.0.0.1:8000`. Si el puerto está ocupado, puedes iniciar el servidor con otro, por ejemplo `php artisan serve --port=8001`.

La configuración de base de datos de `.env.example` usa SQLite. No compartas ni subas el archivo `.env`.

## Endpoints

| Método | Ruta | Funcionalidad |
|---|---|---|
| GET | `/api/canchas` | Listar canchas |
| GET | `/api/canchas/{id}` | Consultar una cancha |
| POST | `/api/canchas` | Crear una cancha |
| PATCH | `/api/canchas/{id}` | Actualizar el nombre de una cancha |
| DELETE | `/api/canchas/{id}` | Eliminar una cancha |
| GET | `/api/reservas` | Consultar reservas |
| POST | `/api/reservas` | Registrar una reserva de una hora |

### Consultar reservas

Se pueden aplicar filtros opcionales por cancha y fecha:

```http
GET /api/reservas?cancha_id=3&fecha=2026-12-10
```

La respuesta incluye los horarios y el estado de las reservas, no los datos personales del cliente.

### Crear una cancha

`POST /api/canchas`

```json
{
  "nombre": "Cancha de Pádel",
  "deporte": "Pádel",
  "superficie": "Pasto sintético",
  "precioHora": 15000,
  "imagen": "/canchapadel.jpg",
  "imagenBanner": "/padelbanner.jpg",
  "descripcion": "Cancha de prueba",
  "horariosDisponibles": ["10:00", "11:00", "12:00"],
  "horarioAtencion": "Lunes a domingo de 10:00 a 22:00 hrs",
  "direccion": "Temuco",
  "prestaciones": ["Estacionamiento", "Camarines"]
}
```

Los horarios disponibles deben tener formato `HH:mm` y el precio no puede ser negativo.

### Actualizar el nombre de una cancha

`PATCH /api/canchas/{id}`

```json
{
  "nombre": "Cancha de Pádel Norte"
}
```

La solicitud responde `200 OK` si la cancha se actualiza. El nombre es obligatorio, debe ser texto y puede tener hasta 255 caracteres.
### Registrar una reserva

`POST /api/reservas`

```json
{
  "cancha_id": 1,
  "fecha": "2026-12-10",
  "hora_inicio": "10:00",
  "cliente": {
    "nombre": "Ana",
    "apellido": "Pérez",
    "telefono": "912345678",
    "email": "ana@example.com"
  }
}
```

Reemplaza `cancha_id` por el ID de una cancha existente y elige una hora incluida en sus horarios disponibles. El backend calcula `hora_fin` una hora después del inicio.

Una reserva creada responde `201 Created`. Los datos inválidos o un horario ya ocupado responden `422 Unprocessable Entity`.

## Pruebas

Ejecutar todas las pruebas:

```powershell
php artisan test
```

Ejecutar las pruebas de reservas:

```powershell
php artisan test tests/Feature/ReservaApiTest.php
```

## Inteligencia artificial

La declaración de uso de herramientas de inteligencia artificial se encuentra en `USO_IA.md`.