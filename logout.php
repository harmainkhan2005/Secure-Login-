<?php
session_start();
session_destroy();
header("Location: terminal_login.html");
?>