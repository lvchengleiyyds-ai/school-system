<?php
session_start();

// check login
if (!isset($_SESSION["UserID"])) {
    header("Location: ../login.php");
    exit();
}

include "../config/db.php";

// get class list with teacher name
$sql = "
SELECT 
    `class`.ClassID,
    `class`.ClassName,
    `class`.Capacity,
    teacher.Name AS TeacherName
FROM `class`
LEFT JOIN teacher
    ON `class`.TeacherID = teacher.TeacherID
ORDER BY `class`.ClassID DESC
";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Database query failed.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Classes</title>
    <link rel="stylesheet" href="../css/style.css?v=12">
</head>
<body>

<div class="page-container">
    <h1>View Classes</h1>

    <p>
        <a href="../dashboard.php">Back to Dashboard</a> |
        <a href="add_class.php">Add New Class</a> |
        <a href="../logout.php">Logout</a>
    </p>

    <table>
        <tr>
            <th>Class ID</th>
            <th>Class Name</th>
            <th>Capacity</th>
            <th>Teacher</th>
            <th>Action</th>
        </tr>

        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {

                echo "<tr>";
                echo "<td>" . $row["ClassID"] . "</td>";
                echo "<td>" . $row["ClassName"] . "</td>";
                echo "<td>" . $row["Capacity"] . "</td>";
                echo "<td>" . $row["TeacherName"] . "</td>";
                echo "<td>
                        <a class='delete-btn' href='delete_class.php?id=" . $row["ClassID"] . "' onclick='return confirm(\"Delete this class?\");'>Delete</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No classes found.</td></tr>";
        }
        ?>
    </table>
</div>

</body>
</html>