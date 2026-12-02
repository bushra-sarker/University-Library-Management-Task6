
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

// Retrieve Book_ID
$bookID = $_POST["book_id"] ?? "";

// Validate Book_ID
if (!ctype_digit((string)$bookID) || (int)$bookID < 1) {
    $_SESSION["book_error"] = "Invalid book ID.";
    header("Location: index.php");
    exit();
}

$bookID = (int)$bookID;

try {

    // Delete the selected book
    $query = "DELETE FROM Book WHERE Book_ID = ?";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $bookID);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        $_SESSION["book_success"] = "Book deleted successfully.";
    } else {
        $_SESSION["book_error"] = "Book not found.";
    }

    header("Location: index.php");
    exit();

} catch (mysqli_sql_exception $e) {

    // Handle foreign key constraint errors
    if ($e->getCode() === 1451) {
        $_SESSION["book_error"] =
            "This book cannot be deleted because it is associated with other library records.";
    } else {
        $_SESSION["book_error"] =
            "Unable to delete the book. Please try again.";
    }

    header("Location: index.php");
    exit();
}
?>

