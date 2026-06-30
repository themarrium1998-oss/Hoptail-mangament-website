<?php
    session_start();

    if (!isset($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit();
    }

    include '../components/connect.php';

    if (!isset($_GET['id'])) {
        header('Location: manage_patients.php');
        exit();
    }

    $id = $_GET['id'];
    $message = '';

    // ── Handle update form submit ──
    if (isset($_POST['update_submit'])) {

        $name          = trim($_POST['name']);
        $age           = trim($_POST['age']);
        $dob           = trim($_POST['dob']);
        $gender        = trim($_POST['gender']);
        $marital_status = trim($_POST['marital_status']);
        $blood_group   = trim($_POST['blood_group']);
        $contact       = trim($_POST['contact']);

        $stmt = $CONN->prepare("
            UPDATE patients
            SET name = ?, age = ?, dob = ?, gender = ?, marital_status = ?, blood_group = ?, contact = ?
            WHERE id = ?
        ");
        $stmt->execute([$name, $age, $dob, $gender, $marital_status, $blood_group, $contact, $id]);

        $message = 'Patient details updated successfully.';
    }

    // ── Fetch current patient data ──
    $stmt = $CONN->prepare("SELECT * FROM patients WHERE id = ?");
    $stmt->execute([$id]);
    $patient = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$patient) {
        header('Location: manage_patients.php');
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Patient — DentiCare Admin</title>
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
                <a href="reports.php"><i class="bx bx-file"></i> Reports</a>
            </nav>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content">

            <header class="admin-topbar">
                <h1>Edit Patient</h1>
                <p>Update details for <?= htmlspecialchars($patient['name']) ?></p>
            </header>

            <?php if ($message): ?>
                <div class="success-box"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>

            <div class="form-card">
                <form action="" method="post">

                    <div class="form-row">
                        <label>Full Name</label>
                        <input type="text" name="name" value="<?= htmlspecialchars($patient['name']) ?>" required>
                    </div>

                    <div class="form-row-group">
                        <div class="form-row">
                            <label>Age</label>
                            <input type="text" name="age" value="<?= htmlspecialchars($patient['age']) ?>" required>
                        </div>

                        <div class="form-row">
                            <label>Date of Birth</label>
                            <input type="text" name="dob" value="<?= htmlspecialchars($patient['dob']) ?>" required>
                        </div>
                    </div>

                    <div class="form-row-group">
                        <div class="form-row">
                            <label>Gender</label>
                            <select name="gender" required>
                                <option value="Male" <?= $patient['gender'] === 'Male' ? 'selected' : '' ?>>Male</option>
                                <option value="Female" <?= $patient['gender'] === 'Female' ? 'selected' : '' ?>>Female</option>
                            </select>
                        </div>

                        <div class="form-row">
                            <label>Marital Status</label>
                            <select name="marital_status" required>
                                <option value="Single" <?= $patient['marital_status'] === 'Single' ? 'selected' : '' ?>>Single</option>
                                <option value="Married" <?= $patient['marital_status'] === 'Married' ? 'selected' : '' ?>>Married</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <label>Blood Group</label>
                        <input type="text" name="blood_group" value="<?= htmlspecialchars($patient['blood_group']) ?>" required>
                    </div>

                    <div class="form-row">
                        <label>Contact Number</label>
                        <input type="text" name="contact" value="<?= htmlspecialchars($patient['contact']) ?>" required>
                    </div>

                    <div class="form-actions">
                        <button type="submit" name="update_submit" class="btn">Save Changes</button>
                        <a href="manage_patients.php" class="option-btn">Cancel</a>
                    </div>

                </form>
            </div>

        </main>
    </div>

</body>
</html>