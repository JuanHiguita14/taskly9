# 🔐 Sistema de Verificación OTP para Taskly

## 📋 **Resumen del Sistema**

El sistema de verificación OTP (One-Time Password) reemplaza el sistema de verificación por enlace de email tradicional. Ahora cuando un usuario se registra, recibe un código de 6 dígitos por email que debe ingresar para completar su registro.

## 🚀 **Funcionalidades Implementadas**

### ✅ **Componentes Creados:**

1. **Modelo OtpCode** - Gestión de códigos OTP
2. **Notificación OtpVerificationNotification** - Envío de códigos por email
3. **Controlador OtpVerificationController** - Manejo de verificación
4. **Vista verify-otp.blade.php** - Interfaz de verificación
5. **Migración create_otp_codes_table** - Base de datos
6. **Comando CleanExpiredOtpCodes** - Limpieza automática

### ✅ **Flujo de Registro Actualizado:**

1. Usuario completa formulario de registro
2. Se crea usuario con status 'pending'
3. Se genera código OTP de 6 dígitos
4. Se envía código por email
5. Usuario es redirigido a página de verificación OTP
6. Usuario ingresa código de 6 dígitos
7. Si el código es válido, se marca email como verificado
8. Usuario es autenticado y redirigido al dashboard

## 🔧 **Configuración Requerida**

### **1. Configurar Email (Obligatorio):**

Edita el archivo `.env` con tu configuración de email:

```env
# Para Gmail (Recomendado)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=tu-email@gmail.com
MAIL_PASSWORD=tu-contraseña-de-aplicación
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=tu-email@gmail.com
MAIL_FROM_NAME="Taskly"
```

### **2. Ejecutar Migraciones:**

```bash
php artisan migrate
```

### **3. Limpiar Caché (si es necesario):**

```bash
php artisan config:cache
php artisan route:cache
```

## 📱 **Interfaz de Usuario**

### **Página de Verificación OTP:**
- Diseño moderno con fondo azul claro
- Icono de sobre animado
- Campo de entrada para código de 6 dígitos
- Auto-envío cuando se completa el código
- Botón para reenviar código
- Validación en tiempo real

### **Características de UX:**
- Solo acepta números
- Auto-focus en el campo de entrada
- Validación automática al completar 6 dígitos
- Alertas de éxito/error
- Auto-ocultar alertas después de 5 segundos

## 🛠 **Rutas Disponibles**

```php
// Verificación OTP
GET  /verify-otp          - Mostrar página de verificación
POST /verify-otp          - Verificar código OTP
POST /resend-otp          - Reenviar código OTP
```

## 🔄 **Comandos Artisan**

```bash
# Limpiar códigos OTP expirados
php artisan otp:clean

# Ejecutar limpieza automática (agregar al cron)
* * * * * cd /path/to/project && php artisan otp:clean
```

## 📊 **Base de Datos**

### **Tabla: otp_codes**
- `id` - ID único
- `email` - Email del usuario
- `code` - Código OTP de 6 dígitos
- `type` - Tipo de verificación (email_verification, etc.)
- `used` - Si el código fue usado
- `expires_at` - Fecha de expiración
- `created_at` - Fecha de creación
- `updated_at` - Fecha de actualización

## ⚙️ **Configuración Avanzada**

### **Tiempo de Expiración:**
Los códigos OTP expiran en 10 minutos por defecto. Para cambiar:

```php
// En OtpVerificationController.php
$otpCode = OtpCode::createCode($user->email, 'email_verification', 15); // 15 minutos
```

### **Longitud del Código:**
Los códigos son de 6 dígitos por defecto. Para cambiar:

```php
// En OtpCode.php
public static function generateCode(): string
{
    return str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT); // Cambiar 6 por el número deseado
}
```

## 🧪 **Pruebas**

### **1. Probar Registro:**
1. Ve a `/register`
2. Completa el formulario
3. Verifica que llegue el email con el código
4. Ingresa el código en `/verify-otp`
5. Verifica que seas redirigido al dashboard

### **2. Probar Reenvío:**
1. En la página de verificación OTP
2. Haz clic en "Reenviar código"
3. Verifica que llegue un nuevo email

### **3. Probar Código Inválido:**
1. Ingresa un código incorrecto
2. Verifica que aparezca el mensaje de error

## 🔒 **Seguridad**

- Los códigos OTP expiran automáticamente
- Solo se puede usar un código una vez
- Los códigos anteriores se invalidan al generar uno nuevo
- Validación de formato (solo números, 6 dígitos)
- Rate limiting en las rutas de verificación

## 📝 **Notas Importantes**

1. **Email Obligatorio:** El sistema requiere configuración de email para funcionar
2. **Sesión Temporal:** El email se guarda en sesión durante la verificación
3. **Limpieza Automática:** Los códigos expirados se pueden limpiar con el comando artisan
4. **Compatibilidad:** Funciona con el sistema de autenticación existente de Laravel

## 🚨 **Solución de Problemas**

### **Email no llega:**
1. Verifica configuración de email en `.env`
2. Revisa logs en `storage/logs/laravel.log`
3. Prueba con `MAIL_MAILER=log` para ver emails en logs

### **Código no funciona:**
1. Verifica que el código no haya expirado (10 minutos)
2. Verifica que el código no haya sido usado
3. Revisa la consola del navegador para errores

### **Página no carga:**
1. Ejecuta `php artisan route:cache`
2. Verifica que las rutas estén correctamente definidas
3. Revisa logs de Laravel
