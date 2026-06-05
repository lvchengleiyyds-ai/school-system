<?php
session_start();

// check login
if (!isset($_SESSION["UserID"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Manchester Primary School</title>
    <link rel="stylesheet" href="css/style.css?v=8">
</head>
<body>

<div class="dashboard-page">

    <div class="dashboard-box">

        <h1>Manchester Primary School</h1>
        <h2>School Management System</h2>

        <p class="login-user">
            Logged in as: <strong><?php echo $_SESSION["Username"]; ?></strong>
        </p>

        <div class="dashboard-grid">

            <div class="dashboard-card">
                <h3>Pupils</h3>
                <p>Manage pupil records and pupil information.</p>
                <a href="pupils/view_pupils.php">View Pupils</a>
                <a href="pupils/add_pupil.php">Add Pupil</a>
            </div>

            <div class="dashboard-card">
                <h3>Teachers</h3>
                <p>Manage teacher details and staff records.</p>
                <a href="teachers/view_teachers.php">View Teachers</a>
                <a href="teachers/add_teacher.php">Add Teacher</a>
            </div>

            <div class="dashboard-card">
                <h3>Classes</h3>
                <p>Manage class information and assigned teachers.</p>
                <a href="classes/view_classes.php">View Classes</a>
                <a href="classes/add_class.php">Add Class</a>
            </div>

            <div class="dashboard-card">
                <h3>Parents</h3>
                <p>Manage parent contact details and pupil relationships.</p>
                <a href="parents/view_parents.php">View Parents</a>
                <a href="parents/add_parent.php">Add Parent</a>
            </div>

        </div>

        <div class="logout-area">
            <a href="logout.php">Logout</a>
        </div>

    </div>

</div>

</body>
</html>