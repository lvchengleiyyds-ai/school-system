<?php
session_start();

if (!isset($_SESSION["UserID"])) {
    header("Location: ../login.php");
    exit();
}

include "../config/db.php";

$message = "";

// get classes and parents for dropdowns
$classResult = mysqli_query($conn, "SELECT ClassID, ClassName FROM `class` ORDER BY ClassName ASC");
$parentResult = mysqli_query($conn, "SELECT ParentID, Name FROM parent ORDER BY Name ASC");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $dob = trim($_POST["date_of_birth"]);
    $address = trim($_POST["address"]);
    $medicalInfo = trim($_POST["medical_info"]);
    $classID = trim($_POST["class_id"]);
    $parentID = trim($_POST["parent_id"]);
    $relationship = trim($_POST["relationship"]);

    if ($name == "" || $dob == "" || $address == "" || $classID == "" || $parentID == "" || $relationship == "") {
        $message = "Please fill in all required fields.";
    } else {

        // add pupil first
        $sql = "INSERT INTO pupil (Name, DateOfBirth, Address, MedicalInfo, ClassID)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssssi", $name, $dob, $address, $medicalInfo, $classID);

        if (mysqli_stmt_execute($stmt)) {

            $pupilID = mysqli_insert_id($conn);

            // add parent link
            $linkSql = "INSERT INTO pupil_parent_link (PupilID, ParentID, Relationship)
                        VALUES (?, ?, ?)";

            $linkStmt = mysqli_prepare($conn, $linkSql);
            mysqli_stmt_bind_param($linkStmt, "iis", $pupilID, $parentID, $relationship);

            if (mysqli_stmt_execute($linkStmt)) {
                $message = "Pupil added.";
            } else {
                $message = "Pupil added, but parent link failed.";
            }

        } else {
            $message = "Pupil could not be added.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Pupil</title>
    <link rel="stylesheet" href="../css/style.css?v=13">
</head>
<body>

<div class="form-container">
    <h1>Add Pupil</h1>

    <p>
        <a href="../dashboard.php">Back to Dashboard</a> |
        <a href="view_pupils.php">View Pupils</a>
    </p>

    <?php
    if ($message != "") {
        echo "<p class='success'>" . $message . "</p>";
    }
    ?>

    <form method="POST" action="">
        <label>Pupil Name</label>
        <input type="text" name="name">

        <label>Date of Birth</label>
        <input type="date" name="date_of_birth">

        <label>Address</label>
        <input type="text" name="address">

        <label>Medical Info</label>
        <textarea name="medical_info" rows="3"></textarea>

        <label>Class</label>
        <select name="class_id">
            <option value="">Select class</option>

            <?php
            if ($classResult && mysqli_num_rows($classResult) > 0) {
                while ($class = mysqli_fetch_assoc($classResult)) {
                    echo "<option value='" . $class["ClassID"] . "'>";
                    echo $class["ClassName"];
                    echo "</option>";
                }
            }
            ?>
        </select>

        <label>Parent</label>
        <select name="parent_id">
            <option value="">Select parent</option>

            <?php
            if ($parentResult && mysqli_num_rows($parentResult) > 0) {
                while ($parent = mysqli_fetch_assoc($parentResult)) {
                    echo "<option value='" . $parent["ParentID"] . "'>";
                    echo $parent["ParentID"] . " - " . $parent["Name"];
                    echo "</option>";
                }
            }
            ?>
        </select>

        <label>Relationship</label>
        <select name="relationship">
            <option value="">Select relationship</option>
            <option value="Mother">Mother</option>
            <option value="Father">Father</option>
            <option value="Guardian">Guardian</option>
        </select>

        <button type="submit">Add Pupil</button>
    </form>
</div>

</body>
</html>