<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use App\Models\Docente;
use App\Models\Representante;
use App\Models\Pago;
use App\Models\Matricula;
use App\Models\Secciones;
use App\Models\Evaluacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Estadísticas generales
        $totalEstudiantes = Estudiante::count();
        $totalDocentes = Docente::count();
        $totalRepresentantes = Representante::count();
        $totalSecciones = Secciones::count();

        // Matriculas por estado
        $matriculasActivas = Matricula::where('estado', 'Activo')->count();
        $matriculasRetiradas = Matricula::where('estado', 'Retirado')->count();

        // Pagos del mes actual
        $pagosEsteMes = Pago::whereMonth('fecha_pago', now()->month)
                           ->whereYear('fecha_pago', now()->year)
                           ->where('estado', 'Completado')
                           ->sum('monto');

        // Pagos pendientes
        $pagosPendientes = Pago::where('estado', 'Pendiente')->sum('monto');

        // Evaluaciones recientes
        $evaluacionesRecientes = Evaluacion::with(['estudiante.persona', 'area', 'docente.persona'])
                                          ->orderBy('fecha_evaluacion', 'desc')
                                          ->limit(5)
                                          ->get();

        // Estudiantes por nivel
        $estudiantesPorNivel = DB::table('estudiantes')
            ->join('matriculas', 'estudiantes.id', '=', 'matriculas.estudiante_id')
            ->join('secciones', 'matriculas.seccion_id', '=', 'secciones.id')
            ->join('niveles', 'secciones.nivel_id', '=', 'niveles.id')
            ->where('matriculas.estado', 'Activo')
            ->select('niveles.nombre', DB::raw('count(*) as total'))
            ->groupBy('niveles.nombre')
            ->get();

        // Ingresos por mes (últimos 6 meses)
        $ingresosPorMes = DB::table('pagos')
            ->select(
                DB::raw('MONTH(fecha_pago) as mes'),
                DB::raw('YEAR(fecha_pago) as año'),
                DB::raw('SUM(monto) as total')
            )
            ->where('estado', 'Completado')
            ->where('fecha_pago', '>=', now()->subMonths(6))
            ->groupBy('año', 'mes')
            ->orderBy('año', 'desc')
            ->orderBy('mes', 'desc')
            ->get();

        return view('admin.dashboard', compact(
            'totalEstudiantes',
            'totalDocentes',
            'totalRepresentantes',
            'totalSecciones',
            'matriculasActivas',
            'matriculasRetiradas',
            'pagosEsteMes',
            'pagosPendientes',
            'evaluacionesRecientes',
            'estudiantesPorNivel',
            'ingresosPorMes'
        ));
    }
}

