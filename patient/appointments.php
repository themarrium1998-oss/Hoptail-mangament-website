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

// All appointments for this patient
$apts = $CONN->prepare("SELECT a.*, d.name as doctor_name, d.specialization FROM appointments a LEFT JOIN doctors d ON a.doctor_id = d.id WHERE a.user_id = :uid ORDER BY a.date DESC");
$apts->execute([':uid' => $user_id]);
$appointments = $apts->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments — DentiCare</title>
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
        <a href="appointments.php" class="active"><i class="bx bx-calendar-check"></i> Appointments</a>
        <a href="prescriptions.php"><i class="bx bx-capsule"></i> Prescriptions</a>
        <a href="profile.php"><i class="bx bx-user"></i> Profile</a>
        <a href="../contact.php"><i class="bx bx-plus-medical"></i> Book Appointment</a>
        <a href="logout.php" class="logout-link"><i class="bx bx-log-out"></i> Logout</a>
    </nav>
</div>

<!-- MAIN CONTENT -->
<div class="panel-main">

    <div class="topbar">
        <h2>My Appointments</h2>
        <div class="topbar-user">
            <i class="bx bx-user-circle"></i>
            <span><?php echo htmlspecialchars($patient['name']); ?></span>
        </div>
    </div>

    <div class="panel-card">
        <div class="panel-card-head">
            <h3>All Appointments</h3>
            <a href="../contact.php" class="btn">+ Book New</a>
        </div>

        <?php if (count($appointments) > 0): ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Doctor</th>
                        <th>Department</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Booking Status</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $i => $apt): ?>
                    <tr>
                        <td><?php echo $i + 1; ?></td>
                        <td><?php echo htmlspecialchars($apt['doctor_name'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($apt['departments']); ?></td>
                        <td><?php echo htmlspecialchars($apt['date']); ?></td>
                        <td><?php echo htmlspecialchars($apt['time']); ?></td>
                        <td><span class="badge <?php echo strtolower($apt['booking_status']); ?>"><?php echo htmlspecialchars($apt['booking_status']); ?></span></td>
                        <td><span class="badge <?php echo strtolower($apt['status']); ?>"><?php echo htmlspecialchars($apt['status']); ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
            <p class="empty-msg">You have no appointments yet. <a href="../contact.php">Book one now →</a></p>
        <?php endif; ?>
    </div>

</div>

</body>
</html>
<?php ob_end_flush(); ?>