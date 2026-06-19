# College Event Registration System

This is a PHP and MySQL based project where students can see upcoming college events and register for them. There's also an admin section where you can add events and check who has registered.

I made this as part of my DBMS course project.

---

## What it does

- Shows all upcoming events on the home page
- Students can fill a form to register for any event
- If someone already registered with the same UID, it won't let them register again
- Once an event's date is passed, registration gets closed automatically
- Admin can log in with a password to access the panel
- Admin can add new events
- Admin can view all registrations, search by name or UID, and download the list as CSV

---

## Tech Used

- PHP
- MySQL
- HTML & CSS
- Apache (XAMPP)

---

## How to Run

### Requirements
- XAMPP installed on your system
- PHP 7.4 or above

### Steps

1. Clone or download this repo and put the folder inside `htdocs/`

2. Import the database:
   - Open phpMyAdmin
   - Run the `schema.sql` file
   - Or use MySQL CLI: `mysql -u root -p < schema.sql`

3. Set up database connection:
   - Copy `db.example.php` and rename it to `db.php`
   - Open `db.php` and enter your MySQL username and password

4. (Optional) Add a background image at `images/background.jpg`

5. Open browser and go to:
   ```
   http://localhost/college_event_registration_system/
   ```

---

## Admin Panel

Go to `admin_login.php` and enter the password to access the admin panel.

> Note: The default password is `DBMS`. Please change it in `admin_login.php` and `admin_auth.php` before putting this on any real server.

---

## File Structure

```
college_event_registration_system/
├── index.php                     # Home page - shows all events
├── register.php                  # Registration form for students
├── insert_registration.php       # Processes the registration form
├── admin_login.php               # Admin login
├── admin_auth.php                # Checks if admin is logged in
├── admin_add_event.php           # Page to add a new event
├── admin_view_registrations.php  # View and search all registrations
├── logout.php                    # Logs out the admin
├── style.css                     # Styling for all pages
├── db.example.php                # Sample DB config (safe to share)
├── db.php                        # Actual DB config (not uploaded to GitHub)
├── schema.sql                    # SQL file to create tables
├── images/                       # Folder for background image
└── .gitignore
```

---

**Developed by Ashish Kumar**  
&copy; 2025 College Event Registration System
