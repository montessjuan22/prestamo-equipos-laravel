<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Solicitante; // IMPORTANTE: Importamos el modelo

class SolicitanteController extends Controller
{
    /**
     * Muestra el listado de todos los solicitantes.
     */
    public function index()
    {
        // 1. Traemos todos los solicitantes de la base de datos
        $solicitantes = Solicitante::all();

        // 2. Retornamos la vista pasándole la variable
        return view('solicitantes.index', compact('solicitantes'));
    }

    /**
     * Muestra el formulario para registrar un nuevo solicitante.
     */
    public function create()
    {
        return view('solicitantes.create');
    }

    /**
     * Guarda el nuevo solicitante en la base de datos.
     */
    public function store(Request $request)
    {
        // 1. Validamos los campos requeridos (incluyendo el teléfono)
        $dataValida = $request->validate([
            'documento' => 'required|string|unique:solicitantes,documento|max:50',
            'nombre'    => 'required|string|max:255',
            'correo'    => 'required|email|unique:solicitantes,correo|max:255',
            'telefono'  => 'nullable|string|max:50', // Se mantiene el teléfono como opcional
        ]);

        // 2. Creamos el registro usando solo los datos limpios validados (evita el error del _token)
        Solicitante::create($dataValida);

        // 3. Redireccionamos con mensaje de éxito al listado
        return redirect()->route('solicitantes.index')->with('success', 'Solicitante registrado correctamente.');
    }

    /**
     * Elimina un solicitante del sistema.
     */
    public function destroy(string $id)
    {
        $solicitante = Solicitante::findOrFail($id);
        $solicitante->delete();

        return redirect()->route('solicitantes.index')->with('success', 'Solicitante eliminado correctamente.');
    }

    public function show(string $id) {}
    public function edit(string $id) {}
    public function update(Request $request, string $id) {}
}