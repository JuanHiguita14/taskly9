# API de Verificación por Gmail - Taskly v8.8.2

## Descripción General

Esta API proporciona funcionalidades completas para la verificación de email y autenticación con Google OAuth en la aplicación Taskly. Incluye endpoints para registro, login, verificación de email y autenticación social.

## Configuración Requerida

### Variables de Entorno (.env)

```bash
# Configuración de Gmail para envío de emails
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=tu-email@gmail.com
MAIL_PASSWORD=tu-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=tu-email@gmail.com
MAIL_FROM_NAME="Taskly"

# Configuración de Google OAuth
GOOGLE_CLIENT_ID=tu-google-client-id
GOOGLE_CLIENT_SECRET=tu-google-client-secret
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

### Configuración de Gmail

1. **Habilitar verificación en 2 pasos** en tu cuenta de Google
2. **Generar contraseña de aplicación** en Configuración > Seguridad > Contraseñas de aplicación
3. **Usar la contraseña generada** en `MAIL_PASSWORD`

### Configuración de Google OAuth

1. **Crear proyecto** en [Google Cloud Console](https://console.cloud.google.com/)
2. **Habilitar Google+ API** y **Google OAuth2 API**
3. **Crear credenciales OAuth2** con tipo "Aplicación web"
4. **Configurar URIs de redirección** autorizados

## Endpoints de la API

### Base URL
```
http://localhost:8000/api
```

### Autenticación

#### 1. Registro de Usuario
```http
POST /api/auth/register
```

**Body:**
```json
{
    "name": "Juan",
    "last_name": "Pérez",
    "email": "juan@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "role": "student"
}
```

**Respuesta Exitosa (201):**
```json
{
    "message": "Usuario registrado exitosamente. Se ha enviado un email de verificación.",
    "user": {
        "id": 1,
        "name": "Juan",
        "last_name": "Pérez",
        "email": "juan@example.com",
        "role": "student",
        "status": "pending",
        "email_verified_at": null
    },
    "access_token": "1|abc123...",
    "token_type": "Bearer"
}
```

#### 2. Inicio de Sesión
```http
POST /api/auth/login
```

**Body:**
```json
{
    "email": "juan@example.com",
    "password": "password123"
}
```

**Respuesta Exitosa (200):**
```json
{
    "message": "Inicio de sesión exitoso",
    "user": {
        "id": 1,
        "name": "Juan",
        "last_name": "Pérez",
        "email": "juan@example.com",
        "role": "student",
        "status": "active",
        "email_verified_at": "2025-01-20T10:00:00.000000Z"
    },
    "access_token": "1|abc123...",
    "token_type": "Bearer"
}
```

#### 3. Cerrar Sesión
```http
POST /api/auth/logout
```

**Headers:**
```
Authorization: Bearer {access_token}
```

**Respuesta Exitosa (200):**
```json
{
    "message": "Sesión cerrada exitosamente"
}
```

#### 4. Obtener Perfil del Usuario
```http
GET /api/auth/me
```

**Headers:**
```
Authorization: Bearer {access_token}
```

**Respuesta Exitosa (200):**
```json
{
    "user": {
        "id": 1,
        "name": "Juan",
        "last_name": "Pérez",
        "email": "juan@example.com",
        "role": "student",
        "status": "active",
        "email_verified_at": "2025-01-20T10:00:00.000000Z",
        "profile_photo_url": "https://...",
        "dark_mode": false,
        "created_at": "2025-01-20T09:00:00.000000Z"
    }
}
```

#### 5. Actualizar Perfil
```http
PUT /api/auth/profile
```

**Headers:**
```
Authorization: Bearer {access_token}
```

**Body:**
```json
{
    "name": "Juan Carlos",
    "bio": "Estudiante de informática",
    "phone": "+1234567890",
    "location": "Madrid, España"
}
```

### Verificación de Email

#### 1. Enviar Email de Verificación
```http
POST /api/email/send-verification
```

**Headers:**
```
Authorization: Bearer {access_token}
```

**Respuesta Exitosa (200):**
```json
{
    "message": "Se ha enviado un enlace de verificación a tu correo electrónico",
    "verified": false
}
```

#### 2. Verificar Estado de Verificación
```http
GET /api/email/verification-status
```

**Headers:**
```
Authorization: Bearer {access_token}
```

**Respuesta Exitosa (200):**
```json
{
    "verified": false,
    "email": "juan@example.com",
    "email_verified_at": null
}
```

#### 3. Reenviar Email de Verificación
```http
POST /api/email/resend-verification
```

**Headers:**
```
Authorization: Bearer {access_token}
```

**Respuesta Exitosa (200):**
```json
{
    "message": "Se ha reenviado el email de verificación",
    "verified": false
}
```

#### 4. Verificar Email (Público)
```http
GET /api/email/verify/{id}/{hash}
```

**Parámetros:**
- `id`: ID del usuario
- `hash`: Hash de verificación

**Respuesta Exitosa (200):**
```json
{
    "message": "Email verificado exitosamente",
    "verified": true,
    "user": {
        "id": 1,
        "name": "Juan",
        "email": "juan@example.com",
        "email_verified_at": "2025-01-20T10:00:00.000000Z"
    }
}
```

### Autenticación con Google

#### 1. Obtener URL de Autenticación
```http
GET /api/auth/google/url
```

**Respuesta Exitosa (200):**
```json
{
    "auth_url": "https://accounts.google.com/oauth/authorize?...",
    "message": "URL de autenticación con Google generada"
}
```

#### 2. Callback de Google (Público)
```http
GET /api/auth/google/callback
```

**Respuesta Exitosa (200):**
```json
{
    "message": "Autenticación exitosa con Google",
    "user": {
        "id": 1,
        "name": "Juan Pérez",
        "email": "juan@gmail.com",
        "email_verified_at": "2025-01-20T10:00:00.000000Z",
        "status": "active",
        "role": "student"
    },
    "access_token": "1|abc123...",
    "token_type": "Bearer"
}
```

#### 3. Verificar Estado de Autenticación con Google
```http
GET /api/auth/google/status
```

**Headers:**
```
Authorization: Bearer {access_token}
```

**Respuesta Exitosa (200):**
```json
{
    "authenticated": true,
    "user": {
        "id": 1,
        "name": "Juan Pérez",
        "email": "juan@gmail.com",
        "google_id": "123456789",
        "email_verified_at": "2025-01-20T10:00:00.000000Z",
        "status": "active"
    }
}
```

#### 4. Desconectar Cuenta de Google
```http
POST /api/auth/google/disconnect
```

**Headers:**
```
Authorization: Bearer {access_token}
```

**Respuesta Exitosa (200):**
```json
{
    "message": "Cuenta de Google desconectada exitosamente"
}
```

## Códigos de Estado HTTP

- **200**: OK - Solicitud exitosa
- **201**: Created - Recurso creado exitosamente
- **400**: Bad Request - Datos de solicitud incorrectos
- **401**: Unauthorized - No autenticado
- **403**: Forbidden - No autorizado
- **404**: Not Found - Recurso no encontrado
- **409**: Conflict - Conflicto (ej: email no verificado)
- **422**: Unprocessable Entity - Error de validación
- **500**: Internal Server Error - Error del servidor

## Autenticación

### Tokens de Acceso
- **Tipo**: Bearer Token
- **Formato**: `Authorization: Bearer {token}`
- **Duración**: Hasta que se revoque manualmente
- **Alcance**: Acceso completo a endpoints protegidos

### Middleware de Verificación
- **`verified`**: Asegura que el email esté verificado
- **`auth:sanctum`**: Verifica autenticación con token

## Ejemplos de Uso

### JavaScript (Fetch API)

```javascript
// Registro de usuario
const registerUser = async (userData) => {
    const response = await fetch('/api/auth/register', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify(userData)
    });
    
    return await response.json();
};

// Login
const loginUser = async (credentials) => {
    const response = await fetch('/api/auth/login', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify(credentials)
    });
    
    return await response.json();
};

// Enviar email de verificación
const sendVerificationEmail = async (token) => {
    const response = await fetch('/api/email/send-verification', {
        method: 'POST',
        headers: {
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/json'
        }
    });
    
    return await response.json();
};
```

### cURL

```bash
# Registro
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Juan",
    "last_name": "Pérez",
    "email": "juan@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'

# Login
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "juan@example.com",
    "password": "password123"
  }'

# Enviar verificación (con token)
curl -X POST http://localhost:8000/api/email/send-verification \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

## Notas Importantes

1. **Verificación de Email**: Los usuarios deben verificar su email antes de acceder a funcionalidades completas
2. **Tokens de Acceso**: Se generan automáticamente al registrar o hacer login
3. **Seguridad**: Los endpoints protegidos requieren token válido en el header Authorization
4. **Rate Limiting**: Algunos endpoints tienen límites de frecuencia para prevenir abuso
5. **Validación**: Todos los datos de entrada se validan antes de procesarse

## Solución de Problemas

### Error de Verificación de Email
- Verificar configuración SMTP en `.env`
- Comprobar credenciales de Gmail
- Verificar que el puerto 587 esté abierto

### Error de Google OAuth
- Verificar credenciales en Google Cloud Console
- Comprobar URIs de redirección configurados
- Verificar que las APIs estén habilitadas

### Error de Token
- Verificar que el token esté en el header correcto
- Comprobar que el token no haya expirado
- Verificar que el usuario esté autenticado
