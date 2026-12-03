-- ============================================================
-- UNIVERSITY LIBRARY MANAGEMENT DATABASE SYSTEM
-- ============================================================

CREATE DATABASE IF NOT EXISTS University_Library;
USE University_Library;

-- ============================================================
-- 1. PUBLISHER
-- ============================================================

CREATE TABLE Publisher (
    Publisher_ID INT AUTO_INCREMENT PRIMARY KEY,
    Publisher_Name VARCHAR(100) NOT NULL,
    Address VARCHAR(200),
    Contact_Number VARCHAR(20),
    Website VARCHAR(100)
);

-- ============================================================
-- 2. MEMBER
-- ============================================================

CREATE TABLE Member (
    Member_ID INT AUTO_INCREMENT PRIMARY KEY,
    Full_Name VARCHAR(100) NOT NULL,
    Email VARCHAR(100) NOT NULL UNIQUE,
    Phone_Number VARCHAR(20),
    Membership_Type ENUM('Faculty', 'Student') NOT NULL,
    Registration_Date DATE NOT NULL,
    Status ENUM('Active', 'Inactive', 'Suspended') NOT NULL DEFAULT 'Active',
    
    CHECK (CHAR_LENGTH(TRIM(Full_Name)) > 0)
);

-- ============================================================
-- 3. AUTHOR
-- ============================================================

CREATE TABLE Author (
    Author_ID INT PRIMARY KEY,
    Full_Name VARCHAR(150) NOT NULL,
    Nationality VARCHAR(80),
    Date_of_Birth DATE,
    Biography TEXT
);

-- ============================================================
-- 4. BOOK
-- ============================================================

CREATE TABLE Book (
    Book_ID INT AUTO_INCREMENT PRIMARY KEY,
    Title VARCHAR(200) NOT NULL,
    ISBN VARCHAR(20) NOT NULL UNIQUE,
    Publication_Year SMALLINT NOT NULL,
    Category VARCHAR(80),
    Edition VARCHAR(30),
    Availability_Status ENUM('Available', 'Borrowed', 'Reserved', 'Unavailable') NOT NULL DEFAULT 'Available',
    Publisher_ID INT NOT NULL,
    
    FOREIGN KEY (Publisher_ID) REFERENCES Publisher(Publisher_ID)
);

-- ============================================================
-- 5. BORROWING
-- ============================================================

CREATE TABLE Borrowing (
    Borrowing_ID INT PRIMARY KEY,
    Issue_Date DATE NOT NULL,
    Due_Date DATE NOT NULL,
    Return_Date DATE NULL,
    Member_ID INT NOT NULL,
    Book_ID INT NOT NULL,
    
    FOREIGN KEY (Member_ID) REFERENCES Member(Member_ID),
    FOREIGN KEY (Book_ID) REFERENCES Book(Book_ID),
    CHECK (Due_Date >= Issue_Date),
    CHECK (Return_Date IS NULL OR Return_Date >= Issue_Date)
);

-- ============================================================
-- 7. FINE
-- ============================================================

CREATE TABLE Fine (
    Fine_ID INT PRIMARY KEY,
    Borrowing_ID INT NOT NULL,
    Fine_Amount DECIMAL(8,2) NOT NULL DEFAULT 0.00,
    Payment_Date DATE NULL,
    Payment_Status ENUM('Paid', 'Unpaid') NOT NULL DEFAULT 'Unpaid',
    Overdue_Days INT NOT NULL DEFAULT 0,
    Daily_Fine_Rate DECIMAL(6,2) NOT NULL DEFAULT 0.00,
    
    FOREIGN KEY (Borrowing_ID) REFERENCES Borrowing(Borrowing_ID),
    CHECK (Fine_Amount >= 0),
    CHECK (Overdue_Days >= 0),
    CHECK (Daily_Fine_Rate >= 0),
    CHECK ( (Payment_Status = 'Paid' AND Payment_Date IS NOT NULL) OR (Payment_Status = 'Unpaid' AND Payment_Date IS NULL) )

);

-- ============================================================
-- 8. RESERVATION
-- ============================================================

CREATE TABLE Reservation (
    Reservation_ID INT AUTO_INCREMENT PRIMARY KEY,
    Member_ID INT NOT NULL,
    Book_ID INT NOT NULL,
    Reservation_Date DATE NOT NULL,
    Expiry_Date DATE NOT NULL,
    Reservation_Status ENUM('Waiting','Available','Cancelled','Expired') NOT NULL DEFAULT 'Waiting',
    
    FOREIGN KEY (Member_ID) REFERENCES Member(Member_ID),
    FOREIGN KEY (Book_ID) REFERENCES Book(Book_ID),
    CHECK (Expiry_Date >= Reservation_Date)

);

-- ============================================================
-- 9. RESERVATION_LOG
-- Stores reservation details after a reservation is deleted.
-- ============================================================

CREATE TABLE Reservation_Log (
    Log_ID INT AUTO_INCREMENT PRIMARY KEY,
    Reservation_ID INT NOT NULL,
    Member_ID INT NOT NULL,
    Book_ID INT NOT NULL,
    Reservation_Date DATE NOT NULL,
    Expiry_Date DATE NOT NULL,
    Reservation_Status ENUM('Waiting','Available','Cancelled','Expired') NOT NULL,
    Deleted_At DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- 10. USERS
-- Used FOR Task 6 registration and login.
-- Password stores a PHP password_hash() result, not plain text.
-- ============================================================

CREATE TABLE Users (
    User_ID INT AUTO_INCREMENT PRIMARY KEY,
    Username VARCHAR(50) NOT NULL UNIQUE,
    Email VARCHAR(100) NOT NULL UNIQUE,
    Password VARCHAR(255) NOT NULL
);

-- ============================================================
-- SAMPLE DATA
-- Insert parent records before dependent records.
-- ============================================================

-- Publishers
INSERT INTO Publisher
    (Publisher_ID, Publisher_Name, Address, Contact_Number, Website)
VALUES
    (1, 'Pearson Education', 'Dhaka, Bangladesh', '029000001', 'www.pearson.com'),
    (2, 'McGraw-Hill', 'Chattogram, Bangladesh', '029000002', 'www.mheducation.com'),
    (3, 'Oxford University Press', 'Dhaka, Bangladesh', '029000003', 'www.oup.com');

-- Members
INSERT INTO Member
    (Member_ID, Full_Name, Email, Phone_Number, Membership_Type, Registration_Date, Status)
VALUES
    (1, 'Omar Al-Farsi', 'omar.alfarsi@iub.edu.bd', '01711000001', 'Student', '2025-01-15', 'Active'),
    (2, 'Sophie Gomez', 'sophie.gomez@iub.edu.bd', '01711000002', 'Student', '2025-02-10', 'Active'),
    (3, 'Dante Al-Rashid', 'dante.alrashid@iub.edu.bd', '01711000003', 'Faculty', '2024-08-20', 'Active'),
    (4, 'Elena Rossi', 'elena.rossi@iub.edu.bd', '01711000004', 'Student', '2025-03-05', 'Active'),
    (5, 'Alex Volov', 'alex.volov@iub.edu.bd', '01711000005', 'Faculty', '2023-11-12', 'Active'),
    (6, 'Arsh Al-Mansour', 'arsh.almansour@iub.edu.bd', '01711000006', 'Student', '2025-06-01', 'Active'),
    (7, 'Lloyd Frontera', 'lloyd.frontera@iub.edu.bd', '01711000007', 'Student', '2025-07-18', 'Inactive'),
    (8, 'Eli King', 'eli.king@iub.edu.bd', '01711000008', 'Student', '2026-01-09', 'Suspended'),
    (9, 'Md. Khalid Bin Walid', 'khalid@iub.edu.bd', '01711000012', 'Faculty', '2025-01-22', 'Active');

-- Authors
INSERT INTO Author
    (Author_ID, Full_Name, Nationality, Date_of_Birth, Biography)
VALUES
    (1, 'A. Rahman', 'Bangladeshi', '1980-05-12',
     'Professor of Computer Science and researcher in Database Systems.'),
    (2, 'S. Karim', 'Bangladeshi', '1985-09-24',
     'Senior software engineer and database architect.'),
    (3, 'M. Hasan', 'Bangladeshi', '1975-03-18',
     'Expert in Data Structures and Algorithms.'),
    (4, 'T. Islam', 'Bangladeshi', '1990-11-05',
     'AI researcher and machine learning specialist.');

-- Books
INSERT INTO Book
    (Book_ID, Title, ISBN, Publication_Year, Category, Edition, Availability_Status, Publisher_ID)
VALUES
    (1, 'Database Systems', '978-0131471490', 2022, 'Computer Science', '3rd', 'Available', 1),
    (2, 'Data Structures', '978-0263384112', 2021, 'Computer Science', '2nd', 'Available', 2),
    (3, 'Artificial Intelligence', '978-0136042594', 2023, 'Technology', '4th', 'Borrowed', 3),
    (4, 'Computer Networks', '978-0123744852', 2020, 'Networking', '5th', 'Available', 1);


-- Borrowing
INSERT INTO Borrowing
(Borrowing_ID, Issue_Date, Due_Date, Return_Date, Member_ID, Book_ID)
VALUES
(1, '2026-09-01', '2026-09-15', '2026-09-14', 1, 1),
(2, '2026-09-03', '2026-09-17', '2026-09-24', 2, 2),
(3, '2026-09-10', '2026-09-24', '2026-10-04', 3, 3),
(4, '2026-09-15', '2026-09-29', '2026-10-02', 4, 4),
(5, '2026-10-01', '2026-10-15', NULL, 5, 1),
(6, '2026-10-05', '2026-10-19', '2026-10-21', 6, 1),
(7, '2026-10-10', '2026-10-24', NULL, 7, 4),
(8, '2026-10-20', '2026-11-03', NULL, 1, 2);


-- Fine
INSERT INTO Fine
(Fine_ID, Borrowing_ID, Fine_Amount, Payment_Date,
 Payment_Status, Overdue_Days, Daily_Fine_Rate)
VALUES
(1, 2, 70.00, '2026-09-25', 'Paid', 7, 10.00),
(2, 3, 100.00, '2026-10-05', 'Paid', 10, 10.00),
(3, 4, 30.00, NULL, 'Unpaid', 3, 10.00),
(4, 5, 210.00, NULL, 'Unpaid', 21, 10.00),
(5, 6, 20.00, '2026-10-22', 'Paid', 2, 10.00),
(6, 7, 120.00, NULL, 'Unpaid', 12, 10.00),
(7, 8, 20.00, NULL, 'Unpaid', 2, 10.00);


-- Reservations
INSERT INTO Reservation
    (Reservation_ID, Member_ID, Book_ID, Reservation_Date, Expiry_Date, Reservation_Status)
VALUES
    (1, 1, 3, '2026-10-01', '2026-10-08', 'Expired'),
    (2, 2, 3, '2026-10-05', '2026-10-12', 'Waiting'),
    (3, 4, 1, '2026-10-10', '2026-10-17', 'Available'),
    (4, 5, 2, '2026-10-12', '2026-10-19', 'Cancelled'),
    (5, 6, 4, '2026-10-15', '2026-10-22', 'Waiting'),
    (6, 3, 1, '2026-10-20', '2026-10-27', 'Available');

-- ============================================================
-- TRIGGERS
-- ============================================================

-- A. Prevent borrowing when the book is not marked Available.
DELIMITER $$

CREATE TRIGGER trg_check_book_availability
BEFORE INSERT ON Borrowing
FOR EACH ROW
BEGIN
    DECLARE book_status VARCHAR(20);

    SELECT Availability_Status
      INTO book_status
      FROM Book
     WHERE Book_ID = NEW.Book_ID;

    IF book_status IS NULL OR book_status <> 'Available' THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Borrowing denied: the book is not available.';
    END IF;
END$$

DELIMITER ;

-- b. Recalculate the fine amount before updating a fine record.

DELIMITER $$

CREATE TRIGGER trg_recalculate_fine_before_update
BEFORE UPDATE ON Fine
FOR EACH ROW
BEGIN
    SET NEW.Fine_Amount = NEW.Overdue_Days * NEW.Daily_Fine_Rate;
END$$

DELIMITER ;

-- c. Automatically update Fine_Amount whenever Overdue_Days or Daily_Fine_Rate is modified.
DELIMITER $$

CREATE TRIGGER trg_update_fine_on_days_or_rate_change
BEFORE UPDATE ON Fine
FOR EACH ROW
BEGIN
    IF NEW.Overdue_Days <> OLD.Overdue_Days
       OR NEW.Daily_Fine_Rate <> OLD.Daily_Fine_Rate THEN
        SET NEW.Fine_Amount =
            NEW.Overdue_Days * NEW.Daily_Fine_Rate;

    END IF;
END$$

DELIMITER ;


-- D. Preserve deleted reservation details in Reservation_Log.
DELIMITER $$

CREATE TRIGGER trg_reservation_delete_log
AFTER DELETE ON Reservation
FOR EACH ROW
BEGIN
    INSERT INTO Reservation_Log
        (Reservation_ID, Member_ID, Book_ID, Reservation_Date,
         Expiry_Date, Reservation_Status, Deleted_At)
    VALUES
        (OLD.Reservation_ID, OLD.Member_ID, OLD.Book_ID,
         OLD.Reservation_Date, OLD.Expiry_Date,
         OLD.Reservation_Status, CURRENT_TIMESTAMP);
END$$

DELIMITER ;

-- ============================================================
