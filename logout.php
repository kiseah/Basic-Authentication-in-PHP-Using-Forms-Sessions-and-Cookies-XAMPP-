<?php
session_start();

// Testing Scenario 5: Destroy session and remove cookie
session_unset();
session_destroy();

// Remove cookie by setting expiration to the past
setcookie("user_name", "", time() - 3600, "/");

// Redirect back to form
header("Location: form.php");
exit();
?>