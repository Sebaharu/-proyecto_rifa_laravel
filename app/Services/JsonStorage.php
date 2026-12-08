<?php

namespace App\Services;

use RuntimeException;

class JsonStorage
{
    public static function leer(string $archivo): array
    {
        $ruta = storage_path('app/private/datos/' . $archivo);

        if (!file_exists($ruta)) {
            throw new RuntimeException('Archivo no encontrado.');
        }

        $contenido = file_get_contents($ruta);

        if ($contenido === false) {
            throw new RuntimeException('Error al leer el archivo.');
        }

        $datos = json_decode($contenido, true, 512, JSON_THROW_ON_ERROR);

        if (!is_array($datos)) {
            throw new RuntimeException('Archivo JSON invalido.');
        }

        return $datos;
    }

    public static function guardar(string $archivo, array $datos): void
    {
        $ruta = storage_path('app/private/datos/' . $archivo);

        $json = json_encode(
            array_values($datos),
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
        );

        if (file_put_contents($ruta, $json, LOCK_EX) === false) {
            throw new RuntimeException('Error al guardar los datos.');
        }
    }
}