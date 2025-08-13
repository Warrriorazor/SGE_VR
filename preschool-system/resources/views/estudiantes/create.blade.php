<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Registrar Nuevo Estudiante') }}
            </h2>
            <a href="{{ route('estudiantes.index') }}"
               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                ← Volver al Listado
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <form method="POST" action="{{ route('estudiantes.store') }}" class="space-y-6">
                @csrf

                <!-- Información del Estudiante -->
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
                                       value="{{ old('nombres') }}"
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
                                       value="{{ old('apellidos') }}"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('apellidos') border-red-300 @enderror"
                                       placeholder="Ej: Pérez González"
                                       required>
                                @error('apellidos')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Cédula -->
                            <div>
                                <label for="cedula" class="block text-sm font-medium text-gray-700 mb-1">
                                    Cédula <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       name="cedula"
                                       id="cedula"
                                       value="{{ old('cedula') }}"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('cedula') border-red-300 @enderror"
                                       placeholder="Ej: V-12345678"
                                       required>
                                @error('cedula')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Fecha de Nacimiento -->
                            <div>
                                <label for="fecha_nacimiento" class="block text-sm font-medium text-gray-700 mb-1">
                                    Fecha de Nacimiento <span class="text-red-500">*</span>
                                </label>
                                <input type="date"
                                       name="fecha_nacimiento"
                                       id="fecha_nacimiento"
                                       value="{{ old('fecha_nacimiento') }}"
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
                                    <option value="M" {{ old('genero') == 'M' ? 'selected' : '' }}>Masculino</option>
                                    <option value="F" {{ old('genero') == 'F' ? 'selected' : '' }}>Femenino</option>
                                    <option value="Otro" {{ old('genero') == 'Otro' ? 'selected' : '' }}>Otro</option>
                                </select>
                                @error('genero')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Fecha de Ingreso -->
                            <div>
                                <label for="fecha_ingreso" class="block text-sm font-medium text-gray-700 mb-1">
                                    Fecha de Ingreso <span class="text-red-500">*</span>
                                </label>
                                <input type="date"
                                       name="fecha_ingreso"
                                       id="fecha_ingreso"
                                       value="{{ old('fecha_ingreso', now()->format('Y-m-d')) }}"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('fecha_ingreso') border-red-300 @enderror"
                                       required>
                                @error('fecha_ingreso')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Teléfono -->
                            <div class="md:col-span-2">
                                <label for="telefono_principal" class="block text-sm font-medium text-gray-700 mb-1">
                                    Teléfono Principal
                                </label>
                                <input type="tel"
                                       name="telefono_principal"
                                       id="telefono_principal"
                                       value="{{ old('telefono_principal') }}"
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
                                          placeholder="Ej: Av. Principal, Casa #123, Sector Los Naranjos, Caracas">{{ old('direccion') }}</textarea>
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
                                          placeholder="Ej: Alérgico a los mariscos, polen, polvo...">{{ old('alergias') }}</textarea>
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
                                          placeholder="Ej: Asma, diabetes, trastornos visuales...">{{ old('condiciones_medicas') }}</textarea>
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
                                          placeholder="Ej: Inhalador para el asma, vitaminas...">{{ old('medicamentos') }}</textarea>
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
                                          placeholder="Cualquier información adicional relevante para la salud del estudiante...">{{ old('observaciones_salud') }}</textarea>
                                @error('observaciones_salud')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Asignación Académica -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-6 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.75 2.524z"></path>
                            </svg>
                            Asignación Académica
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Sección -->
                            <div>
                                <label for="seccion_id" class="block text-sm font-medium text-gray-700 mb-1">
                                    Sección a Asignar <span class="text-red-500">*</span>
                                </label>
                                <select name="seccion_id"
                                        id="seccion_id"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('seccion_id') border-red-300 @enderror"
                                        required>
                                    <option value="">Seleccionar sección</option>
                                    @foreach($secciones as $seccion)
                                        <option value="{{ $seccion->id }}" {{ old('seccion_id') == $seccion->id ? 'selected' : '' }}>
                                            {{ $seccion->nivel->nombre ?? 'N/A' }} - {{ $seccion->nombre }}
                                            (Capacidad: {{ $seccion->capacidad }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('seccion_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-sm text-gray-500">Selecciona la sección donde será matriculado el estudiante</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Información del Representante -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-6 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-purple-500" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
                            </svg>
                            Datos del Representante
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <!-- Nombres del Representante -->
                            <div>
                                <label for="rep_nombres" class="block text-sm font-medium text-gray-700 mb-1">
                                    Nombres <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       name="rep_nombres"
                                       id="rep_nombres"
                                       value="{{ old('rep_nombres') }}"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('rep_nombres') border-red-300 @enderror"
                                       placeholder="Ej: María Elena"
                                       required>
                                @error('rep_nombres')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Apellidos del Representante -->
                            <div>
                                <label for="rep_apellidos" class="block text-sm font-medium text-gray-700 mb-1">
                                    Apellidos <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       name="rep_apellidos"
                                       id="rep_apellidos"
                                       value="{{ old('rep_apellidos') }}"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('rep_apellidos') border-red-300 @enderror"
                                       placeholder="Ej: Rodríguez García"
                                       required>
                                @error('rep_apellidos')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Cédula del Representante -->
                            <div>
                                <label for="rep_cedula" class="block text-sm font-medium text-gray-700 mb-1">
                                    Cédula <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       name="rep_cedula"
                                       id="rep_cedula"
                                       value="{{ old('rep_cedula') }}"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('rep_cedula') border-red-300 @enderror"
                                       placeholder="Ej: V-87654321"
                                       required>
                                @error('rep_cedula')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email del Representante -->
                            <div>
                                <label for="rep_email" class="block text-sm font-medium text-gray-700 mb-1">
                                    Correo Electrónico <span class="text-red-500">*</span>
                                </label>
                                <input type="email"
                                       name="rep_email"
                                       id="rep_email"
                                       value="{{ old('rep_email') }}"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('rep_email') border-red-300 @enderror"
                                       placeholder="Ej: maria.rodriguez@email.com"
                                       required>
                                @error('rep_email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-sm text-gray-500">Este será el usuario para acceder al sistema</p>
                            </div>

                            <!-- Teléfono del Representante -->
                            <div>
                                <label for="rep_telefono" class="block text-sm font-medium text-gray-700 mb-1">
                                    Teléfono <span class="text-red-500">*</span>
                                </label>
                                <input type="tel"
                                       name="rep_telefono"
                                       id="rep_telefono"
                                       value="{{ old('rep_telefono') }}"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('rep_telefono') border-red-300 @enderror"
                                       placeholder="Ej: 0414-7654321"
                                       required>
                                @error('rep_telefono')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Tipo de Relación -->
                            <div>
                                <label for="tipo_relacion" class="block text-sm font-medium text-gray-700 mb-1">
                                    Parentesco <span class="text-red-500">*</span>
                                </label>
                                <select name="tipo_relacion"
                                        id="tipo_relacion"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('tipo_relacion') border-red-300 @enderror"
                                        required>
                                    <option value="">Seleccionar parentesco</option>
                                    <option value="Padre" {{ old('tipo_relacion') == 'Padre' ? 'selected' : '' }}>Padre</option>
                                    <option value="Madre" {{ old('tipo_relacion') == 'Madre' ? 'selected' : '' }}>Madre</option>
                                    <option value="Tutor" {{ old('tipo_relacion') == 'Tutor' ? 'selected' : '' }}>Tutor</option>
                                    <option value="Otro" {{ old('tipo_relacion') == 'Otro' ? 'selected' : '' }}>Otro</option>
                                </select>
                                @error('tipo_relacion')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Ocupación -->
                            <div>
                                <label for="rep_ocupacion" class="block text-sm font-medium text-gray-700 mb-1">
                                    Ocupación
                                </label>
                                <input type="text"
                                       name="rep_ocupacion"
                                       id="rep_ocupacion"
                                       value="{{ old('rep_ocupacion') }}"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('rep_ocupacion') border-red-300 @enderror"
                                       placeholder="Ej: Ingeniero, Docente, Comerciante">
                                @error('rep_ocupacion')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Lugar de Trabajo -->
                            <div>
                                <label for="rep_lugar_trabajo" class="block text-sm font-medium text-gray-700 mb-1">
                                    Lugar de Trabajo
                                </label>
                                <input type="text"
                                       name="rep_lugar_trabajo"
                                       id="rep_lugar_trabajo"
                                       value="{{ old('rep_lugar_trabajo') }}"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('rep_lugar_trabajo') border-red-300 @enderror"
                                       placeholder="Ej: Empresa ABC, Colegio XYZ">
                                @error('rep_lugar_trabajo')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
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
                                <a href="{{ route('estudiantes.index') }}"
                                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded">
                                    Cancelar
                                </a>
                                <button type="submit"
                                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                                    Registrar Estudiante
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

        // Validación de cédula simple
        document.getElementById('cedula').addEventListener('blur', function() {
            const cedula = this.value;
            if (cedula && !cedula.match(/^[VE]-?\d{6,8}$/i)) {
                this.classList.add('border-yellow-300');
                // Mostrar sugerencia sin interrumpir el flujo
            } else {
                this.classList.remove('border-yellow-300');
            }
        });

        // Mismo para cédula del representante
        document.getElementById('rep_cedula').addEventListener('blur', function() {
            const cedula = this.value;
            if (cedula && !cedula.match(/^[VE]-?\d{6,8}$/i)) {
                this.classList.add('border-yellow-300');
            } else {
                this.classList.remove('border-yellow-300');
            }
        });
    </script>
</x-app-layout>

