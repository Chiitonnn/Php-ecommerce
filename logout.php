<?php
session_start();
session_destroy();
header("Location: /php_exam/index.php");
exit();
?>
