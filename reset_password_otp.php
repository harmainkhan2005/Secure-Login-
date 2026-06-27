<?php $email=$_GET['email']; ?>

<form action="update_password_otp.php" method="POST">
<input type="hidden" name="email" value="<?php echo $email; ?>">
<input type="password" name="password">
<button>Update</button>
</form>