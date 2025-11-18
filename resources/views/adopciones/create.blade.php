@extends('layouts.app')

@section('title','Solicitud de Adopción')

@section('content')
<div class="max-w-3xl mx-auto p-6">
    <h2 class="text-2xl font-bold mb-4">Solicitud de Adopción - {{ $mascota->nombre }}</h2>

    <div class="bg-white p-4 rounded shadow mb-4 flex items-center gap-4">
        <img src="{{ $mascota->imagen ? Storage::url($mascota->imagen) : asset('placeholder.jpg') }}" 
             alt="{{ $mascota->nombre }}" 
             class="w-24 h-24 object-cover rounded">

        <div>
            <p class="font-semibold">{{ $mascota->nombre }} 
                <span class="text-sm text-gray-600">({{ $mascota->raza }})</span>
            </p>
            <p class="text-sm text-gray-700 mt-1">
                {{ Str::limit($mascota->descripcion, 150) }}
            </p>
        </div>
    </div>

    <form action="{{ route('adopciones.store') }}" method="POST" class="space-y-4 bg-white p-4 rounded shadow">
        @csrf

        <!-- Mascota seleccionada -->
        <input type="hidden" name="mascota_id" value="{{ $mascota->id }}">

        <div>
            <label class="block text-sm font-medium">Teléfono</label>
            <input name="telefono" value="{{ old('telefono') }}" class="w-full border rounded px-3 py-2" required>
            @error('telefono') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium">Dirección</label>
            <input name="direccion" value="{{ old('direccion') }}" class="w-full border rounded px-3 py-2" required>
            @error('direccion') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium">¿Por qué quieres adoptar?</label>
            <textarea name="motivo" rows="4" class="w-full border rounded px-3 py-2" required>{{ old('motivo') }}</textarea>
            @error('motivo') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <!-- Fecha de la cita -->
        <div>
            <label class="block text-sm font-medium">Fecha de la cita</label>
            <input type="date" name="fecha" class="w-full border rounded px-3 py-2" value="{{ old('fecha') }}">
            @error('fecha') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <!-- Hora de la cita -->
        <div>
            <label class="block text-sm font-medium">Hora de la cita</label>
            <input type="time" name="hora" class="w-full border rounded px-3 py-2" value="{{ old('hora') }}">
            @error('hora') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ route('mascotas.index') }}" class="px-4 py-2 border rounded">Cancelar</a>
            <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded">Enviar Solicitud</button>
        </div>
    </form>
</div>
@endsection
