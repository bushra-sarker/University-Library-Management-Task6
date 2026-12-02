
<?php
session_start();

require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

// Get publishers for the dropdown
$publisherQuery = "SELECT Publisher_ID, Publisher_Name
                   FROM Publisher
                   ORDER BY Publisher_Name ASC";

$publisherResult = $conn->query($publisherQuery);

// Retrieve any error message from the insert process
$errorMessage = $_SESSION["book_error"] ?? "";
unset($_SESSION["book_error"]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Book | University Library</title>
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
                    <h1>Add New Book</h1>
                    <p>Enter the book details to add it to the library collection.</p>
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

                <form action="insert.php" method="POST">

                    <div class="form-grid">

                        <div class="form-group">
                            <label for="title">Book Title *</label>
                            <input
                                type="text"
                                id="title"
                                name="title"
                                maxlength="200"
                                placeholder="Enter book title"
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
                                placeholder="Enter ISBN"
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
                                placeholder="e.g. 2024"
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
                                placeholder="e.g. Computer Science"
                            >
                        </div>


                        <div class="form-group">
                            <label for="edition">Edition</label>
                            <input
                                type="text"
                                id="edition"
                                name="edition"
                                maxlength="30"
                                placeholder="e.g. 3rd Edition"
                            >
                        </div>


                        <div class="form-group">
                            <label for="availability_status">Availability Status *</label>
                            <select
                                id="availability_status"
                                name="availability_status"
                                required
                            >
                                <option value="Available" selected>Available</option>
                                <option value="Borrowed">Borrowed</option>
                                <option value="Reserved">Reserved</option>
                                <option value="Unavailable">Unavailable</option>
                            </select>
                        </div>


                        <div class="form-group">
                            <label for="publisher_id">Publisher *</label>
                            <select
                                id="publisher_id"
                                name="publisher_id"
                                required
                            >
                                <option value="">Select a publisher</option>

                                <?php while ($publisher = $publisherResult->fetch_assoc()): ?>
                                    <option value="<?= $publisher["Publisher_ID"]; ?>">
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
                            Add Book
                        </button>
                    </div>

                </form>

            </div>

        </section>

    </main>

</div>

</body>
</html>
