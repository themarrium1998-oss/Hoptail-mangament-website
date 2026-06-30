<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

include '../components/connect.php';

// Fetch all prescriptions with doctor and appointment info
$presc = $CONN->query("
    SELECT p.*, a.departments, a.date as apt_date, a.name as patient_name,
           d.name as doctor_name
    FROM prescription p
    JOIN appointments a ON p.appointment_id = a.id
    LEFT JOIN doctors d ON a.doctor_id = d.id
    ORDER BY p.date DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Prescriptions — DentiCare Admin</title>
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
            <a href="appointments.php"><i class="bx bx-calendar"></i> Appointments</a>
            <a href="prescriptions.php" class="active"><i class="bx bx-capsule"></i> Prescriptions</a>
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
            <h1>Prescriptions</h1>
            <p><?= date('l, F j, Y') ?></p>
        </header>

        <div class="admin-card">
            <div class="admin-card-head">
                <h3>All Prescriptions (<?= count($presc) ?>)</h3>
            </div>

            <?php if (count($presc) > 0): ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Patient</th>
                            <th>Age</th>
                            <th>Doctor</th>
                            <th>Department</th>
                            <th>Diagnosis</th>
                            <th>Medication</th>
                            <th>Instructions</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($presc as $i => $p): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($p['patient_name']) ?></td>
                            <td><?= htmlspecialchars($p['age']) ?></td>
                            <td><?= htmlspecialchars($p['doctor_name'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($p['departments']) ?></td>
                            <td><?= htmlspecialchars(substr($p['diagnosis'], 0, 50)) ?>...</td>
                            <td><?= htmlspecialchars(substr($p['medication'], 0, 50)) ?>...</td>
                            <td><?= htmlspecialchars(substr($p['instruction'], 0, 50)) ?>...</td>
                            <td><?= htmlspecialchars($p['date']) ?></td>
                            <td><span class="badge <?= strtolower($p['status']) ?>"><?= htmlspecialchars($p['status']) ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
                <p class="empty-msg">No prescriptions found.</p>
            <?php endif; ?>
        </div>

    </main>
</div>

</body>
</html>