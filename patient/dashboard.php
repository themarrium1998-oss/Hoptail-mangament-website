<?php ob_start(); ?>
<?php include '../components/connect.php'; ?>
<?php
if (!isset($_COOKIE['user_id'])) {
    header('Location: login.php');
    exit;
}
$user_id = $_COOKIE['user_id'];

// Fetch patient info
$stmt = $CONN->prepare("SELECT * FROM patients WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $user_id]);
$patient = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$patient) {
    header('Location: login.php');
    exit;
}

// Counts
$total_apt = $CONN->prepare("SELECT COUNT(*) FROM appointments WHERE user_id = :uid");
$total_apt->execute([':uid' => $user_id]);
$total_appointments = $total_apt->fetchColumn();

$pending = $CONN->prepare("SELECT COUNT(*) FROM appointments WHERE user_id = :uid AND booking_status = 'Pending'");
$pending->execute([':uid' => $user_id]);
$pending_count = $pending->fetchColumn();

$confirmed = $CONN->prepare("SELECT COUNT(*) FROM appointments WHERE user_id = :uid AND booking_status = 'Confirmed'");
$confirmed->execute([':uid' => $user_id]);
$confirmed_count = $confirmed->fetchColumn();

// Latest 5 appointments
$recent = $CONN->prepare("SELECT a.*, d.name as doctor_name FROM appointments a LEFT JOIN doctors d ON a.doctor_id = d.id WHERE a.user_id = :uid ORDER BY a.date DESC LIMIT 5");
$recent->execute([':uid' => $user_id]);
$recent_appointments = $recent->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — DentiCare</title>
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
        <a href="dashboard.php" class="active"><i class="bx bx-grid-alt"></i> Dashboard</a>
        <a href="appointments.php"><i class="bx bx-calendar-check"></i> Appointments</a>
        <a href="prescriptions.php"><i class="bx bx-capsule"></i> Prescriptions</a>
        <a href="profile.php"><i class="bx bx-user"></i> Profile</a>
        <a href="../contact.php"><i class="bx bx-plus-medical"></i> Book Appointment</a>
        <a href="logout.php" class="logout-link"><i class="bx bx-log-out"></i> Logout</a>
    </nav>
</div>

<!-- MAIN CONTENT -->
<div class="panel-main">

    <!-- TOPBAR -->
    <div class="topbar">
        <h2>Dashboard</h2>
        <div class="topbar-user">
            <i class="bx bx-user-circle"></i>
            <span><?php echo htmlspecialchars($patient['name']); ?></span>
        </div>
    </div>

    <!-- WELCOME BANNER -->
    <div class="welcome-banner">
        <div>
            <h3>Welcome back, <?php echo htmlspecialchars(explode(' ', $patient['name'])[0]); ?>!</h3>
            <p>Here's a summary of your dental care activity.</p>
        </div>
        <a href="../contact.php" class="btn">+ Book Appointment</a>
    </div>

    <!-- STAT CARDS -->
    <div class="stat-grid">
        <div class="stat-card">
            <i class="bx bx-calendar"></i>
            <div>
                <h4><?php echo $total_appointments; ?></h4>
                <p>Total Appointments</p>
            </div>
        </div>
        <div class="stat-card pending">
            <i class="bx bx-time"></i>
            <div>
                <h4><?php echo $pending_count; ?></h4>
                <p>Pending</p>
            </div>
        </div>
        <div class="stat-card confirmed">
            <i class="bx bx-check-circle"></i>
            <div>
                <h4><?php echo $confirmed_count; ?></h4>
                <p>Confirmed</p>
            </div>
        </div>
    </div>

    <!-- RECENT APPOINTMENTS TABLE -->
    <div class="panel-card">
        <div class="panel-card-head">
            <h3>Recent Appointments</h3>
            <a href="appointments.php">View All</a>
        </div>

        <?php if (count($recent_appointments) > 0): ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Doctor</th>
                        <th>Department</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_appointments as $i => $apt): ?>
                    <tr>
                        <td><?php echo $i + 1; ?></td>
                        <td><?php echo htmlspecialchars($apt['doctor_name'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($apt['departments']); ?></td>
                        <td><?php echo htmlspecialchars($apt['date']); ?></td>
                        <td><?php echo htmlspecialchars($apt['time']); ?></td>
                        <td><span class="badge <?php echo strtolower($apt['booking_status']); ?>"><?php echo htmlspecialchars($apt['booking_status']); ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
            <p class="empty-msg">No appointments yet. <a href="../contact.php">Book your first one →</a></p>
        <?php endif; ?>
    </div>

</div>

</body>
</html>
<?php ob_end_flush(); ?>