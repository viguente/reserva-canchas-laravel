<?php

namespace Tests\Feature;

use App\Models\Cancha;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservaApiTest extends TestCase
{
    use RefreshDatabase;

    private function crearCancha(): Cancha
    {
        return Cancha::create([
            'nombre' => 'Cancha de prueba',
            'deporte' => 'Pádel',
            'superficie' => 'Sintético',
            'precioHora' => 15000,
            'imagen' => 'cancha.jpg',
            'imagenBanner' => 'banner.jpg',
            'descripcion' => 'Cancha para pruebas',
            'horariosDisponibles' => ['10:00', '11:00'],
            'horarioAtencion' => '10:00 a 22:00',
            'direccion' => 'Temuco',
            'prestaciones' => [],
        ]);
    }

    private function datosReserva(
        Cancha $cancha,
        string $fecha,
        string $email = 'ana@example.com'
    ): array {
        return [
            'cancha_id' => $cancha->id,
            'fecha' => $fecha,
            'hora_inicio' => '10:00',
            'cliente' => [
                'nombre' => 'Ana',
                'apellido' => 'Pérez',
                'telefono' => '912345678',
                'email' => $email,
            ],
        ];
    }

    public function test_crea_una_reserva_de_una_hora(): void
    {
        $cancha = $this->crearCancha();
        $fecha = now()->addDay()->toDateString();

        $response = $this->postJson(
            '/api/reservas',
            $this->datosReserva($cancha, $fecha)
        );

        $response->assertCreated()
            ->assertJsonPath('cancha_id', $cancha->id)
            ->assertJsonPath('hora_inicio', '10:00')
            ->assertJsonPath('hora_fin', '11:00')
            ->assertJsonPath('precio_total', 15000);

        $this->assertDatabaseHas('reservas', [
            'cancha_id' => $cancha->id,
            'fecha' => $fecha,
            'hora_inicio' => '10:00',
            'hora_fin' => '11:00',
        ]);
    }

    public function test_rechaza_un_horario_ya_reservado(): void
    {
        $cancha = $this->crearCancha();
        $fecha = now()->addDay()->toDateString();
        $datos = $this->datosReserva($cancha, $fecha);

        $this->postJson('/api/reservas', $datos)->assertCreated();
        $this->postJson('/api/reservas', $datos)->assertStatus(422);

        $this->assertDatabaseCount('reservas', 1);
    }

    public function test_lista_reservas_sin_exponer_datos_del_cliente(): void
    {
        $cancha = $this->crearCancha();
        $fecha = now()->addDay()->toDateString();

        $this->postJson(
            '/api/reservas',
            $this->datosReserva($cancha, $fecha)
        )->assertCreated();

        $response = $this->getJson(
            "/api/reservas?cancha_id={$cancha->id}&fecha={$fecha}"
        );

        $response->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.hora_inicio', '10:00')
            ->assertJsonPath('0.hora_fin', '11:00')
            ->assertJsonMissingPath('0.cliente_id');
    }

    public function test_rechaza_horas_que_no_estan_en_horarios_disponibles(): void
    {
        $cancha = $this->crearCancha();
        $fecha = now()->addDay()->toDateString();
        $datos = $this->datosReserva($cancha, $fecha);
        $datos['hora_inicio'] = '12:00';

        $this->postJson('/api/reservas', $datos)
        ->assertUnprocessable()
        ->assertJsonValidationErrors('hora_inicio');

        $this->assertDatabaseCount('reservas', 0);
    }

    public function test_impide_eliminar_una_cancha_con_reservas(): void{

        $cancha = $this->crearCancha();
        $fecha = now()->addDay()->toDateString();

        $this->postJson(
        '/api/reservas',
        $this->datosReserva($cancha, $fecha)
        )->assertCreated();

        $this->deleteJson("/api/canchas/{$cancha->id}")
        ->assertStatus(409);

        $this->assertDatabaseHas('canchas', ['id' => $cancha->id]);
        $this->assertDatabaseCount('reservas', 1);
    }
    public function test_actualiza_el_nombre_de_una_cancha_con_patch(): void
    {
        $cancha = $this->crearCancha();

        $this->patchJson("/api/canchas/{$cancha->id}", [
            'nombre' => 'Cancha actualizada',
            ])->assertOk()
        ->assertJsonPath('success', true);

        $this->assertDatabaseHas('canchas', [
            'id' => $cancha->id,
            'nombre' => 'Cancha actualizada',
        ]);
    }
}