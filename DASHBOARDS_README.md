# Dashboards de Profesores y Administradores - Taskly

## Resumen de Funcionalidades Implementadas

Se han creado dos nuevos dashboards especializados para el sistema Taskly:

### 🎓 Dashboard de Profesores
- **Ruta**: `/teacher/dashboard`
- **Acceso**: Solo usuarios con rol `teacher`
- **Funcionalidades**:
  - Vista general de estadísticas de estudiantes
  - Gestión de tareas y proyectos de estudiantes
  - Sistema de calificación de tareas y proyectos
  - Lista de estudiantes con sus progresos
  - Actividades recientes de estudiantes

### 👨‍💼 Dashboard de Administradores
- **Ruta**: `/admin/dashboard`
- **Acceso**: Solo usuarios con rol `admin`
- **Funcionalidades**:
  - Gestión completa de usuarios del sistema
  - Asignación de roles (estudiante, profesor, admin)
  - Aprobación/rechazo de usuarios pendientes
  - Creación de nuevos profesores
  - Estadísticas generales del sistema

## Usuarios de Prueba Creados

Se han creado usuarios de ejemplo para probar las funcionalidades:

### Administrador
- **Email**: admin@taskly.com
- **Contraseña**: admin123
- **Rol**: admin
- **Acceso**: Dashboard completo de administración

### Profesor
- **Email**: profesor@taskly.com
- **Contraseña**: profesor123
- **Rol**: teacher
- **Acceso**: Dashboard de profesores

### Estudiante
- **Email**: estudiante@taskly.com
- **Contraseña**: estudiante123
- **Rol**: student
- **Acceso**: Dashboard estándar de estudiantes

## Sistema de Calificación

### Para Profesores
- Los profesores pueden calificar tareas y proyectos de estudiantes
- Sistema de calificación de 0-100 puntos
- Comentarios opcionales para cada calificación
- Historial de calificaciones por estudiante

### Campos Agregados
- **Tabla `tasks`**: `grade`, `feedback`, `graded_at`, `graded_by`
- **Tabla `projects`**: `grade`, `feedback`, `graded_at`, `graded_by`

## Rutas Implementadas

### Profesores
```
GET  /teacher/dashboard          - Dashboard principal
GET  /teacher/students           - Lista de estudiantes
POST /teacher/tasks/{id}/grade   - Calificar tarea
POST /teacher/projects/{id}/grade - Calificar proyecto
```

### Administradores
```
GET  /admin/dashboard            - Dashboard principal
GET  /admin/users               - Gestión de usuarios
GET  /admin/teachers            - Gestión de profesores
GET  /admin/teachers/create     - Crear profesor
POST /admin/teachers            - Guardar profesor
POST /admin/users/{id}/assign-role - Asignar rol
POST /admin/users/{id}/approve  - Aprobar usuario
POST /admin/users/{id}/reject   - Rechazar usuario
```

## Middleware de Roles

Se implementó un middleware `RoleMiddleware` que:
- Verifica que el usuario esté autenticado
- Valida que tenga el rol requerido
- Redirige según el rol del usuario

## Redirección Automática

El sistema redirige automáticamente a los usuarios según su rol:
- **Estudiantes**: Dashboard estándar (`/dashboard`)
- **Profesores**: Dashboard de profesores (`/teacher/dashboard`)
- **Administradores**: Dashboard de administradores (`/admin/dashboard`)

## Instalación y Configuración

1. **Ejecutar migraciones**:
   ```bash
   php artisan migrate
   ```

2. **Ejecutar seeders**:
   ```bash
   php artisan db:seed --class=AdminUserSeeder
   ```

3. **Acceder al sistema**:
   - Usar las credenciales de prueba proporcionadas
   - El sistema redirigirá automáticamente según el rol

## Características del Diseño

- **Responsive**: Adaptado para móviles y desktop
- **Dark Mode**: Soporte completo para modo oscuro
- **Consistencia**: Mantiene el diseño existente de Taskly
- **Accesibilidad**: Iconos y colores intuitivos
- **UX**: Interfaz limpia y fácil de usar

## Notas Técnicas

- Se mantuvieron todas las funcionalidades existentes
- No se modificaron los dashboards existentes
- Se agregaron nuevas funcionalidades sin afectar el código base
- Sistema de calificación completamente funcional
- Gestión de roles robusta y segura
