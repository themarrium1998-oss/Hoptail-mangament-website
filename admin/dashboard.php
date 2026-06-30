
<?php
    ini_set('display_errors', 1);
    error_reporting(E_ALL);

    session_start();

    // protect this page — kick out anyone not logged in
    if (!isset($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit();
    }

    include '../components/connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard — DentiCare</title>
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
                <a href="dashboard.php" class="active"><i class="bx bx-grid-alt"></i> Dashboard</a>
                <a href="manage_doctors.php"><i class="bx bx-plus-medical"></i> Doctors</a>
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
                <h1>Welcome, <?= htmlspecialchars($_SESSION['admin_name']) ?></h1>
                <p><?= date('l, F j, Y') ?></p>
            </header>

            <div class="stat-cards">
                <div class="stat-card">
                    <i class="bx bx-plus-medical"></i>
                    <div>
                        <h3 id="doctorCount">0</h3>
                        <p>Total Doctors</p>
                    </div>
                </div>

                <div class="stat-card">
                    <i class="bx bx-user"></i>
                    <div>
                        <h3 id="patientCount">0</h3>
                        <p>Total Patients</p>
                    </div>
                </div>

                <div class="stat-card">
                    <i class="bx bx-calendar-check"></i>
                    <div>
                        <h3 id="apptCount">0</h3>
                        <p>Appointments</p>
                    </div>
                </div>
            </div>

            <?php
                // quick live counts — adjust table names if yours differ
                try {
                    $doctorCount = $CONN->query("SELECT COUNT(*) FROM doctors")->fetchColumn();
                    $patientCount = $CONN->query("SELECT COUNT(*) FROM patients")->fetchColumn();
                    $apptCount = $CONN->query("SELECT COUNT(*) FROM appointments")->fetchColumn();
                } catch (PDOException $e) {
                    $doctorCount = $patientCount = $apptCount = '—';
                }
            ?>

            <script>
                document.getElementById('doctorCount').textContent  = "<?= $doctorCount ?>";
                document.getElementById('patientCount').textContent = "<?= $patientCount ?>";
                document.getElementById('apptCount').textContent    = "<?= $apptCount ?>";
            </script>

        </main>
    </div>

</body>
</html>