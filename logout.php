<?php
session_start();

// clear login session
session_unset();
session_destroy();

// go back to login page
header("Location: login.php");
exit();
?>