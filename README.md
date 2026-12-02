# Laravel Courier CRUD API

REST API for managing Courier (`Kurir`) master data built with Laravel 12.

## Requirements

- PHP 8.2+
- Composer
- SQLite / MySQL / PostgreSQL

## Installation

```bash
git clone <repository-url>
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

## API Endpoints

Base URL: `/api`

| Method | Endpoint | Action | Description |
| --- | --- | --- | --- |
| `GET` | `/api/couriers` | `index` | List couriers with pagination, search, filter, and sorting |
| `POST` | `/api/couriers` | `store` | Create a new courier |
| `GET` | `/api/couriers/{courier}` | `show` | Get all data for a single courier |
| `PUT` / `PATCH` | `/api/couriers/{courier}` | `update` | Update courier data |
| `DELETE` | `/api/couriers/{courier}` | `destroy` | Delete a courier |

### Query Parameters (`GET /api/couriers`)

| Parameter | Default | Example | Description |
| --- | --- | --- | --- |
| `page` | `1` | `?page=2` | Page number |
| `per_page` | `15` | `?per_page=10` | Items per page (`1`–`100`) |
| `sort` | `name` | `?sort=created_at` | Sort field (`name` or `created_at`) |
| `direction` | `asc` (`name`) / `desc` (`created_at`) | `?sort=created_at&direction=asc` | Sort direction (`asc` or `desc`) |
| `search` | — | `?search=budi+agung` | Multi-word token search on `name` (e.g. `budi agung` matches `Budiono Hadi Agung`) |
| `level` | — | `?level=2,3` | Filter by one or more comma-separated levels (`1`–`5`) |

### Request Payload (`POST /api/couriers` & `PUT/PATCH /api/couriers/{courier}`)

```json
{
  "name": "Budiono Hadi Agung",
  "phone": "081234567890",
  "email": "budiono@example.com",
  "identity_number": "3201012345670001",
  "address": "Jl. Sudirman No. 10, Jakarta Pusat",
  "vehicle_type": "motorcycle",
  "vehicle_plate": "B 1234 ABC",
  "level": 3,
  "status": "active"
}
```

#### Validation Rules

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

Run the full unit and feature test suite:

```bash
php artisan test
```

Check or fix code formatting with Laravel Pint:

```bash
./vendor/bin/pint
```
