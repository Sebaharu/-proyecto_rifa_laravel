<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ComprobanteController extends Controller
{
    private const CARPETA = 'comprobantes';

    public function mostrarFormulario()
    {
        return view('subir_comprobante');
    }

    public function guardar(Request $request)
    {
        $request->validate([
            'comprobante' => [
                'required',
                'file',
                'mimetypes:application/pdf,image/jpeg,image/png',
                'max:5120',
            ],
        ], [
            'comprobante.required' => 'Debes seleccionar un archivo.',
            'comprobante.file' => 'El archivo seleccionado no es válido.',
            'comprobante.mimetypes' => 'Solo se permiten archivos PDF, JPG y PNG.',
            'comprobante.max' => 'El archivo no puede superar los 5 MB.',
            'comprobante.uploaded' => 'No se pudo cargar el archivo.',
        ]);

        $archivo = $request->file('comprobante');

        $tipos = [
            'application/pdf' => 'pdf',
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
        ];

        $extension = $tipos[$archivo->getMimeType()];

        $nombre = bin2hex(random_bytes(12)) . '.' . $extension;

        $ruta = $archivo->storeAs(
            self::CARPETA,
            $nombre,
            'local'
        );

        if ($ruta === false) {
            return redirect()->route('comprobantes.subir')
                ->with('error', 'No se pudo guardar el comprobante.');
        }

        return redirect()->route('comprobantes.subir')
            ->with('mensaje', 'Comprobante cargado correctamente.');
    }

    public function listar()
    {
        $disco = Storage::disk('local');

        $archivos = [];

        foreach ($disco->files(self::CARPETA) as $ruta) {

            $nombre = basename($ruta);

            $extension = strtolower(
                pathinfo($nombre, PATHINFO_EXTENSION)
            );

            if (!in_array($extension, ['pdf', 'jpg', 'jpeg', 'png'], true)) {
                continue;
            }

            $archivos[] = [
                'nombre' => $nombre,
                'tamano' => round($disco->size($ruta) / 1024, 2),
                'fecha' => date('d/m/Y H:i', $disco->lastModified($ruta)),
                'extension' => $extension,
            ];
        }

        $cantidadArchivos = count($archivos);

        return view('archivos', compact(
            'archivos',
            'cantidadArchivos'
        ));
    }

    public function ver(string $nombre)
    {
        if (!preg_match('/\A[a-f0-9]{24}\.(pdf|jpg|jpeg|png)\z/', $nombre)) {
            abort(404);
        }

        $disco = Storage::disk('local');

        $ruta = self::CARPETA . '/' . $nombre;

        abort_unless($disco->exists($ruta), 404);

        $tipos = [
            'pdf' => 'application/pdf',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
        ];

        $extension = pathinfo($nombre, PATHINFO_EXTENSION);

        $tipo = $disco->mimeType($ruta);

        abort_unless($tipo === $tipos[$extension], 403);

        return response()->file($disco->path($ruta), [
            'Content-Type' => $tipo,
            'Content-Disposition' => 'inline; filename="' . $nombre . '"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'no-store, private',
        ]);
    }
}