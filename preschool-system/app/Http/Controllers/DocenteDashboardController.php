<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use App\Models\Evaluacion;
use App\Models\Secciones;
use App\Models\Matricula;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DocenteDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $docente = $user->persona->docente ?? null;

        if (!$docente) {
            return redirect()->route('dashboard')->with('error', 'No se encontró información de docente');
        }

        // Secciones asignadas al docente
        $misSecciones = Secciones::where('docente_id', $docente->id)
                              ->with(['nivel', 'matriculas.estudiante.persona'])
                              ->get();

        // Total de estudiantes bajo mi responsabilidad
        $totalEstudiantes = Matricula::whereIn('seccion_id', $misSecciones->pluck('id'))
                                   ->where('estado', 'Activo')
                                   ->count();

        // Evaluaciones realizadas este mes
        $evaluacionesEsteMes = Evaluacion::where('docente_id', $docente->id)
                                        ->whereMonth('fecha_evaluacion', now()->month)
                                        ->whereYear('fecha_evaluacion', now()->year)
                                        ->count();

        // Evaluaciones pendientes (estudiantes sin evaluar en el mes)
        $estudiantesIds = Matricula::whereIn('seccion_id', $misSecciones->pluck('id'))
                                 ->where('estado', 'Activo')
                                 ->pluck('estudiante_id');

        $estudiantesEvaluados = Evaluacion::where('docente_id', $docente->id)
                                        ->whereMonth('fecha_evaluacion', now()->month)
                                        ->whereYear('fecha_evaluacion', now()->year)
                                        ->pluck('estudiante_id')
                                        ->unique();

        $evaluacionesPendientes = $estudiantesIds->diff($estudiantesEvaluados)->count();

        // Últimas evaluaciones realizadas
        $ultimasEvaluaciones = Evaluacion::where('docente_id', $docente->id)
                                        ->with(['estudiante.persona', 'area'])
                                        ->orderBy('fecha_evaluacion', 'desc')
                                        ->limit(5)
                                        ->get();

        // Distribución de calificaciones
        $distribucionCalificaciones = Evaluacion::where('docente_id', $docente->id)
                                               ->whereMonth('fecha_evaluacion', now()->month)
                                               ->select('calificacion', DB::raw('count(*) as total'))
                                               ->groupBy('calificacion')
                                               ->get();

        return view('docente.dashboard', compact(
            'misSecciones',
            'totalEstudiantes',
            'evaluacionesEsteMes',
            'evaluacionesPendientes',
            'ultimasEvaluaciones',
            'distribucionCalificaciones',
            'docente'
        ));
    }
}
