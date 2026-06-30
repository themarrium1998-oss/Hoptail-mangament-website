<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

include '../components/connect.php';

// Update booking status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $apt_id         = trim($_POST['apt_id'] ?? '');
    $booking_status = trim($_POST['booking_status'] ?? '');
    $allowed        = ['Pending', 'Confirmed', 'Cancelled', 'Completed'];

    if ($apt_id && in_array($booking_status, $allowed)) {
        $upd = $CONN->prepare("UPDATE appointments SET booking_status = :status WHERE id = :id");
        $upd->execute([':status' => $booking_status, ':id' => $apt_id]);
    }
    header('Location: appointments.php?updated=1');
    exit();
}

// Fetch all appointments with doctor name
$apts = $CONN->query("
    SELECT a.*, d.name as doctor_name
    FROM appointments a
    LEFT JOIN doctors d ON a.doctor_id = d.id
    ORDER BY a.date DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Appointments — DentiCare Admin</title>
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="css/admin_style.css">
</head>
<body>

<div class="admin-wrapper">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <i class="bx bx-shield-quarter"></i>
            <span>DentiCare Admin</span>
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard.php"><i class="bx bx-grid-alt"></i> Dashboard</a>
            <a href="manage_doctors.php"><i class="bx bx-plus-medical"></i> Doctors</a>
            <a href="manage_patients.php"><i class="bx bx-user"></i> Patients</a>
            <a href="appointments.php" class="active"><i class="bx bx-calendar"></i> Appointments</a>
            <a href="prescriptions.php"><i class="bx bx-capsule"></i> Prescriptions</a>
            <a href="logout.php" class="logout-link"><i class="bx bx-log-out"></i> Logout</a>
            <a href="services.php"><i class="bx bx-list-ul"></i> Services</a>
            <a href="income.php"><i class="bx bx-wallet"></i> Income</a>
            <a href="insurance.php"><i class="bx bx-shield"></i> Insurance</a>
            <a href="reports.php"><i class="bx bx-file"></i> Reports</a>
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <header class="admin-topbar">
            <h1>Appointments</h1>
            <p><?= date('l, F j, Y') ?></p>
        </header>

        <?php if (isset($_GET['updated'])): ?>
            <div class="alert-success"><i class="bx bx-check-circle"></i> Appointment status updated successfully.</div>
        <?php endif; ?>

        <div class="admin-card">
            <div class="admin-card-head">
                <h3>All Appointments (<?= count($apts) ?>)</h3>
            </div>

            <?php if (count($apts) > 0): ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Patient</th>
                            <th>Email</th>
                            <th>Doctor</th>
                            <th>Department</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Gender</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($apts as $i => $apt): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($apt['name']) ?></td>
                            <td><?= htmlspecialchars($apt['email']) ?></td>
                            <td><?= htmlspecialchars($apt['doctor_name'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($apt['departments']) ?></td>
                            <td><?= htmlspecialchars($apt['date']) ?></td>
                            <td><?= htmlspecialchars($apt['time']) ?></td>
                            <td><?= htmlspecialchars($apt['gender']) ?></td>
                            <td><span class="badge <?= strtolower($apt['booking_status']) ?>"><?= htmlspecialchars($apt['booking_status']) ?></span></td>
                            <td>
                                <form method="POST" action="appointments.php" class="status-form">
                                    <input type="hidden" name="apt_id" value="<?= htmlspecialchars($apt['id']) ?>">
                                    <select name="booking_status" onchange="this.form.submit()">
                                        <option value="Pending"   <?= $apt['booking_status'] === 'Pending'   ? 'selected' : '' ?>>Pending</option>
                                        <option value="Confirmed" <?= $apt['booking_status'] === 'Confirmed' ? 'selected' : '' ?>>Confirmed</option>
                                        <option value="Cancelled" <?= $apt['booking_status'] === 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                        <option value="Completed" <?= $apt['booking_status'] === 'Completed' ? 'selected' : '' ?>>Completed</option>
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
                <p class="empty-msg">No appointments found.</p>
            <?php endif; ?>
        </div>

    </main>
</div>

</body>
</html>