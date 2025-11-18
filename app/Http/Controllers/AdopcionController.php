<?php

namespace App\Http\Controllers;

use App\Models\Adopcion;
use App\Models\Mascota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\AdopcionMail;

class AdopcionController extends Controller
{
    // Mostrar el formulario de adopción
    public function create($mascota_id)
    {
        $mascota = Mascota::findOrFail($mascota_id);

        return view('adopciones.create', [
            'mascota' => $mascota
        ]);
    }

    // Guardar la solicitud de adopción con fecha y hora
    public function store(Request $request)
    {
        // Validar los datos del formulario, agregando fecha y hora
        $data = $request->validate([
            'mascota_id' => 'required|exists:mascotas,id',
            'telefono'   => 'required|string|max:30',
            'direccion'  => 'required|string|max:255',
            'motivo'     => 'required|string|max:2000',
            'fecha'      => 'nullable|date',
            'hora'       => 'nullable'
        ]);

        // Datos del usuario
        $data['nombre']  = Auth::user()->nombre;
        $data['email']   = Auth::user()->email;
        $data['user_id'] = Auth::id();
        $data['estado']  = 'pendiente';
        $data['mensaje'] = $request->input('direccion'); // usar direccion en mensaje si quieres

        // Asignar valores por defecto si no se selecciona fecha/hora
        $data['fecha'] = $data['fecha'] ?? now()->addDays(3)->format('Y-m-d');
        $data['hora']  = $data['hora'] ?? '10:00:00';

        // Crear registro de adopción
        $adopcion = Adopcion::create($data);

        // Enviar correo de confirmación (opcional)
        try {
            Mail::to(Auth::user()->email)->send(new AdopcionMail($adopcion));
        } catch (\Exception $e) {
            // Ignorar errores de correo
        }

        return redirect()->route('mascotas.index')
                         ->with('success', 'Solicitud de adopción y cita registrada correctamente.');
    }
}
