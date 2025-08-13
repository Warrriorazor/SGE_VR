
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Secretaría') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Estadísticas de Secretaría -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">

                <!-- Matrículas Hoy -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-pink-500 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Matrículas Hoy</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $matriculasHoy }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Matrículas Este Mes -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Matrículas Este Mes</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $matriculasEsteMes }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Ingresos Hoy -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"></path>
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Ingresos Hoy</p>
                                <p class="text-2xl font-semibold text-gray-900">${{ number_format($pagosHoy, 2) }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pagos Pendientes -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-red-500 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Pagos Pendientes</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $pagosPendientes }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gráficos y Resúmenes -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

                <!-- Ingresos por Concepto -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Ingresos por Concepto (Este Mes)</h3>
                        @if($ingresosPorConcepto->count() > 0)
                            <div class="space-y-3">
                                @foreach($ingresosPorConcepto as $concepto)
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm font-medium text-gray-700">{{ $concepto->nombre }}</span>
                                        <div class="flex items-center">
                                            <div class="w-32 bg-gray-200 rounded-full h-2 mr-3">
                                                <div class="bg-teal-600 h-2 rounded-full" style="width: {{ $ingresosPorConcepto->max('total') > 0 ? ($concepto->total / $ingresosPorConcepto->max('total')) * 100 : 0 }}%"></div>
                                            </div>
                                            <span class="text-sm font-semibold text-gray-900">${{ number_format($concepto->total, 2) }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500">No hay ingresos este mes</p>
                        @endif
                    </div>
                </div>

                <!-- Estudiantes por Estado -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Estudiantes por Estado</h3>
                        @if($estudiantesPorEstado->count() > 0)
                            <div class="space-y-3">
                                @foreach($estudiantesPorEstado as $estado)
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm font-medium text-gray-700">{{ $estado->estado }}</span>
                                        <div class="flex items-center">
                                            <div class="w-32 bg-gray-200 rounded-full h-2 mr-3">
                                                <div class="h-2 rounded-full
                                                    @if($estado->estado == 'Activo') bg-green-600
                                                    @elseif($estado->estado == 'Retirado') bg-red-600
                                                    @else bg-gray-600 @endif"
                                                    style="width: {{ $estudiantesPorEstado->max('total') > 0 ? ($estado->total / $estudiantesPorEstado->max('total')) * 100 : 0 }}%"></div>
                                            </div>
                                            <span class="text-sm font-semibold text-gray-900">{{ $estado->total }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500">No hay datos de estudiantes</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Últimos Pagos y Matrículas -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

                <!-- Últimos Pagos -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Últimos Pagos Registrados</h3>
                        @if($ultimosPagos->count() > 0)
                            <div class="space-y-3">
                                @foreach($ultimosPagos->take(5) as $pago)
                                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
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
                            <p class="text-gray-500">No hay pagos registrados</p>
                        @endif
                    </div>
                </div>

                <!-- Matrículas Recientes -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Matrículas Recientes</h3>
                        @if($matriculasRecientes->count() > 0)
                            <div class="space-y-3">
                                @foreach($matriculasRecientes as $matricula)
                                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">{{ $matricula->estudiante->persona->nombres ?? 'N/A' }}</p>
                                            <p class="text-xs text-gray-500">{{ $matricula->seccion->nivel->nombre ?? 'N/A' }} - {{ $matricula->seccion->nombre ?? 'N/A' }}</p>
                                        </div>
                                        <div class="text-right">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                @if($matricula->estado == 'Activo') bg-green-100 text-green-800
                                                @elseif($matricula->estado == 'Retirado') bg-red-100 text-red-800
                                                @else bg-gray-100 text-gray-800 @endif">
                                                {{ $matricula->estado }}
                                            </span>
                                            <p class="text-xs text-gray-500 mt-1">{{ $matricula->fecha_matricula ? $matricula->fecha_matricula->format('d/m/Y') : 'N/A' }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500">No hay matrículas recientes</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Resumen de Pagos Pendientes -->
            @if($montoPendiente > 0)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-medium text-gray-900">Resumen Financiero</h3>
                        <div class="text-right">
                            <p class="text-sm text-gray-500">Total Pendiente</p>
                            <p class="text-2xl font-bold text-red-600">${{ number_format($montoPendiente, 2) }}</p>
                        </div>
                    </div>
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-yellow-800">Atención requerida</h3>
                                <div class="mt-2 text-sm text-yellow-700">
                                    <p>Hay {{ $pagosPendientes }} pagos pendientes por un total de ${{ number_format($montoPendiente, 2) }}. Se recomienda hacer seguimiento.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>
</x-app-layout>

