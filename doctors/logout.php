<?php
setcookie('doctor_id', '', time() - 3600, '/');
setcookie('doctor_name', '', time() - 3600, '/');
header('Location: ../home.php');
exit;
?>