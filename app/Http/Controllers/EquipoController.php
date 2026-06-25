<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Equipo; // IMPORTANTE: Importamos el modelo para interactuar con la base de datos

class EquipoController extends Controller
{
    /**
     * Muestra el listado de todos los equipos.
     */
    public function index()
    {
        // 1. Consultamos todos los equipos guardados en la base de datos
        $equipos = Equipo::all();

        // 2. Retornamos la vista pasándole la variable con los datos
        return view('equipos.index', compact('equipos'));
    }

    /**
     * Muestra el formulario para agregar un nuevo equipo.
     */
    public function create()
    {
        // Retornamos la vista del formulario que acabamos de crear
        return view('equipos.create');
    }

    /**
     * Guarda el nuevo equipo en la base de datos.
     */
    public function store(Request $request)
    {
        // 1. Validamos que los datos cumplan con lo requerido en la BD
        // Guardamos las reglas validadas en una variable tácita
        $dataValida = $request->validate([
            'codigo'    => 'required|unique:equipos,codigo', // El código no se puede repetir
            'nombre'    => 'required|string|max:255',
            'categoria' => 'required|string',
            'marca'     => 'required|string|max:255',
            'estado'    => 'required|in:Disponible,Prestado',
        ]);

        // 2. CORRECCIÓN: Creamos el registro usando SOLO los datos validados limpios.
        // Esto ignora automáticamente el campo '_token' de seguridad.
        Equipo::create($dataValida);

        // 3. Redireccionamos al listado con un mensaje de éxito para la alerta de Bootstrap
        return redirect()->route('equipos.index')->with('success', 'Equipo registrado con éxito en el inventario.');
    }

    /**
     * Elimina un equipo específico del inventario.
     */
    public function destroy(string $id)
    {
        // 1. Buscamos el equipo por su ID o lanzamos un error 404 si no existe
        $equipo = Equipo::findOrFail($id);

        // 2. Lo eliminamos físicamente de la base de datos
        $equipo->delete();

        // 3. Redireccionamos de vuelta con mensaje de confirmación
        return redirect()->route('equipos.index')->with('success', 'El equipo ha sido eliminado correctamente.');
    }

    // Los métodos show, edit y update los dejamos limpios por ahora ya que no los requiere la interfaz principal
    public function show(string $id) {}
    public function edit(string $id) {}
    public function update(Request $request, string $id) {}
}