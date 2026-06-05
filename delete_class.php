<?php
session_start();

if (!isset($_SESSION["UserID"])) {
    header("Location: ../login.php");
    exit();
}

include "../config/db.php";

if (isset($_GET["id"])) {

    $classID = $_GET["id"];

// check if any pupil is still in this class
    $checkSql = "SELECT COUNT(*) AS total FROM pupil WHERE ClassID = ?";
    $checkStmt = mysqli_prepare($conn, $checkSql);
    mysqli_stmt_bind_param($checkStmt, "i", $classID);
    mysqli_stmt_execute($checkStmt);
    $checkResult = mysqli_stmt_get_result($checkStmt);
    $row = mysqli_fetch_assoc($checkResult);

    if ($row["total"] > 0) {
 // do not delete class if pupils are using it
        header("Location: view_classes.php?error=class_has_pupils");
        exit();
    } else {
 // delete class if no pupils are linked
        $sql = "DELETE FROM `class` WHERE ClassID = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $classID);
        mysqli_stmt_execute($stmt);

        header("Location: view_classes.php?deleted=1");
        exit();
    }
}

header("Location: view_classes.php");
exit();
?>