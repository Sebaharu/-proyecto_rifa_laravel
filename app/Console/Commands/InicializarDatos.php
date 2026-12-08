<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class InicializarDatos extends Command
{
    protected $signature = 'rifa:inicializar';

    protected $description = 'Inicializa los archivos JSON del sistema de rifas';

    public function handle(): int
    {
        $origen = database_path('datos');
        $destino = storage_path('app/private/datos');

        File::ensureDirectoryExists($destino);

        $archivos = [
            'participantes.json',
            'premios.json',
            'reservas.json'
        ];

        foreach ($archivos as $archivo) {
            if (!File::exists($destino . '/' . $archivo)) {
                if (!File::copy(
                    $origen . '/' . $archivo,
                    $destino . '/' . $archivo
                )) {
                    $this->error('No se pudo copiar ' . $archivo);

                    return self::FAILURE;
                }

                $this->info($archivo . ' creado correctamente.');
            } else {
                $this->line($archivo . ' ya existe.');
            }
        }

        $this->info('Inicializacion completada.');

        return self::SUCCESS;
    }
}