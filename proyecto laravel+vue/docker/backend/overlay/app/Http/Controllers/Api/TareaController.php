<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tarea;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TareaController extends Controller
{
    public function index()
    {
        // Listado de tareas con info del usuario asignado
        $tareas = Tarea::with('usuario:id,nombre,email')
            ->orderByDesc('id')
            ->get();

        return $tareas->map(function($t){
            return [
                'id' => $t->id,
                'titulo' => $t->titulo,
                'descripcion' => $t->descripcion,
                'estado' => $t->estado,
                'fecha_vencimiento' => optional($t->fecha_vencimiento)->format('Y-m-d'),
                'usuario' => $t->usuario ? [
                    'id' => $t->usuario->id,
                    'nombre' => $t->usuario->nombre,
                    'email' => $t->usuario->email,
                ] : null,
                'created_at' => optional($t->created_at)->toDateTimeString(),
            ];
        });
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'usuario_id' => 'required|exists:usuarios,id',
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'estado' => ['required', Rule::in(['pendiente','en_progreso','completada'])],
            'fecha_vencimiento' => 'nullable|date',
        ]);

        $tarea = Tarea::create($data);
        return response()->json($tarea->load('usuario:id,nombre,email'), 201);
    }
}
