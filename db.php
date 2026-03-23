<?php
session_start();

if (!isset($_SESSION['user'])) {
    die("❌ Session not working");
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>✅ Dashboard Opened</h2>

<p>Welcome <?php echo $_SESSION['user']; ?></p>

</body>
</html>