<?php
session_start();
session_unset();
session_destroy();

header("Location: auth/login_register.php");
exit;
?>
