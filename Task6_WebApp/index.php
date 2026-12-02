
<?php
session_start();

require_once "config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: auth/login.php");
    exit();
}

// Total number of books
$totalResult = $conn->query(
    "SELECT COUNT(*) AS total FROM Book"
);
$totalBooks = (int) $totalResult->fetch_assoc()["total"];

// Book counts by availability
$statusCounts = [
    "Available" => 0,
    "Borrowed" => 0,
    "Reserved" => 0,
    "Unavailable" => 0
];

$statusResult = $conn->query(
    "SELECT Availability_Status, COUNT(*) AS total
     FROM Book
     GROUP BY Availability_Status"
);

while ($row = $statusResult->fetch_assoc()) {
    $statusCounts[$row["Availability_Status"]] = (int) $row["total"];
}

// Recently added books
$recentBooks = $conn->query(
    "SELECT Book_ID, Title, ISBN, Availability_Status
     FROM Book
     ORDER BY Book_ID DESC
     LIMIT 5"
);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | University Library</title>
    <link rel="stylesheet" href="css/style.css">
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

            <a href="index.php" class="sidebar-link active">
                <span class="nav-icon">▦</span>
                <span>Dashboard</span>
            </a>

            <a href="books/index.php" class="sidebar-link">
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
                    <strong><?php echo htmlspecialchars($_SESSION["username"]); ?></strong>
                    <span>Library User</span>
                </div>
            </div>

            <a href="auth/logout.php" class="sidebar-link logout-link">
                <span class="nav-icon">↪</span>
                <span>Logout</span>
            </a>
        </div>

    </aside>


    <!-- Main Content -->
    <main class="main-content">

        <!-- Header -->
        <header class="top-header">
            <div>
                <h2>Dashboard</h2>
                <p class="header-subtitle">University Library Management System</p>
            </div>

            <div class="header-user">
                <span class="header-user-label">Signed in as</span>
                <strong><?php echo htmlspecialchars($_SESSION["username"]); ?></strong>
            </div>
        </header>


        <!-- Page Content -->
        <section class="page-content">

            <div class="page-heading">
                <div>
                    <span class="eyebrow">OVERVIEW</span>
                    <h1>Library Dashboard</h1>
                    <p>Monitor your library collection and book availability.</p>
                </div>

                <a href="books/index.php" class="btn btn-primary">
                    + Manage Books
                </a>
            </div>


            <!-- Statistics -->
            <div class="stats-grid">

                <div class="stat-card">
                    <div class="stat-card-top">
                        <p>Total Books</p>
                        <span class="stat-icon navy-icon">▤</span>
                    </div>
                    <h2><?php echo $totalBooks; ?></h2>
                    <span class="stat-description">Books in the collection</span>
                </div>

                <div class="stat-card">
                    <div class="stat-card-top">
                        <p>Available Books</p>
                        <span class="stat-icon green-icon">✓</span>
                    </div>
                    <h2 class="number-green">
                        <?php echo $statusCounts["Available"]; ?>
                    </h2>
                    <span class="stat-description">Ready for borrowing</span>
                </div>

                <div class="stat-card">
                    <div class="stat-card-top">
                        <p>Borrowed Books</p>
                        <span class="stat-icon amber-icon">↗</span>
                    </div>
                    <h2 class="number-amber">
                        <?php echo $statusCounts["Borrowed"]; ?>
                    </h2>
                    <span class="stat-description">Currently borrowed</span>
                </div>

                <div class="stat-card">
                    <div class="stat-card-top">
                        <p>Reserved Books</p>
                        <span class="stat-icon purple-icon">◷</span>
                    </div>
                    <h2 class="number-purple">
                        <?php echo $statusCounts["Reserved"]; ?>
                    </h2>
                    <span class="stat-description">Currently reserved</span>
                </div>

            </div>


            <!-- Recent Books -->
            <div class="content-card">

                <div class="card-heading">
                    <div>
                        <h3>Recently Added Books</h3>
                        <p class="card-subtitle">
                            The five most recently added books in the collection
                        </p>
                    </div>

                    <a href="books/index.php" class="btn btn-secondary">
                        View All Books →
                    </a>
                </div>

                <div class="table-wrapper">

                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Book ID</th>
                                <th>Book Title</th>
                                <th>ISBN</th>
                                <th>Availability Status</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if ($recentBooks->num_rows > 0): ?>

                            <?php while ($book = $recentBooks->fetch_assoc()): ?>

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

                                    <td><?php echo htmlspecialchars($book["ISBN"]); ?></td>

                                    <td>
                                        <span class="status status-<?php echo htmlspecialchars($statusClass); ?>">
                                            <?php echo htmlspecialchars($book["Availability_Status"]); ?>
                                        </span>
                                    </td>
                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="4" class="empty-state">
                                    No books have been added yet.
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
