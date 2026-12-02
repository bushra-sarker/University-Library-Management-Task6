# University Library Management System: Task 6

## Project Overview
A PHP and MySQL-based University Library Management Web Application developed for CSE303.

The system provides user authentication and database connectivity, allowing registered users to securely access and manage library book records through basic CRUD (Create, Read, Update, Delete) operations.

## Required Features

1. **User Registration**: Create an account using a username, email, and password.
2. **User Login**: Securely authenticate registered users.
3. **Book Management**: Access the book management interface after successful login.
4. **CRUD Operations**
   - Create: Add new book records.
   - Read: View existing book records.
   - Update: Edit book information.
   - Delete: Remove book records.

## Technologies Used

- **Frontend:** HTML, CSS
- **Backend:** PHP
- **Database:** MySQL
- **Local Development:** XAMPP
- **Database Connectivity:** PHP PDO

## Project Structure

```text
University-Library-Management-Task6/
│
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
│   └── index.php
│
└── README.md
```

## Database Setup

1. Start Apache and MySQL using XAMPP.
2. Open phpMyAdmin.
3. Import `Database/database_setup.sql`.
4. The script creates the `University_Library` database, its tables, sample records, and triggers.
5. Configure the database connection in `Task6_WebApp/config/database.php`.

## Running the Application

1. Ensure Apache and MySQL are running.
2. Make sure the project is accessible through the Apache web server.
3. Open the application in a browser:

   `http://localhost/University-Library-Management-Task6/`

## Security Considerations

- Passwords are stored using PHP's `password_hash()`.
- Password verification uses PHP's password verification functionality.
- Database operations use prepared statements.
- Authenticated access is managed through PHP sessions.

## Project Objective

To demonstrate practical implementation of PHP–MySQL database connectivity, user authentication, and CRUD operations through a functional University Library Management Web Application.

---
**Course:** CSE303 L  
**Assignment:** Task 6: User Authentication and Database Connectivity
