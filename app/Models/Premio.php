<?php

namespace App\Models;

use App\Services\JsonStorage;

class Premio
{
    private const ARCHIVO = 'premios.json';

    public static function listar(): array
    {
        return JsonStorage::leer(self::ARCHIVO);
    }
}