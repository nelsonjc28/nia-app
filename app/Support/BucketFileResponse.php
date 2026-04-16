<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\Mime\MimeTypes;

/**
 * Descargas/stream desde bucket S3/B2 sin depender de mimeType en metadata del objeto
 * (Backblaze a veces no expone Content-Type y Flysystem lanza UnableToRetrieveMetadata).
 */
final class BucketFileResponse
{
    /**
     * Prueba la ruta tal cual y, si no existe, public/{path} (objetos subidos con prefijo public/).
     */
    public static function resolvePath(string $path): ?string
    {
        $path = trim($path, '/');
        if ($path === '') {
            return null;
        }
        if (Storage::exists($path)) {
            return $path;
        }
        $prefixed = 'public/' . $path;
        if (Storage::exists($prefixed)) {
            return $prefixed;
        }

        return null;
    }

    public static function mimeType(string $resolvedPath): string
    {
        try {
            $mime = Storage::mimeType($resolvedPath);
            if (is_string($mime) && $mime !== '') {
                return $mime;
            }
        } catch (\Throwable) {
        }

        $guessed = MimeTypes::getDefault()->guessMimeType($resolvedPath);

        return $guessed ?: 'application/octet-stream';
    }

    public static function streamDownload(string $path, ?string $downloadName = null, array $headers = []): StreamedResponse
    {
        $resolved = self::resolvePath($path);
        if ($resolved === null) {
            abort(404);
        }

        $name = $downloadName ?? basename($resolved);
        $mime = self::mimeType($resolved);

        return response()->streamDownload(function () use ($resolved) {
            $stream = Storage::readStream($resolved);
            $out = \fopen('php://output', 'wb');
            try {
                if ($out === false) {
                    throw new \RuntimeException('Cannot open php://output');
                }
                \stream_copy_to_stream($stream, $out);
            } finally {
                if (\is_resource($out)) {
                    \fclose($out);
                }
                if (\is_resource($stream)) {
                    \fclose($stream);
                }
            }
        }, $name, array_merge([
            'Content-Type' => $mime,
        ], $headers));
    }
}
