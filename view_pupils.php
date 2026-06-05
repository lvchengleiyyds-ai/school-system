<?php
session_start();

if (!isset($_SESSION["UserID"])) {
    header("Location: ../login.php");
    exit();
}

include "../config/db.php";

// get pupil data
$sql = "
SELECT 
    pupil.PupilID,
    pupil.Name AS PupilName,
    pupil.DateOfBirth,
    pupil.Address,
    pupil.MedicalInfo,
    `class`.ClassName,
    parent.Name AS ParentName,
    pupil_parent_link.Relationship
FROM pupil
LEFT JOIN `class` 
    ON pupil.ClassID = `class`.ClassID
LEFT JOIN pupil_parent_link 
    ON pupil.PupilID = pupil_parent_link.PupilID
LEFT JOIN parent 
    ON pupil_parent_link.ParentID = parent.ParentID
ORDER BY pupil.PupilID DESC
";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Database query failed.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Pupils</title>
    <link rel="stylesheet" href="../css/style.css?v=13">
</head>
<body>

<div class="page-container">
    <h1>View Pupils</h1>

    <p>
        <a href="../dashboard.php">Back to Dashboard</a> |
        <a href="add_pupil.php">Add Pupil</a> |
        <a href="../logout.php">Logout</a>
    </p>

    <table>
        <tr>
            <th>ID</th>
            <th>Pupil Name</th>
            <th>Date of Birth</th>
            <th>Address</th>
            <th>Medical Info</th>
            <th>Class</th>
            <th>Parent</th>
            <th>Relationship</th>
            <th>Action</th>
        </tr>

        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row["PupilID"] . "</td>";
                echo "<td>" . $row["PupilName"] . "</td>";
                echo "<td>" . $row["DateOfBirth"] . "</td>";
                echo "<td>" . $row["Address"] . "</td>";
                echo "<td>" . $row["MedicalInfo"] . "</td>";
                echo "<td>" . $row["ClassName"] . "</td>";
                echo "<td>" . $row["ParentName"] . "</td>";
                echo "<td>" . $row["Relationship"] . "</td>";
                echo "<td>
                        <a class='delete-btn' href='delete_pupil.php?id=" . $row["PupilID"] . "' onclick='return confirm(\"Delete this pupil?\");'>Delete</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='9'>No pupils found.</td></tr>";
        }
        ?>
    </table>
</div>

</body>
</html>