<?php

namespace App\Models;

class BusquedaParticipante
{
    private const PARTICIPANTES = [
        [
            'nombre' => 'Universidad',
            'apellido' => 'Playa Ancha',
            'ciudad' => 'Valparaiso',
            'categoria' => 'Grupo A'
        ],
        [
            'nombre' => 'Sebastian',
            'apellido' => 'Reyes',
            'ciudad' => 'Valparaiso',
            'categoria' => 'Grupo B'
        ],
        [
            'nombre' => 'Camila',
            'apellido' => 'Gonzalez',
            'ciudad' => 'Santiago',
            'categoria' => 'Grupo A'
        ],
        [
            'nombre' => 'Felipe',
            'apellido' => 'Carrasco',
            'ciudad' => 'Viña del Mar',
            'categoria' => 'Grupo C'
        ]
    ];

    public static function buscar(
        string $nombre,
        string $apellido,
        string $ciudad,
        string $categoria
    ): bool {

        foreach (self::PARTICIPANTES as $participante) {

            if (
                strcasecmp($participante['nombre'], $nombre) === 0 &&
                strcasecmp($participante['apellido'], $apellido) === 0 &&
                strcasecmp($participante['ciudad'], $ciudad) === 0 &&
                strcasecmp($participante['categoria'], $categoria) === 0
            ) {
                return true;
            }
        }

        return false;
    }
}