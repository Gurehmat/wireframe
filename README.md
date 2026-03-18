# VentureHub - MVCC Portal

## Project Setup

### 1. Database Setup
```bash
mysql -u root -p
CREATE DATABASE mvcc_portal;
USE mvcc_portal;
SOURCE /path/to/database/schema.sql;
```

Or import `database/schema.sql` via phpMyAdmin.

### 2. Configuration
Edit `config/db.php` with your database credentials:
```php
$db_host = 'localhost';
$db_name = 'mvcc_portal';
$db_user = 'root';
$db_pass = '';
```

### 3. Local Server
Use PHP's built-in server:
```bash
php -S localhost:8000
```

Then visit: `http://localhost:8000/`

### 4. Admin Login
- **URL:** `http://localhost:8000/pages/admin/login.php`
- **Username:** `admin`
- **Password:** `admin123`

## Project Structure

```
wireframe/
├── index.php                    # Home page
├── plan.html                    # Development plan document
├── config/
│   └── db.php                   # Database connection (PDO)
├── database/
│   └── schema.sql              # Database schema + sample data
├── includes/
│   ├── header.php              # Shared navigation header
│   └── footer.php              # Shared footer
├── pages/
│   ├── members/                # Vertical Slice #1: Member Registration
│   │   ├── index.html          # Registration page
│   │   ├── register.php        # Registration endpoint
│   │   └── validate-email.php  # Email validation endpoint (AJAX)
│   │
│   ├── events/                 # Vertical Slice #2: Events Management
│   │   ├── index.html          # Events display page
│   │   ├── admin.php           # Admin CRUD panel
│   │   └── events-api.php      # Events API endpoint
│   │
│   ├── partners-exec/          # Vertical Slice #3: Partners & Executives
│   │   ├── index.html          # Team & partners display
│   │   ├── admin.php           # Admin management panel
│   │   └── team-api.php        # Partners/executives API
│   │
│   └── admin/                  # Vertical Slice #4: Authentication
│       ├── login.php           # Admin login page
│       ├── logout.php          # Admin logout handler
│       └── auth.php            # Authentication utilities
│
└── assets/
    ├── css/
    │   └── style.css           # Global styles (included in header.php)
    ├── js/
    │   ├── register.js         # Member registration form handler
    │   ├── events.js           # Events display handler
    │   ├── events-admin.js     # Events admin CRUD handler
    │   ├── team.js             # Partners/executives display
    │   └── team-admin.js       # Partners/executives admin handler
    └── img/
        └── (placeholder for images)
```

## Features Implemented

### ✅ Vertical Slice #1: Member Registration
- Registration form with validation
- AJAX email availability check
- Form error/success feedback
- Direct database insert

### ✅ Vertical Slice #2: Events Management
- Display all events with date/time/location
- Admin panel for CRUD events
- AJAX operations (no page reload on create/edit/delete)
- User feedback notifications

### ✅ Vertical Slice #3: Partners & Executives
- Public display of partners and exec team
- Admin management panel for both
- Database-driven content

### ✅ Vertical Slice #4: Admin Authentication
- Secure login with password hashing
- Session management
- Logout functionality
- Access control foundation

### ✅ Shared Components
- Bootstrap 5 responsive layout
- MVCC branding (maroon #7a003c, gold #fdbf57)
- Shared header and footer
- Consistent styling across all pages

## Tech Stack
- **Frontend:** HTML5, CSS3, Bootstrap 5, Vanilla JavaScript
- **Backend:** PHP 7.4+
- **Database:** MySQL 5.7+
- **Async:** Fetch API (AJAX)
- **No:** React, TypeScript, npm, build tools

## Database Tables
- `members` — Registered club members
- `events` — Club events
- `partners` — Partner organizations
- `executives` — Club leadership team
- `admins` — Admin credentials

## API Endpoints

### Members
- `POST /pages/members/register.php` — Register new member
- `POST /pages/members/validate-email.php` — Check email availability (AJAX)

### Events
- `GET /pages/events/events-api.php` — Get all events
- `POST /pages/events/events-api.php` — Create event
- `PUT /pages/events/events-api.php` — Update event
- `DELETE /pages/events/events-api.php` — Delete event

### Team
- `GET /pages/partners-exec/team-api.php?action=get{Executives|Partners}` — Get data
- `GET /pages/partners-exec/team-api.php?action=get{Executive|Partner}&id=X` — Get by ID
- `POST /pages/partners-exec/team-api.php` — Create/Update/Delete (action in POST body)

## Security Notes
- All database queries use prepared statements (parameterized)
- Admin passwords hashed with `password_hash()` (bcrypt)
- Session-based authentication
- CSRF protection to be added in future increments

## Next Steps
1. Client feedback integration
2. Add CSRF tokens to forms
3. Implement file upload for images
4. Add email verification for new members
5. Analytics dashboard
6. Export/reporting features

## Team
- **Member 1:** Registration system
- **Member 2:** Events management
- **Member 3:** Partners & executives
- **Member 4:** Admin authentication
