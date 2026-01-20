<?php
require 'session.php';
require 'db.php';

$error = "";

/* Generate CSRF Token */
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // CSRF validation
    if (!isset($_POST['csrf_token']) ||
        $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Invalid request");
    }

    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!$email || empty($password)) {
        $error = "Invalid email or password";
    } else {

        $stmt = $conn->prepare(
            "SELECT id, password FROM users WHERE email = ?"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($user = $result->fetch_assoc()) {

            if (password_verify($password, $user['password'])) {

                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];

                header("Location: dashboard.php");
                exit;
            }
        }

        $error = "Invalid email or password";
    }
}
?>

<!DOCTYPE html>
<html>
<body>
<h2>Login</h2>

<form method="POST">
    <input type="hidden" name="csrf_token"
           value="<?php echo $_SESSION['csrf_token']; ?>">

    Email: <input type="email" name="email" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit">Login</button>
</form>

<p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
<a href="signup.php">Signup</a>
</body>
</html>