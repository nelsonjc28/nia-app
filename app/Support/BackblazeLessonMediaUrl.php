<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/**
 * Rutas legacy en B2: public/courses/lessons/{tipo}/archivo
 * Rutas actuales (Storage): courses/lessons/{tipo}/archivo
 */
final class BackblazeLessonMediaUrl
{
    private static array $existsCache = [];

    public static function clearExistsCache(): void
    {
        self::$existsCache = [];
    }

    /**
     * URL pública Backblaze para un archivo de lección (imagen, pdf, video, zip).
     */
    public static function forLessonFile(string $subfolder, ?string $filename): string
    {
        if ($filename === null || $filename === '') {
            return '';
        }
        if (preg_match('#^https?://#i', $filename)) {
            return $filename;
        }

        $subfolder = trim($subfolder, '/');
        $baseUrl = rtrim((string) config('filesystems.disks.backblaze.url'), '/');
        $disk = config('filesystems.default');

        $legacyKey = "public/courses/lessons/{$subfolder}/{$filename}";
        $newKey = "courses/lessons/{$subfolder}/{$filename}";

        if (self::diskExists($disk, $legacyKey)) {
            return "{$baseUrl}/public/courses/lessons/{$subfolder}/{$filename}";
        }
        if (self::diskExists($disk, $newKey)) {
            return "{$baseUrl}/courses/lessons/{$subfolder}/{$filename}";
        }

        return "{$baseUrl}/courses/lessons/{$subfolder}/{$filename}";
    }

    /**
     * Clave en el bucket para descargas/streaming, o null si no existe en ninguna ruta.
     */
    public static function resolveStorageKey(string $subfolder, string $filename): ?string
    {
        if ($filename === '' || preg_match('#^https?://#i', $filename)) {
            return null;
        }

        $subfolder = trim($subfolder, '/');
        $disk = config('filesystems.default');
        $legacyKey = "public/courses/lessons/{$subfolder}/{$filename}";
        $newKey = "courses/lessons/{$subfolder}/{$filename}";

        if (self::diskExists($disk, $legacyKey)) {
            return $legacyKey;
        }
        if (self::diskExists($disk, $newKey)) {
            return $newKey;
        }

        return null;
    }

    /**
     * Respuestas de actividad subidas por estudiantes (EnlistLesson).
     * Legacy: public/courses/student_file/archivo
     * Actual (Storage): courses/student_file/archivo
     */
    public static function resolveStudentActivityFileKey(string $filename): ?string
    {
        if ($filename === '' || preg_match('#^https?://#i', $filename)) {
            return null;
        }
        $filename = basename($filename);
        $disk = config('filesystems.default');
        $legacyKey = 'public/courses/student_file/' . $filename;
        $newKey = 'courses/student_file/' . $filename;

        if (self::diskExists($disk, $legacyKey)) {
            return $legacyKey;
        }
        if (self::diskExists($disk, $newKey)) {
            return $newKey;
        }

        return null;
    }

    private static function diskExists(string $disk, string $key): bool
    {
        $cacheKey = $disk . '|' . $key;
        if (! array_key_exists($cacheKey, self::$existsCache)) {
            try {
                self::$existsCache[$cacheKey] = Storage::disk($disk)->exists($key);
            } catch (\Throwable) {
                self::$existsCache[$cacheKey] = false;
            }
        }

        return self::$existsCache[$cacheKey];
    }
}
