# MCA Department Website

A complete MCA (Master of Computer Applications) Department website built with PHP, MySQL, HTML, CSS, and Bootstrap. Suitable for free hosting on InfinityFree or 000webhost.

## Features

- **Home Page** – HOD message, vision & mission, announcements, quick links
- **About Department** – Program info, history, infrastructure, labs, achievements
- **Faculty** – Faculty list with qualifications, experience, subjects, email
- **Courses & Syllabus** – Semester-wise syllabus, electives, PDF download
- **Academic Calendar** – Semester schedule, exam dates, holidays
- **Student Resources** – Notes, question papers, lab manuals, placement materials
- **Student Login** – View resources, download, attendance, internal marks, profile
- **Admin Login** – Manage faculty, upload resources, announcements, students, syllabus, calendar, placements, gallery
- **Placement Page** – Companies, statistics, alumni
- **Gallery** – Events, workshops, seminars
- **Contact** – Address, map, email, phone, contact form

## Tech Stack

- **Frontend:** HTML5, CSS3, Bootstrap 5
- **Backend:** PHP 7.4+
- **Database:** MySQL 5.7+
- **Hosting:** InfinityFree / 000webhost (free)

## Installation

### Local (XAMPP)

1. Copy the project to `C:\xampp\htdocs\website1`
2. Start Apache and MySQL in XAMPP
3. Open `http://localhost/website1/install.php` in browser
4. Delete `install.php` after setup
5. **Default Admin:** username `admin`, password `admin123`

### Manual Database Setup

1. Create database `mca_department` in phpMyAdmin
2. Import `database.sql`
3. Run this in PHP to create admin:
   ```php
   $p = password_hash('admin123', PASSWORD_DEFAULT);
   // INSERT INTO admins (username, password, email) VALUES ('admin', $p, 'admin@mca.edu');
   ```

### Free Hosting (InfinityFree / 000webhost)

1. Create account and add new website
2. Upload all files via FTP or File Manager
3. Create MySQL database in control panel
4. Edit `config.php` with your DB_HOST, DB_NAME, DB_USER, DB_PASS
5. Update `BASE_URL` in config.php to your domain
6. Run install.php or import database.sql
7. Set `uploads/` folder permissions to 755

## Configuration

Edit `config.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'mca_department');
define('DB_USER', 'root');
define('DB_PASS', '');
define('BASE_URL', 'http://yoursite.com/');
```

## File Structure

```
website1/
├── admin/           # Admin panel
├── student/         # Student login & dashboard
├── includes/        # Header, footer
├── assets/          # CSS, JS
├── uploads/         # Uploaded files
├── config.php
├── database.sql
├── install.php
└── index.php, about.php, faculty.php, etc.
```

## Student Accounts

Admin adds students from Admin → Manage Students. Default password: `student123` (students can change in profile).

## License

Free to use for educational purposes.
