<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Exports\TareasPendientesExport;
use Maatwebsite\Excel\Facades\Excel;

class ReporteController extends Controller
{
    public function exportarPendientes()
    {
        $filename = 'tareas_pendientes.xlsx';
        return Excel::download(new TareasPendientesExport, $filename);
    }
}
