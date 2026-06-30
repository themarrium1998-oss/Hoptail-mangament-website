<?php ob_start(); ?>
<?php include '../components/connect.php'; ?>
<?php
if (isset($_COOKIE['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } else {
        $stmt = $CONN->prepare("SELECT * FROM patients WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $patient = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($patient && password_verify($password, $patient['password'])) {
            setcookie('user_id', $patient['id'], time() + (86400 * 30), '/');
            setcookie('user_name', $patient['name'], time() + (86400 * 30), '/');
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Login — DentiCare</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
   <link rel="stylesheet" href="../css/user_style.css">
   <link rel="stylesheet" href="css/patient_style.css">
</head>
<body class="auth-body">

<div class="auth-wrapper">

    <div class="auth-brand">
        <img src="../image/header_logo.avif" alt="DentiCare Logo">
        <h2>Welcome Back</h2>
        <p>Sign in to manage your appointments and health records.</p>
    </div>

    <?php if ($error): ?>
        <div class="form-alert error"><i class="bx bx-error-circle"></i> <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form class="auth-form" method="POST" action="login.php">

        <div class="form-group">
            <label for="email">Email Address</label>
            <div class="input-icon">
                <i class="bx bx-envelope"></i>
                <input type="email" id="email" name="email" placeholder="you@example.com" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <div class="input-icon">
                <i class="bx bx-lock-alt"></i>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>
        </div>

        <button type="submit" name="login" class="auth-btn">Sign In</button>

        <p class="auth-switch">Don't have an account? <a href="register.php">Register here</a></p>
        <p class="auth-switch"><a href="../home.php">← Back to Home</a></p>

    </form>

</div>

</body>
</html>
<?php ob_end_flush(); ?>