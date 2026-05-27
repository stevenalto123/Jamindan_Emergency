# Emergency Response Community Platform
## Municipality of Jamindan
### IT 10 – Information Assurance and Security 1

---

## SETUP INSTRUCTIONS

### Requirements
- XAMPP (Apache + MySQL + PHP 8.0+)
- Browser (Chrome / Firefox)

---

### Step 1: Import the Database

1. Open **phpMyAdmin** → `http://localhost/phpmyadmin`
2. Click **"New"** → Create database: `jamindan_emergency`
3. Click the database → **Import** tab
4. Upload `database.sql` → Click **Go**

---

### Step 2: Configure Database Connection

Edit `includes/config.php`:
```php
define('DB_USER', 'root');   // your MySQL username
define('DB_PASS', '');        // your MySQL password (blank for XAMPP default)
```

---

### Step 3: Copy to XAMPP

Copy the entire `emergency_jamindan` folder to:
```
C:\xampp\htdocs\emergency_jamindan\
```

---

### Step 4: Open in Browser

```
http://localhost/emergency_jamindan/
```

---

## DEFAULT DEMO CREDENTIALS

| Role  | Email                      | Password   |
|-------|----------------------------|------------|
| Admin | admin@jamindan.gov.ph      | password   |
| User  | juan@gmail.com             | password   |

---

## PROJECT STRUCTURE

```
emergency_jamindan/
├── index.php               ← Login page (entry point)
├── logout.php              ← Logout handler
├── database.sql            ← Database setup
│
├── includes/
│   ├── config.php          ← DB connection (PDO)
│   ├── auth.php            ← Login/Logout/Session/Logs
│   ├── admin_header.php    ← Admin sidebar layout
│   ├── admin_footer.php
│   ├── user_header.php     ← User nav layout
│   └── user_footer.php
│
├── admin/
│   ├── dashboard.php       ← Stats + recent activity
│   ├── users.php           ← Add / Edit / Delete Users
│   ├── incidents.php       ← Manage + update reports
│   └── logs.php            ← Activity logs
│
└── user/
    ├── dashboard.php       ← User home + notifications
    ├── report.php          ← Submit incident + GPS
    ├── my_reports.php      ← View own report status
    └── tips.php            ← Emergency tips
```

---

## SECURITY FEATURES IMPLEMENTED

### CIA Triad

#### Confidentiality
- ✅ **Password Hashing** — `password_hash($pw, PASSWORD_BCRYPT)` → stored as `$2y$10$...`
- ✅ **Role Restriction** — `requireAdmin()` blocks users from admin pages
- ✅ **HttpOnly Cookies** — JavaScript cannot steal session cookie

#### Integrity
- ✅ **SQL Injection Prevention** — All queries use PDO Prepared Statements with `?` placeholders
- ✅ **Input Validation** — Email format, password length, enum whitelisting
- ✅ **Input Sanitization** — `htmlspecialchars()` on all output
- ✅ **CSRF Tokens** — Forms include hidden CSRF token verified on submit

#### Availability
- ✅ **Session Management** — `session_start()` with `session_regenerate_id()` after login
- ✅ **Stable Login/Logout** — Session destroyed cleanly on logout
- ✅ **Graceful DB errors** — PDO exception caught, generic message shown

---

### AAA Framework

#### Authentication
- ✅ Login using **email + password**
- ✅ `password_verify()` used (timing-safe comparison)
- ✅ Invalid login returns generic error (no user enumeration)

#### Authorization
- ✅ `requireAdmin()` — redirects non-admins away from admin pages
- ✅ `requireLogin()` — redirects guests away from user pages
- ✅ Role stored in session: `$_SESSION['user_role']`

#### Accounting
- ✅ **Activity Logs table** — logs login, logout, failed login, report submission, user edits/deletes, status updates
- ✅ Admin can view all logs in `/admin/logs.php`

---

## DEMO SCENARIOS FOR TEACHER

### 1. Valid Login
- Go to `http://localhost/emergency_jamindan/`
- Enter: `juan@gmail.com` / `password`
- → Redirected to User Dashboard ✅

### 2. Invalid Login
- Enter wrong password
- → "Invalid email or password." error shown ✅
- → Failed attempt logged in activity_logs ✅

### 3. SQL Injection Test
In the email field, type: `' OR '1'='1`
- → "Invalid email format." (blocked by `filter_var` validation)
- Even if validation bypassed, PDO prepared statements prevent injection ✅

### 4. Role Restriction Test
- Login as normal user (`juan@gmail.com`)
- Try to access: `http://localhost/emergency_jamindan/admin/dashboard.php`
- → Redirected to user dashboard with "Access denied" ✅
- → Unauthorized attempt logged ✅

### 5. Add User
- Login as admin → User Management → Fill form → Submit ✅

### 6. Edit User
- Click ✏ Edit next to any user → Change name/role/password → Save ✅

### 7. Delete User
- Click 🗑 Delete → Confirm → User removed ✅

### 8. Password Hash in Database
- Go to phpMyAdmin → `jamindan_emergency` → `users` table
- Password column shows: `$2y$10$A8js82...` (bcrypt hash) ✅

### 9. Activity Logs
- Admin panel → Activity Logs
- See: login, logout, report submissions, edits, failed logins ✅

---

## DATABASE TABLES

### users
| Column     | Type         | Notes                    |
|------------|--------------|--------------------------|
| id         | INT PK AUTO  |                          |
| name       | VARCHAR(100) |                          |
| email      | VARCHAR(150) | UNIQUE                   |
| password   | VARCHAR(255) | bcrypt hash              |
| role       | ENUM         | 'admin' or 'user'        |
| created_at | DATETIME     |                          |

### incident_reports
| Column        | Type    | Notes                          |
|---------------|---------|--------------------------------|
| id            | INT PK  |                                |
| user_id       | INT FK  | References users.id            |
| incident_type | ENUM    | fire/flood/accident/crime/other|
| description   | TEXT    |                                |
| location      | VARCHAR |                                |
| status        | ENUM    | pending/responding/resolved    |
| created_at    | DATETIME|                                |

### activity_logs
| Column    | Type         | Notes              |
|-----------|--------------|--------------------|
| id        | INT PK       |                    |
| user_id   | INT FK NULL  | NULL for failed logins |
| activity  | VARCHAR(255) |                    |
| timestamp | DATETIME     |                    |
