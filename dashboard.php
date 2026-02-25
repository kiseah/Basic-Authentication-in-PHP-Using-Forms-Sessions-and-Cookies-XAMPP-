<?php
session_start();

// Testing Scenario 1 & 5: If no session, redirect to form
if (!isset($_SESSION['name']) || !isset($_SESSION['email'])) {
    header("Location: form.php");
    exit();
}
?>

<h1>Dashboard</h1>
<hr>
<p>Welcome, <b><?php echo $_SESSION['name']; ?></b>!</p>
<p>Email: <?php echo $_SESSION['email']; ?></p>

<p>Cookie Value: <?php echo $_COOKIE['user_name'] ?? 'No cookie found'; ?></p>

<a href="logout.php">Logout</a>