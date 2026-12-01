# MetalPoint - API

API de la tienda online MetalPoint. Proyecto final de Programación III.

- API: https://metalpoint-api.onrender.com/api
- Front: https://github.com/Ruppaa1810/metalpoint-front

Hecha con Laravel 13, Sanctum para el login y Spatie para los roles (Administrador y Cliente).

## Instalación

```bash
git clone https://github.com/Ruppaa1810/mi-api.git
cd mi-api
composer install
cp .env.example .env
php artisan key:generate
```

En el `.env` configurar la base de datos y el administrador (`ADMIN_EMAIL` y `ADMIN_PASSWORD`), y después:

```bash
php artisan migrate --seed
php artisan serve
```

El seeder crea los roles, el administrador y algunos productos de ejemplo. Las rutas están en `routes/api.php`.
