<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Sirve archivos desde el disco Storage por defecto (B2/S3).
 * No requiere que el bucket sea público.
 */
class StorageFileController extends Controller
{
    /** Prefijos de ruta permitidos (misma estructura que antes en public/) */
    private const ALLOWED_PREFIXES = ['courses/', 'profile/', 'groups/'];

    public function __invoke(Request $request, string $path)
    {
        $path = trim(urldecode($path), '/');

        foreach (self::ALLOWED_PREFIXES as $prefix) {
            if (str_starts_with($path, $prefix)) {
                $resolved = $path;
                if (! Storage::exists($resolved) && str_starts_with($path, 'courses/')) {
                    $legacy = 'public/' . $path;
                    if (Storage::exists($legacy)) {
                        $resolved = $legacy;
                    }
                }
                if (! Storage::exists($resolved)) {
                    abort(404);
                }
                return $this->streamResponse($resolved);
            }
        }

        abort(404);
    }

    private function streamResponse(string $path): StreamedResponse
    {
        $stream = Storage::readStream($path);
        $mimeType = Storage::mimeType($path) ?: 'application/octet-stream';
        $filename = basename($path);

        return response()->stream(function () use ($stream) {
            \fpassthru($stream);
            \fclose($stream);
        }, 200, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }
}
