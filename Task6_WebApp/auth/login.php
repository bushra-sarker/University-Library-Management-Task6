
<?php
session_start();

require_once "../config/database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $identifier = trim($_POST["identifier"] ?? "");
    $password = $_POST["password"] ?? "";

    // Validate required fields
    if (empty($identifier) || empty($password)) {

        $error = "Please enter your username/email and password.";

    } else {

        // Find user by username or email
        $query = "SELECT * FROM Users
                  WHERE Username = :username
                  OR Email = :email";

        $stmt = $pdo->prepare($query);

        $stmt->execute([
            ":username" => $identifier,
            ":email" => $identifier
        ]);

        $user = $stmt->fetch();

        // Verify password
        if ($user && password_verify($password, $user["Password"])) {

            // Store basic session information
            session_regenerate_id(true);
            $_SESSION["user_id"] = $user["User_ID"];
            $_SESSION["username"] = $user["Username"];

            header("Location: ../index.php");
            exit();

        } else {

            $error = "Invalid username/email or password.";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | University Library</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <div class="auth-container">

        <h2>Welcome Back</h2>

        <p>Login to access the University Library System.</p>

        <?php if (!empty($error)): ?>

            <p class="error-message">
                <?php echo htmlspecialchars($error); ?>
            </p>

        <?php endif; ?>

        <form action="login.php" method="POST">

            <label>Username or Email</label>

            <input
                type="text"
                name="identifier"
                placeholder="Enter username or email"
                required
            >

            <label>Password</label>

            <input
                type="password"
                name="password"
                placeholder="Enter password"
                required
            >

            <button type="submit">Login</button>

        </form>

        <p>
            Don't have an account?
            <a href="register.php">Register here</a>
        </p>

    </div>

</body>
</html>
