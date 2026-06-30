<?php
    session_start();

    if (!isset($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit();
    }

    include '../components/connect.php';

    $message = '';

    // ── Handle block / unblock / delete actions ──
    if (isset($_GET['action']) && isset($_GET['id'])) {
        $id = $_GET['id'];

        if ($_GET['action'] === 'block') {
            $stmt = $CONN->prepare("UPDATE patients SET status = 'blocked' WHERE id = ?");
            $stmt->execute([$id]);
            $message = 'Patient blocked.';
        }

        if ($_GET['action'] === 'unblock') {
            $stmt = $CONN->prepare("UPDATE patients SET status = 'active' WHERE id = ?");
            $stmt->execute([$id]);
            $message = 'Patient unblocked.';
        }

        if ($_GET['action'] === 'delete') {
            $stmt = $CONN->prepare("DELETE FROM patients WHERE id = ?");
            $stmt->execute([$id]);
            $message = 'Patient record deleted.';
        }
    }

    // ── Fetch all patients ──
    $patients = $CONN->query("SELECT * FROM patients ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Patients — DentiCare Admin</title>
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
                <a href="manage_patients.php" class="active"><i class="bx bx-user"></i> Patients</a>
                <a href="appointments.php"><i class="bx bx-calendar"></i> Appointments</a>
                <a href="logout.php" class="logout-link"><i class="bx bx-log-out"></i> Logout</a>
                <a href="services.php"><i class="bx bx-list-ul"></i> Services</a>
                <a href="income.php"><i class="bx bx-wallet"></i> Income</a>
                <a href="insurance.php"><i class="bx bx-shield"></i> Insurance</a>
                <a href="reports.php"><i class="bx bx-file "></i> Reports</a>
            </nav>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content">

            <header class="admin-topbar">
                <h1>Manage Patients</h1>
                <p>View, block, or remove registered patients</p>
            </header>

            <?php if ($message): ?>
                <div class="success-box"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>

            <div class="table-card">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Age</th>
                            <th>Gender</th>
                            <th>Blood Group</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($patients) === 0): ?>
                            <tr>
                                <td colspan="7" class="empty-row">No patients registered yet.</td>
                            </tr>
                        <?php endif; ?>

                        <?php foreach ($patients as $p): ?>
                        <tr>
                            <td>
                                <div class="doctor-cell">
                                    <img src="<?= !empty($p['profile']) ? '../uploaded_files/' . htmlspecialchars($p['profile']) : '../image/default-patient.png' ?>" alt="">
                                    <span><?= htmlspecialchars($p['name']) ?></span>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($p['contact']) ?></td>
                            <td><?= htmlspecialchars($p['dob']) ?></td>
                            <td><?= htmlspecialchars($p['status']) ?></td>
                            <td>
                                <span class="status-badge status-<?= $p['status'] === 'active' ? 'approved' : 'rejected' ?>">
                                    <?= htmlspecialchars(ucfirst($p['status'])) ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">

                                    <?php if ($p['status'] === 'active'): ?>
                                        <a href="?action=block&id=<?= $p['id'] ?>" class="action-btn reject" title="Block">
                                            <i class="bx bx-block"></i>
                                        </a>
                                    <?php else: ?>
                                        <a href="?action=unblock&id=<?= $p['id'] ?>" class="action-btn approve" title="Unblock">
                                            <i class="bx bx-check-shield"></i>
                                        </a>
                                    <?php endif; ?>

                                    <a href="edit_patient.php?id=<?= $p['id'] ?>" class="action-btn edit" title="Edit">
                                        <i class="bx bx-edit"></i>
                                    </a>

                                    <a href="?action=delete&id=<?= $p['id'] ?>"
                                       class="action-btn delete"
                                       title="Delete"
                                       onclick="return confirm('Delete this patient permanently? This cannot be undone.');">
                                        <i class="bx bx-trash"></i>
                                    </a>

                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </main>
    </div>

</body>
</html>