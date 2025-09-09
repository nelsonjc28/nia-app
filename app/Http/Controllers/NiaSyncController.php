<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Models\Payment;
use App\Models\PurchaseImage;
use App\Models\PurchasePackage;
use App\Models\Image;
use App\Models\Package;

class NiaSyncController extends Controller
{
    /**
     * Sincroniza los usuarios con los IDs externos del archivo SQL
     */
    public function syncNiaExternalIds()
    {
        try {
            $startTime = microtime(true);
            $logMessages = [];
            
            // Leer el archivo SQL
            $sqlFile = base_path('padres.sql');
            if (!file_exists($sqlFile)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Archivo padres.sql no encontrado en la carpeta raíz'
                ], 404);
            }

            $sqlContent = file_get_contents($sqlFile);
            
            // Extraer los statements INSERT
            preg_match_all("/INSERT INTO `padres`[^)]+\)\s+VALUES\s*([^;]+);/i", $sqlContent, $matches);
            
            if (empty($matches[1])) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontraron statements INSERT válidos en el archivo SQL'
                ]);
            }

            $valuesString = $matches[1][0];
            
            // Extraer los valores individuales
            preg_match_all("/\(([^)]+)\)/", $valuesString, $valueMatches);
            
            if (empty($valueMatches[1])) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se pudieron extraer valores del archivo SQL'
                ]);
            }

            $totalProcessed = 0;
            $totalMatched = 0;
            $totalUpdated = 0;
            $totalSkipped = 0;
            $totalErrors = 0;
            $updatedUsers = [];

            foreach ($valueMatches[1] as $valueString) {
                try {
                    $totalProcessed++;
                    
                    // Dividir por comas, considerando que los valores pueden estar entre comillas
                    $values = str_getcsv($valueString, ',', "'");
                    
                    if (count($values) < 6) { // Necesitamos al menos id, familia_id, nombre, apaterno, amaterno, email
                        $totalErrors++;
                        continue;
                    }

                    $row = [
                        'id' => trim($values[0], " \t\n\r\0\x0B'"),
                        'nombre' => trim($values[2], " \t\n\r\0\x0B'"),
                        'apaterno' => trim($values[3], " \t\n\r\0\x0B'"),
                        'email' => trim($values[5], " \t\n\r\0\x0B'") // Campo email en posición 5
                    ];

                    // Buscar usuario con coincidencia flexible (nombre + apellido, o email)
                    $user = $this->findUserByFlexibleMatch($row['nombre'], $row['apaterno'], $row['email']);
                    
                    if ($user) {
                        $totalMatched++;
                        
                        // Verificar si ya tiene el mismo ID externo
                        if ($user->nia_external_id != $row['id']) {
                            $user->nia_external_id = $row['id'];
                            $user->save();
                            $totalUpdated++;
                            
                            // Agregar a la lista de usuarios actualizados
                            $updatedUsers[] = [
                                'user_id' => $user->id,
                                'name' => $user->name,
                                'lastname' => $user->last_name,
                                'email' => $user->email,
                                'nia_external_id' => $row['id'],
                                'sql_nombre' => $row['nombre'],
                                'sql_apaterno' => $row['apaterno'],
                                'sql_email' => $row['email'],
                                'match_type' => $this->getMatchType($user, $row) // Tipo de coincidencia encontrada
                            ];
                        } else {
                            $totalSkipped++;
                        }
                    } else {
                        $totalSkipped++;
                    }

                } catch (\Exception $e) {
                    $totalErrors++;
                    Log::warning("Error procesando fila {$totalProcessed}: " . $e->getMessage());
                }
            }

            $executionTime = microtime(true) - $startTime;
            
            $logMessages[] = "Total de registros encontrados en SQL: " . $totalProcessed;
            $logMessages[] = "Tiempo de ejecución: " . number_format($executionTime, 2) . " segundos";
            $logMessages[] = "Total procesado: " . $totalProcessed;
            $logMessages[] = "Total coincidencias: " . $totalMatched;
            $logMessages[] = "Total actualizados: " . $totalUpdated;
            $logMessages[] = "Total omitidos: " . $totalSkipped;

            if ($totalErrors > 0) {
                $logMessages[] = "Total errores: " . $totalErrors;
            }

            Log::info("Sincronización NIA completada", [
                'total_processed' => $totalProcessed,
                'total_matched' => $totalMatched,
                'total_updated' => $totalUpdated,
                'execution_time' => $executionTime
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Sincronización completada exitosamente',
                'summary' => [
                    'execution_time' => number_format($executionTime, 2),
                    'total_processed' => $totalProcessed,
                    'total_matched' => $totalMatched,
                    'total_updated' => $totalUpdated,
                    'total_skipped' => $totalSkipped,
                    'total_errors' => $totalErrors
                ],
                'updated_users' => $updatedUsers,
                'log_messages' => $logMessages,
                'errors' => []
            ]);

        } catch (\Exception $e) {
            Log::error("Error en sincronización NIA: " . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error durante la sincronización: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Busca usuario con coincidencia flexible de nombres y email
     */
    private function findUserByFlexibleMatch($sqlNombre, $sqlApaterno, $sqlEmail = null)
    {
        // Normalizar nombres (quitar acentos, convertir a minúsculas, quitar espacios)
        $normalizedSqlNombre = $this->normalizeString($sqlNombre);
        $normalizedSqlApaterno = $this->normalizeString($sqlApaterno);

        // ETAPA 1: Coincidencia exacta por nombre y apellido
        $user = User::where('role_id', 3)
            ->whereRaw('LOWER(TRIM(name)) = ?', [strtolower(trim($sqlNombre))])
            ->whereRaw('LOWER(TRIM(last_name)) = ?', [strtolower(trim($sqlApaterno))])
            ->first();

        if ($user) {
            return $user;
        }

        // ETAPA 2: Coincidencia flexible por nombre y apellido (usando LIKE)
        $user = User::where('role_id', 3)
            ->whereRaw('LOWER(TRIM(name)) LIKE ?', ['%' . $normalizedSqlNombre . '%'])
            ->whereRaw('LOWER(TRIM(last_name)) LIKE ?', ['%' . $normalizedSqlApaterno . '%'])
            ->first();

        if ($user) {
            return $user;
        }

        // ETAPA 3: Búsqueda más flexible por nombre y apellido (primeras 3 letras)
        $user = User::where('role_id', 3)
            ->where(function($query) use ($normalizedSqlNombre, $normalizedSqlApaterno) {
                $query->whereRaw('LOWER(TRIM(name)) LIKE ?', ['%' . $normalizedSqlNombre . '%'])
                      ->orWhereRaw('LOWER(TRIM(name)) LIKE ?', ['%' . substr($normalizedSqlNombre, 0, 3) . '%']);
            })
            ->where(function($query) use ($normalizedSqlNombre, $normalizedSqlApaterno) {
                $query->whereRaw('LOWER(TRIM(last_name)) LIKE ?', ['%' . $normalizedSqlApaterno . '%'])
                      ->orWhereRaw('LOWER(TRIM(last_name)) LIKE ?', ['%' . substr($normalizedSqlApaterno, 0, 3) . '%']);
            })
            ->first();

        if ($user) {
            return $user;
        }

        // ETAPA 4: Búsqueda por email SOLO si no se encontró coincidencia por nombre y apellido
        if ($sqlEmail && !empty(trim($sqlEmail))) {
            $user = User::where('role_id', 3)
                ->whereRaw('LOWER(TRIM(email)) = ?', [strtolower(trim($sqlEmail))])
                ->first();

            if ($user) {
                return $user;
            }

            // ETAPA 4.1: Búsqueda flexible por email (si no hay coincidencia exacta)
            $user = User::where('role_id', 3)
                ->whereRaw('LOWER(TRIM(email)) LIKE ?', ['%' . strtolower(trim($sqlEmail)) . '%'])
                ->first();

            if ($user) {
                return $user;
            }
        }

        // No se encontró coincidencia
        return null;
    }

    /**
     * Normaliza una cadena para comparación flexible
     */
    private function normalizeString($string)
    {
        // Convertir a minúsculas
        $string = strtolower($string);
        
        // Quitar espacios extra
        $string = trim($string);
        
        // Quitar acentos básicos (puedes expandir esto según necesites)
        $string = str_replace(
            ['á', 'é', 'í', 'ó', 'ú', 'ñ', 'ü'],
            ['a', 'e', 'i', 'o', 'u', 'n', 'u'],
            $string
        );
        
        // Quitar caracteres especiales y números
        $string = preg_replace('/[^a-z\s]/', '', $string);
        
        return $string;
    }

    /**
     * Obtiene el tipo de coincidencia encontrada
     */
    private function getMatchType($user, $row)
    {
        // Verificar si la coincidencia fue por email
        if (strtolower(trim($user->email)) === strtolower(trim($row['email']))) {
            // Si el email coincide exactamente, verificar si también coinciden nombre y apellido
            if (strtolower(trim($user->name)) === strtolower(trim($row['nombre']))) {
                if (strtolower(trim($user->last_name)) === strtolower(trim($row['apaterno']))) {
                    return 'exact_all_fields'; // Coincidencia exacta en todos los campos
                } else {
                    return 'exact_name_and_email'; // Coincidencia exacta en nombre y email
                }
            } else {
                return 'exact_email_only'; // Solo coincidencia exacta en email
            }
        }
        
        // Si no fue por email, verificar coincidencia por nombre y apellido
        if (strtolower(trim($user->name)) === strtolower(trim($row['nombre']))) {
            if (strtolower(trim($user->last_name)) === strtolower(trim($row['apaterno']))) {
                return 'exact_name_and_lastname'; // Coincidencia exacta en nombre y apellido
            } else {
                return 'exact_name_only'; // Solo coincidencia exacta en nombre
            }
        }
        
        // Si no hay coincidencias exactas, fue por búsqueda flexible
        return 'flexible_search';
    }

    /**
     * Busca un usuario por nia_external_id y crea una sesión
     */
    public function loginByNiaExternalId(Request $request)
    {
        try {
            // Validar que se proporcione el ID externo
            $request->validate([
                'nia_external_id' => 'required|integer|min:1'
            ]);

            $niaExternalId = $request->nia_external_id;

            // Buscar usuario por nia_external_id
            $user = User::where('nia_external_id', $niaExternalId)->first();

            if (!$user) {
                Log::warning("Intento de login con nia_external_id no encontrado: {$niaExternalId}");
                
                return response()->json([
                    'success' => false,
                    'message' => 'Usuario no encontrado con el ID externo proporcionado',
                    'nia_external_id' => $niaExternalId
                ], 404);
            }

            // Verificar que el usuario esté activo
            if (!$user->is_active && property_exists($user, 'is_active')) {
                Log::warning("Intento de login con usuario inactivo: {$user->id} (NIA ID: {$niaExternalId})");
                
                return response()->json([
                    'success' => false,
                    'message' => 'El usuario está inactivo',
                    'nia_external_id' => $niaExternalId,
                    'user_id' => $user->id
                ], 403);
            }

            // Crear sesión para el usuario
            Auth::login($user);
            
            // Log del login exitoso
            Log::info("Login exitoso por nia_external_id: {$niaExternalId} -> Usuario: {$user->id} ({$user->name} {$user->lastname})");

            // Obtener información de la sesión
            $sessionData = [
                'user_id' => $user->id,
                'name' => $user->name,
                'lastname' => $user->lastname,
                'email' => $user->email,
                'role_id' => $user->role_id,
                'nia_external_id' => $user->nia_external_id,
                'session_id' => session()->getId(),
                'login_time' => now()->toISOString()
            ];

            return response()->json([
                'success' => true,
                'message' => 'Login exitoso',
                'user' => $sessionData,
                'redirect_url' => $this->getRedirectUrlByRole($user->role_id)
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning("Validación fallida en login por nia_external_id: " . json_encode($e->errors()));
            
            return response()->json([
                'success' => false,
                'message' => 'Datos de entrada inválidos',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error("Error en login por nia_external_id: " . $e->getMessage(), [
                'nia_external_id' => $request->nia_external_id ?? 'no proporcionado',
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Error interno del servidor durante el login'
            ], 500);
        }
    }



    /**
     * Asigna el ID externo de NIA al usuario actual
     */
    public function assignNiaExternalId(Request $request)
    {
        // Log para debugging
        Log::info('Datos recibidos en assignNiaExternalId:', [
            'all_data' => $request->all(),
            'nia_external_id' => $request->nia_external_id,
            'confirm' => $request->confirm,
            'confirm_type' => gettype($request->confirm)
        ]);

        $request->validate([
            'nia_external_id' => 'required|integer',
            'confirm' => 'required'
        ]);

        // Verificar que confirm sea verdadero (acepta boolean, string "true", o 1)
        $confirm = $request->confirm;
        if (!$confirm || $confirm === 'false' || $confirm === false || $confirm === 0) {
            return response()->json([
                'success' => false,
                'message' => 'Debe confirmar la asignación del ID'
            ], 400);
        }

        try {
            $user = Auth::user();
            
            // Verificar que el usuario no tenga ya un ID externo asignado
            if ($user->nia_external_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'El usuario ya tiene un ID externo de NIA asignado'
                ], 400);
            }

            // Asignar el ID externo
            User::where('id', $user->id)->update(['nia_external_id' => $request->nia_external_id]);
            
            // Obtener el usuario actualizado
            $updatedUser = User::find($user->id);

            return response()->json([
                'success' => true,
                'message' => 'ID externo de NIA asignado correctamente',
                'user' => [
                    'id' => $updatedUser->id,
                    'name' => $updatedUser->name,
                    'last_name' => $updatedUser->last_name,
                    'email' => $updatedUser->email,
                    'nia_external_id' => $updatedUser->nia_external_id
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al asignar el ID externo: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtiene la URL de redirección basada en el rol del usuario
     */
    private function getRedirectUrlByRole($roleId)
    {
        switch ($roleId) {
            case 1: // Admin
                return '/admin/dashboard';
            case 2: // Instructor
                return '/instructor/dashboard';
            case 3: // Estudiante
                return '/home';
            default:
                return '/home';
        }
    }

    /**
     * Obtiene la galería de un usuario por su nia_external_id
     */
    public function getUserGallery($niaExternalId)
    {
        try {
            // Buscar el usuario por nia_external_id
            $user = User::where('nia_external_id', $niaExternalId)->first();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuario no encontrado con el ID externo de NIA',
                    'nia_external_id' => $niaExternalId
                ], 404);
            }

            // Obtener pagos del usuario usando la misma lógica que MyImageController
            $payments = Payment::where('user_id', $user->id)->get();
            
            $gallery = [
                /* 'user_info' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'last_name' => $user->last_name,
                    'email' => $user->email,
                    'nia_external_id' => $user->nia_external_id
                ], */
                'images' => [],
                'packages' => [],
                'summary' => [
                    'total_images' => 0,
                    'total_packages' => 0,
                    'total_payments' => $payments->count()
                ]
            ];

            // Procesar imágenes compradas usando la misma lógica que MyImageController
            foreach ($payments as $payment) {
                if ($payment->purchaseImages && $payment->purchaseImages->count() > 0) {
                    foreach ($payment->purchaseImages as $purchaseImage) {
                        if ($purchaseImage && $purchaseImage->groupImage) {
                            $groupImage = $purchaseImage->groupImage;
                            
                            // Buscar la imagen usando la misma lógica que MyImageController
                            $image = Image::where('imageable_type', get_class($groupImage))
                                ->where('imageable_id', $groupImage->id)
                                ->where('type', 'original')
                                ->first();
                            
                            if ($image && $groupImage->group) {
                                $gallery['images'][] = [
                                    'id' => $image->id,
                                    'filename' => $image->image,
                                    'group_name' => $groupImage->group->name,
                                    'group_id' => $groupImage->group->id,
                                    'price' => $groupImage->price ?? 0,
                                    'purchase_date' => $payment->payment_date,
                                    'image_url' => asset('groups/' . $groupImage->group->name . '/' . $image->image),
                                    'thumbnail_url' => asset('groups/' . $groupImage->group->name . '/' . $image->image),
                                    'download_url' => url('my/image/download/' . $image->id)
                                ];
                                $gallery['summary']['total_images']++;
                            }
                        }
                    }
                }

                // Procesar paquetes comprados
                if ($payment->purchasePackages && $payment->purchasePackages->count() > 0) {
                    foreach ($payment->purchasePackages as $purchasePackage) {
                        if ($purchasePackage && $purchasePackage->package) {
                            $package = $purchasePackage->package;
                            
                            // Obtener imágenes del paquete usando la misma lógica que packageContent
                            $packageImages = [];
                            if ($package->packageImages) {
                                foreach ($package->packageImages as $packageImage) {
                                    if ($packageImage && $packageImage->groupImage) {
                                        $groupImage = $packageImage->groupImage;
                                        $image = Image::where('imageable_type', get_class($groupImage))
                                            ->where('imageable_id', $groupImage->id)
                                            ->where('type', 'original')
                                            ->first();
                                        
                                        if ($image && $groupImage->group) {
                                            $packageImages[] = [
                                                'id' => $image->id,
                                                'filename' => $image->image,
                                                'group_name' => $groupImage->group->name,
                                                'group_id' => $groupImage->group->id,
                                                'image_url' => asset('groups/' . $groupImage->group->name . '/' . $image->image),
                                                'thumbnail_url' => asset('groups/' . $groupImage->group->name . '/' . $image->image),
                                                'download_url' => url('my/image/download/' . $image->id)
                                            ];
                                        }
                                    }
                                }
                            }
                            
                            $gallery['packages'][] = [
                                'id' => $package->id,
                                'name' => $package->name,
                                'description' => $package->description ?? '',
                                'from' => $package->from ?? 0,
                                'to' => $package->to ?? 0,
                                'price' => $package->price ?? 0,
                                'purchase_date' => $payment->payment_date,
                                'package_images' => $packageImages,
                                'package_content_url' => url('my/image/package/content/' . $package->id)
                            ];
                            $gallery['summary']['total_packages']++;
                        }
                    }
                }
            }

            // Log de la consulta
            Log::info("Galería consultada para usuario con NIA ID: {$niaExternalId}", [
                'user_id' => $user->id,
                'user_name' => $user->name,
                'nia_external_id' => $user->nia_external_id,
                'total_images' => $gallery['summary']['total_images'],
                'total_packages' => $gallery['summary']['total_packages']
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Galería obtenida exitosamente',
                'data' => $gallery
            ]);

        } catch (\Exception $e) {
            Log::error("Error al obtener galería del usuario con NIA ID: {$niaExternalId}", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al obtener la galería del usuario',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
