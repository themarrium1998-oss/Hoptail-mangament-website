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

// Update booking status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $apt_id        = trim($_POST['apt_id'] ?? '');
    $booking_status = trim($_POST['booking_status'] ?? '');

    $allowed = ['Pending', 'Confirmed', 'Cancelled', 'Completed'];
    if ($apt_id && in_array($booking_status, $allowed)) {
        $upd = $CONN->prepare("UPDATE appointments SET booking_status = :status WHERE id = :id AND doctor_id = :did");
        $upd->execute([':status' => $booking_status, ':id' => $apt_id, ':did' => $doctor_id]);
    }
    header('Location: appointments.php?updated=1');
    exit;
}

// Fetch all appointments for this doctor
$apts = $CONN->prepare("SELECT * FROM appointments WHERE doctor_id = :did ORDER BY date DESC");
$apts->execute([':did' => $doctor_id]);
$appointments = $apts->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments — DentiCare</title>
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
        <a href="dashboard.php"><i class="bx bx-grid-alt"></i> Dashboard</a>
        <a href="appointments.php" class="active"><i class="bx bx-calendar-check"></i> Appointments</a>
        <a href="prescriptions.php"><i class="bx bx-capsule"></i> Prescriptions</a>
        <a href="profile.php"><i class="bx bx-user"></i> Profile</a>
        <a href="logout.php" class="logout-link"><i class="bx bx-log-out"></i> Logout</a>
    </nav>
</div>

<!-- MAIN -->
<div class="panel-main">

    <div class="topbar">
        <h2>My Appointments</h2>
        <div class="topbar-user">
            <i class="bx bx-user-circle"></i>
            <span>Dr. <?php echo htmlspecialchars($doctor['name']); ?></span>
        </div>
    </div>

    <?php if (isset($_GET['updated'])): ?>
        <div class="form-alert success"><i class="bx bx-check-circle"></i> Appointment status updated successfully.</div>
    <?php endif; ?>

    <div class="panel-card">
        <div class="panel-card-head">
            <h3>All Appointments</h3>
        </div>

        <?php if (count($appointments) > 0): ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Patient</th>
                        <th>Email</th>
                        <th>Department</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Gender</th>
                        <th>Booking Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $i => $apt): ?>
                    <tr>
                        <td><?php echo $i + 1; ?></td>
                        <td><?php echo htmlspecialchars($apt['name']); ?></td>
                        <td><?php echo htmlspecialchars($apt['email']); ?></td>
                        <td><?php echo htmlspecialchars($apt['departments']); ?></td>
                        <td><?php echo htmlspecialchars($apt['date']); ?></td>
                        <td><?php echo htmlspecialchars($apt['time']); ?></td>
                        <td><?php echo htmlspecialchars($apt['gender']); ?></td>
                        <td><span class="badge <?php echo strtolower($apt['booking_status']); ?>"><?php echo htmlspecialchars($apt['booking_status']); ?></span></td>
                        <td>
                            <form method="POST" action="appointments.php" class="status-form">
                                <input type="hidden" name="apt_id" value="<?php echo htmlspecialchars($apt['id']); ?>">
                                <select name="booking_status" onchange="this.form.submit()">
                                    <option value="Pending"   <?php echo $apt['booking_status'] === 'Pending'   ? 'selected' : ''; ?>>Pending</option>
                                    <option value="Confirmed" <?php echo $apt['booking_status'] === 'Confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                    <option value="Cancelled" <?php echo $apt['booking_status'] === 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                    <option value="Completed" <?php echo $apt['booking_status'] === 'Completed' ? 'selected' : ''; ?>>Completed</option>
                                </select>
                                <button type="submit" name="update_status" class="update-btn"><i class="bx bx-check"></i></button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
            <p class="empty-msg">No appointments assigned to you yet.</p>
        <?php endif; ?>
    </div>

</div>

</body>
</html>
<?php ob_end_flush(); ?>