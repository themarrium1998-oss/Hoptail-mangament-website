<?php ob_start(); ?>
<?php include '../components/connect.php'; ?>
<?php
if (isset($_COOKIE['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $contact  = trim($_POST['contact'] ?? '');
    $dob      = trim($_POST['dob'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm  = trim($_POST['confirm_password'] ?? '');

    if ($name === '' || $email === '' || $contact === '' || $dob === '' || $password === '' || $confirm === '') {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        // Check if email already exists
        $check = $CONN->prepare("SELECT id FROM patients WHERE email = :email LIMIT 1");
        $check->execute([':email' => $email]);
        if ($check->fetch()) {
            $error = 'An account with this email already exists.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt   = $CONN->prepare("INSERT INTO patients (name, password, contact, dob, email) VALUES (:name, :password, :contact, :dob, :email)");
            $inserted = $stmt->execute([
                ':name'     => $name,
                ':password' => $hashed,
                ':contact'  => $contact,
                ':dob'      => $dob,
                ':email'    => $email,
            ]);

            if ($inserted) {
                header('Location: login.php?registered=1');
                exit;
            } else {
                $error = 'Something went wrong. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Register — DentiCare</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="../css/user_style.css">
    <link rel="stylesheet" href="css/patient_style.css">
</head>
<body class="auth-body">

<div class="auth-wrapper">

    <div class="auth-brand">
        <img src="../image/header_logo.avif" alt="DentiCare Logo">
        <h2>Create Your Account</h2>
        <p>Register to book appointments and manage your dental records.</p>
    </div>

    <?php if ($error): ?>
        <div class="form-alert error"><i class="bx bx-error-circle"></i> <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form class="auth-form" method="POST" action="register.php">

        <div class="form-group">
            <label for="name">Full Name</label>
            <div class="input-icon">
                <i class="bx bx-user"></i>
                <input type="text" id="name" name="name" placeholder="Your full name" required value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <div class="input-icon">
                <i class="bx bx-envelope"></i>
                <input type="email" id="email" name="email" placeholder="you@example.com" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="contact">Phone Number</label>
            <div class="input-icon">
                <i class="bx bx-phone"></i>
                <input type="tel" id="contact" name="contact" placeholder="(123) 456-7890" required value="<?php echo isset($_POST['contact']) ? htmlspecialchars($_POST['contact']) : ''; ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="dob">Date of Birth</label>
            <div class="input-icon">
                <i class="bx bx-calendar"></i>
                <input type="date" id="dob" name="dob" required max="<?php echo date('Y-m-d'); ?>" value="<?php echo isset($_POST['dob']) ? htmlspecialchars($_POST['dob']) : ''; ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <div class="input-icon">
                <i class="bx bx-lock-alt"></i>
                <input type="password" id="password" name="password" placeholder="Min. 6 characters" required>
            </div>
        </div>

        <div class="form-group">
            <label for="confirm_password">Confirm Password</label>
            <div class="input-icon">
                <i class="bx bx-lock"></i>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter password" required>
            </div>
        </div>

        <button type="submit" name="register" class="auth-btn">Create Account</button>

        <p class="auth-switch">Already have an account? <a href="login.php">Sign in here</a></p>
        <p class="auth-switch"><a href="../home.php">← Back to Home</a></p>

    </form>

</div>

</body>
</html>
<?php ob_end_flush(); ?>