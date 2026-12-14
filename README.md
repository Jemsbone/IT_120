# Kape Na! — Coffee Shop Management System

This guide explains how to run the application and access the **Customer**, **Admin**, and **Employee** portals.

---

## Prerequisites & Running with Docker (Recommended)

1. Ensure **Docker Desktop** (or Docker Engine + Docker Compose) is installed and running.
2. Copy `.env.example` to `.env` and set your `DB_PASSWORD` (and `APP_KEY` if needed):
   ```powershell
   copy .env.example .env
   ```
3. Build and start both containers (`kape_na_web` and `kape_na_db`):
   ```powershell
   docker compose up --build -d
   ```
   The container entrypoint automatically waits for PostgreSQL, runs `php artisan migrate --force`, and seeds the default admin account via `AdminSeeder`.
4. Verify the containers are running and healthy:
   ```powershell
   docker compose ps
   ```
   The app will be available at `http://localhost:8000`.

---

## Running Locally (Without Docker)

1. Ensure PostgreSQL is running and configured in `.env`:
   ```ini
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=coffee_shes
   DB_USERNAME=postgres
   DB_PASSWORD=your_postgres_password
   ```
2. Run migrations (and optional seeders):
   ```powershell
   php artisan migrate
   php artisan db:seed --class=AdminSeeder
   ```
3. Start the local development server:
   ```powershell
   php artisan serve
   ```
   The app will be available at `http://127.0.0.1:8000`.

---

## 1. Customer Access

- **Homepage:** `http://127.0.0.1:8000/`
- **Register:** `http://127.0.0.1:8000/register`
- **Login:** `http://127.0.0.1:8000/login`
- **Google Sign-In:** `http://127.0.0.1:8000/auth/google`
- **Email OTP Verification:** `http://127.0.0.1:8000/verify-email`

### Customer Portal Pages (after login)
- **Customer Home:** `/customer/home`
- **Menu:** `/menu` (or `/customer/cmenu`)
- **Cart:** `/cart` (or `/customer/cart`)
- **Orders:** `/orders`
- **Profile & Settings:** `/customer/profile`, `/customer/settings`

---

## 2. Admin Access

- **Admin Login:** `http://127.0.0.1:8000/adminlogin`

> **Note:** Public admin registration is disabled. Admin access is provisioned via `AdminSeeder`.

### Seeded Admin Account (`AdminSeeder`)
Run `php artisan db:seed --class=AdminSeeder` and log in with:

| Name | Email | Password |
| :--- | :--- | :--- |
| COFFEE ADMIN | `admin@gmail.com` | `password123` |

### Admin Portal Pages (after login)
- **Dashboard:** `/admin/dashboard`
- **Products:** `/admin/products`
- **Orders:** `/admin/orders`
- **Employees:** `/admin/employees` (Create employee: `/admin/employees/create`)
- **Customers / Users:** `/admin/users`
- **Admins:** `/admin/admins`
- **Messages:** `/admin/messages`

---

## 3. Employee Access

- **Employee Login:** `http://127.0.0.1:8000/employee/login`

> **Note:** Employees do not have a public registration page. Employee accounts must be created by an Admin at `/admin/employees/create`.

### Employee Portal Pages (after login)
- **Dashboard (Orders):** `/employee/dashboard`
- **Messages:** `/employee/messages`

---

## 4. Docker Verification & Evidence Commands (PowerShell)

Make sure **Docker Desktop** is running and you are inside `IT120/`:

```powershell
cd D:\College_folder\BSIT4_CSU\IT_120\IT120_FinalProject\IT120
```

### 1. Docker Installation & Image Build
```powershell
docker --version
docker compose version
docker build -t kape-na-web:1.0 .
docker images
```

### 2. Running Containers & Port Mapping
```powershell
docker compose up --build -d
docker compose ps
docker ps
docker ps -a
```
Then open `http://localhost:8000` in your browser.

### 3. Volume Management & Data Persistence
```powershell
docker volume ls
docker volume inspect kape_na_postgres_data
docker compose down
docker compose up -d
docker compose ps
```

### 4. Container Logs & Inspection
```powershell
docker logs kape_na_web --tail 30
docker inspect -f "Image: {{.Config.Image}} | Status: {{.State.Status}} | Health: {{.State.Health.Status}}" kape_na_web
docker inspect -f "Ports: {{json .NetworkSettings.Ports}}" kape_na_web
docker inspect -f "Mounts: {{range .Mounts}}{{.Name}} -> {{.Destination}}{{end}}" kape_na_db
```

### 5. Container Lifecycle Management
```powershell
docker stop kape_na_web
docker ps -a
docker start kape_na_web
docker ps
docker run -d --name kape_na_test -p 8001:8000 kape-na-web:1.0
docker stop kape_na_test
docker rm kape_na_test
```

### 6. Inter-Container Networking & Database Communication
```powershell
docker network inspect kape_na_net
docker compose exec db psql -U postgres -d coffee_IT120 -c "SELECT admin_id, admin_name, admin_email FROM coffee_shop_admin LIMIT 5;"
```

### 7. Automated Test Suite
```powershell
docker compose exec web php artisan test
```
