<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Representante') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Información Personal -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">
                        Bienvenido/a, {{ auth()->user()->persona->nombres ?? 'Representante' }}
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <p class="text-sm text-blue-600">Total de Hijos</p>
                            <p class="text-2xl font-bold text-blue-800">{{ $misEstudiantes->count() }}</p>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg">
                            <p class="text-sm text-green-600">Pagos al Día</p>
                            <p class="text-2xl font-bold text-green-800">{{ $misEstudiantes->count() - $pagosPendientes->count() }}</p>
                        </div>
                        <div class="bg-red-50 p-4 rounded-lg">
                            <p class="text-sm text-red-600">Pagos Pendientes</p>
                            <p class="text-2xl font-bold text-red-800">{{ $pagosPendientes->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mis Hijos -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

                <!-- Lista de Mis Hijos -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Mis Hijos</h3>
                        @if($misEstudiantes->count() > 0)
                            <div class="space-y-4">
                                @foreach($misEstudiantes as $estudiante)
                                    <div class="border border-gray-200 rounded-lg p-4">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center space-x-3">
                                                <div class="w-10 h-10 bg-orange-500 rounded-full flex items-center justify-center">
                                                    <span class="text-white font-semibold">{{ substr($estudiante->persona->nombres ?? 'N', 0, 1) }}</span>
                                                </div>
                                                <div>
                                                    <h4 class="font-semibold text-gray-900">{{ $estudiante->persona->nombres ?? 'N/A' }} {{ $estudiante->persona->apellidos ?? '' }}</h4>
                                                    <p class="text-sm text-gray-500">
                                                        @if($estudiante->matriculas->where('estado', 'Activo')->first())
                                                            {{ $estudiante->matriculas->where('estado', 'Activo')->first()->seccion->nivel->nombre ?? 'N/A' }} -
                                                            {{ $estudiante->matriculas->where('estado', 'Activo')->first()->seccion->nombre ?? 'N/A' }}
                                                        @else
                                                            Sin sección asignada
                                                        @endif
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                    Activo
                                                </span>
                                            </div>
                                        </div>
                                        @if($estudiante->alergias || $estudiante->condiciones_medicas)
                                            <div class="mt-3 p-2 bg-yellow-50 rounded border-l-4 border-yellow-400">
                                                <p class="text-xs text-yellow-700">
                                                    <strong>Información médica:</strong>
                                                    @if($estudiante->alergias) Alergias: {{ $estudiante->alergias }}. @endif
                                                    @if($estudiante->condiciones_medicas) Condiciones: {{ $estudiante->condiciones_medicas }}. @endif
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500">No tienes hijos registrados en el sistema.</p>
                        @endif
                    </div>
                </div>

                <!-- Progreso Académico -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Progreso Académico (Este Mes)</h3>
                        @if(count($progresoAcademico) > 0)
                            @foreach($progresoAcademico as $nombreEstudiante => $evaluacionesPorArea)
                                <div class="mb-4">
                                    <h4 class="font-semibold text-gray-800 mb-2">{{ $nombreEstudiante }}</h4>
                                    @if($evaluacionesPorArea->count() > 0)
                                        <div class="space-y-2">
                                            @foreach($evaluacionesPorArea as $area => $evaluaciones)
                                                @php $ultimaEvaluacion = $evaluaciones->first(); @endphp
                                                <div class="flex items-center justify-between p-2 bg-gray-50 rounded">
                                                    <span class="text-sm text-gray-700">{{ $area }}</span>
                                                    <span class="px-2 py-1 text-xs font-semibold rounded-full
                                                        @if($ultimaEvaluacion->calificacion == 'Satisfactorio') bg-green-100 text-green-800
                                                        @elseif($ultimaEvaluacion->calificacion == 'En progreso') bg-yellow-100 text-yellow-800
                                                        @else bg-red-100 text-red-800 @endif">
                                                        {{ $ultimaEvaluacion->calificacion }}
                                                    </span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-xs text-gray-500">Sin evaluaciones este mes</p>
                                    @endif
                                </div>
                            @endforeach
                        @else
                            <p class="text-gray-500">No hay evaluaciones recientes para mostrar.</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Últimas Evaluaciones -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Últimas Evaluaciones de mis Hijos</h3>
                    @if($ultimasEvaluaciones->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estudiante</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Área</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Calificación</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Docente</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Observaciones</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($ultimasEvaluaciones as $evaluacion)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $evaluacion->estudiante->persona->nombres ?? 'N/A' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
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
                    @else
                        <p class="text-gray-500">No hay evaluaciones recientes.</p>
                    @endif
                </div>
            </div>

            <!-- Información de Pagos -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <!-- Pagos Realizados -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Últimos Pagos Realizados</h3>
                        @if($pagosRealizados->count() > 0)
                            <div class="space-y-3">
                                @foreach($pagosRealizados as $pago)
                                    <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg border border-green-200">
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">{{ $pago->estudiante->persona->nombres ?? 'N/A' }}</p>
                                            <p class="text-xs text-gray-500">{{ $pago->concepto->nombre ?? 'N/A' }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-sm font-semibold text-green-600">${{ number_format($pago->monto, 2) }}</p>
                                            <p class="text-xs text-gray-500">{{ $pago->fecha_pago ? $pago->fecha_pago->format('d/m/Y') : 'N/A' }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500">No hay pagos registrados.</p>
                        @endif
                    </div>
                </div>
                <!-- Pagos Pendientes -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Pagos Pendientes</h3>
                        @if($pagosPendientes->count() > 0)
                            <div class="space-y-3">
                                @foreach($pagosPendientes as $pago)
                                    <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg border border-red-200">
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">{{ $pago->estudiante->persona->nombres ?? 'N/A' }}</p>
                                            <p class="text-xs text-gray-500">{{ $pago->concepto->nombre ?? 'N/A' }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-sm font-semibold text-red-600">${{ number_format($pago->monto, 2) }}</p>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                Pendiente
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                                <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                                    <div class="flex">
                                        <div class="flex-shrink-0">
                                            <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                        <div class="ml-3">
                                            <h3 class="text-sm font-medium text-yellow-800">Recordatorio de Pago</h3>
                                            <div class="mt-2 text-sm text-yellow-700">
                                                <p>Tienes pagos pendientes. Por favor contacta a la secretaría para regularizar tu situación.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <!-- ⭐ SECCIÓN CORREGIDA - ÍCONO CON TAMAÑO CORRECTO ⭐ -->
                            <div class="text-center p-6">
                                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100">
                                    <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <h3 class="mt-2 text-sm font-medium text-green-800">¡Todo al día!</h3>
                                <p class="mt-1 text-sm text-green-600">No tienes pagos pendientes.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

