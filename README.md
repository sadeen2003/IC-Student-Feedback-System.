# YIC Student Feedback System

A PHP and MySQL web application for YIC students to submit and track feedback, and for administrators to review feedback, update its status, and respond.

## Requirements
- PHP 8.0+ with PDO MySQL enabled
- MySQL 5.7+ or MariaDB
- Laragon, XAMPP, or another local PHP/MySQL environment
- A modern web browser

## Installation (Laragon)
1. Extract the project folder `YIC_Student_Feedback_System_PHP` into Laragon's `www` directory.
2. Start **Apache** and **MySQL** from Laragon.
3. Check `config.php`. The default local settings are host `127.0.0.1`, database `yic_feedback`, username `root`, and an empty password. Change these values if your MySQL setup differs.
4. Open `http://localhost/YIC_Student_Feedback_System_PHP/setup.php` once. The setup script creates the database and required tables, adds 15 demonstration student IDs, creates 10 demo student accounts, creates 10 sample feedback records, and creates/updates the administrator account. It can be run again safely for these demo records.
5. Open `http://localhost/YIC_Student_Feedback_System_PHP/`.
6. After setup succeeds, delete or restrict access to `setup.php` before deploying the application.

## Demo administrator
- Student ID: `ADMIN`
- Email: `admin@yic.edu.sa`
- Password: `YICAdmin@2026`

## Demo student accounts
- Student IDs: `20231234`, `20231235`, `20231236`, `20231237`, `20231238`, `20241001`, `20241002`, `20241003`, `20241004`, `20241005`
- Password for all seeded demo student accounts: `Student@2026`

## Student registration
Registration checks the entered Student ID against the `student_registry` table. The IDs inserted by `setup.php` are **demo/test IDs only**. Replace them with authorized YIC student records before real use. This local registry check is not a live connection to the college's student information system.

## Main features
- Student registration and login/logout
- Student and administrator role checks
- Student feedback submission, editing, deletion, and history
- Administrator feedback review and status/response updates
- Summary report with rating and status statistics
- PDO database access and prepared SQL statements
- Server-side input validation and HTML output escaping
- CSRF tokens on state-changing forms
- Responsive CSS layout and JavaScript search/filter interactions

## Database
The database is named `yic_feedback`. The included SQL seed file creates at least 10 records in each table (15 registry records, 11 user accounts including the administrator, and 10 feedback records). It includes:
- `student_registry` — allowed student IDs
- `users` — student and administrator accounts
- `feedback` — submitted feedback and administrator responses

You can also create the schema by importing `database_schema.sql` using phpMyAdmin or the MySQL command line.

## Project structure
- `actions.php` — handles registration, login, feedback CRUD, and admin review actions
- `config.php` — PDO database connection
- `setup.php` — creates the database tables and demo data
- `assets/style.css` — responsive styling
- `assets/app.js` — search/filter and form interactions
- `includes/functions.php` — authentication, output escaping, CSRF, flash messages, and shared helpers
- `includes/header.php`, `includes/footer.php` — shared page layout
- `database_schema.sql` — database schema and sample records

## Security notes
- Passwords are stored using PHP `password_hash()` and checked using `password_verify()`.
- SQL operations use PDO prepared statements.
- User-controlled values are escaped before HTML output.
- POST requests validate session-based CSRF tokens.
- Session IDs are regenerated after login; session cookies use HttpOnly and SameSite=Lax.
- Use HTTPS and replace demo credentials/data before any real deployment. Remove `setup.php` after initialization.
