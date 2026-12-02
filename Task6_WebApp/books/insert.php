
<?php
session_start();

require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

// Only accept POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: add.php");
    exit();
}

// Retrieve and clean form data
$title = trim($_POST["title"] ?? "");
$isbn = trim($_POST["isbn"] ?? "");
$publicationYear = trim($_POST["publication_year"] ?? "");
$category = trim($_POST["category"] ?? "");
$edition = trim($_POST["edition"] ?? "");
$status = $_POST["availability_status"] ?? "";
$publisherID = $_POST["publisher_id"] ?? "";

// Validate required fields
if (
    $title === "" ||
    $isbn === "" ||
    $publicationYear === "" ||
    $publisherID === "" ||
    $status === ""
) {
    $_SESSION["book_error"] = "Please fill in all required fields.";
    header("Location: add.php");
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
    header("Location: add.php");
    exit();
}

// Validate publication year
if (
    !ctype_digit($publicationYear) ||
    (int)$publicationYear < 1 ||
    (int)$publicationYear > 9999
) {
    $_SESSION["book_error"] = "Please enter a valid publication year.";
    header("Location: add.php");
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
    header("Location: add.php");
    exit();
}

// Validate publisher ID
if (!ctype_digit((string)$publisherID) || (int)$publisherID < 1) {
    $_SESSION["book_error"] = "Please select a valid publisher.";
    header("Location: add.php");
    exit();
}

$publicationYear = (int)$publicationYear;
$publisherID = (int)$publisherID;

try {

    // Insert book without Book_ID because it is AUTO_INCREMENT
    $query = "INSERT INTO Book
              (Title, ISBN, Publication_Year, Category, Edition,
               Availability_Status, Publisher_ID)
              VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($query);

    $stmt->bind_param(
        "ssisssi",
        $title,
        $isbn,
        $publicationYear,
        $category,
        $edition,
        $status,
        $publisherID
    );

    $stmt->execute();

    $_SESSION["book_success"] = "Book added successfully.";

    header("Location: index.php");
    exit();

} catch (mysqli_sql_exception $e) {

    if ($e->getCode() === 1062) {
        $_SESSION["book_error"] = "This ISBN already exists. Please enter a unique ISBN.";
    } else {
        $_SESSION["book_error"] = "Unable to add the book. Please check the information and try again.";
    }

    header("Location: add.php");
    exit();
}
?>
