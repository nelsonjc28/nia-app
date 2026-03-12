# ARQUITECTURA DEL PROYECTO — nia-app

## 1. Visión general

**nia-app** es una aplicación web Laravel 11 + Vue 3 que combina:

- **LMS (Learning Management System):** cursos, capítulos, lecciones, inscripciones (enlists), actividades, exámenes, certificados y recursos de aprendizaje.
- **Galería / venta de fotos:** categorías, subcategorías, grupos de imágenes, paquetes, carrito, pagos con Stripe y compras.
- **Sincronización con sistema externo (NIA):** login por ID externo, sincronización de usuarios desde SQL, galería pública por `nia_external_id`.

La arquitectura es **monolítica**: backend Laravel (PHP) y frontend Vue 3 (Vite) en el mismo repositorio, con rutas web para vistas Blade + Vue y rutas API para datos (autenticación por sesión web/cookies).

---

## 2. Stack tecnológico

| Capa | Tecnología |
|------|------------|
| Backend | PHP ^8.2, Laravel 11 |
| Frontend | Vue 3, Vite 5, Pinia, Vue Router 4 |
| Estilos | Bootstrap 5, SASS |
| Base de datos | MySQL (implícito por migraciones) |
| Autenticación | Laravel Auth (web), Sanctum (API tokens) |
| Pagos | Stripe (stripe/stripe-php) |
| PDF | barryvdh/laravel-dompdf |
| Excel | phpoffice/phpspreadsheet |
| Imágenes | intervention/image-laravel, laravolt/avatar |
| QR | simplesoftwareio/simple-qrcode |
| i18n | spatie/laravel-translatable |

---

## 3. Estructura de capas y módulos

### 3.1 Backend (Laravel)

- **`app/Http/Controllers/`**
  - **Admin/** — CRUD y gestión: categorías, subcategorías, idiomas, cursos, capítulos, lecciones, inscripciones, recursos, encuestas finales, instructores, fotógrafos, estudiantes, grupos, imágenes, paquetes, pagos, notificaciones, certificados.
  - **Student/** — Vista estudiante: dashboard, perfil, contenido de curso, contenido de recurso, inscripción, carrito, pagos, imágenes front, “mis imágenes”.
  - **Auth/** — Login, registro, verificación email, reset/confirmación contraseña.
  - **api/** — Menú, lección actual, respuestas de actividad, certificado (cursos).
  - **apiResource/** — Menú y lecciones para recursos.
  - **apiStudentView/** — Menú y lecciones para vista estudiante (sin enlist).
  - **NiaSyncController** — Sincronización NIA, login por ID externo, galería por NIA.
- **`app/Models/`** — 52 modelos Eloquent (User, Course, Enlist, Lesson, Resource, Group, Package, Payment, etc.).
- **`app/Http/Middleware/`** — `AdminsOnly` (role_id 1=Admin, 2=Instructor, 4=Photographer).
- **`routes/web.php`** — Rutas web (guest, auth, AdminsOnly).
- **`routes/api.php`** — Rutas API (web + auth para la mayoría; alguna ruta pública).

### 3.2 Frontend (Vue)

- **Entry points (Vite):**
  - `resources/js/app.js` — App principal (cursos, estudiante, etc.).
  - `resources/js/resource/app.js` — App de recursos.
  - `resources/js/studentView/app.js` — Vista estudiante.
- **Componentes:** `resources/js/components/`, `resources/js/studentView/`, `resources/js/resource/`.
- **Estado:** Pinia (`resources/js/store/`).
- **Rutas:** Vue Router en `resources/js/routes/`.

### 3.3 Vistas y assets

- **Blade:** `resources/views/` — layouts, auth, admin, student, categoryCourses, subcategoryCourses, mail, layouts.
- **CSS/SCSS:** `resources/css/`, `resources/sass/`.
- **Público:** `public/` — imágenes, fuentes, builds de Vite.

---

## 4. Flujos críticos

### 4.1 Autenticación

- **Web:** Login/registro clásico (Auth controllers), verificación de email, reset/confirmación de contraseña.
- **API:** Middleware `web` + `auth`; sesión por cookies.
- **NIA:** `POST /nia/login` (login por `nia_external_id`), `POST /nia/assign-id`, `GET /nia/sync` (sincronización desde `padres.sql`).

### 4.2 Creación de entidades principales

- **Curso:** Category → Subcategory → Course (user_id = instructor) → Chapters → Lessons (con lesson_type, activities, responses). Cursos pueden asociarse a Resources vía `course_resource`.
- **Inscripción (Enlist):** User + Course → Enlist → EnlistLessons (por cada Lesson, con status_lesson). Flujo paralelo para recursos: EnlistResource → EnlistLessonResources.
- **Recursos:** Resource (independiente) ↔ Courses (N:N con `course_resource`). Users se asignan a Resources con `resource_user`.

### 4.3 Negocio / aprendizaje

- **Progreso:** EnlistLesson + StatusLesson; aprobación de lección última; ActivityAnswer (test, file, multiple, final survey).
- **Certificados:** Generados por Enlist (curso completado); descarga vía API y web.
- **Encuestas finales:** FinalSurvey asociadas a Enlist; exportación Excel (FinalSurveyController).

### 4.4 Pagos e imágenes

- **Stripe:** Pagos en `Payment` (user_id, amount, stripe_id). Carrito (ShoppingcartController), compra de paquetes (PurchasePackage, PurchaseImage), asignación de paquetes al usuario tras pago.
- **Galería:** Groups (jerárquicos con parent_group_id), GroupImages (precio), Packages; desbloqueo por categoría/subcategoría o por compra; imágenes asociadas a grupos.

### 4.5 Integraciones externas

- **Stripe:** Pagos (payments).
- **NIA:** Sincronización desde archivo SQL (`padres.sql`), login por `nia_external_id`, galería pública `GET /api/nia/user/{niaExternalId}/gallery`.

---

## 5. Dependencias entre módulos

- **Cursos** dependen de: Users (instructor), Categories, Subcategories, Languages, States.
- **Enlists** dependen de: Course, User, State; EnlistLessons de Enlist, Lesson, StatusLesson.
- **Recursos** dependen de: States; se relacionan con Courses (N:N) y Users (N:N).
- **Pagos** dependen de: User; se usan para asignar paquetes e imágenes compradas.
- **Grupos/Imágenes** dependen de: Groups (auto-referencia), Packages; lógica de desbloqueo en CategoryCoursesController e ImageFrontController.

---

## 6. Áreas críticas

- **Middleware AdminsOnly:** Cualquier ruta bajo este middleware solo permite role_id 1, 2 o 4. No cambiar sin revisar permisos en toda la app.
- **Rutas API:** La mayoría requieren `web` + `auth`; la ruta pública de lección y la galería NIA son excepciones.
- **NiaSyncController:** Depende de un archivo `padres.sql` en la raíz; parsing manual de INSERT. Frágil ante cambios de formato.
- **Stripe:** Uso de stripe_id en Payment; flujo de checkout en PaymentController (Student) y asignación de paquetes.
- **Vista estudiante vs contenido por Enlist:** Hay dos formas de consumir lecciones: por Enlist (curso inscrito) y por “student view” (solo curso, sin enlist); las rutas API están separadas (api vs apiStudentView).
- **Múltiples entry points Vue:** Cambios en componentes compartidos deben probarse en app principal, resource y studentView.

---

## 7. Archivos fuente clave

| Área | Archivos |
|------|----------|
| Rutas | `routes/web.php`, `routes/api.php` |
| Auth | `app/Http/Controllers/Auth/*` |
| Admin | `app/Http/Controllers/Admin/*` |
| Estudiante | `app/Http/Controllers/Student/*` |
| API curso/recurso | `app/Http/Controllers/api/*`, `apiResource/*`, `apiStudentView/*` |
| NIA | `app/Http/Controllers/NiaSyncController.php` |
| Permisos | `app/Http/Middleware/AdminsOnly.php` |
| Modelos | `app/Models/User.php`, `Course.php`, `Enlist.php`, `Lesson.php`, `Resource.php`, `Payment.php`, `Group.php`, `Package.php` |
| Frontend | `resources/js/app.js`, `resources/js/routes/route.js`, `resources/js/store/store.js`, `resources/js/components/index/IndexComponent.vue` |
| Build | `vite.config.js` |

Este documento debe mantenerse alineado con la estructura real del proyecto y con `METADATOS_PROYECTO.json` y `DIAGRAMA_ENTIDAD_RELACION.md`.
