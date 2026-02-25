<?php
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect data
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

    // Testing Scenario 2: Validate fields are not empty
    if (!empty($name) && !empty($email)) {
        // Store in Session for Scenario 1 & 3
        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;

        // Store in Cookie
        setcookie("user_name", $name, time() + 3600, "/");

        // Redirect to dashboard
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Both fields are required!";
    }
}
?>

<h2>Login Form</h2>
<?php if($error) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST" action="form.php">
    Name: <input type="text" name="name"><br><br>
    Email: <input type="email" name="email"><br><br>
    <button type="submit">Login</button>
</form>