<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use App\Models\Evaluacion;
use App\Models\Pago;
use App\Models\Representante;
use Illuminate\Http\Request;

class RepresentanteDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $representante = $user->persona->representante ?? null;

        if (!$representante) {
            return redirect()->route('dashboard')->with('error', 'No se encontró información de representante');
        }

        // Mis estudiantes (hijos)
        $misEstudiantes = $representante->estudiantes()
                                      ->with(['persona', 'matriculas.seccion.nivel'])
                                      ->get();

        // Últimas evaluaciones de mis hijos
        $ultimasEvaluaciones = Evaluacion::whereIn('estudiante_id', $misEstudiantes->pluck('id'))
                                        ->with(['estudiante.persona', 'area', 'docente.persona'])
                                        ->orderBy('fecha_evaluacion', 'desc')
                                        ->limit(10)
                                        ->get();

        // Pagos realizados
        $pagosRealizados = Pago::whereIn('estudiante_id', $misEstudiantes->pluck('id'))
                              ->where('estado', 'Completado')
                              ->with(['concepto'])
                              ->orderBy('fecha_pago', 'desc')
                              ->limit(5)
                              ->get();

        // Pagos pendientes
        $pagosPendientes = Pago::whereIn('estudiante_id', $misEstudiantes->pluck('id'))
                              ->where('estado', 'Pendiente')
                              ->with(['concepto', 'estudiante.persona'])
                              ->get();

        // Progreso académico por área (último mes)
        $progresoAcademico = [];
        foreach ($misEstudiantes as $estudiante) {
            $evaluaciones = Evaluacion::where('estudiante_id', $estudiante->id)
                                    ->whereMonth('fecha_evaluacion', now()->month)
                                    ->with('area')
                                    ->get()
                                    ->groupBy('area.nombre');

            $progresoAcademico[$estudiante->persona->nombres] = $evaluaciones;
        }

        return view('representante.dashboard', compact(
            'misEstudiantes',
            'ultimasEvaluaciones',
            'pagosRealizados',
            'pagosPendientes',
            'progresoAcademico',
            'representante'
        ));
    }
}
