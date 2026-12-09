<?php

namespace App\Http\Controllers;

use App\Models\BusquedaParticipante;
use Illuminate\Http\Request;

class BusquedaController extends Controller
{
    public function index(Request $request)
    {
        $nombre = '';
        $apellido = '';
        $ciudad = '';
        $categoria = '';

        $resultado = '';
        $busquedaRealizada = false;

        if ($request->has('buscar')) {

            $datos = $request->validate([
                'nombre' => 'required|string|max:100',
                'apellido' => 'required|string|max:100',
                'ciudad' => 'required|string|max:100',
                'categoria' => 'required|string|max:100',
            ]);

            $nombre = trim($datos['nombre']);
            $apellido = trim($datos['apellido']);
            $ciudad = trim($datos['ciudad']);
            $categoria = trim($datos['categoria']);

            $busquedaRealizada = true;

            $encontrado = BusquedaParticipante::buscar(
                $nombre,
                $apellido,
                $ciudad,
                $categoria
            );

            $resultado = $encontrado
                ? 'Participante encontrado'
                : 'Participante no encontrado';
        }

        return view('buscar', compact(
            'nombre',
            'apellido',
            'ciudad',
            'categoria',
            'resultado',
            'busquedaRealizada'
        ));
    }
}