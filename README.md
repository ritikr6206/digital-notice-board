# Department-Wise Digital Notice Board

A simple web application for managing and displaying college notices department-wise. Built with PHP and MySQL.

## Features

- **Public View**: Students can view notices filtered by Department and Category.
- **Admin Panel**: Secure login for admins to Create, Read, Update, and Delete (CRUD) notices.
- **Expiry System**: Notices automatically disappear from the public view after their expiry date.
- **Responsive Design**: Built with Bootstrap 5.

## Setup Instructions

### 1. Database Setup
1. Open your MySQL tool (e.g., phpMyAdmin).
2. Create a new database named `notice_board` (optional, the script handles it).
3. Import the `database.sql` file provided in this project.
   - This will create the tables: `departments`, `users`, `notices`.
   - It will also insert seed data.

### 2. Configuration
1. Open `db.php`.
2. Update the database credentials if necessary (Default: User `root`, Password ``).

### 3. Run the Application
1. Place the project folder in your server's root directory (e.g., `htdocs` in XAMPP).
2. Access the public page: `http://localhost/mini project/`
3. Access the admin panel: `http://localhost/mini project/login.php`

## Admin Credentials
- **Email**: `admin@example.com`
- **Password**: `Admin@123`

## Folder Structure
- `/admin` - Protected admin pages (Dashboard, Add/Edit/Delete Notice).
- `/css` - Custom styles.
- `/includes` - Shared header and footer.
- `index.php` - Public homepage.
- `notice.php` - Single notice view.
- `login.php` - Admin login.
- `db.php` - Database connection.
