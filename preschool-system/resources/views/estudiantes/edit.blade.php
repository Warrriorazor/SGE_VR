<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Gestión de Estudiantes') }}
            </h2>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Editar Estudiante') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('estudiantes.create') }}"
                   class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Nuevo Estudiante
                </a>
                <a href="{{ route('estudiantes.show', $estudiante) }}"
                   class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    👁️ Ver Perfil
                </a>
                <a href="{{ route('estudiantes.index') }}"
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-2 rounded">
                    ← Volver al Listado
                </a>
            </div>
        </div>
    </x-slot>

    </x-app-layout>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Información del Estudiante Actual -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <div class="flex items-center space-x-4">
                    <div class="h-12 w-12 rounded-full bg-blue-500 flex items-center justify-center">
                        <span class="text-lg font-bold text-white">
                            {{ substr($estudiante->persona->nombres ?? 'N', 0, 1) }}{{ substr($estudiante->persona->apellidos ?? 'A', 0, 1) }}
                        </span>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-blue-900">
                            {{ $estudiante->persona->nombres ?? 'N/A' }} {{ $estudiante->persona->apellidos ?? '' }}
                        </h3>
                        <p class="text-blue-700">{{ $estudiante->persona->cedula ?? 'Sin cédula' }}</p>
                        @php
                            $matriculaActiva = $estudiante->matriculas->where('estado', 'Activo')->first();
                        @endphp
                        @if($matriculaActiva && $matriculaActiva->seccion)
                            <p class="text-sm text-blue-600">
                                {{ $matriculaActiva->seccion->nivel->nombre ?? 'N/A' }} - {{ $matriculaActiva->seccion->nombre ?? 'N/A' }}
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('estudiantes.update', $estudiante) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Información Personal del Estudiante -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-6 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z"></path>
                            </svg>
                            Datos Personales del Estudiante
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <!-- Nombres -->
                            <div>
                                <label for="nombres" class="block text-sm font-medium text-gray-700 mb-1">
                                    Nombres <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       name="nombres"
                                       id="nombres"
                                       value="{{ old('nombres', $estudiante->persona->nombres) }}"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('nombres') border-red-300 @enderror"
                                       placeholder="Ej: Juan Carlos"
                                       required>
                                @error('nombres')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Apellidos -->
                            <div>
                                <label for="apellidos" class="block text-sm font-medium text-gray-700 mb-1">
                                    Apellidos <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       name="apellidos"
                                       id="apellidos"
                                       value="{{ old('apellidos', $estudiante->persona->apellidos) }}"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('apellidos') border-red-300 @enderror"
                                       placeholder="Ej: Pérez González"
                                       required>
                                @error('apellidos')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Cédula (Solo lectura) -->
                            <div>
                                <label for="cedula_display" class="block text-sm font-medium text-gray-700 mb-1">
                                    Cédula
                                </label>
                                <input type="text"
                                       id="cedula_display"
                                       value="{{ $estudiante->persona->cedula }}"
                                       class="w-full rounded-md border-gray-300 bg-gray-100 shadow-sm"
                                       readonly>
                                <p class="mt-1 text-xs text-gray-500">La cédula no se puede modificar</p>
                            </div>

                            <!-- Fecha de Nacimiento -->
                            <div>
                                <label for="fecha_nacimiento" class="block text-sm font-medium text-gray-700 mb-1">
                                    Fecha de Nacimiento <span class="text-red-500">*</span>
                                </label>
                                <input type="date"
                                       name="fecha_nacimiento"
                                       id="fecha_nacimiento"
                                       value="{{ old('fecha_nacimiento', $estudiante->persona->fecha_nacimiento ? $estudiante->persona->fecha_nacimiento->format('Y-m-d') : '') }}"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('fecha_nacimiento') border-red-300 @enderror"
                                       required>
                                @error('fecha_nacimiento')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Género -->
                            <div>
                                <label for="genero" class="block text-sm font-medium text-gray-700 mb-1">
                                    Género <span class="text-red-500">*</span>
                                </label>
                                <select name="genero"
                                        id="genero"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('genero') border-red-300 @enderror"
                                        required>
                                    <option value="">Seleccionar género</option>
                                    <option value="M" {{ old('genero', $estudiante->persona->genero) == 'M' ? 'selected' : '' }}>Masculino</option>
                                    <option value="F" {{ old('genero', $estudiante->persona->genero) == 'F' ? 'selected' : '' }}>Femenino</option>
                                    <option value="Otro" {{ old('genero', $estudiante->persona->genero) == 'Otro' ? 'selected' : '' }}>Otro</option>
                                </select>
                                @error('genero')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Fecha de Ingreso (Solo lectura) -->
                            <div>
                                <label for="fecha_ingreso_display" class="block text-sm font-medium text-gray-700 mb-1">
                                    Fecha de Ingreso
                                </label>
                                <input type="text"
                                       id="fecha_ingreso_display"
                                       value="{{ $estudiante->fecha_ingreso ? $estudiante->fecha_ingreso->format('d/m/Y') : 'N/A' }}"
                                       class="w-full rounded-md border-gray-300 bg-gray-100 shadow-sm"
                                       readonly>
                                <p class="mt-1 text-xs text-gray-500">La fecha de ingreso no se puede modificar</p>
                            </div>

                            <!-- Teléfono -->
                            <div class="md:col-span-2">
                                <label for="telefono_principal" class="block text-sm font-medium text-gray-700 mb-1">
                                    Teléfono Principal
                                </label>
                                <input type="tel"
                                       name="telefono_principal"
                                       id="telefono_principal"
                                       value="{{ old('telefono_principal', $estudiante->persona->telefono_principal) }}"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('telefono_principal') border-red-300 @enderror"
                                       placeholder="Ej: 0414-1234567">
                                @error('telefono_principal')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Dirección -->
                            <div class="md:col-span-3">
                                <label for="direccion" class="block text-sm font-medium text-gray-700 mb-1">
                                    Dirección de Residencia
                                </label>
                                <textarea name="direccion"
                                          id="direccion"
                                          rows="3"
                                          class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('direccion') border-red-300 @enderror"
                                          placeholder="Ej: Av. Principal, Casa #123, Sector Los Naranjos, Caracas">{{ old('direccion', $estudiante->persona->direccion) }}</textarea>
                                @error('direccion')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Información de Salud -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-6 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 2L3 7v11a2 2 0 002 2h4.586l1.707-1.707A1 1 0 0010 18a1 1 0 00-.293-.707L8 15.586V13a1 1 0 011-1h2a1 1 0 011 1v2.586l-1.707 1.707A1 1 0 0010 18h6a2 2 0 002-2V7l-7-5z" clip-rule="evenodd"></path>
                            </svg>
                            Información de Salud
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Alergias -->
                            <div>
                                <label for="alergias" class="block text-sm font-medium text-gray-700 mb-1">
                                    Alergias Conocidas
                                </label>
                                <textarea name="alergias"
                                          id="alergias"
                                          rows="3"
                                          class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('alergias') border-red-300 @enderror"
                                          placeholder="Ej: Alérgico a los mariscos, polen, polvo...">{{ old('alergias', $estudiante->alergias) }}</textarea>
                                @error('alergias')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Condiciones Médicas -->
                            <div>
                                <label for="condiciones_medicas" class="block text-sm font-medium text-gray-700 mb-1">
                                    Condiciones Médicas
                                </label>
                                <textarea name="condiciones_medicas"
                                          id="condiciones_medicas"
                                          rows="3"
                                          class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('condiciones_medicas') border-red-300 @enderror"
                                          placeholder="Ej: Asma, diabetes, trastornos visuales...">{{ old('condiciones_medicas', $estudiante->condiciones_medicas) }}</textarea>
                                @error('condiciones_medicas')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Medicamentos -->
                            <div>
                                <label for="medicamentos" class="block text-sm font-medium text-gray-700 mb-1">
                                    Medicamentos que Toma
                                </label>
                                <textarea name="medicamentos"
                                          id="medicamentos"
                                          rows="3"
                                          class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('medicamentos') border-red-300 @enderror"
                                          placeholder="Ej: Inhalador para el asma, vitaminas...">{{ old('medicamentos', $estudiante->medicamentos) }}</textarea>
                                @error('medicamentos')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Observaciones de Salud -->
                            <div>
                                <label for="observaciones_salud" class="block text-sm font-medium text-gray-700 mb-1">
                                    Observaciones Adicionales
                                </label>
                                <textarea name="observaciones_salud"
                                          id="observaciones_salud"
                                          rows="3"
                                          class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('observaciones_salud') border-red-300 @enderror"
                                          placeholder="Cualquier información adicional relevante para la salud del estudiante...">{{ old('observaciones_salud', $estudiante->observaciones_salud) }}</textarea>
                                @error('observaciones_salud')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Información Académica Actual (Solo vista) -->
                <div class="bg-gray-50 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-6 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.75 2.524z"></path>
                            </svg>
                            Información Académica Actual
                            <span class="ml-2 text-sm text-gray-500">(Solo consulta)</span>
                        </h3>

                        @if($matriculaActiva && $matriculaActiva->seccion)
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div class="bg-white p-4 rounded-lg border">
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Nivel Actual</label>
                                    <p class="text-lg font-semibold text-gray-900">{{ $matriculaActiva->seccion->nivel->nombre ?? 'N/A' }}</p>
                                </div>

                                <div class="bg-white p-4 rounded-lg border">
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Sección Actual</label>
                                    <p class="text-lg font-semibold text-gray-900">{{ $matriculaActiva->seccion->nombre ?? 'N/A' }}</p>
                                </div>

                                <div class="bg-white p-4 rounded-lg border">
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Estado</label>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                        @if($matriculaActiva->estado == 'Activo') bg-green-100 text-green-800
                                        @elseif($matriculaActiva->estado == 'Retirado') bg-red-100 text-red-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ $matriculaActiva->estado }}
                                    </span>
                                </div>
                            </div>
                            <div class="mt-4 text-sm text-gray-600 bg-blue-50 p-3 rounded-lg">
                                <strong>Nota:</strong> Para cambiar el nivel, sección o estado académico del estudiante,
                                contacte al administrador o utilice el módulo de gestión académica.
                            </div>
                        @else
                            <p class="text-gray-500">No hay información académica registrada</p>
                        @endif
                    </div>
                </div>

                <!-- Información de Representantes (Solo vista) -->
                <div class="bg-gray-50 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-6 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-purple-500" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
                            </svg>
                            Representantes Registrados
                            <span class="ml-2 text-sm text-gray-500">(Solo consulta)</span>
                        </h3>

                        @if($estudiante->representantes->count() > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($estudiante->representantes as $representante)
                                    <div class="bg-white border border-gray-200 rounded-lg p-4">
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
                                        <div class="text-sm text-gray-600">
                                            <p><strong>Teléfono:</strong> {{ $representante->persona->telefono_principal ?? 'N/A' }}</p>
                                            <p><strong>Email:</strong> {{ $representante->persona->usuario->email ?? 'N/A' }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mt-4 text-sm text-gray-600 bg-blue-50 p-3 rounded-lg">
                                <strong>Nota:</strong> Para modificar la información de los representantes,
                                contacte al administrador o utilice el módulo de gestión de representantes.
                            </div>
                        @else
                            <p class="text-gray-500">No hay representantes registrados</p>
                        @endif
                    </div>
                </div>

                <!-- Botones de Acción -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex justify-between items-center">
                            <div class="text-sm text-gray-600">
                                Los campos marcados con <span class="text-red-500">*</span> son obligatorios
                            </div>
                            <div class="flex space-x-4">
                                <a href="{{ route('estudiantes.show', $estudiante) }}"
                                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded">
                                    Cancelar
                                </a>
                                <button type="submit"
                                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                                    Actualizar Estudiante
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Alertas de Error -->
                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                        <strong class="font-bold">Error:</strong>
                        <span class="block sm:inline">{{ session('error') }}</span>
                    </div>
                @endif

            </form>
        </div>
    </div>

    <!-- Script para mejoras de UX -->
    <script>
        // Auto-calcular edad basada en fecha de nacimiento
        document.getElementById('fecha_nacimiento').addEventListener('change', function() {
            const birthDate = new Date(this.value);
            const today = new Date();
            const age = Math.floor((today - birthDate) / (365.25 * 24 * 60 * 60 * 1000));

            if (age >= 0 && age <= 10) {
                console.log('Edad calculada:', age, 'años');
            }
        });

        // Confirmación antes de enviar el formulario
        document.querySelector('form').addEventListener('submit', function(e) {
            const confirmUpdate = confirm('¿Estás seguro de que deseas actualizar la información de este estudiante?');
            if (!confirmUpdate) {
                e.preventDefault();
            }
        });
    </script>
</x-app-layout>

