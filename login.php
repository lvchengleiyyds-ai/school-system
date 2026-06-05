<?php
session_start();
include "config/db.php";

$error = "";

// run when login form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if ($username == "" || $password == "") {
        $error = "Please enter username and password.";
    } else {

        // check user from database
        $sql = "SELECT * FROM users WHERE Username = ?";
        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);

            // compare password
            if ($password == $user["PasswordHash"]) {

                $_SESSION["UserID"] = $user["UserID"];
                $_SESSION["Username"] = $user["Username"];
                $_SESSION["Role"] = $user["Role"];

                header("Location: dashboard.php");
                exit();

            } else {
                $error = "Invalid username or password.";
            }

        } else {
            $error = "Invalid username or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - School Management System</title>
    <link rel="stylesheet" href="css/style.css?v=5">
</head>
<body>

<div class="school-login-page">

    <div class="top-title">
        <h2>Manchester Primary School</h2>
        <p>School Management System</p>
    </div>

    <div class="login-panel">

        <h2>Staff Login</h2>
        <p class="login-subtitle">Account Login</p>

        <?php
        if ($error != "") {
            echo "<p class='error'>" . $error . "</p>";
        }
        ?>

        <form method="POST" action="">
            <label>Username</label>
            <input type="text" name="username" placeholder="Enter username" value="admin">

            <label>Password</label>
            <input type="password" name="password" placeholder="Enter password" value="admin123">

            <button type="submit">Login</button>
        </form>

<div class="login-bottom">
    <a href="help.php">Need help?</a>
</div>

    </div>

    <div class="footer-text">
        Back-End Development Project - School Management System
    </div>

</div>

</body>
</html>