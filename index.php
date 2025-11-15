<?php
session_start();
if (isset($_SESSION['admin_id'])) {
header('Location: admin.php');
exit;
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Login</title>
<link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
<div class="login-container">
<form id="loginForm" method="post" action="../api/login.php">
<h2>Admin Login</h2>
<label for="email">Email</label>
<input id="email" name="email" type="email" required>
<label for="password">Password</label>
<input id="password" name="password" type="password" required>
<button type="submit">Login</button>
<?php if (isset($_GET['error'])): ?>
<p class="error"><?php echo htmlspecialchars($_GET['error']); ?></p>
<?php endif; ?>
</form>
</div>
</body>
</html>