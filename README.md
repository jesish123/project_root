# Event Management System

A web-based application for managing events, allowing users to browse, register for events, and administrators to create and manage them.

## Login Credentials

### Default Administrator
- **Username/Email**: `admin` (or `admin@eventmanager.com`)
- **Password**: `@admin11@` (Check `config/db.php` for database specific credentials)

### User Access
- Users can register for a new account via the [Registration Page] and login to their account via login credentials to register for event.

---

## Setup Instructions

### Prerequisites
- **XAMPP** (or any LAMP/WAMP stack with PHP 8.0+ and MySQL)
- **Composer** (for dependency management)

### Step 1: Clone and Move
Place the project folder into your server's root directory (e.g., `C:/xampp/htdocs/project_root`).

### Step 2: Database Configuration
1. Open your MySQL management tool (like phpMyAdmin).
2. Create a new database (e.g., `event_management`)  
3. Update the credentials in [config/db.php](file:///c:/xampp/htdocs/project_root/config/db.php):
   ```php
   $database = "your_db_name";
   $username = "your_username";
   $password = "your_password";
   ```

### Step 3: Install Dependencies
Open a terminal in the project root and run:
```bash
composer install
```

---

##  Features Implemented

- **User Authentication**: Secure Login and Registration systems.
- **Event Catalog**: Browse upcoming events with search functionality.
- **Event Management**: Create, Edit, and Delete events (Admin/Creator).
- **Registration System**: Users can register and unregister for events.
- **Dashboard**: personalized view for users to see their registered and created events.
- **Responsive Design**: Modern UI with dark theme support.
- **Security**: CSRF protection and password hashing.
- **Templating**: Powered by Twig for clean separation of logic and presentation.

---

##  Known Issues

- **Database Schema**: No automated SQL migration script is provided; the database must be manually created based on the code's requirements.
- **Admin Setup**: The initial admin user must be manually added to the `users` table with the role `admin`.
- **Search Logic**: Search is currently limited to event title and description.
