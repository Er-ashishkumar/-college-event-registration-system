# College Event Registration System

A PHP + MySQL web application that lets students browse and register for college events, with a password-protected admin panel for managing events and viewing registrations.

---

## Features

- View all upcoming college events
- Students can register for events (duplicate registration is prevented automatically)
- Registration closes automatically once an event's date has passed
- Admin panel protected by password
- Admin can add new events
- Admin can view, search, and export all registrations to CSV
- Responsive design for mobile and desktop

---

## Tech Stack

| Layer    | Technology     |
|----------|----------------|
| Frontend | HTML, CSS      |
| Backend  | PHP 7.4+       |
| Database | MySQL          |
| Server   | Apache (XAMPP) |

---

## Setup Instructions

### 1. Requirements
- XAMPP (or any Apache + PHP + MySQL stack)
- PHP 7.4 or higher

### 2. Clone / Download
```bash
git clone https://github.com/YOUR_USERNAME/college_event_system.git
```
Place the folder inside `htdocs/` (for XAMPP).

### 3. Set up the database
Open phpMyAdmin or run in MySQL CLI:
```bash
mysql -u root -p < schema.sql
```

### 4. Configure the database connection
```bash
cp db.example.php db.php
```
Open `db.php` and fill in your MySQL username and password.

### 5. Add a background image (optional)
Place your background image at:
```
images/background.jpg
```
If you skip this, the page will have a plain white background.

### 6. Run the app
Open your browser:
```
http://localhost/college_event_system/
```

---

## Admin Access

Go to `admin_login.php` and enter the admin password.

> **Important:** Change the default password (`DBMS`) in `admin_login.php` and `admin_auth.php` before deploying to any real server.

---

## Project Structure

```
college_event_system/
├── index.php                     # Home — lists all upcoming events
├── register.php                  # Student registration form
├── insert_registration.php       # Handles registration form submission
├── admin_login.php               # Admin login page
├── admin_auth.php                # Shared admin authentication (include in admin pages)
├── admin_add_event.php           # Admin — add a new event
├── admin_view_registrations.php  # Admin — view, search, and export registrations
├── logout.php                    # Destroys admin session
├── style.css                     # All styles
├── db.example.php                # DB config template (safe to commit)
├── db.php                        # DB config with credentials (gitignored — do NOT commit)
├── schema.sql                    # Database schema + sample data
├── images/                       # Background image folder (gitignored)
└── .gitignore
```

---

## Developed By

**Ashish Kumar**  
&copy; 2025 College Event Registration System
