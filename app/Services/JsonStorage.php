<?php

namespace App\Services;

use RuntimeException;

class JsonStorage
{
    public static function leer(string $archivo): array
    {
        $ruta = storage_path('app/private/datos/' . $archivo);

        $fp = fopen($ruta, 'r');

        if ($fp === false) {
            throw new RuntimeException('No se pudo abrir el archivo.');
        }

        try {
            if (!flock($fp, LOCK_SH)) {
                throw new RuntimeException('Error al bloquear el archivo.');
            }

            $contenido = stream_get_contents($fp);

            if ($contenido === false) {
                throw new RuntimeException('Error al leer el archivo.');
            }

            $datos = json_decode(
                $contenido,
                true,
                512,
                JSON_THROW_ON_ERROR
            );

            if (!is_array($datos)) {
                throw new RuntimeException('Archivo JSON invalido.');
            }

            return $datos;

        } finally {
            flock($fp, LOCK_UN);
            fclose($fp);
        }
    }

    public static function guardar(string $archivo, array $datos): void
    {
        self::modificar($archivo, fn ($actuales) => $datos);
    }

    public static function modificar(
        string $archivo,
        callable $operacion
    ): array {
        $ruta = storage_path('app/private/datos/' . $archivo);

        $fp = fopen($ruta, 'r+');

        if ($fp === false) {
            throw new RuntimeException('No se pudo abrir el archivo.');
        }

        try {
            if (!flock($fp, LOCK_EX)) {
                throw new RuntimeException('Error al bloquear el archivo.');
            }

            $contenido = stream_get_contents($fp);

            if ($contenido === false) {
                throw new RuntimeException('Error al leer el archivo.');
            }

            $datos = json_decode(
                $contenido,
                true,
                512,
                JSON_THROW_ON_ERROR
            );

            if (!is_array($datos)) {
                throw new RuntimeException('Archivo JSON invalido.');
            }

            $datos = $operacion($datos);

            $json = json_encode(
                array_values($datos),
                JSON_PRETTY_PRINT |
                JSON_UNESCAPED_UNICODE |
                JSON_THROW_ON_ERROR
            );

            rewind($fp);

            if (fwrite($fp, $json) !== strlen($json)) {
                throw new RuntimeException('Error al guardar los datos.');
            }

            if (!ftruncate($fp, strlen($json))) {
                throw new RuntimeException('Error al ajustar el archivo.');
            }

            fflush($fp);

            return $datos;

        } finally {
            flock($fp, LOCK_UN);
            fclose($fp);
        }
    }
}