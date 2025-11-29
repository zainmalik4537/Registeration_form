# User Registration Form

A simple PHP-based user registration system with MySQL database integration.

## Features

- User registration with form validation
- Password hashing for security
- Email duplicate prevention
- Responsive design
- Success/error message display

## Requirements

- XAMPP (Apache + MySQL + PHP)
- Web browser

## Installation

1. Clone the repository:
```bash
git clone https://github.com/zainmalik4537/Registeration_form.git
```

2. Move files to XAMPP htdocs directory

3. Start Apache and MySQL in XAMPP

4. Create database:
```sql
CREATE DATABASE user_registration;
USE user_registration;

CREATE TABLE users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## Usage

1. Access `http://localhost/registration_form/index.php`
2. Fill out the registration form
3. Submit to create a new user account

## Files

- `index.php` - Main registration form
- `register.php` - Form processing logic
- `database.php` - Database connection
- `style.css` - Styling