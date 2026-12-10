<?php

session_start();

// Check if user is already logged in, redirect to dashboard
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}

//DB Settings
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "user_auth";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Get username and password from $_POST
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // 2. Connect to DB (mysqli_connect)
    $conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
    if (!$conn) {
        $error = "Could not connect to the database. Is MySQL running in XAMPP?";
    } else {
        // 3. Prepare a query to select user by username
        $stmt = mysqli_prepare($conn, "SELECT password_hash FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);

        // 4. Execute query and get result
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        // 5. If user exists, get the stored password_hash
        if ($row = mysqli_fetch_assoc($result)) {
            // 6. Use password_verify() to check if submitted password matches the hash
            if (password_verify($password, $row['password_hash'])) {
                // 7. If it matches: 
                session_regenerate_id(true);
                $_SESSION['username'] = $username;
                mysqli_stmt_close($stmt);
                mysqli_close($conn);
                header("Location: dashboard.php");
                exit();
            }
        }

        // 8. Else, set $error = "Invalid username or password.";
        if ($error === "") {
            $error = "Invalid username or password.";
        }
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="card">
        <h2>Sign in</h2>
        <p class="subtitle">Enter your username and password to continue.</p>

        <?php if (!empty($error)): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required autofocus>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <input type="submit" value="Login">
        </form>
    </main>
</body>
</html>
