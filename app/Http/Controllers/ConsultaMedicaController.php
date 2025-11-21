<?php

namespace App\Http\Controllers;

use App\Models\ConsultaMedica;
use App\Models\Mascota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConsultaMedicaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Mostrar todas las consultas del usuario
    public function index()
    {
        $consultas = ConsultaMedica::where('usuario_id', Auth::id())
            ->orderBy('fecha', 'desc')
            ->get();

        return view('consultas.index', compact('consultas'));
    }

    // Formulario para nueva consulta
    public function create()
    {
        return view('consultas.create');
    }

    // Guardar nueva consulta
    public function store(Request $request)
    {
        $data = $request->validate([
            'motivo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'fecha' => 'required|date',
            'hora' => 'required',
            'mascota_nombre' => 'required|string|max:255',
        ]);

        $data['usuario_id'] = Auth::id();

        // Buscar o crear la mascota
        $mascota = Mascota::firstOrCreate(
            [
                'usuario_id' => Auth::id(),
                'nombre' => $data['mascota_nombre']
            ]
        );

        $data['mascota_id'] = $mascota->id;

        // Ahora SI usamos la columna correcta 'descripcion'
        // (antes era 'observaciones')
        
        unset($data['mascota_nombre']); // No existe en la tabla

        ConsultaMedica::create($data);

        return redirect()->route('consultas.index')
                         ->with('success', 'Consulta registrada correctamente.');
    }
}
