<?php
// Tampilkan pesan error/success jika ada
if (isset($_SESSION['error'])) {
  echo '<div style="color: red; padding: 10px; margin-bottom: 10px; border: 1px solid red;">' . $_SESSION['error'] . '</div>';
  unset($_SESSION['error']);
}

if (isset($_SESSION['success'])) {
  echo '<div style="color: green; padding: 10px; margin-bottom: 10px; border: 1px solid green;">' . $_SESSION['success'] . '</div>';
  unset($_SESSION['success']);
}

if (isset($error)) {
  echo '<div style="color: red; padding: 10px; margin-bottom: 10px; border: 1px solid red;">' . $error . '</div>';
}
?>

<form action="index.php?c=auth&m=loginProcess" method="POST">
  <h2>Login</h2>
  <input type="text" name="username" placeholder="Username" required>
  <input type="password" name="password" placeholder="Password" required>
  <button type="submit">Login</button>
</form>