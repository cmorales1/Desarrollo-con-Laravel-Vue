<?php

namespace App\Exports;

use App\Models\Tarea;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TareasPendientesExport implements FromArray, WithHeadings
{
    public function array(): array
    {
        $rows = [];
        $tareas = Tarea::with('usuario:id,nombre,email')
            ->where('estado', 'pendiente')
            ->orderBy('fecha_vencimiento')
            ->get();

        foreach ($tareas as $t) {
            $rows[] = [
                $t->id,
                $t->titulo,
                $t->descripcion,
                $t->estado,
                optional($t->fecha_vencimiento)->format('Y-m-d'),
                $t->usuario ? $t->usuario->nombre : null,
                $t->usuario ? $t->usuario->email : null,
                optional($t->created_at)->toDateTimeString(),
            ];
        }

        return $rows;
    }

    public function headings(): array
    {
        return ['ID','Título','Descripción','Estado','Fecha Vencimiento','Usuario','Email','Creado'];
    }
}
