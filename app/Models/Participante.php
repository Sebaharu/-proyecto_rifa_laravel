<?php

namespace App\Models;

use App\Services\JsonStorage;
use DomainException;

class Participante
{
    private const ARCHIVO = 'participantes.json';

    public static function listar(): array
    {
        return JsonStorage::leer(self::ARCHIVO);
    }

    public static function buscarPorId(int $id): ?array
    {
        foreach (self::listar() as $participante) {

            if ((int) $participante['id'] === $id) {
                return $participante;
            }
        }

        return null;
    }

    public static function registrar(
        string $nombre,
        string $apellido,
        int $numeroRifa
    ): array {

        $nuevo = [];

        JsonStorage::modificar(
            self::ARCHIVO,
            function (array $participantes) use (
                $nombre,
                $apellido,
                $numeroRifa,
                &$nuevo
            ) {

                $nuevoId = 1;

                foreach ($participantes as $participante) {

                    if ((int) $participante['numero_rifa'] === $numeroRifa) {
                        throw new DomainException(
                            'El numero de rifa ya esta registrado',
                            409
                        );
                    }

                    $nuevoId = max(
                        $nuevoId,
                        (int) $participante['id'] + 1
                    );
                }

                $nuevo = [
                    'id' => $nuevoId,
                    'nombre' => $nombre,
                    'apellido' => $apellido,
                    'numero_rifa' => $numeroRifa,
                ];

                $participantes[] = $nuevo;

                return $participantes;
            }
        );

        return $nuevo;
    }

    public static function actualizar(
        int $id,
        string $nombre,
        string $apellido,
        int $numeroRifa
    ): array {

        $actualizado = [];

        JsonStorage::modificar(
            self::ARCHIVO,
            function (array $participantes) use (
                $id,
                $nombre,
                $apellido,
                $numeroRifa,
                &$actualizado
            ) {

                $indice = null;

                foreach ($participantes as $i => $participante) {

                    if ((int) $participante['id'] === $id) {
                        $indice = $i;
                        break;
                    }
                }

                if ($indice === null) {
                    throw new DomainException(
                        'Participante no encontrado',
                        404
                    );
                }

                foreach ($participantes as $participante) {

                    if (
                        (int) $participante['numero_rifa'] === $numeroRifa &&
                        (int) $participante['id'] !== $id
                    ) {
                        throw new DomainException(
                            'El numero de rifa ya esta registrado',
                            409
                        );
                    }
                }

                $participantes[$indice]['nombre'] = $nombre;
                $participantes[$indice]['apellido'] = $apellido;
                $participantes[$indice]['numero_rifa'] = $numeroRifa;

                $actualizado = $participantes[$indice];

                return $participantes;
            }
        );

        return $actualizado;
    }

    public static function eliminar(int $id): void
    {
        JsonStorage::modificar(
            self::ARCHIVO,
            function (array $participantes) use ($id) {

                foreach ($participantes as $indice => $participante) {

                    if ((int) $participante['id'] === $id) {

                        array_splice($participantes, $indice, 1);

                        return $participantes;
                    }
                }

                throw new DomainException(
                    'Participante no encontrado',
                    404
                );
            }
        );
    }
}