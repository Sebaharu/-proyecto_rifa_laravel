<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use Illuminate\Http\Request;
use DomainException;

class RifaController extends Controller
{
    public function index(Request $request)
    {
        $totalNumeros = Reserva::TOTAL_NUMEROS;
        $precioNumero = Reserva::PRECIO_NUMERO;

        $numerosReservados = Reserva::numerosReservados();

        $request->session()->put(
            'cantidad_reservados',
            count($numerosReservados)
        );

        $cantidadReservados = $request->session()->get(
            'cantidad_reservados'
        );

        $cantidadDisponibles = $totalNumeros - $cantidadReservados;

        $totalRecaudado = $cantidadReservados * $precioNumero;

        return view('rifa', compact(
            'totalNumeros',
            'precioNumero',
            'numerosReservados',
            'cantidadReservados',
            'cantidadDisponibles',
            'totalRecaudado'
        ));
    }

    public function gestionar(Request $request)
    {
        $datos = $request->validate([
            'numero' => 'required|integer|min:1|max:100',
            'accion' => 'required|in:reservar,quitar',
        ]);

        $numero = (int) $datos['numero'];

        try {
            if ($datos['accion'] === 'reservar') {

                Reserva::reservar(
                    $numero,
                    $request->user()->name
                );

                $mensaje = "Número $numero reservado correctamente.";

            } else {

                Reserva::quitar($numero);

                $mensaje = "Reserva del número $numero eliminada.";
            }

            return redirect()->route('rifa', [], 303)
                ->with('mensaje', $mensaje);

        } catch (DomainException $e) {

            return redirect()->route('rifa', [], 303)
                ->with('error', $e->getMessage());
        }
    }
}