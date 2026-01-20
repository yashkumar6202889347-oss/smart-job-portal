# Smart Job Portal

A full-stack Job Portal web application built with PHP and MySQL.

## Features

### User Module
- Registration & Login (Password Hashing)
- Profile management
- Browse job listings with search functionality
- Apply for jobs
- Track application status

### Admin Module
- Secure Admin login
- Dashboard with statistics
- CRUD for Job Listings (Add, View, Delete)
- Manage users and view applications

### Common Features
- Responsive design for mobile and desktop
- Secure session-based authentication
- Form validation (PHP)
- Clean and modern UI with CSS3

## Setup Instructions

1. **Clone the project** into your XAMPP `htdocs` or LAMP `var/www/html` directory.
2. **Database Setup**:
   - Open PHPMyAdmin.
   - Create a new database named `job_portal`.
   - Import the `database.sql` file provided in the root directory.
3. **Configuration**:
   - Check `config/db.php` and update the database credentials if necessary.
4. **Run the application**:
   - Start Apache and MySQL in XAMPP.
   - Navigate to `http://localhost/job-portal` in your browser.
