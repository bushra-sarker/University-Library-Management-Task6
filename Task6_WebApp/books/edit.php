
<?php
session_start();

require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

// Get Book_ID from URL
$bookID = $_GET["id"] ?? "";

if (!ctype_digit((string)$bookID) || (int)$bookID < 1) {
    $_SESSION["book_error"] = "Invalid book ID.";
    header("Location: index.php");
    exit();
}

$bookID = (int)$bookID;

// Retrieve the selected book
$query = "SELECT * FROM Book WHERE Book_ID = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $bookID);
$stmt->execute();

$result = $stmt->get_result();
$book = $result->fetch_assoc();

if (!$book) {
    $_SESSION["book_error"] = "Book not found.";
    header("Location: index.php");
    exit();
}

// Retrieve publishers for dropdown
$publisherQuery = "SELECT Publisher_ID, Publisher_Name
                   FROM Publisher
                   ORDER BY Publisher_Name ASC";

$publisherResult = $conn->query($publisherQuery);

// Retrieve any error message
$errorMessage = $_SESSION["book_error"] ?? "";
unset($_SESSION["book_error"]);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book | University Library</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="app-layout">

    <aside class="sidebar">

        <div class="sidebar-brand">
            <div class="brand-mark">UL</div>
            <div>
                <h2>University Library</h2>
                <p>Management System</p>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="../index.php" class="sidebar-link">
                Dashboard
            </a>

            <a href="index.php" class="sidebar-link active">
                Book Management
            </a>
        </nav>

        <div class="sidebar-footer">

            <div class="sidebar-user">
                <div class="user-avatar">
                    <?= strtoupper(substr($_SESSION["username"], 0, 1)); ?>
                </div>

                <span><?= htmlspecialchars($_SESSION["username"]); ?></span>
            </div>

            <a href="../auth/logout.php" class="sidebar-link">
                Logout
            </a>

        </div>

    </aside>


    <main class="main-content">

        <header class="top-header">
            <div>
                <h2>Book Management</h2>
                <p>Manage your library collection</p>
            </div>
        </header>


        <section class="page-content">

            <div class="page-heading">
                <div>
                    <h1>Edit Book</h1>
                    <p>Update the information for this book.</p>
                </div>

                <a href="index.php" class="btn btn-secondary">
                    Back to Books
                </a>
            </div>


            <div class="content-card form-card">

                <?php if (!empty($errorMessage)): ?>
                    <div class="form-message error-message">
                        <?= htmlspecialchars($errorMessage); ?>
                    </div>
                <?php endif; ?>


                <form action="update.php" method="POST">

                    <!-- Hidden Book_ID -->
                    <input
                        type="hidden"
                        name="book_id"
                        value="<?= $book["Book_ID"]; ?>"
                    >

                    <div class="form-grid">

                        <div class="form-group">
                            <label for="title">Book Title *</label>
                            <input
                                type="text"
                                id="title"
                                name="title"
                                maxlength="200"
                                value="<?= htmlspecialchars($book["Title"]); ?>"
                                required
                            >
                        </div>


                        <div class="form-group">
                            <label for="isbn">ISBN *</label>
                            <input
                                type="text"
                                id="isbn"
                                name="isbn"
                                maxlength="20"
                                value="<?= htmlspecialchars($book["ISBN"]); ?>"
                                required
                            >
                        </div>


                        <div class="form-group">
                            <label for="publication_year">Publication Year *</label>
                            <input
                                type="number"
                                id="publication_year"
                                name="publication_year"
                                min="1"
                                max="9999"
                                value="<?= htmlspecialchars((string)$book["Publication_Year"]); ?>"
                                required
                            >
                        </div>


                        <div class="form-group">
                            <label for="category">Category</label>
                            <input
                                type="text"
                                id="category"
                                name="category"
                                maxlength="80"
                                value="<?= htmlspecialchars($book["Category"] ?? ""); ?>"
                            >
                        </div>


                        <div class="form-group">
                            <label for="edition">Edition</label>
                            <input
                                type="text"
                                id="edition"
                                name="edition"
                                maxlength="30"
                                value="<?= htmlspecialchars($book["Edition"] ?? ""); ?>"
                            >
                        </div>


                        <div class="form-group">
                            <label for="availability_status">Availability Status *</label>

                            <select
                                id="availability_status"
                                name="availability_status"
                                required
                            >
                                <?php
                                $statuses = [
                                    "Available",
                                    "Borrowed",
                                    "Reserved",
                                    "Unavailable"
                                ];

                                foreach ($statuses as $status):
                                ?>
                                    <option
                                        value="<?= $status; ?>"
                                        <?= ($book["Availability_Status"] === $status) ? "selected" : ""; ?>
                                    >
                                        <?= $status; ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>
                        </div>


                        <div class="form-group">
                            <label for="publisher_id">Publisher *</label>

                            <select
                                id="publisher_id"
                                name="publisher_id"
                                required
                            >

                                <?php while ($publisher = $publisherResult->fetch_assoc()): ?>

                                    <option
                                        value="<?= $publisher["Publisher_ID"]; ?>"
                                        <?= ($book["Publisher_ID"] == $publisher["Publisher_ID"]) ? "selected" : ""; ?>
                                    >
                                        <?= htmlspecialchars($publisher["Publisher_Name"]); ?>
                                    </option>

                                <?php endwhile; ?>

                            </select>
                        </div>

                    </div>


                    <div class="form-actions">

                        <a href="index.php" class="btn btn-secondary">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-primary">
                            Update Book
                        </button>

                    </div>

                </form>

            </div>

        </section>

    </main>

</div>

</body>
</html>
