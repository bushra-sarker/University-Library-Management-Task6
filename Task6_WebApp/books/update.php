
<?php
session_start();

require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

// Only accept POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

// Retrieve form data
$bookID = $_POST["book_id"] ?? "";
$title = trim($_POST["title"] ?? "");
$isbn = trim($_POST["isbn"] ?? "");
$publicationYear = trim($_POST["publication_year"] ?? "");
$category = trim($_POST["category"] ?? "");
$edition = trim($_POST["edition"] ?? "");
$status = $_POST["availability_status"] ?? "";
$publisherID = $_POST["publisher_id"] ?? "";

// Validate Book_ID
if (!ctype_digit((string)$bookID) || (int)$bookID < 1) {
    $_SESSION["book_error"] = "Invalid book ID.";
    header("Location: index.php");
    exit();
}

$bookID = (int)$bookID;

// Validate required fields
if (
    $title === "" ||
    $isbn === "" ||
    $publicationYear === "" ||
    $publisherID === "" ||
    $status === ""
) {
    $_SESSION["book_error"] = "Please fill in all required fields.";
    header("Location: edit.php?id=" . $bookID);
    exit();
}

// Validate field lengths
if (
    strlen($title) > 200 ||
    strlen($isbn) > 20 ||
    strlen($category) > 80 ||
    strlen($edition) > 30
) {
    $_SESSION["book_error"] = "One or more fields exceed the allowed length.";
    header("Location: edit.php?id=" . $bookID);
    exit();
}

// Validate publication year
if (
    !ctype_digit($publicationYear) ||
    (int)$publicationYear < 1 ||
    (int)$publicationYear > 9999
) {
    $_SESSION["book_error"] = "Please enter a valid publication year.";
    header("Location: edit.php?id=" . $bookID);
    exit();
}

// Validate availability status
$allowedStatuses = [
    "Available",
    "Borrowed",
    "Reserved",
    "Unavailable"
];

if (!in_array($status, $allowedStatuses, true)) {
    $_SESSION["book_error"] = "Invalid availability status.";
    header("Location: edit.php?id=" . $bookID);
    exit();
}

// Validate publisher ID
if (!ctype_digit((string)$publisherID) || (int)$publisherID < 1) {
    $_SESSION["book_error"] = "Please select a valid publisher.";
    header("Location: edit.php?id=" . $bookID);
    exit();
}

$publicationYear = (int)$publicationYear;
$publisherID = (int)$publisherID;

try {

    // Check whether the book exists
    $checkQuery = "SELECT Book_ID FROM Book WHERE Book_ID = ?";

    $checkStmt = $conn->prepare($checkQuery);
    $checkStmt->bind_param("i", $bookID);
    $checkStmt->execute();

    $checkResult = $checkStmt->get_result();

    if ($checkResult->num_rows === 0) {
        $_SESSION["book_error"] = "Book not found.";
        header("Location: index.php");
        exit();
    }

    // Update existing book
    $query = "UPDATE Book
              SET Title = ?,
                  ISBN = ?,
                  Publication_Year = ?,
                  Category = ?,
                  Edition = ?,
                  Availability_Status = ?,
                  Publisher_ID = ?
              WHERE Book_ID = ?";

    $stmt = $conn->prepare($query);

    $stmt->bind_param(
        "ssisssii",
        $title,
        $isbn,
        $publicationYear,
        $category,
        $edition,
        $status,
        $publisherID,
        $bookID
    );

    $stmt->execute();

    $_SESSION["book_success"] = "Book updated successfully.";

    header("Location: index.php");
    exit();

} catch (mysqli_sql_exception $e) {

    if ($e->getCode() === 1062) {
        $_SESSION["book_error"] = "This ISBN already belongs to another book.";
    } else {
        $_SESSION["book_error"] = "Unable to update the book. Please try again.";
    }

    header("Location: edit.php?id=" . $bookID);
    exit();
}
?>
