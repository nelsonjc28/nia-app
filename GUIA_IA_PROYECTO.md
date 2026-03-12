# GUÍA PARA IA — nia-app

Esta guía permite que una IA opere sobre el proyecto con coherencia y sin romper convenciones ni flujos existentes.

---

## 1. Cómo leer la estructura del proyecto

### 1.1 Rutas y controladores

- **Rutas web:** `routes/web.php`. Agrupaciones importantes:
  - `guest`: login, register, password reset.
  - `auth`: logout, verificación email, confirmación contraseña.
  - `AdminsOnly`: todo el panel de administración (dashboard, CRUD de categorías, cursos, lecciones, inscripciones, recursos, grupos, paquetes, pagos, etc.).
  - Rutas fuera de `AdminsOnly`: dashboard estudiante, perfil, detalle de curso, inscripción, contenido de curso/recurso, carrito, pagos, imágenes front, notificaciones, wishlist, NIA.
- **Rutas API:** `routes/api.php`. Casi todas bajo `web` + `auth`. Sirven datos para el frontend Vue (menú, lección actual, respuestas de actividad, certificados). Excepciones públicas: una ruta de lección y `GET /api/nia/user/{niaExternalId}/gallery`.
- **Controladores:** Por rol/funcionalidad: `Admin/`, `Student/`, `Auth/`, `api/`, `apiResource/`, `apiStudentView/`. No inventar nuevos prefijos sin documentar.

### 1.2 Modelos y base de datos

- **Modelos:** `app/Models/`. Nomenclatura singular (User, Course, Enlist). Relaciones: revisar en cada modelo (belongsTo, hasMany, belongsToMany, morph).
- **Migraciones:** `database/migrations/`. Orden por fecha. No modificar migraciones ya ejecutadas en entornos compartidos; usar nuevas migraciones para cambios.
- **Claves foráneas:** En su mayoría con `onUpdate('cascade')->onDelete('cascade')`. Respetar esta convención al añadir nuevas tablas relacionadas.

### 1.3 Frontend

- **Tres apps Vue:** Entradas en `vite.config.js`: `resources/js/app.js`, `resources/js/resource/app.js`, `resources/js/studentView/app.js`. Cada una puede tener sus propios componentes y rutas.
- **Estado:** Pinia en `resources/js/store/`. Revisar si hay stores compartidos entre entry points.
- **Rutas Vue:** Definidas en `resources/js/routes/`. Coinciden con rutas Laravel que devuelven vistas que montan la SPA.
- **Componentes:** `resources/js/components/`, y dentro de `resource/` y `studentView/` según la app. Reutilizar componentes existentes antes de crear nuevos.

### 1.4 Configuración y entorno

- Variables de entorno en `.env` (no versionado). Referencias en `config/*.php`. No hardcodear credenciales ni URLs de producción.
- Servicios externos usados: Stripe (pagos), posiblemente mail y sesión; NIA (archivo SQL y lógica propia).

---

## 2. Cómo modificar archivos sin romper nada

### 2.1 Reglas generales

- **No cambiar firmas públicas** de métodos usados por rutas (controladores) o por otros controladores/servicios sin actualizar todos los callers.
- **Rutas nombradas:** Se usan con `route('name')` y en el frontend. Al renombrar o eliminar rutas, buscar referencias en todo el proyecto.
- **Middleware:** Añadir nuevo middleware a rutas o grupos solo si está registrado en `bootstrap/app.php` o en el kernel correspondiente (Laravel 11). No quitar `AdminsOnly` de rutas admin sin sustituir por otra autorización.
- **Roles:** `AdminsOnly` usa role_id 1 (Admin), 2 (Instructor), 4 (Photographer). Cualquier lógica que dependa de estos IDs debe mantenerse o documentarse si se cambia.

### 2.2 Backend (PHP/Laravel)

- **Controladores:** Mantener convención de nombres y de parámetros de ruta (ej. `{course}`, `{enlist}`). El enrutamiento usa inyección implícita de modelos cuando el nombre coincide.
- **Modelos:** Mantener `$fillable` o `$guarded` coherente con asignación masiva; no exponer campos sensibles en `$appends` ni en serialización sin necesidad.
- **Nuevas migraciones:** Usar nombres descriptivos y fechados; probar `php artisan migrate` y `migrate:rollback` en entorno local.
- **NiaSyncController:** Depende de `padres.sql` y de un formato concreto de INSERT. Cualquier cambio en el formato del archivo o en la lógica de matching (email, nombre) puede afectar la sincronización.

### 2.3 Frontend (Vue/JS)

- **Entrada única por app:** Cambios en `app.js`, `resource/app.js` o `studentView/app.js` (imports, plugins) afectan solo a esa app. Los componentes compartidos deben seguir siendo importables desde todas las apps que los usen.
- **Pinia:** Evitar ciclos o dependencias circulares entre stores. Si se añaden stores nuevos, registrar su uso en la app correcta.
- **Rutas Vue:** Añadir rutas nuevas en el archivo de rutas correspondiente; asegurar que exista una ruta Laravel que sirva la vista que monta la SPA para esa URL.
- **Estilos:** Bootstrap 5 y SASS. No eliminar clases de Bootstrap usadas en Blade o en componentes Vue sin revisar vistas.

### 2.4 Vistas Blade

- Layouts en `resources/views/layouts/`. Las vistas que montan Vue suelen incluir una div `#app` (o similar) y los scripts de Vite. No eliminar esos puntos de montaje ni cambiar los nombres de los entry points sin actualizar Vite y las vistas.

---

## 3. Precauciones y convenciones

### 3.1 Convenciones de código

- **PHP:** PSR-4, estilo coherente con el resto del proyecto (Laravel/Pint si está configurado).
- **Vue:** Composition API o Options API según lo que use el archivo existente en la misma carpeta o componente padre.
- **Nombres de rutas:** snake_case o camelCase según `web.php`/`api.php` (ej. `course.show`, `enlist.store`).
- **Traducciones:** `resources/lang/` (es, en); spatie/laravel-translatable en modelos que lo usen. No dejar cadenas de UI hardcodeadas en backend/frontend si ya existe clave de traducción.

### 3.2 Seguridad

- No exponer en API ni en vistas: contraseñas, tokens Stripe completos, ni datos personales innecesarios.
- Rutas sensibles (admin, pagos, asignación de paquetes) deben estar protegidas por middleware adecuado (auth, AdminsOnly).
- La galería pública por NIA (`/api/nia/user/{niaExternalId}/gallery`) es intencionadamente pública; no incluir allí datos que no deban ser públicos.

### 3.3 Compatibilidad

- Mantener compatibilidad con la base de datos existente: no eliminar columnas en uso sin migración y sin actualizar modelos y controladores.
- Mantener compatibilidad con el frontend existente: si una ruta API devuelve JSON usado por Vue, no cambiar estructura del JSON sin actualizar el cliente.
- Versiones: PHP ^8.2, Laravel 11; Vue 3, Vite 5. Comprobar que nuevas dependencias sean compatibles.

### 3.4 Testing y despliegue

- No hay evidencia de CI en el análisis; si se añaden tests, colocarlos en `tests/` y usar la convención de Laravel (Feature/Unit). No eliminar rutas o comportamientos que pudieran estar cubiertos por tests sin revisar.
- Build frontend: `npm run build` (Vite). En producción, las vistas deben cargar los assets compilados (directivas de Vite en Blade).

---

## 4. Resumen de “no hacer”

- No modificar migraciones ya aplicadas en producción; usar nuevas migraciones.
- No quitar middleware de autorización (AdminsOnly, auth) sin reemplazo.
- No cambiar role_id usados en AdminsOnly sin actualizar el middleware y toda lógica que dependa de roles.
- No hardcodear credenciales, URLs de producción ni datos sensibles.
- No cambiar la estructura JSON de respuestas API usadas por Vue sin actualizar el frontend.
- No eliminar o renombrar rutas nombradas sin buscar todas las referencias (Blade, JS, controladores).
- No tocar el formato esperado de `padres.sql` (NIA) sin adaptar NiaSyncController.
- No añadir entry points Vite sin registrar en `vite.config.js` y sin una vista que los cargue.

Usar este documento junto con `ARQUITECTURA_PROYECTO.md`, `METADATOS_PROYECTO.json`, `DIAGRAMA_ENTIDAD_RELACION.md` y `RESUMEN_PROYECTO_IA.md` para mantener coherencia en cualquier cambio.
