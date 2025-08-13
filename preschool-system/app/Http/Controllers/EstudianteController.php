<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use App\Models\Persona;
use App\Models\Niveles;
use App\Models\Secciones;
use Illuminate\Http\Request;

class EstudianteController extends Controller
{
    // ✅ LISTADO con filtros y búsqueda
    public function index(Request $request)
    {
        $query = Estudiante::with(['persona', 'matriculas.seccion.nivel']);

        // Filtro de búsqueda por nombre
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('persona', function($q) use ($search) {
                $q->where('nombres', 'like', "%{$search}%")
                  ->orWhere('apellidos', 'like', "%{$search}%");
            });
        }

        // Filtro por nivel
        if ($request->filled('nivel')) {
            $query->whereHas('matriculas.seccion', function($q) use ($request) {
                $q->where('nivel_id', $request->nivel);
            });
        }

        $estudiantes = $query->paginate(10);
        $niveles = Niveles::all();

        return view('estudiantes.index', compact('estudiantes', 'niveles'));
    }

    // ✅ FORMULARIO de registro
    public function create()
    {
        $niveles = Niveles::all();
        $secciones = Secciones::with('nivel')->get();

        return view('estudiantes.create', compact('niveles', 'secciones'));
    }

    // ✅ GUARDAR nuevo estudiante
    public function store(Request $request)
    {
        // Implementaremos esto paso a paso
        return redirect()->route('estudiantes.index');
    }

    // ✅ VER detalles del estudiante
    public function show(Estudiante $estudiante)
    {
        $estudiante->load(['persona', 'representantes.persona', 'matriculas.seccion.nivel']);

        return view('estudiantes.show', compact('estudiante'));
    }

    // ✅ FORMULARIO de edición
    public function edit(Estudiante $estudiante)
    {
        $estudiante->load(['persona', 'matriculas.seccion']);
        $niveles = Niveles::all();
        $secciones = Secciones::with('nivel')->get();

        return view('estudiantes.edit', compact('estudiante', 'niveles', 'secciones'));
    }

    // ✅ ACTUALIZAR estudiante
    public function update(Request $request, Estudiante $estudiante)
    {
        // Implementaremos esto paso a paso
        return redirect()->route('estudiantes.show', $estudiante);
    }

    // ✅ ELIMINAR/retirar estudiante
    public function destroy(Estudiante $estudiante)
    {
        // Implementaremos esto paso a paso
        return redirect()->route('estudiantes.index');
    }
}
