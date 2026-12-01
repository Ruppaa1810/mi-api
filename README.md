# MetalPoint - API

API de una tienda online de hierros y productos metalúrgicos. Proyecto final de **Programación III** (Tecnicatura en Análisis y Desarrollo de Software).

- **API en producción:** https://metalpoint-api.onrender.com/api
- **Tienda:** https://metalpoint-front.vercel.app
- **Repositorio del front:** https://github.com/Ruppaa1810/metalpoint-front

> Está en el plan gratuito de Render: si pasó un rato sin uso, el primer pedido puede tardar alrededor de un minuto.

## Tecnologías

- Laravel 13 (PHP 8.3)
- Laravel Sanctum (autenticación con token)
- Spatie Laravel Permission (roles Administrador y Cliente)
- MySQL en local y PostgreSQL (Neon) en producción

## Instalación

```bash
git clone https://github.com/Ruppaa1810/mi-api.git
cd mi-api
composer install
cp .env.example .env
php artisan key:generate
```

En el `.env` configurar la base de datos (`DB_CONNECTION`, `DB_DATABASE`, etc.) y el usuario administrador (`ADMIN_EMAIL` y `ADMIN_PASSWORD`). Después:

```bash
php artisan migrate --seed
php artisan serve
```

El seeder crea los roles, el administrador y algunos productos de ejemplo. Los clientes se crean con el registro.

## Endpoints

### Públicos
| Método | Ruta | Qué hace |
|---|---|---|
| POST | `/register` | Registra un cliente |
| POST | `/login` | Inicia sesión y devuelve el token y el rol (5 intentos por minuto) |
| GET | `/productos` | Catálogo. Filtros: `q`, `categoria_id`, `marca_id`, `precio_min`, `precio_max`, `solo_disponibles`, `orden` (`precio_asc`, `precio_desc`, `nombre_asc`, `nombre_desc`) |
| GET | `/productos/{id}` | Detalle de un producto |
| GET | `/categorias`, `/categorias/{id}` | Categorías y subcategorías |
| GET | `/marcas`, `/marcas/{id}` | Marcas |

### Con sesión iniciada
| Método | Ruta | Qué hace |
|---|---|---|
| GET | `/user` | Datos del usuario |
| PUT | `/perfil` | Guarda la dirección predeterminada |
| POST | `/pedidos` | Confirma una compra |
| GET | `/mis-pedidos` | Historial de compras |
| POST | `/logout` | Cierra la sesión |

### Solo Administrador
| Método | Ruta | Qué hace |
|---|---|---|
| POST / PUT / DELETE | `/productos`, `/categorias`, `/marcas` | Alta, modificación y baja |
| POST | `/productos/actualizar-precios` | Actualiza precios por porcentaje |
| POST | `/imagenes` | Sube la imagen de un producto |
| GET | `/dashboard` | Pedidos pendientes, agotados, usuarios nuevos y stock bajo |
| GET | `/pedidos` | Todos los pedidos (filtros `estado` y `q`) |
| PUT | `/pedidos/{id}/estado` | Cambia el estado de un pedido |
| GET | `/usuarios` | Usuarios con su rol (filtro `q`) |
| PUT | `/usuarios/{id}` | Modifica los datos básicos de un cliente |

## Pedidos y pagos

- La compra se guarda dentro de una transacción y con `lockForUpdate`: si no alcanza el stock de algún producto, no se guarda nada.
- El pago es simulado. Con **Tarjeta** el pedido queda "Pagado", salvo que el número termine en `0002`, que se rechaza. Con **Transferencia** o **Efectivo** queda "Pendiente de Pago".
- Los estados avanzan en orden: Pendiente, Procesando, Enviado, Entregado. Se puede cancelar mientras no esté entregado, y al cancelar se puede reintegrar el stock.
