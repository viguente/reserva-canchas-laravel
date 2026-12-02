<?php

namespace App\Http\Controllers;

use App\Models\Cancha;
use App\Models\Cliente;
use App\Models\Reserva;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReservaController extends Controller
{
    public function store(Request $request)
    {
        $datos = $request->validate([
            'cancha_id' => ['required', 'integer', 'exists:canchas,id'],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'cliente.nombre' => ['required', 'string', 'max:255'],
            'cliente.apellido' => ['required', 'string', 'max:255'],
            'cliente.telefono' => ['required', 'string', 'max:20'],
            'cliente.email' => ['required', 'email', 'max:255'],
        ]);

        return DB::transaction(function () use ($datos) {
            $cancha = Cancha::findOrFail($datos['cancha_id']);
            $horarios = $cancha->horariosDisponibles ?? [];

            if (! in_array($datos['hora_inicio'], $horarios, true)) {
                throw ValidationException::withMessages([
                    'hora_inicio' => 'La hora de inicio no esta disponible para esta cancha',
                ]);
            }

            $horaFin = Carbon::createFromFormat('H:i', $datos['hora_inicio'])
                ->addHour()
                ->format('H:i');

            $ocupada = Reserva::query()
                ->where('cancha_id', $cancha->id)
                ->whereDate('fecha', $datos['fecha'])
                ->where('estado', '!=', 'cancelada')
                ->where('hora_inicio', '<', $horaFin)
                ->where('hora_fin', '>', $datos['hora_inicio'])
                ->exists();

            if ($ocupada) {
                throw ValidationException::withMessages([
                    'hora_inicio' => 'Ese horario ya esta reservado',
                ]);
            }

            $cliente = Cliente::firstOrCreate(
                ['email' => $datos['cliente']['email']],
                [
                    'nombre' => $datos['cliente']['nombre'],
                    'apellido' => $datos['cliente']['apellido'],
                    'telefono' => $datos['cliente']['telefono'],
                ]
            );

            $reserva = Reserva::create([
                'cancha_id' => $cancha->id,
                'cliente_id' => $cliente->id,
                'fecha' => $datos['fecha'],
                'hora_inicio' => $datos['hora_inicio'],
                'hora_fin' => $horaFin,
                'estado' => 'pendiente',
                'precio_total' => $cancha->precioHora,
            ]);

            return response()->json($reserva, 201);
        });
    }

    public function index(Request $request){
        $filtros = $request->validate([
            'cancha_id' => ['sometimes', 'integer', 'exists:canchas,id'],
            'fecha' => ['sometimes', 'date'],
        ]);

        $consulta = Reserva::query()->select([
            'id',
            'cancha_id',
            'fecha',
            'hora_inicio',
            'hora_fin',
            'estado',
            ]) ->where('estado', '!=', 'cancelada');
       

        if (isset($filtros['cancha_id'])) {
            $consulta->where('cancha_id', $filtros['cancha_id']);
        }

        if (isset($filtros['fecha'])) {
         $consulta->whereDate('fecha', $filtros['fecha']);
        }

        $reservas = $consulta
            ->orderBy('fecha')
            ->orderBy('hora_inicio')
            ->get();

        return response()->json($reservas, 200);
    }
}