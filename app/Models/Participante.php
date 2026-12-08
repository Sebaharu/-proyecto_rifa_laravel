<?php

namespace App\Models;

use App\Services\JsonStorage;

class Participante
{
    private const ARCHIVO = 'participantes.json';

    public static function listar(): array
    {
        return JsonStorage::leer(self::ARCHIVO);
    }

    public static function buscarPorId(int $id): ?array
    {
        $participantes = self::listar();

        foreach ($participantes as $participante) {
            if ((int) $participante['id'] === $id) {
                return $participante;
            }
        }

        return null;
    }
}