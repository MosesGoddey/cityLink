# CityLink — Technical Documentation

**Project:** CityLink Urban Transport Management System
**Type:** Web application (ride-hailing / fleet management)
**Framework:** Laravel 12 (PHP 8.2+)
**Database:** MySQL
**Default city/locale:** Lagos, Nigeria (`en`)
**Document version:** 1.0 — 2026-05-30

---

## 1. Overview

CityLink is a role-based urban transport management platform built on Laravel. It allows
passengers to book rides, drivers to manage trips and availability, and administrators to
run the back office — managing the driver roster, the vehicle fleet, maintenance schedules,
payments, and passenger complaints. A public-facing guest area provides marketing pages, a
self-service booking lookup, and feedback/support forms.

The system is organised around three authenticated roles — **passenger**, **driver**, and
**admin** — plus an unauthenticated **guest** experience. Access to each area is enforced by
route middleware.

### Core capabilities

| Area | Capabilities |
|------|--------------|
| **Guest** | Home, About, Services, Contact, Terms pages; booking lookup by reference; feedback & courier-feedback forms; support/contact form |
| **Passenger** | Register/login; dashboard of own rides & complaints; book a ride (auto-assigned to an available driver); file complaints |
| **Driver** | Dashboard of assigned trips; toggle availability (available / busy / offline) and update GPS; advance trip status through its lifecycle |
| **Admin** | Operational metrics dashboard; create drivers; add vehicles; record maintenance; record/settle payments; review and respond to complaints |

---

## 2. Technology stack

| Layer | Technology |
|-------|-----------|
| Backend framework | Laravel 12 |
| Language | PHP 8.2+ |
| Database | MySQL (`citylink`) |
| ORM | Eloquent |
| Templating | Blade |
| Frontend build | Vite |
| Auth | Laravel session-based authentication |
| Local environment | XAMPP (Apache + MySQL) |
| Dev tooling | Laravel Pint, Pail, Sail, PHPUnit 11, Mockery, Faker |

Key environment values (`.env`):

- `APP_URL=http://localhost/citylink/public`
- `DB_CONNECTION=mysql`, `DB_DATABASE=citylink`, `DB_USERNAME=root`
- `SESSION_DRIVER=file`, `CACHE_STORE=file`, `QUEUE_CONNECTION=sync`, `MAIL_MAILER=log`
- `APP_ENV=local`, `APP_DEBUG=true`

---

## 3. Architecture

CityLink follows the standard Laravel MVC structure.

```
Request
  │
  ▼
routes/web.php  ──►  Middleware (auth, role:<role>)  ──►  Controller
                                                              │
                                                  ┌───────────┴───────────┐
                                                  ▼                       ▼
                                            Eloquent Models           Blade Views
                                            (App\Models)            (resources/views)
                                                  │
                                                  ▼
                                              MySQL (citylink)
```

- **Routing** is defined in [routes/web.php](routes/web.php) and wired in [bootstrap/app.php](bootstrap/app.php).
- **Role enforcement** uses a custom `role` middleware alias mapped to
  [CheckRole.php](app/Http/Middleware/CheckRole.php).
- **Controllers** are thin: they validate input, touch models, and return a Blade view or
  a redirect with a flash message.
- **Models** hold relationships and attribute casting.

### 3.1 Middleware: role enforcement

`role` is registered as a middleware alias in [bootstrap/app.php](bootstrap/app.php):

```php
$middleware->alias([
    'role' => \App\Http\Middleware\CheckRole::class,
]);
```

[CheckRole.php](app/Http/Middleware/CheckRole.php) accepts one or more roles and:

1. Aborts with **403** if the user is not authenticated or their role is not allowed.
2. Logs the user out and redirects to login if their account is deactivated (`is_active = false`).

This is applied per route group, e.g. `->middleware(['auth', 'role:admin'])`.

---

## 4. Routes

All routes are web routes (session + CSRF protected).

### 4.1 Guest (public)

| Method | URI | Controller action | Name |
|--------|-----|-------------------|------|
| GET | `/` | `GuestController@home` | `home` |
| GET | `/about` | `GuestController@about` | `about` |
| GET | `/services` | `GuestController@services` | `services` |
| GET | `/contact` | `GuestController@contact` | `contact` |
| POST | `/contact` | `GuestController@supportReceived` | `contact.submit` |
| GET | `/manage-booking` | `GuestController@manageBooking` | `manage-booking` |
| GET | `/feedback` | `GuestController@feedback` | `feedback` |
| POST | `/feedback` | `GuestController@feedbackReceived` | `feedback.submit` |
| GET | `/courier-feedback` | `GuestController@courierFeedback` | `courier-feedback` |
| POST | `/courier-feedback` | `GuestController@feedbackReceived` | `courier-feedback.submit` |
| GET | `/terms` | `GuestController@terms` | `terms` |

### 4.2 Authentication

| Method | URI | Controller action | Name |
|--------|-----|-------------------|------|
| GET | `/login` | `AuthController@showLogin` | `login` |
| POST | `/login` | `AuthController@login` | `login.post` |
| GET | `/register` | `AuthController@showRegister` | `register.show` |
| POST | `/register` | `AuthController@register` | `register` |
| POST | `/logout` | `AuthController@logout` | `logout` |

### 4.3 Passenger (`auth`, `role:passenger`, prefix `/passenger`)

| Method | URI | Action | Name |
|--------|-----|--------|------|
| GET | `/passenger/dashboard` | `PassengerController@dashboard` | `passenger.dashboard` |
| POST | `/passenger/rides` | `PassengerController@bookRide` | `passenger.rides.store` |
| POST | `/passenger/complaints` | `PassengerController@storeComplaint` | `passenger.complaints.store` |

### 4.4 Driver (`auth`, `role:driver`, prefix `/driver`)

| Method | URI | Action | Name |
|--------|-----|--------|------|
| GET | `/driver/dashboard` | `DriverController@dashboard` | `driver.dashboard` |
| PATCH | `/driver/availability` | `DriverController@updateAvailability` | `driver.availability.update` |
| PATCH | `/driver/rides/{ride}/status` | `DriverController@updateRideStatus` | `driver.rides.status` |

### 4.5 Admin (`auth`, `role:admin`, prefix `/admin`)

| Method | URI | Action | Name |
|--------|-----|--------|------|
| GET | `/admin/dashboard` | `AdminController@dashboard` | `admin.dashboard` |
| POST | `/admin/drivers` | `AdminController@storeDriver` | `admin.drivers.store` |
| POST | `/admin/vehicles` | `AdminController@storeVehicle` | `admin.vehicles.store` |
| POST | `/admin/maintenance` | `AdminController@storeMaintenance` | `admin.maintenance.store` |
| POST | `/admin/payments` | `AdminController@storePayment` | `admin.payments.store` |
| PATCH | `/admin/complaints/{complaint}` | `AdminController@updateComplaint` | `admin.complaints.update` |

---

## 5. Data model

### 5.1 Entity relationships

```
users ──1:1── driver_profiles
  │                 │
  │ (passenger)     │ (assigned_driver_id)
  │                 ▼
  │              vehicles ──1:M── maintenance_records
  │                 │
  ▼                 │
rides ◄─────────────┘ (vehicle_id)
  │  (passenger_id, driver_id → users)
  ├──1:1── payments
  └──1:M── complaints (ride_id, nullable)
```

- A **user** has one optional **driver_profile** (only for drivers).
- A **driver_profile** has one assigned **vehicle**.
- A **vehicle** has many **maintenance_records** and may be assigned to a driver.
- A **ride** belongs to a passenger (user), an optional driver (user), and an optional vehicle.
- A **ride** has one **payment** and may be referenced by **complaints**.

### 5.2 Tables

#### `users` — [migration](database/migrations/0001_01_01_000000_create_users_table.php)
| Column | Type | Notes |
|--------|------|-------|
| id | bigint PK | |
| name | string | |
| email | string | unique |
| email_verified_at | timestamp | nullable |
| password | string | hashed |
| role | enum | `passenger` \| `driver` \| `admin` (default `passenger`) |
| phone | string | nullable |
| is_active | boolean | default `true` |
| remember_token, timestamps | | |

#### `driver_profiles`
| Column | Type | Notes |
|--------|------|-------|
| id | bigint PK | |
| user_id | FK → users | unique, cascade on delete |
| license_number | string | unique |
| city | string | default `Lagos` |
| current_latitude / current_longitude | decimal(10,7) | defaults to Lagos centre |
| availability_status | enum | `available` \| `busy` \| `offline` |
| rating | decimal(3,2) | default `5.00` |

#### `vehicles`
| Column | Type | Notes |
|--------|------|-------|
| id | bigint PK | |
| plate_number | string | unique |
| make, model | string | |
| year | smallint | nullable |
| city | string | default `Lagos` |
| status | enum | `active` \| `maintenance` \| `inactive` |
| mileage | int | default `0` |
| last_service_date / next_service_date | date | nullable |
| assigned_driver_id | FK → users | nullable, null on delete |

#### `rides`
| Column | Type | Notes |
|--------|------|-------|
| id | bigint PK | |
| booking_reference | string | unique (e.g. `CL-260530-AB12X`) |
| passenger_id | FK → users | cascade on delete |
| driver_id | FK → users | nullable, null on delete |
| vehicle_id | FK → vehicles | nullable, null on delete |
| pickup_location / destination | string | |
| pickup/destination lat & lng | decimal(10,7) | nullable |
| city | string | default `Lagos` |
| status | enum | `pending` \| `assigned` \| `en_route` \| `arrived` \| `in_progress` \| `completed` \| `cancelled` |
| fare | decimal(10,2) | default `0` |
| requested_at / confirmed_at / completed_at | timestamp | |

#### `payments`
| Column | Type | Notes |
|--------|------|-------|
| id | bigint PK | |
| ride_id | FK → rides | cascade on delete |
| amount | decimal(10,2) | |
| method | enum | `cash` \| `card` \| `transfer` \| `wallet` |
| status | enum | `pending` \| `paid` \| `failed` \| `refunded` |
| reference | string | unique (e.g. `PAY-XXXXXXXX`) |
| paid_at | timestamp | nullable |

#### `maintenance_records`
| Column | Type | Notes |
|--------|------|-------|
| id | bigint PK | |
| vehicle_id | FK → vehicles | cascade on delete |
| service_date | date | |
| description | text | |
| cost | decimal(10,2) | default `0` |
| next_service_date | date | nullable |
| status | enum | `scheduled` \| `completed` |

#### `complaints`
| Column | Type | Notes |
|--------|------|-------|
| id | bigint PK | |
| passenger_id | FK → users | cascade on delete |
| ride_id | FK → rides | nullable, null on delete |
| subject | string | |
| message | text | |
| status | enum | `open` \| `in_review` \| `resolved` |
| admin_response | text | nullable |

> Schema source: [create_citylink_transport_tables](database/migrations/2026_05_07_000001_create_citylink_transport_tables.php)
> and [create_users_table](database/migrations/0001_01_01_000000_create_users_table.php).

---

## 6. Key workflows

### 6.1 Authentication & registration
[AuthController.php](app/Http/Controllers/AuthController.php)

- **Register** creates a `passenger` user, logs them in, regenerates the session, and
  redirects to the passenger dashboard. Password requires confirmation and min 6 chars.
- **Login** validates credentials, blocks deactivated accounts (`is_active = false`), and
  redirects to the dashboard matching the user's role (`{role}.dashboard`).
- Visiting `/login` or `/register` while authenticated redirects to the user's dashboard.

### 6.2 Ride booking & auto-assignment
[PassengerController@bookRide](app/Http/Controllers/PassengerController.php)

1. Validates pickup, destination, city, optional coordinates, and a fare (min ₦500).
2. Finds the first **available** driver in the requested city whose user account is active.
3. Finds that driver's **active** assigned vehicle, if any.
4. Creates the ride with a generated `booking_reference` (`CL-<yymmdd>-<5 chars>`):
   - If a driver was found → status `assigned`, `confirmed_at` set, driver flipped to `busy`.
   - Otherwise → status `pending`, with a message that no driver is available.

### 6.3 Trip lifecycle (driver)
[DriverController@updateRideStatus](app/Http/Controllers/DriverController.php)

- A driver may only update their own rides (`abort_unless($ride->driver_id === auth id, 403)`).
- Status can advance to `en_route`, `arrived`, `in_progress`, `completed`, or `cancelled`.
- On `completed`, `completed_at` is stamped.
- On `completed` or `cancelled`, the driver's availability resets to `available`.

Drivers can also update availability and live coordinates via
[updateAvailability](app/Http/Controllers/DriverController.php).

### 6.4 Admin back office
[AdminController.php](app/Http/Controllers/AdminController.php)

- **Dashboard metrics:** total rides, active drivers, vehicles due for service within 7 days,
  total paid revenue, and open complaints — plus recent lists of drivers, vehicles, rides,
  payments, maintenance records, and complaints.
- **Create driver:** creates a `driver` user + `driver_profile`, marked available.
- **Add vehicle:** registers a fleet vehicle (status `active`).
- **Record maintenance:** stores a record and syncs the vehicle's service dates/status
  (`scheduled` → vehicle `maintenance`; `completed` → vehicle `active`).
- **Record payment:** `updateOrCreate` keyed on `ride_id`, generates a `PAY-` reference,
  stamps `paid_at` when status is `paid`.
- **Update complaint:** sets status and an optional admin response.

### 6.5 Guest booking lookup
[GuestController@manageBooking](app/Http/Controllers/GuestController.php)

Looks up a ride by `booking_reference` (with passenger, driver, vehicle, payment eager-loaded)
so a user can check booking status without logging in. Feedback/contact form submissions are
validated and acknowledged via flash message (not persisted).

---

## 7. Views

Blade templates under [resources/views/](resources/views/):

- **Layouts:** `layouts/app.blade.php` (authenticated areas), `layouts/guest.blade.php` (public).
- **Auth:** `auth/login.blade.php`, `auth/register.blade.php`.
- **Dashboards:** `passenger/dashboard.blade.php`, `driver/dashboard.blade.php`,
  `admin/dashboard.blade.php`.
- **Guest:** `welcome.blade.php` plus `guest/{about,services,manage-booking,contact,feedback,
  courier-feedback,terms}.blade.php`.

User feedback is delivered through session flash messages (`success` / validation errors).

---

## 8. Setup & installation

### Prerequisites
- PHP 8.2+, Composer, Node.js + npm, MySQL (XAMPP provides Apache + MySQL).

### Steps

```bash
# 1. Install PHP dependencies
composer install

# 2. Environment
copy .env.example .env        # Windows (use cp on *nix)
php artisan key:generate

# 3. Create the MySQL database named "citylink", then run migrations
php artisan migrate

# 4. (Optional) Seed demo data
php artisan db:seed

# 5. Frontend assets
npm install
npm run build      # or: npm run dev
```

The app is served (under XAMPP) at **http://localhost/citylink/public**.

> `composer setup` runs install + key:generate + migrate + npm build in one step.
> `composer dev` runs the server, queue listener, log tailer (Pail), and Vite together.

### Demo accounts (after `db:seed`)
From [DatabaseSeeder.php](database/seeders/DatabaseSeeder.php) — all use password **`password`**:

| Role | Email |
|------|-------|
| Admin | `admin@citylink.test` |
| Passenger | `passenger@citylink.test` |
| Driver | `driver@citylink.test` |

The seeder also creates a sample vehicle (Toyota Corolla, `CL-102-LA`), one assigned ride,
a payment, a maintenance record, and a complaint.

---

## 9. Testing

- Test framework: **PHPUnit 11** (configured in [phpunit.xml](phpunit.xml)).
- Run tests with: `php artisan test` or `composer test`.
- Tests live under [tests/](tests/).

---

## 10. Security notes & observations

The following are characteristics worth noting for production hardening:

- **Debug mode is on** (`APP_DEBUG=true`, `APP_ENV=local`) — disable before deployment.
- **Empty DB password** (`root` / no password) — local XAMPP default; set credentials for prod.
- Passwords are correctly hashed via Eloquent's `hashed` cast and `Hash::make`.
- Role authorization is centralised in `CheckRole`, and drivers are restricted to their own
  rides — good. Consider Laravel Policies/Gates if authorization grows more granular.
- Guest feedback/contact forms validate input but **do not persist** submissions; wire them to
  a table or notification if a record is required.
- Sessions and cache use the file driver; for scale, switch to database/Redis.

---

## 11. Project structure (key paths)

```
citylink/
├── app/
│   ├── Http/
│   │   ├── Controllers/   # Auth, Guest, Passenger, Driver, Admin
│   │   └── Middleware/CheckRole.php
│   ├── Models/            # User, DriverProfile, Vehicle, Ride, Payment,
│   │                      #   MaintenanceRecord, Complaint
│   └── Providers/AppServiceProvider.php
├── bootstrap/app.php      # app config + middleware aliases
├── config/                # framework config
├── database/
│   ├── migrations/        # users + citylink_transport_tables
│   ├── seeders/DatabaseSeeder.php
│   └── factories/UserFactory.php
├── resources/views/       # Blade templates
├── routes/web.php         # all application routes
├── public/                # web root (entry: index.php)
└── .env                   # environment configuration
```

---

*Generated for the CityLink project — Laravel 12 urban transport management system.*
