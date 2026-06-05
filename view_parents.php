<?php
session_start();

if (!isset($_SESSION["UserID"])) {
    header("Location: ../login.php");
    exit();
}

include "../config/db.php";

$sql = "SELECT * FROM parent ORDER BY ParentID DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Database query failed.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Parents</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="page-container">
    <h1>View Parents</h1>

    <p>
        <a href="../dashboard.php">Back to Dashboard</a> |
        <a href="add_parent.php">Add Parent</a> |
        <a href="../logout.php">Logout</a>
    </p>

    <table>
        <tr>
            <th>ID</th>
            <th>Parent Name</th>
            <th>Address</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Action</th>
        </tr>

        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row["ParentID"] . "</td>";
                echo "<td>" . $row["Name"] . "</td>";
                echo "<td>" . $row["Address"] . "</td>";
                echo "<td>" . $row["Email"] . "</td>";
                echo "<td>" . $row["Phone"] . "</td>";
                echo "<td>
                        <a class='delete-btn' href='delete_parent.php?id=" . $row["ParentID"] . "' onclick='return confirm(\"Delete this parent?\");'>Delete</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No parents found.</td></tr>";
        }
        ?>
    </table>
</div>

</body>
</html>