<?php
session_start();
include "db.php";

$username = $_POST['username'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
$stmt->bind_param("s", $username);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 1) {

$user = $res->fetch_assoc();

if ($user['failed_attempts'] >= 5 && strtotime($user['last_attempt']) > time()-300) {
    die("locked");
}

if (password_verify($password, $user['password'])) {

$conn->query("UPDATE users SET failed_attempts=0 WHERE id=".$user['id']);

session_regenerate_id(true);
$_SESSION['user_id']=$user['id'];

header("Location: dashboard.php");

} else {

$conn->query("UPDATE users SET failed_attempts=failed_attempts+1,last_attempt=NOW() WHERE id=".$user['id']);

echo "fail";
}

} else {
echo "fail";
}
?>