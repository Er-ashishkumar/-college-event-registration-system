# 🎓 College Event Registration System

A PHP + MySQL web application that allows students to browse and register for college events, with an admin panel for managing events and viewing registrations.

---

## ✨ Features

- 📅 View all upcoming college events with registration counts
- 📝 Students can register for events (duplicate registration prevented)
- 🔒 Admin panel protected by password
- ➕ Admin can add new events
- 👀 Admin can view and search all registrations
- ⬇️ Export registrations to CSV
- 🚫 Registration auto-closes after the event date passes
- 📱 Responsive design for mobile and desktop

---

## 🛠️ Tech Stack

| Layer    | Technology        |
|----------|-------------------|
| Frontend | HTML, CSS         |
| Backend  | PHP               |
| Database | MySQL             |
| Server   | Apache (XAMPP)    |

---

## ⚙️ Setup Instructions

### 1. Requirements
- XAMPP (or any Apache + PHP + MySQL stack)
- PHP 7.4+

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

### 4. Configure DB connection
```bash
cp db.example.php db.php
```
Edit `db.php` with your MySQL username and password.

### 5. Run
Open your browser and go to:
```
http://localhost/college_event_system/
```

---

## 🔐 Admin Access

Go to `admin_login.php` and enter the admin password.

> ⚠️ Change the default password in `admin_login.php` and `admin_auth.php` before deploying.

---

## 📁 Project Structure

```
college_event_system/
├── index.php                     # Home — lists all events
├── register.php                  # Student registration form
├── insert_registration.php       # Handles form submission
├── admin_login.php               # Admin login page
├── admin_auth.php                # Shared admin auth logic
├── admin_add_event.php           # Admin — add new event
├── admin_view_registrations.php  # Admin — view/search/export registrations
├── logout.php                    # Destroys admin session
├── style.css                     # All styles
├── db.example.php                # DB config template (commit this)
├── db.php                        # DB config with credentials (DO NOT commit)
├── schema.sql                    # Database schema + sample data
└── .gitignore
```

---

## 👨‍💻 Developed By

**Ashish Kumar**  
© 2025 College Event Registration System
