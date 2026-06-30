<?php
    session_start();
    include '../components/connect.php';

    $error = '';

    if (isset($_POST['login_submit'])) {

        $email    = trim($_POST['email']);
        $password = trim($_POST['password']);

        if (empty($email) || empty($password)) {
            $error = 'Please fill in both fields.';
        } else {

            $stmt = $CONN->prepare("SELECT * FROM admin WHERE email = ?");
            $stmt->execute([$email]);
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($admin && password_verify($password, $admin['password'])) {
                $_SESSION['admin_id']    = $admin['id'];
                $_SESSION['admin_name']  = $admin['name'];
                $_SESSION['admin_email'] = $admin['email'];

                header('Location: dashboard.php');
                exit();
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
    <title>Admin Login — DentiCare</title>
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="css/admin_style.css">
</head>
<body>

    <div class="login-page">
        <div class="login-box">

            <div class="login-icon">
                <i class="bx bx-shield-quarter"></i>
            </div>

            <h2>Admin Login</h2>
            <p>Sign in to manage DentiCare</p>

            <?php if ($error): ?>
                <div class="alert-box"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form action="" method="post">
                <div class="input-group">
                    <i class="bx bx-envelope"></i>
                    <input type="email" name="email" placeholder="Admin Email" required>
                </div>

                <div class="input-group">
                    <i class="bx bx-lock-alt"></i>
                    <input type="password" name="password" placeholder="Password" required>
                </div>

                <button type="submit" name="login_submit" class="btn">Login</button>
            </form>

            <a href="../home.php" class="back-link"><i class="bx bx-arrow-back"></i> Back to Home</a>

        </div>
    </div>

</body>
</html>