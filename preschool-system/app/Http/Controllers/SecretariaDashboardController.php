<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use App\Models\Pago;
use App\Models\Matricula;
use App\Models\ConceptoPago;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SecretariaDashboardController extends Controller
{
    public function index()
    {
        // Matrículas del día
        $matriculasHoy = Matricula::whereDate('fecha', today())->count();

        // Matrículas del mes
        $matriculasEsteMes = Matricula::whereMonth('fecha', now()->month)
                                    ->whereYear('fecha', now()->year)
                                    ->count();

        // Pagos del día
        $pagosHoy = Pago::whereDate('fecha_pago', today())
                       ->where('estado', 'Completado')
                       ->sum('monto');

        // Pagos pendientes
        $pagosPendientes = Pago::where('estado', 'Pendiente')->count();
        $montoPendiente = Pago::where('estado', 'Pendiente')->sum('monto');

        // Últimos pagos registrados
        $ultimosPagos = Pago::with(['estudiante.persona', 'concepto'])
                           ->orderBy('created_at', 'desc')
                           ->limit(10)
                           ->get();

        // Matrículas recientes
        $matriculasRecientes = Matricula::with(['estudiante.persona', 'seccion.nivel'])
                                      ->orderBy('fecha', 'desc')
                                      ->limit(5)
                                      ->get();

        // Ingresos por concepto este mes
        $ingresosPorConcepto = DB::table('pagos')
            ->join('conceptos_pago', 'pagos.concepto_id', '=', 'conceptos_pago.id')
            ->select('conceptos_pago.nombre', DB::raw('SUM(pagos.monto) as total'))
            ->where('pagos.estado', 'Completado')
            ->whereMonth('pagos.fecha_pago', now()->month)
            ->whereYear('pagos.fecha_pago', now()->year)
            ->groupBy('conceptos_pago.nombre')
            ->get();

        // Estudiantes por estado de matrícula
        $estudiantesPorEstado = Matricula::select('estado', DB::raw('count(*) as total'))
                                       ->groupBy('estado')
                                       ->get();

        return view('secretaria.dashboard', compact(
            'matriculasHoy',
            'matriculasEsteMes',
            'pagosHoy',
            'pagosPendientes',
            'montoPendiente',
            'ultimosPagos',
            'matriculasRecientes',
            'ingresosPorConcepto',
            'estudiantesPorEstado'
        ));
    }
}
