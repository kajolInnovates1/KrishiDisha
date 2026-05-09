# KrishiDisha

A PHP and MySQL agricultural knowledge system for crop intelligence, disease information, nutrition recommendation, and expert consultation.

## Setup Instructions

1. Install XAMPP (Apache, MySQL, PHP).
2. Copy the `KrishiDisha Project` folder into `C:\xampp\htdocs\krishidisha`.
3. Start Apache and MySQL from XAMPP Control Panel.
4. Open `phpMyAdmin` at `http://localhost/phpmyadmin`.
5. Create a new database named `krishidisha` or run the SQL script directly.
6. Import `database.sql` into the `krishidisha` database.
7. Update `db.php` if your MySQL credentials differ.
8. Open the app in a browser: `http://localhost/krishidisha/index.php`.

## Default accounts

- Admin: `admin@example.com` / `admin123`
- User: `user@example.com` / `user123`

## Included pages

- `index.php`
- `login.php`
- `register.php`
- `logout.php`
- `crop.php`
- `consultation.php`
- `profit.php`
- `admin/index.php`
- `admin/crops.php`
- `admin/diseases.php`
- `admin/consultations.php`

## Notes

- Use the admin panel to manage crops, diseases, and consultation replies.
- The system supports crop search by region, soil type, season, and vitamin.
