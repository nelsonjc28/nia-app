# Resumen del proyecto para IA — nia-app

Contexto persistente optimizado para que la IA respete la estructura y reglas del proyecto.

---

## Descripción (máximo 25 líneas)

- **nia-app** es una aplicación web monolítica: backend Laravel 11 (PHP 8.2) y frontend Vue 3 (Vite 5, Pinia, Vue Router 4), con Bootstrap 5 y SASS.
- Combina **LMS** (cursos, capítulos, lecciones, inscripciones, actividades, exámenes, certificados, recursos) con **galería/venta de fotos** (categorías, subcategorías, grupos de imágenes, paquetes, carrito, pagos con Stripe) y **sincronización con sistema externo NIA** (sync desde SQL, login por ID externo, galería pública por `nia_external_id`).
- Autenticación: Laravel Auth (web); API usa sesión web (cookies). Middleware **AdminsOnly** restringe panel admin a role_id 1 (Admin), 2 (Instructor), 4 (Photographer).
- Entidades principales: User, Role, State, Category, Subcategory, Course, Chapter, Lesson, Enlist, EnlistLesson, Resource (N:N con Course y User), Payment, Group, GroupImage, Package, PurchasePackage, Certificate.
- Flujos críticos: creación curso (Category → Subcategory → Course → Chapters → Lessons); inscripción (Enlist → EnlistLessons); progreso y ActivityAnswer; certificados por Enlist; pagos Stripe y asignación de paquetes; galería con grupos jerárquicos y desbloqueo; NIA sync/login/galería.
- Tres entry points Vue: `resources/js/app.js`, `resources/js/resource/app.js`, `resources/js/studentView/app.js`. Rutas en `routes/web.php` y `routes/api.php`.
- Servicios externos: Stripe; NIA (archivo `padres.sql` en raíz, formato INSERT concreto).

---

## Entidades clave

User, Role, State, Gender, Category, Subcategory, Language, Course, Chapter, Lesson, LessonType, Enlist, EnlistLesson, StatusLesson, Resource, EnlistResource, EnlistLessonResource, Activity, ActivityAnswer, ActivityNotification, Payment, Group, GroupImage, Package, PurchasePackage, PurchaseImage, Certificate, Wishlist, Image (polimórfica), FinalSurvey, ExamAttempt, ExamHit, Read, Video, Pdf, Compressed.

---

## Flujos críticos

1. **Autenticación:** Login/registro web; verificación email; NIA: sync, login por nia_external_id, assign-id.
2. **Curso e inscripción:** Course (instructor, category, subcategory, language) → Chapters → Lessons; User inscrito → Enlist → EnlistLessons (status_lesson).
3. **Progreso y certificado:** ActivityAnswer (test, file, multiple, final survey); aprobación última lección; Certificate por Enlist.
4. **Recursos:** Resource ↔ Courses (course_resource); Resource ↔ Users (resource_user); EnlistResource y lecciones recurso.
5. **Pagos:** Carrito → Payment (Stripe) → PurchasePackage / PurchaseImage → asignación de paquetes al usuario.
6. **Galería:** Groups (parent_group_id), GroupImages; desbloqueo por categoría/subcategoría o compra; Packages.
7. **NIA:** Lectura de `padres.sql`, matching por email/nombre, actualización de `nia_external_id`; galería pública por NIA.

---

## Decisiones arquitectónicas clave

- Panel admin protegido por middleware único **AdminsOnly** con role_id fijos.
- API de curso/recurso/student view separada en tres namespaces (api, apiResource, apiStudentView).
- Contenido de curso accesible por Enlist (inscrito) o por “student view” (solo curso, sin enlist).
- Imágenes polimórficas (Image imageable) para User y Group, entre otros.
- Estados genéricos (State) reutilizados en varias entidades (category, course, enlist, resource, etc.).

---

## Reglas que la IA debe respetar

- No modificar migraciones ya aplicadas; usar nuevas migraciones para cambios de esquema.
- No quitar middleware **AdminsOnly** ni **auth** de rutas sin reemplazo equivalente.
- No cambiar los role_id 1, 2, 4 usados en AdminsOnly sin actualizar middleware y toda lógica que dependa de ellos.
- No cambiar la estructura JSON de respuestas API consumidas por Vue sin actualizar el frontend.
- No hardcodear credenciales ni URLs de producción; usar `.env` y `config/`.
- No eliminar ni renombrar rutas nombradas sin buscar todas las referencias (Blade, JS, controladores).
- Mantener compatibilidad con el formato esperado de `padres.sql` en NiaSyncController o adaptar el controlador si se cambia el formato.
- Al añadir rutas o middleware, registrar en `routes/*.php` o `bootstrap/app.php` según Laravel 11.
- Probar cambios que afecten componentes compartidos en los tres entry points Vue (app, resource, studentView).
- Usar esta documentación junto con ARQUITECTURA_PROYECTO.md, GUIA_IA_PROYECTO.md, METADATOS_PROYECTO.json y DIAGRAMA_ENTIDAD_RELACION.md para cualquier cambio.
