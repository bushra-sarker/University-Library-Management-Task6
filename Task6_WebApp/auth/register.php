
<?php
require_once "../config/database.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Collect form inputs
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    // 1. Validate required fields
    if (
        empty($username) || empty($email) ||
        empty($password) || empty($confirm_password)
    ) {
        $error = "All fields are required.";
    }

    // 2. Validate username
    elseif (!preg_match("/^[a-zA-Z0-9_]{3,50}$/", $username)) {
        $error = "Username must be 3-50 characters and contain only letters, numbers, and underscores.";
    }

    // 3. Validate email
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    }

    // 4. Validate password
    elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters long.";
    }

    // 5. Confirm password
    elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    }

    else {

        try {

            // 6. Check duplicate username or email
            $checkQuery = "SELECT User_ID
                           FROM Users
                           WHERE Username = ?
                           OR Email = ?";

            $checkStmt = $conn->prepare($checkQuery);

            $checkStmt->bind_param("ss", $username, $email);

            $checkStmt->execute();

            $checkResult = $checkStmt->get_result();

            if ($checkResult->num_rows > 0) {

                $error = "Username or email already exists.";

            } else {

                // 7. Hash the password
                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // 8. Insert user into database
                $insertQuery = "INSERT INTO Users
                                (Username, Email, Password)
                                VALUES (?, ?, ?)";

                $insertStmt = $conn->prepare($insertQuery);

                $insertStmt->bind_param(
                    "sss",
                    $username,
                    $email,
                    $hashedPassword
                );

                $insertStmt->execute();

                // 9. Registration successful
                $success = "Registration successful! You can now log in.";

                $insertStmt->close();
            }

            $checkStmt->close();

        } catch (mysqli_sql_exception $e) {

            if ($e->getCode() == 1062) {
                $error = "Username or email already exists.";
            } else {
                $error = "Something went wrong. Please try again.";
            }

        }

    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>User Registration | University Library</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <div class="auth-container">

        <h2>Create an Account</h2>

        <p>Register to access the University Library System.</p>

        <?php if (!empty($success)): ?>

            <p class="success-message">
                <?php echo htmlspecialchars($success); ?>
            </p>

            <a href="login.php">Go to Login</a>

        <?php endif; ?>

        <?php if (!empty($error)): ?>

            <p class="error-message">
                <?php echo htmlspecialchars($error); ?>
            </p>

        <?php endif; ?>

        <?php if (empty($success)): ?>

            <form action="register.php" method="POST">

                <label>Username</label>
                <input
                    type="text"
                    name="username"
                    placeholder="Enter username"
                    maxlength="50"
                    required
                >

                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    placeholder="Enter email address"
                    maxlength="100"
                    required
                >

                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Enter password"
                    required
                >

                <label>Confirm Password</label>
                <input
                    type="password"
                    name="confirm_password"
                    placeholder="Confirm password"
                    required
                >

                <button type="submit">Register</button>

            </form>

            <p>
                Already have an account?
                <a href="login.php">Login here</a>
            </p>

        <?php endif; ?>

    </div>

</body>
</html>
