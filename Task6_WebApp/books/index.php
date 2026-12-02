
<?php
session_start();

require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

// Retrieve success and error messages
$successMessage = $_SESSION["book_success"] ?? "";
$errorMessage = $_SESSION["book_error"] ?? "";

unset($_SESSION["book_success"]);
unset($_SESSION["book_error"]);

// Retrieve books with publisher names
$query = "SELECT
            Book.Book_ID,
            Book.Title,
            Book.ISBN,
            Book.Publication_Year,
            Book.Category,
            Book.Edition,
            Book.Availability_Status,
            Publisher.Publisher_Name
          FROM Book
          INNER JOIN Publisher
          ON Book.Publisher_ID = Publisher.Publisher_ID
          ORDER BY Book.Book_ID ASC";

$result = $conn->query($query);
$totalBooks = $result->num_rows;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Management | University Library</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="app-layout">

    <!-- Sidebar -->
    <aside class="sidebar">

        <div class="sidebar-brand">
            <div class="brand-mark">UL</div>

            <div>
                <h2>University Library</h2>
                <p>Management System</p>
            </div>
        </div>

        <div class="sidebar-section-label">MAIN MENU</div>

        <nav class="sidebar-nav">

            <a href="../index.php" class="sidebar-link">
                <span class="nav-icon">▦</span>
                <span>Dashboard</span>
            </a>

            <a href="index.php" class="sidebar-link active">
                <span class="nav-icon">▤</span>
                <span>Book Management</span>
            </a>

        </nav>

        <div class="sidebar-footer">

            <div class="sidebar-user">

                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION["username"], 0, 1)); ?>
                </div>

                <div class="sidebar-user-details">
                    <strong>
                        <?php echo htmlspecialchars($_SESSION["username"]); ?>
                    </strong>

                    <span>Library User</span>
                </div>

            </div>

            <a href="../auth/logout.php" class="sidebar-link logout-link">
                <span class="nav-icon">↪</span>
                <span>Logout</span>
            </a>

        </div>

    </aside>


    <!-- Main Content -->
    <main class="main-content">

        <header class="top-header">

            <div>
                <h2>Book Management</h2>
                <p class="header-subtitle">Manage the library collection</p>
            </div>

            <div class="header-user">
                <span class="header-user-label">Signed in as</span>

                <strong>
                    <?php echo htmlspecialchars($_SESSION["username"]); ?>
                </strong>
            </div>

        </header>


        <section class="page-content">

            <!-- Page Heading -->
            <div class="page-heading">

                <div>
                    <span class="eyebrow">LIBRARY COLLECTION</span>

                    <h1>Book Management</h1>

                    <p>View and manage books registered in the library.</p>
                </div>

                <a href="add.php" class="btn btn-primary">
                    + Add New Book
                </a>

            </div>


            <!-- Success Message -->
            <?php if (!empty($successMessage)): ?>

                <div class="form-message success-message">
                    <?php echo htmlspecialchars($successMessage); ?>
                </div>

            <?php endif; ?>


            <!-- Error Message -->
            <?php if (!empty($errorMessage)): ?>

                <div class="form-message error-message">
                    <?php echo htmlspecialchars($errorMessage); ?>
                </div>

            <?php endif; ?>


            <!-- Books Table -->
            <div class="content-card book-table-card">

                <div class="card-heading">

                    <div>
                        <h3>All Books</h3>

                        <p class="card-subtitle">
                            Total records: <?php echo $totalBooks; ?>
                        </p>
                    </div>

                </div>


                <div class="table-wrapper">

                    <table class="data-table">

                        <thead>

                            <tr>
                                <th>Book ID</th>
                                <th>Title</th>
                                <th>ISBN</th>
                                <th>Year</th>
                                <th>Category</th>
                                <th>Edition</th>
                                <th>Publisher</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>

                        </thead>


                        <tbody>

                            <?php if ($totalBooks > 0): ?>

                                <?php while ($book = $result->fetch_assoc()): ?>

                                    <?php
                                    $statusClass = strtolower($book["Availability_Status"]);
                                    ?>

                                    <tr>

                                        <td class="table-id">
                                            #<?php echo htmlspecialchars($book["Book_ID"]); ?>
                                        </td>

                                        <td class="book-title-cell">
                                            <?php echo htmlspecialchars($book["Title"]); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($book["ISBN"]); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($book["Publication_Year"]); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($book["Category"] ?? ""); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($book["Edition"] ?? ""); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($book["Publisher_Name"]); ?>
                                        </td>

                                        <td>
                                            <span class="status status-<?php echo htmlspecialchars($statusClass); ?>">
                                                <?php echo htmlspecialchars($book["Availability_Status"]); ?>
                                            </span>
                                        </td>


                                        <!-- Actions -->
                                        <td>

                                            <div class="action-buttons">

                                                <!-- Edit Button -->
                                                <a
                                                    href="edit.php?id=<?php echo urlencode($book["Book_ID"]); ?>"
                                                    class="action-link"
                                                >
                                                    Edit
                                                </a>


                                                <!-- Delete Form -->
                                                <form
                                                    action="delete.php"
                                                    method="POST"
                                                    onsubmit="return confirm('Are you sure you want to delete this book? This action cannot be undone.');"
                                                >

                                                    <input
                                                        type="hidden"
                                                        name="book_id"
                                                        value="<?php echo htmlspecialchars($book["Book_ID"]); ?>"
                                                    >

                                                    <button
                                                        type="submit"
                                                        class="btn btn-danger"
                                                    >
                                                        Delete
                                                    </button>

                                                </form>

                                            </div>

                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="9" class="empty-state">
                                        No books found in the collection.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>
