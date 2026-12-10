<?php
/**
 * dashboard.php - Protected page. Only logged-in users can see it.
 */
session_start();

// Session protection: no session username -> back to login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="card">
        <h2>Dashboard</h2>
        <p class="welcome">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
        <p class="subtitle">You are signed in.</p>
        <a class="button" href="logout.php">Logout</a>
    </main>
</body>
</html>
