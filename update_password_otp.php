<?php
include "db.php";

$email=$_POST['email'];
$pass=password_hash($_POST['password'],PASSWORD_DEFAULT);

$conn->query("UPDATE users SET password='$pass',otp_code=NULL WHERE email='$email'");

echo "Password Updated";
?>