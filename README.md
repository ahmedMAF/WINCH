# WINCH — Transport Order Assignment System

A Laravel 12 + Vue 3 system for assigning transport orders to the nearest available driver, built with Domain-Driven Design.

---

## Quick Start

**Requirements:** PHP 8.2+, Composer, Node 18+, MySQL (XAMPP / WAMP / standalone)

```bash
# 1. Clone and install
git clone <repo-url> winch && cd winch
composer install
npm install

# 2. Configure environment
cp .env.example .env
php artisan key:generate

# 3. Create the database in MySQL first
# mysql -u root -e "CREATE DATABASE winch CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 4. Run migrations and seed sample data
php artisan migrate --seed

# 5. Build frontend
npm run build

# 6. Start
php artisan serve
# → http://localhost:8000   (Vue dispatch dashboard)
# → http://localhost:8000/api/orders/active   (API)
```

> **XAMPP users:** make sure the MySQL service is running in the XAMPP Control Panel before step 4.

---

## Database Choice: MySQL

**Why MySQL over PostgreSQL:**

MySQL (via XAMPP/MariaDB) is the most common dev environment on Windows, which is where this project runs. MariaDB 10.4 (bundled with XAMPP) is fully compatible with the application — migrations, index types, and transaction semantics all behave identically.

Both databases support the features this system needs:
- Row-level `SELECT … FOR UPDATE` locking for concurrency control
- Composite and partial-style indexes on `(driver_id, status)` and `status`
- `ST_Distance_Sphere()` for future SQL-level geo queries (MySQL 5.7+)

In production, either MySQL or PostgreSQL would work. PostgreSQL has stronger support for geospatial queries via PostGIS (`earth_distance`, `ST_DWithin`), which would be the natural migration path when the driver fleet grows into the tens of thousands and PHP-level distance sorting becomes a bottleneck. The `DriverServiceContract` interface hides this implementation detail — switching the database and the distance strategy would not touch any calling code.

---

## API Reference

### `POST /api/orders/{id}/assign`
Assigns the order to the nearest available driver (available + no active order).

| Status | Meaning |
|--------|---------|
| `200`  | Assigned successfully — returns order with nested driver |
| `404`  | Order not found |
| `409`  | Order already assigned |
| `422`  | No available driver found near pickup location |

```json
{
  "message": "Order assigned successfully.",
  "data": {
    "id": 1,
    "customer_name": "Ahmad Al-Rashid",
    "status": "assigned",
    "status_label": "Assigned",
    "assigned_at": "2026-05-21T12:23:12+00:00",
    "driver": { "id": 3, "name": "Ali Hassan", "latitude": 24.7136, "longitude": 46.6753 }
  }
}
```

### `GET /api/orders/active`
Paginated list of active orders (pending + assigned + in_progress). Used by the Vue dashboard.

### `GET /api/drivers/{id}/orders`
A driver's order history with pagination and optional status filter.

| Query Param | Type    | Values |
|-------------|---------|--------|
| `status`    | string  | `pending` `assigned` `in_progress` `completed` `cancelled` |
| `per_page`  | integer | 1–100 (default: 15) |

```bash
# Examples
curl http://localhost:8000/api/orders/active
curl -X POST http://localhost:8000/api/orders/1/assign
curl "http://localhost:8000/api/drivers/1/orders?status=assigned&per_page=10"
```

---

## Architecture

### Folder Structure

```
src/
├── Domain/
│   ├── Driver/
│   │   ├── Actions/             FindNearestAvailableDriverAction
│   │   ├── Contracts/           DriverServiceContract  ← domain boundary
│   │   ├── Services/            DriverService
│   │   ├── DataTransferObjects/ DriverLocationDTO
│   │   ├── Enums/               DriverStatus
│   │   ├── Exceptions/          DriverNotFoundException
│   │   ├── Models/
│   │   │   ├── Entities/        Driver (Eloquent model)
│   │   │   └── Scopes/          AvailableDriverScope
│   │   └── Providers/           DriverServiceProvider
│   └── Order/
│       ├── Actions/             AssignOrderAction, GetDriverOrdersAction
│       ├── Contracts/           OrderServiceContract  ← domain boundary
│       ├── Services/            OrderService
│       ├── DataTransferObjects/ OrderFilterDTO
│       ├── Enums/               OrderStatus
│       ├── Exceptions/          OrderNotFoundException, OrderAlreadyAssignedException,
│       │                        NoAvailableDriverException
│       ├── Models/
│       │   ├── Entities/        Order (Eloquent model)
│       │   └── Scopes/          ActiveOrderScope
│       ├── Observers/           OrderObserver
│       └── Providers/           OrderServiceProvider
└── Presentation/
    └── Api/
        ├── Controllers/         OrderController, DriverController, ActiveOrdersController
        ├── Requests/            GetDriverOrdersRequest
        ├── Resources/           OrderResource, DriverResource
        ├── Routes/              api.php
        ├── Views/               dashboard.blade.php
        └── Providers/           ApiServiceProvider
```

### Key Architectural Invariants

1. **No business logic in Controllers.** Controllers resolve injected contracts, delegate, and return the response.
2. **Services are never instantiated directly.** Every `Service` has a matching `Contract` (interface). The IoC container always injects the contract — the concrete class is wired in the domain `ServiceProvider`.
3. **Domains communicate only via Contracts.** `AssignOrderAction` (Order domain) depends on `DriverServiceContract`, never on `DriverService` or any concrete Driver class. This makes each domain independently testable and swappable.

### Concurrency & Double-Assignment Prevention

`AssignOrderAction` uses two-phase pessimistic locking inside a single DB transaction:

```
BEGIN TRANSACTION
  SELECT * FROM orders  WHERE id = ? FOR UPDATE   ← lock the order row
  -- reject immediately if status ≠ pending (409)
  SELECT * FROM drivers WHERE id = ? FOR UPDATE   ← lock the chosen driver
  -- re-validate driver still free after lock
  UPDATE orders SET status = 'assigned', driver_id = ?
COMMIT
```

Phase 1 prevents two concurrent requests from assigning the same order.
Phase 2 prevents two simultaneous orders from racing for the same driver.

### Geographic Distance: Haversine in PHP

`FindNearestAvailableDriverAction` fetches all available drivers with no active order and ranks them by Haversine distance computed in PHP.

**Trade-off:** Correct at any scale, but performs a full scan of the available-driver pool. Acceptable for fleets of a few hundred drivers. Production upgrade path: replace with a SQL bounding-box pre-filter + `ST_Distance_Sphere()` (MySQL) or `earth_distance()` (PostgreSQL). The interface (`DriverServiceContract::findNearestAvailable`) does not change — only the `DriverService` implementation.

### Order Status Flow

```
pending ──► assigned ──► in_progress ──► completed
                    ╲
                     ──────────────────► cancelled
```

---

## What I Would Add With More Time

- **Tests:** Feature test for concurrent `POST /assign` (two simultaneous requests, one order) to prove locking prevents double-assignment. Unit test for the Haversine calculation against known coordinates.
- **Real-time UI:** Laravel Reverb + Vue SSE — dispatch screen updates live when order status changes without polling.
- **SQL-level geo queries:** Replace PHP Haversine sort with `ST_Distance_Sphere()` inside a bounding-box `WHERE` clause for large driver fleets.
- **Queue-based assignment:** Move `AssignOrderAction` into a `ShouldBeUnique` queued job — eliminates DB locking by serializing assignment per order at the queue level, better under very high write concurrency.
- **Driver location tracking:** WebSocket or polling endpoint for drivers to push their live lat/lng with a composite index on `(is_available, latitude, longitude)`.
