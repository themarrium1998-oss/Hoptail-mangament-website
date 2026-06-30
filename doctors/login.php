<?php ob_start(); ?>
<?php include '../components/connect.php'; ?>
<?php
if (isset($_COOKIE['doctor_id'])) {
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
        $stmt = $CONN->prepare("SELECT * FROM doctors WHERE email = :email AND status = 'Active' LIMIT 1");
        $stmt->execute([':email' => $email]);
        $doctor = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($doctor && password_verify($password, $doctor['password'])) {
            setcookie('doctor_id', $doctor['id'], time() + (86400 * 30), '/');
            setcookie('doctor_name', $doctor['name'], time() + (86400 * 30), '/');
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
    <title>Doctor Login — DentiCare</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="../css/user_style.css">
    <link rel="stylesheet" href="css/doctor_style.css">
</head>
<body class="auth-body">

<div class="auth-wrapper">
    <div class="auth-brand">
        <img src="../image/header_logo.avif" alt="DentiCare Logo">
        <h2>Doctor Login</h2>
        <p>Sign in to manage your appointments and patients.</p>
    </div>

    <?php if ($error): ?>
        <div class="form-alert error"><i class="bx bx-error-circle"></i> <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form class="auth-form" method="POST" action="login.php">
        <div class="form-group">
            <label for="email">Email Address</label>
            <div class="input-icon">
                <i class="bx bx-envelope"></i>
                <input type="email" id="email" name="email" placeholder="you@denticare.com" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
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
        <p class="auth-switch"><a href="../home.php">← Back to Home</a></p>
    </form>
</div>

</body>
</html>
<?php ob_end_flush(); ?>