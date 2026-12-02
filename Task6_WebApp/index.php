
<?php

session_start();

// Check whether the user is logged in
if (!isset($_SESSION["user_id"])) {

    header("Location: auth/login.php");
    exit();

}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>University Library Management System</title>
</head>

<body>

    <h1>University Library Management System</h1>

    <h2>
        Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>!
    </h2>

    <p>You are successfully logged in.</p>

    <a href="auth/logout.php">Logout</a>

</body>
</html>
