<?php ob_start(); ?>
<?php include '../components/connect.php'; ?>
<?php
if (!isset($_COOKIE['user_id'])) {
    header('Location: login.php');
    exit;
}
$user_id = $_COOKIE['user_id'];

$stmt = $CONN->prepare("SELECT * FROM patients WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $user_id]);
$patient = $stmt->fetch(PDO::FETCH_ASSOC);

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name    = trim($_POST['name'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $dob     = trim($_POST['dob'] ?? '');
    $email   = trim($_POST['email'] ?? '');

    if ($name === '' || $contact === '' || $dob === '' || $email === '') {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $upd = $CONN->prepare("UPDATE patients SET name = :name, contact = :contact, dob = :dob, email = :email WHERE id = :id");
        $done = $upd->execute([
            ':name'    => $name,
            ':contact' => $contact,
            ':dob'     => $dob,
            ':email'   => $email,
            ':id'      => $user_id,
        ]);
        if ($done) {
            setcookie('user_name', $name, time() + (86400 * 30), '/');
            $success = 'Profile updated successfully.';
            $patient['name']    = $name;
            $patient['contact'] = $contact;
            $patient['dob']     = $dob;
            $patient['email']   = $email;
        } else {
            $error = 'Update failed. Please try again.';
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current = trim($_POST['current_password'] ?? '');
    $new     = trim($_POST['new_password'] ?? '');
    $confirm = trim($_POST['confirm_new'] ?? '');

    if ($current === '' || $new === '' || $confirm === '') {
        $error = 'Please fill in all password fields.';
    } elseif (!password_verify($current, $patient['password'])) {
        $error = 'Current password is incorrect.';
    } elseif (strlen($new) < 6) {
        $error = 'New password must be at least 6 characters.';
    } elseif ($new !== $confirm) {
        $error = 'New passwords do not match.';
    } else {
        $hashed = password_hash($new, PASSWORD_DEFAULT);
        $upd = $CONN->prepare("UPDATE patients SET password = :password WHERE id = :id");
        $done = $upd->execute([':password' => $hashed, ':id' => $user_id]);
        if ($done) {
            $success = 'Password changed successfully.';
        } else {
            $error = 'Password update failed. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile — DentiCare</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
   <link rel="stylesheet" href="../css/user_style.css">
   <link rel="stylesheet" href="css/patient_style.css">
</head>
<body class="panel-body">

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-brand">
        <img src="../image/header_logo.avif" alt="DentiCare">
    </div>
    <nav class="sidebar-nav">
        <a href="dashboard.php"><i class="bx bx-grid-alt"></i> Dashboard</a>
        <a href="appointments.php"><i class="bx bx-calendar-check"></i> Appointments</a>
        <a href="prescriptions.php"><i class="bx bx-capsule"></i> Prescriptions</a>
        <a href="profile.php" class="active"><i class="bx bx-user"></i> Profile</a>
        <a href="../contact.php"><i class="bx bx-plus-medical"></i> Book Appointment</a>
        <a href="logout.php" class="logout-link"><i class="bx bx-log-out"></i> Logout</a>
    </nav>
</div>

<!-- MAIN CONTENT -->
<div class="panel-main">

    <div class="topbar">
        <h2>My Profile</h2>
        <div class="topbar-user">
            <i class="bx bx-user-circle"></i>
            <span><?php echo htmlspecialchars($patient['name']); ?></span>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="form-alert error"><i class="bx bx-error-circle"></i> <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="form-alert success"><i class="bx bx-check-circle"></i> <?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <!-- PROFILE DETAILS -->
    <div class="panel-card">
        <div class="panel-card-head">
            <h3>Personal Information</h3>
        </div>
        <form method="POST" action="profile.php" class="profile-form">
            <div class="form-row">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" required value="<?php echo htmlspecialchars($patient['name']); ?>">
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" required value="<?php echo htmlspecialchars($patient['email']); ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" name="contact" required value="<?php echo htmlspecialchars($patient['contact']); ?>">
                </div>
                <div class="form-group">
                    <label>Date of Birth</label>
                    <input type="date" name="dob" required value="<?php echo htmlspecialchars($patient['dob']); ?>">
                </div>
            </div>
            <button type="submit" name="update_profile" class="auth-btn" style="max-width:200px;">Save Changes</button>
        </form>
    </div>

    <!-- CHANGE PASSWORD -->
    <div class="panel-card" style="margin-top:1.5rem;">
        <div class="panel-card-head">
            <h3>Change Password</h3>
        </div>
        <form method="POST" action="profile.php" class="profile-form">
            <div class="form-row">
                <div class="form-group">
                    <label>Current Password</label>
                    <input type="password" name="current_password" placeholder="••••••••" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="new_password" placeholder="Min. 6 characters" required>
                </div>
                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input type="password" name="confirm_new" placeholder="Re-enter new password" required>
                </div>
            </div>
            <button type="submit" name="change_password" class="auth-btn" style="max-width:200px;">Update Password</button>
        </form>
    </div>

</div>

</body>
</html>
<?php ob_end_flush(); ?>