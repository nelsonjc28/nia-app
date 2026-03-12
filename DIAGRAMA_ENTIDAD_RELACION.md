# Diagrama Entidad–Relación — nia-app

## Diagrama ERD (Mermaid)

```mermaid
erDiagram
    users ||--o{ enlists : "tiene"
    users }o--|| roles : "tiene"
    users }o--o| states : "tiene"
    users }o--o| genders : "tiene"
    users }o--o| categories : "categoria"
    users }o--o| subcategories : "subcategoria"
    users ||--o{ payments : "realiza"
    users ||--o{ certificates : "recibe"
    users }o--o{ resources : "resource_user"

    states ||--o{ categories : "tiene"
    states ||--o{ subcategories : "tiene"
    states ||--o{ courses : "tiene"
    states ||--o{ chapters : "tiene"
    states ||--o{ lessons : "tiene"
    states ||--o{ enlists : "tiene"
    states ||--o{ resources : "tiene"

    categories ||--o{ subcategories : "tiene"
    categories ||--o{ courses : "tiene"

    subcategories ||--o{ courses : "tiene"

    courses }o--|| users : "instructor"
    courses }o--o| languages : "tiene"
    courses ||--o{ chapters : "tiene"
    courses ||--o{ enlists : "inscripciones"
    courses }o--o{ resources : "course_resource"
    courses ||--o{ certificates : "certificado"

    chapters ||--o{ lessons : "tiene"

    lessons }o--o| lesson_types : "tipo"
    lessons ||--o{ enlist_lessons : "instancia"

    enlists }o--o| courses : "curso"
    enlists }o--o| users : "estudiante"
    enlists ||--o{ enlist_lessons : "tiene"
    enlists ||--o| certificates : "certificado"

    enlist_lessons }o--o| lessons : "leccion"
    enlist_lessons }o--o| status_lessons : "estado"

    payments }o--o| users : "usuario"
    payments ||--o{ purchase_packages : "tiene"

    purchase_packages }o--o| packages : "paquete"

    groups ||--o| groups : "parent"
    groups ||--o{ group_images : "tiene"

    users {
        bigint id PK
        string name
        string last_name
        string email
        string password
        bigint role_id FK
        bigint state_id FK
        bigint gender_id FK
        bigint category_id FK
        bigint subcategory_id FK
        string nia_external_id
        string stripe_client_id
    }

    roles {
        bigint id PK
        string name
    }

    states {
        bigint id PK
        string name
    }

    categories {
        bigint id PK
        string name
        string icon
        bigint state_id FK
    }

    subcategories {
        bigint id PK
        string name
        string icon
        bigint state_id FK
        bigint category_id FK
    }

    courses {
        bigint id PK
        string title
        bigint state_id FK
        bigint category_id FK
        bigint subcategory_id FK
        bigint user_id FK
        bigint language_id FK
        boolean includes_certificate
    }

    chapters {
        bigint id PK
        string name
        int position
        bigint state_id FK
        bigint course_id FK
    }

    lessons {
        bigint id PK
        string title
        longtext instructions
        int position
        bigint state_id FK
        bigint chapter_id FK
        bigint lesson_type_id FK
    }

    enlists {
        bigint id PK
        bigint state_id FK
        bigint course_id FK
        bigint user_id FK
    }

    enlist_lessons {
        bigint id PK
        bigint status_lesson_id FK
        bigint enlist_id FK
        bigint lesson_id FK
    }

    status_lessons {
        bigint id PK
        string name
    }

    resources {
        bigint id PK
        string name
        bigint state_id FK
    }

    resource_user {
        bigint resource_id FK
        bigint user_id FK
    }

    course_resource {
        bigint course_id FK
        bigint resource_id FK
    }

    payments {
        bigint id PK
        float amount
        string stripe_id
        bigint user_id FK
        date date
    }

    packages {
        bigint id PK
        string name
        string price
    }

    purchase_packages {
        bigint id PK
        bigint payment_id FK
        bigint package_id FK
    }

    groups {
        bigint id PK
        string name
        bigint parent_group_id FK
        string password
    }

    group_images {
        bigint id PK
        bigint group_id FK
        float price
    }

    certificates {
        bigint id PK
        bigint enlist_id FK
        bigint user_id FK
        bigint course_id FK
    }

    images {
        bigint id PK
        string image
        bigint imageable_id
        string imageable_type
    }
```

*Nota:* La tabla **images** es polimórfica (`imageable_id` + `imageable_type`); puede asociarse a User, Group u otros modelos. No se representa una FK única en el diagrama.

---

## Descripción breve de entidades y rol

| Entidad | Rol |
|--------|-----|
| **users** | Usuarios del sistema: admin, instructores, fotógrafos, estudiantes. Relacionados con role, state, gender; opcionalmente category/subcategory (estudiantes); nia_external_id para NIA; stripe_client_id para Stripe. |
| **roles** | Rol del usuario (Admin=1, Instructor=2, Estudiante=3, Photographer=4). |
| **states** | Estado genérico (activo/inactivo) usado en categories, subcategories, courses, chapters, lessons, enlists, resources. |
| **genders** | Género del usuario. |
| **categories** | Categorías de cursos y de galería (icono, state_id). |
| **subcategories** | Subcategorías por categoría (icono, state_id). |
| **languages** | Idiomas para cursos. |
| **courses** | Cursos: título, detalle, instructor (user_id), category, subcategory, language, includes_certificate. |
| **chapters** | Capítulos de un curso (nombre, position). |
| **lessons** | Lecciones de un capítulo (título, instrucciones, position, lesson_type_id). |
| **lesson_types** | Tipo de lección (lectura, video, actividad, etc.). |
| **enlists** | Inscripción de un usuario a un curso (state_id, course_id, user_id). |
| **enlist_lessons** | Instancia de una lección dentro de una inscripción (status_lesson_id, enlist_id, lesson_id). |
| **status_lessons** | Estado de la lección en la inscripción (pendiente, aprobada, etc.). |
| **resources** | Recursos de aprendizaje independientes; se asocian a cursos (N:N) y a usuarios (N:N) vía course_resource y resource_user. |
| **enlist_resources** / **enlist_lesson_resources** | Inscripción a recurso y lecciones de recurso (flujo paralelo a enlists para recursos). |
| **certificates** | Certificado generado por enlist completado (enlist_id, user_id, course_id). |
| **payments** | Pago del usuario (amount, stripe_id, user_id, date). |
| **packages** | Paquete de productos (nombre, price). |
| **purchase_packages** | Paquete comprado en un pago (payment_id, package_id). |
| **purchase_images** | Imágenes compradas (relación con payment/group_image según migración). |
| **groups** | Grupos de imágenes (nombre, parent_group_id para jerarquía, password opcional). |
| **group_images** | Imagen dentro de un grupo (group_id, price). |
| **images** | Imagen polimórfica (imageable_id, imageable_type) para User, Group u otros. |
| **wishlists** | Lista de deseos del usuario. |
| **activity_answers**, **activity_notifications**, **final_surveys**, **exam_attempts**, **reads**, **videos**, **pdfs**, etc. | Soporte de actividades, notificaciones, encuestas finales, exámenes y contenidos de lección (lectura, video, PDF). |

Las tablas pivot **course_resource** y **resource_user** implementan relaciones N:N entre Course–Resource y User–Resource. La tabla **images** es polimórfica (morph) para asociar archivos de imagen a distintos modelos.

Este diagrama debe leerse junto con las migraciones en `database/migrations/` y los modelos en `app/Models/` para detalles de atributos y relaciones Eloquent.
