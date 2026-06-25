<?php

namespace App\Http\Controllers;

// Importación correcta de los modelos
use App\Models\Prestamo;
use App\Models\Equipo;
use App\Models\Solicitante; 
use Illuminate\Http\Request;

class PrestamoController extends Controller
{
    /**
     * Muestra el listado de todos los préstamos.
     */
    public function index()
    {
        // Traemos las relaciones para no sobrecargar la BD con consultas individuales
        $prestamos = Prestamo::with(['equipo', 'solicitante'])->get();
        return view('prestamos.index', compact('prestamos'));
    }

    /**
     * Muestra el formulario para realizar un nuevo préstamo.
     */
    public function create()
    {
        // Filtramos para que SOLO los equipos 'Disponible' aparezcan en el select
        $equipos = Equipo::where('estado', 'Disponible')->get();
        $solicitantes = Solicitante::all();
        return view('prestamos.create', compact('equipos', 'solicitantes'));
    }

    /**
     * Guarda el nuevo registro de préstamo.
     */
    public function store(Request $request){
        // 1. Validamos que los datos que vienen del formulario sean correctos
        $dataValida = $request->validate([
            'equipo_id'                 => 'required|exists:equipos,id',
            'solicitante_id'            => 'required|exists:solicitantes,id',
            'fecha_esperada_devolucion' => 'required|date|after_or_equal:today', 
        ]);

        // 2. Insertamos la fecha de préstamo de forma automática con el nombre exacto de tu migración
        $dataValida['fecha_prestamo'] = now()->format('Y-m-d');

        // 3. Creamos el registro usando los datos limpios validados
        Prestamo::create($dataValida);

        // 4. Cambiamos el estado del equipo a 'Prestado'
        $equipo = Equipo::find($request->equipo_id);
        $equipo->update(['estado' => 'Prestado']);

        // 5. Redireccionamos al listado con un mensaje de éxito
        return redirect()->route('prestamos.index')->with('success', 'Préstamo registrado con éxito y equipo actualizado.');
    }

    /**
     * Procesa el retorno y liberación del equipo.
     */
    public function devolver(Request $request, $id)
    {
        $prestamo = Prestamo::findOrFail($id);
        
        // 1. Registramos la fecha real del día de hoy
        $prestamo->update([
            'fecha_real_devolucion' => now()
        ]);

        // 2. Volvemos a colocar el equipo como 'Disponible'
        $prestamo->equipo->update(['estado' => 'Disponible']);

        return redirect()->back()->with('success', 'Equipo devuelto con éxito y liberado en el inventario.');
    }

    public function show(string $id) {}
    public function edit(string $id) {}
    public function update(Request $request, string $id) {}
    public function destroy(string $id) {}
}