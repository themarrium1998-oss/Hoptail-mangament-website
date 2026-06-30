<?php ob_start(); ?>
<?php include '../components/connect.php'; ?>
<?php
if (!isset($_COOKIE['doctor_id'])) {
    header('Location: login.php');
    exit;
}
$doctor_id = $_COOKIE['doctor_id'];

$stmt = $CONN->prepare("SELECT * FROM doctors WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $doctor_id]);
$doctor = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$doctor) { header('Location: login.php'); exit; }

// Counts
$total = $CONN->prepare("SELECT COUNT(*) FROM appointments WHERE doctor_id = :did");
$total->execute([':did' => $doctor_id]);
$total_count = $total->fetchColumn();

$pending = $CONN->prepare("SELECT COUNT(*) FROM appointments WHERE doctor_id = :did AND booking_status = 'Pending'");
$pending->execute([':did' => $doctor_id]);
$pending_count = $pending->fetchColumn();

$confirmed = $CONN->prepare("SELECT COUNT(*) FROM appointments WHERE doctor_id = :did AND booking_status = 'Confirmed'");
$confirmed->execute([':did' => $doctor_id]);
$confirmed_count = $confirmed->fetchColumn();

$total_presc = $CONN->prepare("SELECT COUNT(*) FROM prescription p JOIN appointments a ON p.appointment_id = a.id WHERE a.doctor_id = :did");
$total_presc->execute([':did' => $doctor_id]);
$presc_count = $total_presc->fetchColumn();

// Recent appointments
$recent = $CONN->prepare("SELECT * FROM appointments WHERE doctor_id = :did ORDER BY date DESC LIMIT 5");
$recent->execute([':did' => $doctor_id]);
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
    <link rel="stylesheet" href="css/doctor_style.css">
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
        <a href="logout.php" class="logout-link"><i class="bx bx-log-out"></i> Logout</a>
    </nav>
</div>

<!-- MAIN -->
<div class="panel-main">

    <div class="topbar">
        <h2>Dashboard</h2>
        <div class="topbar-user">
            <i class="bx bx-user-circle"></i>
            <span>Dr. <?php echo htmlspecialchars($doctor['name']); ?></span>
        </div>
    </div>

    <div class="welcome-banner">
        <div>
            <h3>Welcome, Dr. <?php echo htmlspecialchars(explode(' ', $doctor['name'])[0]); ?>!</h3>
            <p><?php echo htmlspecialchars($doctor['specialization']); ?> &nbsp;|&nbsp; <?php echo htmlspecialchars($doctor['experience']); ?> years experience</p>
        </div>
    </div>

    <!-- STATS -->
    <div class="stat-grid">
        <div class="stat-card">
            <i class="bx bx-calendar"></i>
            <div>
                <h4><?php echo $total_count; ?></h4>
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
        <div class="stat-card presc">
            <i class="bx bx-capsule"></i>
            <div>
                <h4><?php echo $presc_count; ?></h4>
                <p>Prescriptions</p>
            </div>
        </div>
    </div>

    <!-- RECENT APPOINTMENTS -->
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
                        <th>Patient</th>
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
                        <td><?php echo htmlspecialchars($apt['name']); ?></td>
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
            <p class="empty-msg">No appointments assigned yet.</p>
        <?php endif; ?>
    </div>

</div>

</body>
</html>
<?php ob_end_flush(); ?>