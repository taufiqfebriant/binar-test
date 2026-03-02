# Binar Test

A Laravel REST API application with user management functionality.

## Tech Stack

- Laravel 12
- PHP 8.5
- PostgreSQL (via Laravel Sail)
- Laravel Sanctum (API authentication)
- Pest (testing)
- Mailpit (local mail testing)

## System Requirements

- Docker & Docker Compose
- Composer
- PHP 8.5+
- Bun

## Features

- **Create User API** - Register new users with email validation, sends notification emails to both the new user and administrator
- **Get Users API** - Retrieve paginated list of active users with search, sorting, and role-based authorization
- **Role-based Authorization** - Three roles: Administrator, Manager, and User with different edit permissions
- **Order Tracking** - Includes `orders_count` and `can_edit` fields in user listing

## API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/users` | Create a new user |
| GET | `/api/users` | List users (supports search, sort, pagination) |
| POST | `/login` | User login |
| POST | `/logout` | User logout |

### Get Users API Parameters

| Parameter | Type | Description |
|-----------|------|-------------|
| search | string | Optional - search by name or email |
| page | integer | Optional - page number, default: 1 |
| sortBy | string | Optional - sort by `name`, `email`, or `created_at` |

## Postman Collection

Import `Binar Test.postman_collection.json` into Postman.

**Setup:**
1. Import the collection
2. Create/edit environment with variable:
   - `baseURL`: `https://binar-test-main-uobkzr.laravel.cloud` (production) or `http://localhost` (local)
3. Default login credentials: `admin@test.com` / `password`

## Production URL

- **Production**: https://binar-test-main-uobkzr.laravel.cloud

## Run Locally

### 1. Install Dependencies

```bash
composer install
vendor/bin/sail bun install
```

### 2. Build Assets

```bash
vendor/bin/sail bun run build
```

### 3. Environment Setup

Copy the example environment file:

```bash
cp .env.example .env
```

Generate application key:

```bash
vendor/bin/sail artisan key:generate
```

### 4. Start Sail Services

```bash
vendor/bin/sail up -d
```

### 5. Run Migrations & Seeders

```bash
vendor/bin/sail artisan migrate:fresh --seed
```

### 6. Run Tests

```bash
vendor/bin/sail artisan test
```

## Mail Testing

Mailpit is configured for local mail testing. Access the mail UI at:

- **URL**: http://localhost:8025

All outgoing emails (new user notifications, admin notifications) can be viewed there during development.

## Default Credentials

| Role | Email | Password |
|------|-------|----------|
| Administrator | admin@test.com | password |
| Manager | manager@test.com | password |
