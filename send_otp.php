\<?php
include "db.php";

$email=$_POST['email'];
$otp=rand(100000,999999);
$hash=password_hash($otp,PASSWORD_DEFAULT);
$exp=date("Y-m-d H:i:s",strtotime("+5 min"));

$stmt=$conn->prepare("UPDATE users SET otp_code=?,otp_expiry=?,otp_attempts=0 WHERE email=?");
$stmt->bind_param("sss",$hash,$exp,$email);
$stmt->execute();

echo "OTP: $otp <br><a href='verify_otp.php?email=$email'>Verify</a>";
?>