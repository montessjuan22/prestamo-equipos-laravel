<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Importante para usar Query Builder

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Total de equipos disponibles usando Query Builder
        $equiposDisponibles = DB::table('equipos')
                                ->where('estado', '=', 'Disponible')
                                ->count();

        // 2. Total de equipos prestados
        $equiposPrestados = DB::table('equipos')
                            ->where('estado', '=', 'Prestado')
                            ->count();

        // 3. Total de préstamos realizados históricamente
        $totalPrestamos = DB::table('prestamos')->count();

        // Enviamos las variables a la vista 'dashboard'
        return view('dashboard', compact('equiposDisponibles', 'equiposPrestados', 'totalPrestamos'));
    }
}