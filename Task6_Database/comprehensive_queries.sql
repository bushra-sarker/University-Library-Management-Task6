-- a. Show member name, membership type, and phone number for all library members. 
SELECT Full_Name AS Member_Name, Membership_Type, Phone_Number
FROM Member;

-- b. Display book title, ISBN, and category for all books.
SELECT Title AS Book_Title, ISBN, Category
FROM Book; 

-- c. Find members whose names contain “Md.” and show their email addresses. 
SELECT Full_Name AS Member_Name, Email
FROM Member
WHERE Full_Name LIKE '%Md.%';

-- d. Show borrowing ID, member name, book title, and issue date for all borrowing records. 
SELECT BR.Borrowing_ID, M.Full_Name AS Member_Name, B.Title AS Book_Title, BR.Issue_Date
FROM Borrowing BR
JOIN Member M ON BR.Member_ID = M.Member_ID
JOIN Book B ON BR.Book_ID = B.Book_ID;

-- e. Find books whose publication year is greater than the average publication year of all books.
SELECT Book_ID, Title, Publication_Year
FROM Book
WHERE Publication_Year > (SELECT AVG(Publication_Year) FROM Book); 

-- f. Display the total number of books published by each publisher.
SELECT P.Publisher_ID, P.Publisher_Name, COUNT(B.Book_ID) AS Total_Books 
FROM Publisher P 
LEFT JOIN Book B ON P.Publisher_ID = B.Publisher_ID 
GROUP BY P.Publisher_ID, P.Publisher_Name; 

-- g. Find publishers where the average publication year of books is greater than 2018. 
SELECT P.Publisher_ID, P.Publisher_Name, AVG(B.Publication_Year) AS Avg_Publication_Year 
FROM Publisher P 
JOIN Book B ON P.Publisher_ID = B.Publisher_ID 
GROUP BY P.Publisher_ID, P.Publisher_Name 
HAVING AVG(B.Publication_Year) > 2018; 

-- h. Show reservation ID, book title, reservation date, and reservation status for all reservations. 
SELECT R.Reservation_ID, B.Title AS Book_Title, R.Reservation_Date, R.Reservation_Status 
FROM Reservation R 
JOIN Book B ON R.Book_ID = B.Book_ID; 

-- i. Display member name and due date for all books that have not yet been returned. 
SELECT M.Full_Name AS Member_Name, BR.Due_Date
FROM Borrowing BR
JOIN Member M ON BR.Member_ID = M.Member_ID
WHERE BR.Return_Date IS NULL;

-- j. Find the total fine amount paid by each member. 
SELECT M.Member_ID, M.Full_Name AS Member_Name, SUM(F.Fine_Amount) AS Total_Fine_Paid
FROM Member M
LEFT JOIN Borrowing BR 
ON M.Member_ID = BR.Member_ID
LEFT JOIN Fine F 
ON BR.Borrowing_ID = F.Borrowing_ID
AND F.Payment_Status = 'Paid'
GROUP BY M.Member_ID, M.Full_Name;
