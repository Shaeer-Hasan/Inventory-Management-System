<?php
$password = "admin123";
$hashed_password = password_hash($password, PASSWORD_BCRYPT);
echo "Copy this hash into the user_password column in SQLyog: <br><b>" . $hashed_password . "</b>";
?>