<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Participante;
use Illuminate\Http\Request;
use DomainException;

class ParticipanteController extends Controller
{
    public function index()
    {
        return response()->json(
            Participante::listar(),
            200
        );
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'numero_rifa' => 'required|integer|min:1',
        ]);

        try {

            $participante = Participante::registrar(
                $datos['nombre'],
                $datos['apellido'],
                (int) $datos['numero_rifa']
            );

            return response()->json([
                'mensaje' => 'Participante registrado correctamente',
                'participante' => $participante,
            ], 201);

        } catch (DomainException $e) {

            return response()->json([
                'mensaje' => $e->getMessage(),
            ], $e->getCode());
        }
    }

    public function update(Request $request, int $id)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'numero_rifa' => 'required|integer|min:1',
        ]);

        try {

            $participante = Participante::actualizar(
                $id,
                $datos['nombre'],
                $datos['apellido'],
                (int) $datos['numero_rifa']
            );

            return response()->json([
                'mensaje' => 'Participante actualizado correctamente',
                'participante' => $participante,
            ], 200);

        } catch (DomainException $e) {

            return response()->json([
                'mensaje' => $e->getMessage(),
            ], $e->getCode());
        }
    }

    public function destroy(int $id)
    {
        try {

            Participante::eliminar($id);

            return response()->json([
                'mensaje' => 'Participante eliminado correctamente',
            ], 200);

        } catch (DomainException $e) {

            return response()->json([
                'mensaje' => $e->getMessage(),
            ], $e->getCode());
        }
    }
}