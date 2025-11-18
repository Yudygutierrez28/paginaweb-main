@extends('layouts.app')

@section('title','Registrar Consulta Médica')

@section('content')
<div class="max-w-3xl mx-auto p-6">
    <h2 class="text-2xl font-bold mb-4">Registrar Consulta Médica</h2>

    <form action="{{ route('consultas.store') }}" method="POST" class="space-y-4 bg-white p-4 rounded shadow">
        @csrf

        <!-- Nombre de la mascota -->
        <div>
            <label class="block text-sm font-medium">Nombre de la mascota</label>
            <input type="text" name="mascota_nombre" class="w-full border rounded px-3 py-2" value="{{ old('mascota_nombre') }}" required>
            @error('mascota_nombre')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <!-- Motivo -->
        <div>
            <label class="block text-sm font-medium">Motivo</label>
            <input name="motivo" class="w-full border rounded px-3 py-2" value="{{ old('motivo') }}" required>
            @error('motivo')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <!-- Descripción -->
        <div>
            <label class="block text-sm font-medium">Descripción</label>
            <textarea name="descripcion" class="w-full border rounded px-3 py-2">{{ old('descripcion') }}</textarea>
            @error('descripcion')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <!-- Fecha -->
        <div>
            <label class="block text-sm font-medium">Fecha</label>
            <input type="date" name="fecha" class="w-full border rounded px-3 py-2" value="{{ old('fecha') }}" required>
            @error('fecha')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <!-- Hora -->
        <div>
            <label class="block text-sm font-medium">Hora</label>
            <input type="time" name="hora" class="w-full border rounded px-3 py-2" value="{{ old('hora') }}" required>
            @error('hora')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ route('consultas.index') }}" class="px-4 py-2 border rounded">Cancelar</a>
            <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded">Registrar</button>
        </div>
    </form>
</div>
@endsection
