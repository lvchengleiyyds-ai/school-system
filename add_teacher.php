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
    $phone = trim($_POST["phone"]);
    $salary = trim($_POST["salary"]);
    $backgroundCheck = trim($_POST["background_check"]);

    if ($name == "" || $phone == "") {
        $message = "Please enter teacher name and phone.";
    } else {
        $sql = "INSERT INTO teacher (Name, Address, Phone, Salary, BackgroundCheck)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sssdi", $name, $address, $phone, $salary, $backgroundCheck);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Teacher added.";
        } else {
            $message = "Teacher could not be added.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Teacher</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="form-container">
    <h1>Add Teacher</h1>

    <p>
        <a href="../dashboard.php">Back to Dashboard</a> |
        <a href="view_teachers.php">View Teachers</a>
    </p>

    <?php
    if ($message != "") {
        echo "<p class='success'>" . $message . "</p>";
    }
    ?>

    <form method="POST" action="">
        <label>Teacher Name</label>
        <input type="text" name="name">

        <label>Address</label>
        <input type="text" name="address">

        <label>Phone</label>
        <input type="text" name="phone">

        <label>Salary</label>
        <input type="number" step="0.01" name="salary">

        <label>Background Check</label>
        <select name="background_check">
            <option value="1">Yes</option>
            <option value="0">No</option>
        </select>

        <button type="submit">Add Teacher</button>
    </form>
</div>

</body>
</html>