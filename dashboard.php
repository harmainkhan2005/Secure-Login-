<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: terminal_login.html");
?>

<link rel="stylesheet" href="terminal.css">

<pre>
████ ACCESS GRANTED ████

System Secure
Welcome Agent
</pre>

<a href="logout.php" style="color:#00ff9c;">Logout</a>