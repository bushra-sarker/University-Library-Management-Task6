# University Library Management System: Task 6

## Project Overview

A PHP and MySQL-based University Library Management Web Application developed for CSE303 Lab.

The application provides user authentication and database connectivity, allowing registered users to securely access and manage library book records through basic CRUD (Create, Read, Update, Delete) operations.

## Required Features

1. **User Registration:** Users can create accounts using a username, email, and password.
2. **User Login:** Registered users can securely log in using their username or email and password.
3. **Book Management:** Authenticated users can access the book management interface.
4. **CRUD Operations:**
   - **Create:** Add new book records.
   - **Read:** View existing book records.
   - **Update:** Edit existing book information.
   - **Delete:** Remove book records from the database.

## Technologies Used

- **Frontend:** HTML, CSS
- **Backend:** PHP
- **Database:** MySQL
- **Database Connectivity:** MySQLi (Object-Oriented)
- **Local Development Environment:** XAMPP
- **Code Editor:** Visual Studio Code

## Project Structure

```text
University-Library-Management-Task6/
│
├── Evidence_Application/
|
├── Database/
│   ├── database_setup.sql
│   ├── comprehensive_queries.sql
│   └── README.md
│
├── Task6_WebApp/
│   ├── auth/
│   │   ├── register.php
│   │   ├── login.php
│   │   └── logout.php
│   │
│   ├── books/
│   │   ├── index.php
│   │   ├── add.php
│   │   ├── insert.php
│   │   ├── edit.php
│   │   ├── update.php
│   │   └── delete.php
│   │
│   ├── config/
│   │   └── database.php
│   │
│   ├── css/
│   │   └── style.css
│   │
│   |── Guide.md
│   │
│   └── index.php
│
└── README.md
```

## Database Setup

1. Start Apache and MySQL using XAMPP.
2. Open phpMyAdmin at `http://localhost/phpmyadmin/`.
3. Import `Database/database_setup.sql`.
4. The SQL script sets up the `University_Library` database and its required tables and initial data.
5. Verify the database connection settings in `Task6_WebApp/config/database.php`.

## Running the Application

1. Ensure Apache and MySQL are running through XAMPP.
2. Place or make the project accessible inside the Apache web root (`htdocs`).
3. Open the following URL in your browser:

   `http://localhost/University-Library-Management-Task6/`

4. Register a new account or log in using an existing account.
5. Access the Book Management page to perform CRUD operations.

## Security Considerations

- Passwords are securely hashed using PHP's `password_hash()`.
- Password verification is handled using `password_verify()`.
- Database queries use MySQLi prepared statements.
- PHP sessions manage authenticated access.
- Session IDs are regenerated after successful login.
- User inputs are validated before database operations.

## Project Objective

To demonstrate practical implementation of PHP–MySQL database connectivity, user authentication, and CRUD operations through a functional University Library Management Web Application.

---

**Course:** CSE303 L  
**Assignment:** Task 6 – User Authentication and Database Connectivity
