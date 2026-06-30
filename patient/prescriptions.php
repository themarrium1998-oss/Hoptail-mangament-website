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

// Get prescriptions linked to this patient's appointments
$presc = $CONN->prepare("
    SELECT p.*, a.date as apt_date, a.departments, d.name as doctor_name
    FROM prescription p
    JOIN appointments a ON p.appointment_id = a.id
    LEFT JOIN doctors d ON a.doctor_id = d.id
    WHERE a.user_id = :uid
    ORDER BY p.date DESC
");
$presc->execute([':uid' => $user_id]);
$prescriptions = $presc->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prescriptions — DentiCare</title>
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
        <a href="prescriptions.php" class="active"><i class="bx bx-capsule"></i> Prescriptions</a>
        <a href="profile.php"><i class="bx bx-user"></i> Profile</a>
        <a href="../contact.php"><i class="bx bx-plus-medical"></i> Book Appointment</a>
        <a href="logout.php" class="logout-link"><i class="bx bx-log-out"></i> Logout</a>
    </nav>
</div>

<!-- MAIN CONTENT -->
<div class="panel-main">

    <div class="topbar">
        <h2>My Prescriptions</h2>
        <div class="topbar-user">
            <i class="bx bx-user-circle"></i>
            <span><?php echo htmlspecialchars($patient['name']); ?></span>
        </div>
    </div>

    <?php if (count($prescriptions) > 0): ?>
        <?php foreach ($prescriptions as $p): ?>
        <div class="prescription-card">
            <div class="presc-header">
                <div>
                    <h3><?php echo htmlspecialchars($p['departments']); ?></h3>
                    <span>Dr. <?php echo htmlspecialchars($p['doctor_name'] ?? 'N/A'); ?> &nbsp;|&nbsp; <?php echo htmlspecialchars($p['apt_date']); ?></span>
                </div>
                <span class="badge <?php echo strtolower($p['status']); ?>"><?php echo htmlspecialchars($p['status']); ?></span>
            </div>
            <div class="presc-body">
                <div class="presc-item">
                    <i class="bx bx-search-alt"></i>
                    <div>
                        <label>Diagnosis</label>
                        <p><?php echo nl2br(htmlspecialchars($p['diagnosis'])); ?></p>
                    </div>
                </div>
                <div class="presc-item">
                    <i class="bx bx-capsule"></i>
                    <div>
                        <label>Medication</label>
                        <p><?php echo nl2br(htmlspecialchars($p['medication'])); ?></p>
                    </div>
                </div>
                <div class="presc-item">
                    <i class="bx bx-list-check"></i>
                    <div>
                        <label>Instructions</label>
                        <p><?php echo nl2br(htmlspecialchars($p['instruction'])); ?></p>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="panel-card">
            <p class="empty-msg">No prescriptions on record yet. They will appear here after a doctor adds them following your appointment.</p>
        </div>
    <?php endif; ?>

</div>

</body>
</html>
<?php ob_end_flush(); ?>