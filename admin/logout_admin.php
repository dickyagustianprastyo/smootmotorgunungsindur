<?php
session_start();
if(isset($_SESSION['admin'])) {
    session_unset();
    session_destroy();
}
header("Location: login_admin.php");
exit;
?>
