<?php

namespace App\Models;

use App\Services\JsonStorage;
use DomainException;

class Reserva
{
    private const ARCHIVO = 'reservas.json';

    public const PRECIO_NUMERO = 2000;

    public const TOTAL_NUMEROS = 100;

    public static function listar(): array
    {
        return JsonStorage::leer(self::ARCHIVO);
    }

    public static function cantidadReservados(): int
    {
        return count(self::listar());
    }

    public static function cantidadDisponibles(): int
    {
        return self::TOTAL_NUMEROS - self::cantidadReservados();
    }

    public static function totalRecaudado(): int
    {
        return self::cantidadReservados() * self::PRECIO_NUMERO;
    }

    public static function numerosReservados(): array
    {
        return array_map(
            fn ($reserva) => (int) $reserva['numero'],
            self::listar()
        );
    }

    public static function reservar(int $numero, string $usuario): void
    {
        if ($numero < 1 || $numero > self::TOTAL_NUMEROS) {
            throw new DomainException('Numero de rifa invalido.');
        }

        JsonStorage::modificar(
            self::ARCHIVO,
            function (array $reservas) use ($numero, $usuario) {

                foreach ($reservas as $reserva) {
                    if ((int) $reserva['numero'] === $numero) {
                        throw new DomainException(
                            'Este numero ya esta reservado.'
                        );
                    }
                }

                $reservas[] = [
                    'numero' => $numero,
                    'usuario' => $usuario,
                    'fecha' => now()->format('Y-m-d H:i:s')
                ];

                return $reservas;
            }
        );
    }

    public static function quitar(int $numero): void
    {
        if ($numero < 1 || $numero > self::TOTAL_NUMEROS) {
            throw new DomainException('Numero de rifa invalido.');
        }

        JsonStorage::modificar(
            self::ARCHIVO,
            function (array $reservas) use ($numero) {

                foreach ($reservas as $indice => $reserva) {

                    if ((int) $reserva['numero'] === $numero) {

                        array_splice($reservas, $indice, 1);

                        return $reservas;
                    }
                }

                throw new DomainException(
                    'Este numero no tiene una reserva.'
                );
            }
        );
    }
}