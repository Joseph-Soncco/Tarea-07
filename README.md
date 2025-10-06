# Sistema de Gestión de Usuarios

Sistema básico de gestión de usuarios con CodeIgniter 4, incluyendo registro, login, perfil de usuario y gestión de avatares.

## 📋 Requisitos

- PHP 7.4 o superior
- MySQL/MariaDB
- Composer
- Servidor web (Apache/Nginx) o XAMPP

## 🚀 Instalación

### 1. Clonar el repositorio
```bash
git clone [URL_DEL_REPOSITORIO]
cd anime
```

### 2. Instalar dependencias
```bash
composer install
```

### 3. Configurar la base de datos
Crear la base de datos `anime` en MySQL y editar el archivo `app/Config/Database.php`:
```php
'hostname' => 'localhost',
'database' => 'anime',
'username' => 'root',
'password' => '',
```

### 4. Ejecutar migraciones
```bash
php spark migrate
```

### 5. Ejecutar seeders (datos de prueba)
```bash
php spark db:seed
```

### 6. Acceder al sistema
El sistema estará disponible en tu host virtual configurado (ej: `http://anime.test`)

## 👤 Credenciales de Prueba

**Administrador:**
- Usuario: `admin`
- Contraseña: `Admin789*`

**Usuario Normal:**
- Usuario: `joseph`
- Contraseña: `User789*`

## 🎯 Funcionalidades

### ✅ Registro de Usuarios
- Formulario de registro con campos obligatorios
- Subida opcional de avatar
- Validación de usuario único

### ✅ Login/Logout
- Autenticación con usuario y contraseña
- Gestión de sesiones
- Redirección según nivel de acceso

### ✅ Perfil de Usuario
- Visualización de información personal
- Cambio de avatar con vista previa
- Eliminación de avatar

### ✅ Dashboard
- Pantalla de bienvenida personalizada
- Información del usuario logueado
- Navegación a perfil

## 📁 Estructura del Proyecto

```
app/
├── Controllers/
│   └── UsuarioController.php    # Controlador principal
├── Models/
│   └── Usuario.php              # Modelo de usuario
├── Views/
│   └── usuarios/
│       ├── login.php            # Vista de login
│       ├── registro.php         # Vista de registro
│       ├── bienvenida.php       # Vista de dashboard
│       └── perfil.php           # Vista de perfil
├── Database/
│   ├── Migrations/
│   │   └── TUsuarios.php        # Migración de tabla usuarios
│   └── Seeds/
│       └── SUsuarios.php         # Datos de prueba
└── Config/
    └── Routes.php               # Rutas de la aplicación
```

## 🗄️ Base de Datos

### Tabla: usuarios
- `id` - ID único del usuario
- `apellidos` - Apellidos del usuario
- `nombres` - Nombres del usuario
- `nomusuario` - Nombre de usuario (único)
- `claveacceso` - Contraseña encriptada
- `nivelacceso` - Nivel de acceso (ADMIN/USER)
- `avatar` - Ruta del archivo de avatar
- `create_at` - Fecha de creación
- `update_at` - Fecha de última actualización


---
**Desarrollado con ❤️ usando CodeIgniter 4**