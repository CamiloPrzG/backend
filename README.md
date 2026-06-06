# AlmaNatura - Backend API

Backend API para la plataforma de agenda cultural rural AlmaNatura, desarrollado con Laravel 12.

## Tecnologías

- **PHP**: 8.2+
- **Framework**: Laravel 12
- **Autenticación**: Laravel Sanctum
- **Base de datos**: MySQL
- **ORM**: Eloquent

## Requisitos previos

- PHP 8.2 o superior
- Composer
- MySQL 8.0+
- Node.js y NPM (para assets)

## Instalación

1. Clonar el repositorio:
```bash
git clone <repository-url>
cd backend
```

2. Instalar dependencias de PHP:
```bash
composer install
```

3. Configurar archivo de entorno:
```bash
cp .env.example .env
```

4. Editar el archivo `.env` y configurar la base de datos:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=almanatura
DB_USERNAME=root
DB_PASSWORD=your_password
```

5. Generar clave de aplicación:
```bash
php artisan key:generate
```

6. Ejecutar migraciones y seeders:
```bash
php artisan migrate --seed
```

## Usuarios de prueba

El seeder `UsuarioSeeder` crea los siguientes usuarios por defecto:

### Administrador
- **Email**: admin@almanatura.com
- **Contraseña**: admin1234
- **Rol**: administrador

### Agentes
- **Email**: juan.perez@almanatura.com
- **Contraseña**: agente1234
- **Rol**: agente

- **Email**: maria.gonzalez@almanatura.com
- **Contraseña**: agente1234
- **Rol**: agente

## Base de Datos

El proyecto utiliza **MySQL 8.0+** como sistema de gestión de bases de datos.

### Herramientas recomendadas

- **MySQL Workbench**: Herramienta visual para diseñar, desarrollar y administrar bases de datos MySQL
- **phpMyAdmin**: Alternativa web para gestión de bases de datos (opcional)
- **Laravel Tinker**: Consola interactiva de Laravel para interactuar con la base de datos

### Configuración

La configuración de la base de datos se realiza en el archivo `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=almanatura
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Estructura de la base de datos

El proyecto incluye las siguientes tablas principales:

- **usuarios**: Almacena información de usuarios (administradores y agentes)
- **eventos**: Contiene los eventos culturales
- **categorias**: Clasificación de eventos por tipo
- **personal_access_tokens**: Tokens de autenticación de Laravel Sanctum
- **cache**: Tabla de caché del sistema
- **jobs**: Cola de trabajos en segundo plano

### Gestión con MySQL Workbench

Para conectar con MySQL Workbench:

1. Abre MySQL Workbench
2. Crea una nueva conexión con los siguientes parámetros:
   - Hostname: 127.0.0.1
   - Port: 3306
   - Username: root (o el usuario configurado)
   - Password: tu contraseña de MySQL
3. Conecta y selecciona la base de datos `almanatura`

### Comandos útiles de Laravel

```bash
# Ejecutar migraciones (crear/actualizar tablas)
php artisan migrate

# Revertir la última migración
php artisan migrate:rollback

# Ejecutar seeders (poblar datos de prueba)
php artisan db:seed

# Reiniciar la base de datos (migraciones + seeders)
php artisan migrate:fresh --seed

# Acceder a la consola interactiva (Tinker)
php artisan tinker
```

## Ejecución en desarrollo

### Servidor de desarrollo
```bash
php artisan serve
```
El servidor estará disponible en `http://127.0.0.1:8000`

### Con comandos de composer
```bash
composer run dev
```
Este comando ejecuta simultáneamente:
- Servidor Laravel
- Queue listener
- Logs (Pail)
- Vite para assets

## Estructura del proyecto

```
backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/
│   │   │       ├── AuthController.php
│   │   │       ├── EventoController.php
│   │   │       ├── CategoriaController.php
│   │   │       └── AgenteController.php
│   │   ├── Middleware/
│   │   │   ├── SoloAdmin.php
│   │   │   └── CheckUserActive.php
│   │   └── Requests/
│   ├── Models/
│   │   ├── User.php
│   │   ├── Evento.php
│   │   └── Categoria.php
│   └── Providers/
├── config/
├── database/
│   ├── migrations/
│   └── seeders/
│       └── UsuarioSeeder.php
├── routes/
│   └── api.php
└── .env.example
```

## Endpoints de la API

### Autenticación
- `POST /api/login` - Iniciar sesión
- `POST /api/logout` - Cerrar sesión
- `GET /api/me` - Obtener usuario autenticado

### Eventos
- `GET /api/eventos` - Listar eventos públicos
- `GET /api/eventos?gestion=1` - Listar eventos para gestión (requiere autenticación)
- `GET /api/eventos/{id}` - Obtener detalle de evento
- `POST /api/eventos` - Crear evento (solo administrador)
- `PUT /api/eventos/{id}` - Actualizar evento (solo administrador)
- `DELETE /api/eventos/{id}` - Eliminar evento (solo administrador)

### Categorías
- `GET /api/categorias` - Listar categorías

### Agentes
- `GET /api/agentes` - Listar agentes (solo administrador)
- `POST /api/agentes` - Crear agente (solo administrador)
- `PUT /api/agentes/{id}` - Actualizar agente (solo administrador)
- `DELETE /api/agentes/{id}` - Eliminar agente (solo administrador)

### Contacto
- `POST /api/contacto` - Enviar mensaje de contacto

## Seguridad

- Autenticación mediante tokens API (Sanctum)
- Middleware para verificar rol de administrador
- Middleware para verificar estado activo del usuario
- Validación de datos en requests
- Protección contra CSRF
- Sanitización de inputs

## Despliegue en producción

1. Configurar variables de entorno en producción
2. Optimizar la aplicación:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```
3. Ejecutar migraciones:
```bash
php artisan migrate --force
```
4. Configurar servidor web (Apache/Nginx)
5. Configurar HTTPS
6. Configurar cron jobs para tareas programadas si es necesario

## Licencia

MIT
