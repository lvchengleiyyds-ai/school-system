<?php
session_start();

if (!isset($_SESSION["UserID"])) {
    header("Location: ../login.php");
    exit();
}

include "../config/db.php";

$message = "";

$teacherResult = mysqli_query($conn, "SELECT TeacherID, Name FROM teacher");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $className = $_POST["class_name"];
    $capacity = $_POST["capacity"];
    $teacherID = $_POST["teacher_id"];

    if ($className == "" || $capacity == "" || $teacherID == "") {
        $message = "Please fill in all fields.";
    } else {
        $sql = "INSERT INTO `class` (ClassName, Capacity, TeacherID)
                VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sii", $className, $capacity, $teacherID);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Class added.";
        } else {
            $message = "Error adding class.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Class</title>
    <link rel="stylesheet" href="../css/style.css?v=12">
</head>
<body>

<div class="form-container">
    <h1>Add Class</h1>

    <p>
        <a href="../dashboard.php">Back to Dashboard</a> |
        <a href="view_classes.php">View Classes</a>
    </p>

    <?php
    if ($message != "") {
        echo "<p class='success'>$message</p>";
    }
    ?>

    <form method="POST">
        <label>Class Name</label>
        <input type="text" name="class_name">

        <label>Capacity</label>
        <input type="number" name="capacity">

        <label>Teacher</label>
        <select name="teacher_id">
            <option value="">Select teacher</option>

            <?php
            while ($teacher = mysqli_fetch_assoc($teacherResult)) {
                echo "<option value='" . $teacher["TeacherID"] . "'>";
                echo $teacher["Name"];
                echo "</option>";
            }
            ?>
        </select>

        <button type="submit">Add Class</button>
    </form>
</div>

</body>
</html>