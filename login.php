<?php
/**
 * login.php - Login page + authentication logic
 * The form posts back to this same file (POST).
 */
session_start();

// If already logged in, skip the login page
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}

// Database settings (XAMPP defaults: user "root", empty password)
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "user_auth";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Get username and password from the form
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // 2. Connect to the database
    $conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
    if (!$conn) {
        $error = "Could not connect to the database. Is MySQL running in XAMPP?";
    } else {
        // 3. Prepared statement (protects against SQL injection)
        $stmt = mysqli_prepare($conn, "SELECT password_hash FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);

        // 4. Execute and get the result
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        // 5. If the user exists, fetch the stored hash
        if ($row = mysqli_fetch_assoc($result)) {
            // 6. Compare the typed password with the stored hash
            if (password_verify($password, $row['password_hash'])) {
                // 7. Success: start session and redirect
                session_regenerate_id(true);
                $_SESSION['username'] = $username;
                mysqli_stmt_close($stmt);
                mysqli_close($conn);
                header("Location: dashboard.php");
                exit();
            }
        }

        // 8. Wrong username or password (same message for both, on purpose)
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
