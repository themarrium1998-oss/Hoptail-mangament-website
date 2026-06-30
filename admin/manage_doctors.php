<?php
    session_start();

    if (!isset($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit();
    }

    include '../components/connect.php';

    $message = '';

    // ── Handle approve / reject / delete actions ──
    if (isset($_GET['action']) && isset($_GET['id'])) {
        $id = $_GET['id'];

        if ($_GET['action'] === 'approve') {
            $stmt = $CONN->prepare("UPDATE doctors SET status = 'approved' WHERE id = ?");
            $stmt->execute([$id]);
            $message = 'Doctor approved successfully.';
        }

        if ($_GET['action'] === 'reject') {
            $stmt = $CONN->prepare("UPDATE doctors SET status = 'rejected' WHERE id = ?");
            $stmt->execute([$id]);
            $message = 'Doctor rejected.';
        }

        if ($_GET['action'] === 'delete') {
            $stmt = $CONN->prepare("DELETE FROM doctors WHERE id = ?");
            $stmt->execute([$id]);
            $message = 'Doctor record deleted.';
        }
    }

    // ── Fetch all doctors ──
    $doctors = $CONN->query("SELECT * FROM doctors ORDER BY date_reg DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Doctors — DentiCare Admin</title>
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
                <a href="manage_doctors.php" class="active"><i class="bx bx-plus-medical"></i> Doctors</a>
                <a href="manage_patients.php"><i class="bx bx-user"></i> Patients</a>
                <a href="appointments.php"><i class="bx bx-calendar"></i> Appointments</a>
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
                <h1>Manage Doctors</h1>
                <p>Approve new registrations and manage existing doctors</p>
            </header>

            <?php if ($message): ?>
                <div class="success-box"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>

            <div class="table-card">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Specialization</th>
                            <th>Email</th>
                            <th>Experience</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($doctors) === 0): ?>
                            <tr>
                                <td colspan="6" class="empty-row">No doctors registered yet.</td>
                            </tr>
                        <?php endif; ?>

                        <?php foreach ($doctors as $doc): ?>
                        <tr>
                            <td>
                                <div class="doctor-cell">
                                    <img src="<?= !empty($doc['profile']) ? '../uploaded_files/' . htmlspecialchars($doc['profile']) : '../image/default-doctor.png' ?>" alt="">
                                    <span><?= htmlspecialchars($doc['name']) ?></span>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($doc['specialization']) ?></td>
                            <td><?= htmlspecialchars($doc['email']) ?></td>
                            <td><?= htmlspecialchars($doc['experience']) ?> yrs</td>
                            <td>
                                <span class="status-badge status-<?= htmlspecialchars($doc['status']) ?>">
                                    <?= htmlspecialchars(ucfirst($doc['status'])) ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">

                                    <?php if ($doc['status'] === 'pending'): ?>
                                        <a href="?action=approve&id=<?= $doc['id'] ?>" class="action-btn approve" title="Approve">
                                            <i class="bx bx-check"></i>
                                        </a>
                                        <a href="?action=reject&id=<?= $doc['id'] ?>" class="action-btn reject" title="Reject">
                                            <i class="bx bx-x"></i>
                                        </a>
                                    <?php endif; ?>

                                    <a href="edit_doctor.php?id=<?= $doc['id'] ?>" class="action-btn edit" title="Edit">
                                        <i class="bx bx-edit"></i>
                                    </a>

                                    <a href="?action=delete&id=<?= $doc['id'] ?>"
                                       class="action-btn delete"
                                       title="Delete"
                                       onclick="return confirm('Delete this doctor permanently? This cannot be undone.');">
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