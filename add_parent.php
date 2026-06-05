<?php
session_start();

if (!isset($_SESSION["UserID"])) {
    header("Location: ../login.php");
    exit();
}

include "../config/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $address = trim($_POST["address"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);

    if ($name == "" || $phone == "") {
        $message = "Please enter parent name and phone.";
    } else {
        $sql = "INSERT INTO parent (Name, Address, Email, Phone)
                VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssss", $name, $address, $email, $phone);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Parent added.";
        } else {
            $message = "Parent could not be added.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Parent</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="form-container">
    <h1>Add Parent</h1>

    <p>
        <a href="../dashboard.php">Back to Dashboard</a> |
        <a href="view_parents.php">View Parents</a>
    </p>

    <?php
    if ($message != "") {
        echo "<p class='success'>" . $message . "</p>";
    }
    ?>

    <form method="POST" action="">
        <label>Parent Name</label>
        <input type="text" name="name">

        <label>Address</label>
        <input type="text" name="address">

        <label>Email</label>
        <input type="email" name="email">

        <label>Phone</label>
        <input type="text" name="phone">

        <button type="submit">Add Parent</button>
    </form>
</div>

</body>
</html>