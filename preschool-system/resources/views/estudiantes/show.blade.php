<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Perfil del Estudiante') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('estudiantes.edit', $estudiante) }}"
                   class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                    ✏️ Editar
                </a>
                <a href="{{ route('estudiantes.index') }}" class="block">
                    <div class="flex items-center">
                        <svg class="w-8 h-8 text-indigo-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                        </svg>
                        <div>
                            <h4 class="font-semibold text-indigo-800">Gestión de Estudiantes</h4>
                            <p class="text-indigo-600 text-sm">Registrar y administrar estudiantes</p>
                        </div>
                    </div>
                    <div class="mt-2 flex items-center text-indigo-700">
                        <span class="text-sm font-medium">→ Ir a Estudiantes</span>
                    </div>
                </a>
                <a href="{{ route('estudiantes.index') }}"
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    ← Volver al Listado
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Información Principal del Estudiante -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-start justify-between mb-6">
                        <div class="flex items-center space-x-4">
                            <!-- Avatar del Estudiante -->
                            <div class="h-16 w-16 rounded-full bg-indigo-500 flex items-center justify-center flex-shrink-0">
                                <span class="text-lg font-bold text-white">
                                  {{ substr($estudiante->persona->nombres ?? 'N', 0, 1) }}{{ substr($estudiante->persona->apellidos ?? 'A', 0, 1) }}
                                </span>
                            </div>
                            <div>
                                <h1 class="text-2xl font-bold text-gray-900">
                                    {{ $estudiante->persona->nombres ?? 'N/A' }} {{ $estudiante->persona->apellidos ?? '' }}
                                </h1>
                                <p class="text-lg text-gray-600">{{ $estudiante->persona->cedula ?? 'Sin cédula' }}</p>
                                @php
                                    $matriculaActiva = $estudiante->matriculas->where('estado', 'Activo')->first();
                                @endphp
                                @if($matriculaActiva && $matriculaActiva->seccion)
                                    <p class="text-md text-indigo-600 font-medium">
                                        {{ $matriculaActiva->seccion->nivel->nombre ?? 'N/A' }} - {{ $matriculaActiva->seccion->nombre ?? 'N/A' }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        <!-- Estado de la Matrícula -->
                        <div class="text-right">
                            @php
                                $estado = $matriculaActiva->estado ?? 'Sin matrícula';
                            @endphp
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                @if($estado == 'Activo') bg-green-100 text-green-800
                                @elseif($estado == 'Retirado') bg-red-100 text-red-800
                                @elseif($estado == 'Graduado') bg-blue-100 text-blue-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ $estado }}
                            </span>

                            @if($estudiante->alergias || $estudiante->condiciones_medicas)
                                <div class="mt-2">
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        ⚠️ Condiciones Médicas
                                    </span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Información Básica en Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="bg-blue-50 rounded-lg p-4">
                            <div class="flex items-center">
                                <svg class="w-8 h-8 text-blue-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a4 4 0 118 0v4m-4 8a2 2 0 11-4 0 2 2 0 014 0zM8 11a2 2 0 11-4 0 2 2 0 014 0zm8-4a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                <div>
                                    <p class="text-sm text-blue-600 font-medium">Edad</p>
                                    <p class="text-lg font-bold text-blue-800">
                                        @if($estudiante->persona->fecha_nacimiento)
                                            {{ $estudiante->persona->fecha_nacimiento->age }} años
                                        @else
                                            N/A
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-green-50 rounded-lg p-4">
                            <div class="flex items-center">
                                <svg class="w-8 h-8 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a4 4 0 118 0v4m-4 8a2 2 0 11-4 0 2 2 0 014 0zM8 11a2 2 0 11-4 0 2 2 0 014 0zm8-4a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                <div>
                                    <p class="text-sm text-green-600 font-medium">Género</p>
                                    <p class="text-lg font-bold text-green-800">
                                        @if($estudiante->persona->genero == 'M') Masculino
                                        @elseif($estudiante->persona->genero == 'F') Femenino
                                        @else {{ $estudiante->persona->genero ?? 'N/A' }}
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-purple-50 rounded-lg p-4">
                            <div class="flex items-center">
                                <svg class="w-8 h-8 text-purple-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a4 4 0 118 0v4m-4 8a2 2 0 11-4 0 2 2 0 014 0zM8 11a2 2 0 11-4 0 2 2 0 014 0zm8-4a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                <div>
                                    <p class="text-sm text-purple-600 font-medium">Fecha de Ingreso</p>
                                    <p class="text-lg font-bold text-purple-800">
                                        {{ $estudiante->fecha_ingreso ? $estudiante->fecha_ingreso->format('d/m/Y') : 'N/A' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-orange-50 rounded-lg p-4">
                            <div class="flex items-center">
                                <svg class="w-8 h-8 text-orange-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a4 4 0 118 0v4m-4 8a2 2 0 11-4 0 2 2 0 014 0zM8 11a2 2 0 11-4 0 2 2 0 014 0zm8-4a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                <div>
                                    <p class="text-sm text-orange-600 font-medium">Tiempo en el Centro</p>
                                    <p class="text-lg font-bold text-orange-800">
                                        @if($estudiante->fecha_ingreso)
                                            {{ $estudiante->fecha_ingreso->diffForHumans(null, true) }}
                                        @else
                                            N/A
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Información Personal y Contacto -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <!-- Datos Personales -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                            </svg>
                            Datos Personales
                        </h3>

                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-500">Fecha de Nacimiento:</span>
                                <span class="text-sm text-gray-900">
                                    {{ $estudiante->persona->fecha_nacimiento ? $estudiante->persona->fecha_nacimiento->format('d/m/Y') : 'N/A' }}
                                </span>
                            </div>

                            <div class="flex justify-between">
                                <span class="text-sm font-medium text-gray-500">Teléfono:</span>
                                <span class="text-sm text-gray-900">{{ $estudiante->persona->telefono_principal ?? 'No registrado' }}</span>
                            </div>

                            @if($estudiante->persona->direccion)
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Dirección:</span>
                                    <p class="text-sm text-gray-900 mt-1">{{ $estudiante->persona->direccion }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Información Académica -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3z"></path>
                            </svg>
                            Información Académica
                        </h3>

                        @if($matriculaActiva && $matriculaActiva->seccion)
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-gray-500">Nivel:</span>
                                    <span class="text-sm text-gray-900">{{ $matriculaActiva->seccion->nivel->nombre ?? 'N/A' }}</span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-gray-500">Sección:</span>
                                    <span class="text-sm text-gray-900">{{ $matriculaActiva->seccion->nombre ?? 'N/A' }}</span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-gray-500">Fecha de Matrícula:</span>
                                    <span class="text-sm text-gray-900">
                                        {{ $matriculaActiva->fecha ? $matriculaActiva->fecha->format('d/m/Y') : 'N/A' }}
                                    </span>
                                </div>

                                @if($matriculaActiva->seccion->docente)
                                    <div class="flex justify-between">
                                        <span class="text-sm font-medium text-gray-500">Docente:</span>
                                        <span class="text-sm text-gray-900">
                                            {{ $matriculaActiva->seccion->docente->persona->nombres ?? 'Sin asignar' }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                        @else
                            <p class="text-sm text-gray-500">Sin información académica registrada</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Información de Salud -->
            @if($estudiante->alergias || $estudiante->condiciones_medicas || $estudiante->medicamentos || $estudiante->observaciones_salud)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-yellow-400">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            Información de Salud
                            <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                ⚠️ Importante
                            </span>
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @if($estudiante->alergias)
                                <div>
                                    <h4 class="text-sm font-medium text-red-700 mb-2">Alergias:</h4>
                                    <p class="text-sm text-gray-900 bg-red-50 p-3 rounded-lg">{{ $estudiante->alergias }}</p>
                                </div>
                            @endif

                            @if($estudiante->condiciones_medicas)
                                <div>
                                    <h4 class="text-sm font-medium text-red-700 mb-2">Condiciones Médicas:</h4>
                                    <p class="text-sm text-gray-900 bg-red-50 p-3 rounded-lg">{{ $estudiante->condiciones_medicas }}</p>
                                </div>
                            @endif

                            @if($estudiante->medicamentos)
                                <div>
                                    <h4 class="text-sm font-medium text-blue-700 mb-2">Medicamentos:</h4>
                                    <p class="text-sm text-gray-900 bg-blue-50 p-3 rounded-lg">{{ $estudiante->medicamentos }}</p>
                                </div>
                            @endif

                            @if($estudiante->observaciones_salud)
                                <div>
                                    <h4 class="text-sm font-medium text-gray-700 mb-2">Observaciones Adicionales:</h4>
                                    <p class="text-sm text-gray-900 bg-gray-50 p-3 rounded-lg">{{ $estudiante->observaciones_salud }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <!-- Representantes -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-purple-500" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
                        </svg>
                        Representantes
                    </h3>

                    @if($estudiante->representantes->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @foreach($estudiante->representantes as $representante)
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <div class="flex items-center space-x-3 mb-3">
                                        <div class="h-10 w-10 rounded-full bg-purple-500 flex items-center justify-center">
                                            <span class="text-sm font-medium text-white">
                                                {{ substr($representante->persona->nombres ?? 'N', 0, 1) }}{{ substr($representante->persona->apellidos ?? 'A', 0, 1) }}
                                            </span>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-900">
                                                {{ $representante->persona->nombres ?? 'N/A' }} {{ $representante->persona->apellidos ?? '' }}
                                            </h4>
                                            <p class="text-sm text-gray-500">
                                                {{ $representante->pivot->tipo_relacion ?? 'Representante' }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="space-y-2 text-sm">
                                        <div class="flex justify-between">
                                            <span class="text-gray-500">Cédula:</span>
                                            <span class="text-gray-900">{{ $representante->persona->cedula ?? 'N/A' }}</span>
                                        </div>

                                        <div class="flex justify-between">
                                            <span class="text-gray-500">Teléfono:</span>
                                            <span class="text-gray-900">{{ $representante->persona->telefono_principal ?? 'N/A' }}</span>
                                        </div>

                                        @if($representante->ocupacion)
                                            <div class="flex justify-between">
                                                <span class="text-gray-500">Ocupación:</span>
                                                <span class="text-gray-900">{{ $representante->ocupacion }}</span>
                                            </div>
                                        @endif

                                        @if($representante->lugar_trabajo)
                                            <div class="flex justify-between">
                                                <span class="text-gray-500">Lugar de Trabajo:</span>
                                                <span class="text-gray-900">{{ $representante->lugar_trabajo }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500">No hay representantes registrados</p>
                    @endif
                </div>
            </div>

            <!-- Historial de Evaluaciones -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        Historial de Evaluaciones
                    </h3>

                    @if($estudiante->evaluaciones->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Área</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Calificación</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Docente</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Observaciones</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($estudiante->evaluaciones->sortByDesc('fecha_evaluacion')->take(10) as $evaluacion)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $evaluacion->area->nombre ?? 'N/A' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                                    @if($evaluacion->calificacion == 'Satisfactorio') bg-green-100 text-green-800
                                                    @elseif($evaluacion->calificacion == 'En progreso') bg-yellow-100 text-yellow-800
                                                    @else bg-red-100 text-red-800 @endif">
                                                    {{ $evaluacion->calificacion }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $evaluacion->docente->persona->nombres ?? 'N/A' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $evaluacion->fecha_evaluacion->format('d/m/Y') }}
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-500">
                                                {{ Str::limit($evaluacion->observaciones ?? 'Sin observaciones', 50) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if($estudiante->evaluaciones->count() > 10)
                            <div class="mt-4 text-center">
                                <p class="text-sm text-gray-500">Mostrando las 10 evaluaciones más recientes de {{ $estudiante->evaluaciones->count() }} total</p>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-6">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 48 48">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5l3-3m0 0l3 3m-3-3v12"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">Sin evaluaciones</h3>
                            <p class="mt-1 text-sm text-gray-500">Este estudiante aún no tiene evaluaciones registradas.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Alertas -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    {{ session('success') }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>

