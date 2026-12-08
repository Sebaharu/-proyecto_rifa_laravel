<?php

namespace App\Models;

use App\Services\JsonStorage;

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
}