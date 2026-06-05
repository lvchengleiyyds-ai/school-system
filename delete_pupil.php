<?php
session_start();

if (!isset($_SESSION["UserID"])) {
    header("Location: ../login.php");
    exit();
}

include "../config/db.php";

if (isset($_GET["id"])) {

    $pupilID = $_GET["id"];

    // delete parent link first
    $linkSql = "DELETE FROM pupil_parent_link WHERE PupilID = ?";
    $linkStmt = mysqli_prepare($conn, $linkSql);
    mysqli_stmt_bind_param($linkStmt, "i", $pupilID);
    mysqli_stmt_execute($linkStmt);

    // delete pupil
    $sql = "DELETE FROM pupil WHERE PupilID = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $pupilID);
    mysqli_stmt_execute($stmt);
}

header("Location: view_pupils.php");
exit();
?>