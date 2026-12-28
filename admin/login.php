<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
   <h1>Login Admin</h1>
   
   <?php if (isset($_GET['error'])) { ?>
    <p style="color:red;">Username atau password salah.</p>
   <?php } ?>

   <form action="proses_login.php" method="POST">
      <p>
        <label>Username</label><br>
        <input type="text" name="username" required>
      </p>
      <p>
        <label>Password</label><br>
        <input type="password" name="password" required>
      </p>
      <button type="submit">Login</button>
   </form>
</body>
</html>