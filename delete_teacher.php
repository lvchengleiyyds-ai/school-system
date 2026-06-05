<?php
session_start();

// check login
if (!isset($_SESSION["UserID"])) {
    header("Location: ../login.php");
    exit();
}

include "../config/db.php";

// check teacher id
if (isset($_GET["id"])) {

    $teacherID = $_GET["id"];

    // remove teacher from class first
    $updateSql = "UPDATE `class` SET TeacherID = NULL WHERE TeacherID = ?";
    $updateStmt = mysqli_prepare($conn, $updateSql);
    mysqli_stmt_bind_param($updateStmt, "i", $teacherID);
    mysqli_stmt_execute($updateStmt);

    // delete teacher
    $sql = "DELETE FROM teacher WHERE TeacherID = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $teacherID);
    mysqli_stmt_execute($stmt);
}

// back to teacher list
header("Location: view_teachers.php");
exit();
?>