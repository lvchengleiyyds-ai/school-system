<?php
session_start();

if (!isset($_SESSION["UserID"])) {
    header("Location: ../login.php");
    exit();
}

include "../config/db.php";

if (isset($_GET["id"])) {

    $parentID = $_GET["id"];

    // delete link records first
    $linkSql = "DELETE FROM pupil_parent_link WHERE ParentID = ?";
    $linkStmt = mysqli_prepare($conn, $linkSql);
    mysqli_stmt_bind_param($linkStmt, "i", $parentID);
    mysqli_stmt_execute($linkStmt);

    // delete parent
    $sql = "DELETE FROM parent WHERE ParentID = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $parentID);
    mysqli_stmt_execute($stmt);
}

header("Location: view_parents.php");
exit();
?>