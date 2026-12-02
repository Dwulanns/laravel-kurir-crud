# Laravel Courier CRUD

Laravel 12 application for managing Courier (`Kurir`) master data, providing both Web Blade CRUD views and REST API endpoints.

## Requirements

- PHP 8.2+
- Composer
- SQLite / MySQL / PostgreSQL

## Installation

```bash
git clone https://github.com/Dwulanns/laravel-kurir-crud.git
cd laravel-kurir-crud
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## Database Schema (`couriers`)

| Column | Type | Constraints | Description |
| --- | --- | --- | --- |
| `id` | `bigint unsigned` | Primary key, auto-increment | Courier ID |
| `name` | `varchar(255)` | Required, indexed | Full name |
| `phone` | `varchar(20)` | Required, unique | Indonesian mobile number |
| `email` | `varchar(255)` | Nullable, unique | Email address |
| `identity_number` | `varchar(20)` | Required, unique | 16-digit national ID (NIK) |
| `address` | `text` | Required | Street address |
| `vehicle_type` | `varchar(20)` | Required | `motorcycle`, `car`, `van`, or `bicycle` |
| `vehicle_plate` | `varchar(15)` | Nullable, unique | License plate (nullable for `bicycle`) |
| `level` | `tinyint unsigned` | Default `1`, indexed | Courier level (`1`–`5`) |
| `status` | `varchar(20)` | Default `active`, indexed | `active`, `inactive`, or `suspended` |
| `created_at` | `timestamp` | Nullable, indexed | Registration timestamp |
| `updated_at` | `timestamp` | Nullable | Last update timestamp |

## Web CRUD Routes (`/couriers`)

| Method | URL | Name | Description |
| --- | --- | --- | --- |
| `GET` | `/` or `/couriers` | `couriers.index` | Paginated list with search, level filter, and sort controls |
| `GET` | `/couriers/create` | `couriers.create` | Form to create a new courier |
| `POST` | `/couriers` | `couriers.store` | Validate and store a new courier |
| `GET` | `/couriers/{courier}` | `couriers.show` | Display all attributes of a courier |
| `GET` | `/couriers/{courier}/edit` | `couriers.edit` | Form to edit an existing courier |
| `PUT` / `PATCH` | `/couriers/{courier}` | `couriers.update` | Validate and update courier data |
| `DELETE` | `/couriers/{courier}` | `couriers.destroy` | Delete a courier |

## REST API Endpoints (`/api/couriers`)

| Method | Endpoint | Action | Description |
| --- | --- | --- | --- |
| `GET` | `/api/couriers` | `index` | List couriers with pagination, search, filter, and sorting |
| `POST` | `/api/couriers` | `store` | Create a new courier (`201 Created`) |
| `GET` | `/api/couriers/{courier}` | `show` | Get all data for a single courier |
| `PUT` / `PATCH` | `/api/couriers/{courier}` | `update` | Update courier data |
| `DELETE` | `/api/couriers/{courier}` | `destroy` | Delete a courier (`204 No Content`) |

### Query Parameters (`index` — Web & API)

| Parameter | Default | Example | Description |
| --- | --- | --- | --- |
| `page` | `1` | `?page=2` | Page number |
| `per_page` | `15` | `?per_page=10` | Items per page (`1`–`100`) |
| `sort` | `name` | `?sort=created_at` | Sort field (`name` or `created_at`) |
| `direction` | `asc` (`name`) / `desc` (`created_at`) | `?sort=created_at&direction=asc` | Sort direction (`asc` or `desc`) |
| `search` | — | `?search=budi+agung` | Multi-word token search on `name` (e.g. `budi agung` matches `Budiono Hadi Agung`) |
| `level` | — | `?level=2,3` | Filter by comma-separated or array levels (`1`–`5`) |

### Validation Rules (`store` & `update`)

- `name`: required (`sometimes` on update), string, `2`–`255` characters
- `phone`: required (`sometimes` on update), valid Indonesian mobile format (`08...`, `628...`, `+628...`), unique
- `email`: nullable, valid email, unique
- `identity_number`: required (`sometimes` on update), exactly `16` digits, unique
- `address`: required (`sometimes` on update), string, `5`–`500` characters
- `vehicle_type`: required (`sometimes` on update), one of `motorcycle`, `car`, `van`, `bicycle`
- `vehicle_plate`: required unless `vehicle_type` is `bicycle`, max `15` characters, unique
- `level`: required (`sometimes` on update), integer between `1` and `5`
- `status`: optional (`active` by default), one of `active`, `inactive`, `suspended`

## Testing & Code Style

```bash
php artisan test
./vendor/bin/pint
```
