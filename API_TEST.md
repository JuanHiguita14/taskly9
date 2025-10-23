# 🧪 Pruebas de la API de Verificación por Gmail

## ✅ Estado Actual

- ✅ Laravel Sanctum instalado y configurado
- ✅ Rutas API cargadas correctamente
- ✅ Modelo User configurado con HasApiTokens
- ✅ Campo google_id agregado a la base de datos
- ✅ Controladores API creados
- ✅ Middleware de verificación configurado

## 🚀 Cómo Probar la API

### 1. **Iniciar el Servidor**

```bash
cd taskly
php artisan serve --host=127.0.0.1 --port=8000
```

### 2. **Probar Endpoints Públicos**

#### **Registro de Usuario**
```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "Test",
    "last_name": "User",
    "email": "test@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "role": "student"
  }'
```

**Respuesta esperada:**
```json
{
  "message": "Usuario registrado exitosamente. Se ha enviado un email de verificación.",
  "user": {
    "id": 1,
    "name": "Test",
    "last_name": "User",
    "email": "test@example.com",
    "role": "student",
    "status": "pending",
    "email_verified_at": null
  },
  "access_token": "1|abc123...",
  "token_type": "Bearer"
}
```

#### **Login de Usuario**
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "email": "test@example.com",
    "password": "password123"
  }'
```

**Respuesta esperada:**
```json
{
  "message": "Inicio de sesión exitoso",
  "user": {
    "id": 1,
    "name": "Test",
    "last_name": "User",
    "email": "test@example.com",
    "role": "student",
    "status": "active",
    "email_verified_at": null
  },
  "access_token": "1|abc123...",
  "token_type": "Bearer"
}
```

### 3. **Probar Endpoints Protegidos (con Token)**

#### **Enviar Email de Verificación**
```bash
# Reemplaza {token} con el token recibido del login
curl -X POST http://localhost:8000/api/email/send-verification \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

**Respuesta esperada:**
```json
{
  "message": "Se ha enviado un enlace de verificación a tu correo electrónico",
  "verified": false
}
```

#### **Verificar Estado de Verificación**
```bash
curl -X GET http://localhost:8000/api/email/verification-status \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

**Respuesta esperada:**
```json
{
  "verified": false,
  "email": "test@example.com",
  "email_verified_at": null
}
```

#### **Obtener Perfil del Usuario**
```bash
curl -X GET http://localhost:8000/api/auth/me \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

**Respuesta esperada:**
```json
{
  "user": {
    "id": 1,
    "name": "Test",
    "last_name": "User",
    "email": "test@example.com",
    "role": "student",
    "status": "active",
    "email_verified_at": null,
    "profile_photo_url": "https://...",
    "dark_mode": false,
    "created_at": "2025-01-20T..."
  }
}
```

### 4. **Probar Autenticación con Google**

#### **Obtener URL de Autenticación**
```bash
curl -X GET http://localhost:8000/api/auth/google/url \
  -H "Accept: application/json"
```

**Respuesta esperada:**
```json
{
  "auth_url": "https://accounts.google.com/oauth/authorize?...",
  "message": "URL de autenticación con Google generada"
}
```

## 🔍 Verificación de Funcionamiento

### **Verificar que el servidor esté corriendo:**
```bash
curl http://localhost:8000/up
```

### **Verificar que las rutas estén cargadas:**
```bash
php artisan route:list --path=api
```

### **Verificar configuración de Sanctum:**
```bash
php artisan config:show sanctum
```

### **Verificar configuración de Mail:**
```bash
php artisan config:show mail
```

## 🚨 Solución de Problemas

### **Error 404 en rutas API:**
- Verificar que `bootstrap/app.php` tenga `api: __DIR__.'/../routes/api.php'`
- Ejecutar `php artisan config:clear`

### **Error de autenticación:**
- Verificar que Sanctum esté instalado: `composer show laravel/sanctum`
- Verificar que las migraciones se ejecutaron: `php artisan migrate:status`

### **Error de controladores:**
- Verificar que los controladores existan en `app/Http/Controllers/Api/`
- Verificar que los namespaces sean correctos

### **Error de base de datos:**
- Verificar que la tabla `users` tenga el campo `google_id`
- Ejecutar `php artisan migrate` si es necesario

## 📱 Pruebas con Postman

Si prefieres usar Postman:

1. **Crear nueva colección** llamada "Taskly API"
2. **Importar las URLs** de arriba
3. **Configurar headers**:
   - `Content-Type: application/json`
   - `Accept: application/json`
   - `Authorization: Bearer {token}` (para endpoints protegidos)
4. **Ejecutar las pruebas** en orden

## 🎯 Próximos Pasos

Una vez que las pruebas básicas funcionen:

1. **Configurar Gmail** en el archivo `.env`
2. **Configurar Google OAuth** en Google Cloud Console
3. **Probar envío de emails** reales
4. **Probar autenticación con Google** real
5. **Integrar con frontend** (React, Vue, etc.)

## 📊 Endpoints Disponibles

| Método | Endpoint | Descripción | Autenticación |
|--------|----------|-------------|---------------|
| POST | `/api/auth/register` | Registro de usuario | No |
| POST | `/api/auth/login` | Login de usuario | No |
| POST | `/api/auth/logout` | Logout | Sí (Token) |
| GET | `/api/auth/me` | Perfil del usuario | Sí (Token) |
| POST | `/api/auth/profile` | Actualizar perfil | Sí (Token) |
| POST | `/api/email/send-verification` | Enviar verificación | Sí (Token) |
| GET | `/api/email/verification-status` | Estado de verificación | Sí (Token) |
| POST | `/api/email/resend-verification` | Reenviar verificación | Sí (Token) |
| GET | `/api/email/verify/{id}/{hash}` | Verificar email | No |
| GET | `/api/auth/google/url` | URL de Google OAuth | No |
| GET | `/api/auth/google/callback` | Callback de Google | No |
| GET | `/api/auth/google/status` | Estado de Google | Sí (Token) |
| POST | `/api/auth/google/disconnect` | Desconectar Google | Sí (Token) |
