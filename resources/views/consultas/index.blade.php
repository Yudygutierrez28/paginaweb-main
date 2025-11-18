@extends('layouts.app')

@section('title','Mis Consultas Médicas')

@section('content')
<div class="max-w-3xl mx-auto p-6">
    <h2 class="text-2xl font-bold mb-4">Mis Consultas Médicas</h2>

    <a href="{{ route('consultas.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded mb-4 inline-block">
        Registrar Consulta
    </a>

    <table class="w-full border rounded">
        <thead>
            <tr class="bg-gray-100">
                <th class="border px-2 py-1">Fecha</th>
                <th class="border px-2 py-1">Hora</th>
                <th class="border px-2 py-1">Motivo</th>
                <th class="border px-2 py-1">Descripción</th>
            </tr>
        </thead>
        <tbody>
            @forelse($consultas as $consulta)
                <tr>
                    <td class="border px-2 py-1">{{ $consulta->fecha }}</td>
                    <td class="border px-2 py-1">{{ $consulta->hora }}</td>
                    <td class="border px-2 py-1">{{ $consulta->motivo }}</td>
                    <td class="border px-2 py-1">{{ $consulta->observaciones }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="border px-2 py-1 text-center">No tienes consultas registradas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
