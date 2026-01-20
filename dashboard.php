<?php
require 'session.php';
require 'db.php';

if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$stmt = $conn->prepare(
    "SELECT email FROM users WHERE id = ?"
);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<body>
<h2>Dashboard</h2>

<p>Welcome,
<strong><?php echo htmlspecialchars($user['email']); ?></strong>
</p>

<a href="?logout=true">
    <button>Logout</button>
</a>

</body>
</html>