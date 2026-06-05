<?php
session_start();

if (!isset($_SESSION["UserID"])) {
    header("Location: ../login.php");
    exit();
}

include "../config/db.php";

$sql = "SELECT * FROM teacher ORDER BY TeacherID DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Database query failed.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Teachers</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="page-container">
    <h1>View Teachers</h1>

    <p>
        <a href="../dashboard.php">Back to Dashboard</a> |
        <a href="add_teacher.php">Add Teacher</a> |
        <a href="../logout.php">Logout</a>
    </p>

    <table>
        <tr>
            <th>ID</th>
            <th>Teacher Name</th>
            <th>Address</th>
            <th>Phone</th>
            <th>Salary</th>
            <th>Background Check</th>
            <th>Action</th>
        </tr>

        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {

                if ($row["BackgroundCheck"] == 1) {
                    $check = "Yes";
                } else {
                    $check = "No";
                }

                echo "<tr>";
                echo "<td>" . $row["TeacherID"] . "</td>";
                echo "<td>" . $row["Name"] . "</td>";
                echo "<td>" . $row["Address"] . "</td>";
                echo "<td>" . $row["Phone"] . "</td>";
                echo "<td>" . $row["Salary"] . "</td>";
                echo "<td>" . $check . "</td>";
                echo "<td>
                        <a class='delete-btn' href='delete_teacher.php?id=" . $row["TeacherID"] . "' onclick='return confirm(\"Delete this teacher?\");'>Delete</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No teachers found.</td></tr>";
        }
        ?>
    </table>
</div>

</body>
</html>