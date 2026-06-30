<?php
    session_start();

    if (!isset($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit();
    }

    include '../components/connect.php';

    if (!isset($_GET['id'])) {
        header('Location: manage_doctors.php');
        exit();
    }

    $id = $_GET['id'];
    $message = '';

    // ── Handle update form submit ──
    if (isset($_POST['update_submit'])) {

        $name           = trim($_POST['name']);
        $specialization = trim($_POST['specialization']);
        $education      = trim($_POST['education']);
        $experience     = trim($_POST['experience']);
        $gender         = trim($_POST['gender']);
        $number         = trim($_POST['number']);
        $profile_desk   = trim($_POST['profile_desk']);

        $stmt = $CONN->prepare("
            UPDATE doctors
            SET name = ?, specialization = ?, education = ?, experience = ?, gender = ?, number = ?, profile_desk = ?
            WHERE id = ?
        ");
        $stmt->execute([$name, $specialization, $education, $experience, $gender, $number, $profile_desk, $id]);

        $message = 'Doctor details updated successfully.';
    }

    // ── Fetch current doctor data ──
    $stmt = $CONN->prepare("SELECT * FROM doctors WHERE id = ?");
    $stmt->execute([$id]);
    $doctor = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$doctor) {
        header('Location: manage_doctors.php');
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Doctor — DentiCare Admin</title>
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
                <h1>Edit Doctor</h1>
                <p>Update details for <?= htmlspecialchars($doctor['name']) ?></p>
            </header>

            <?php if ($message): ?>
                <div class="success-box"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>

            <div class="form-card">
                <form action="" method="post">

                    <div class="form-row">
                        <label>Full Name</label>
                        <input type="text" name="name" value="<?= htmlspecialchars($doctor['name']) ?>" required>
                    </div>

                    <div class="form-row">
                        <label>Specialization</label>
                        <input type="text" name="specialization" value="<?= htmlspecialchars($doctor['specialization']) ?>" required>
                    </div>

                    <div class="form-row">
                        <label>Education</label>
                        <input type="text" name="education" value="<?= htmlspecialchars($doctor['education']) ?>" required>
                    </div>

                    <div class="form-row-group">
                        <div class="form-row">
                            <label>Experience (years)</label>
                            <input type="number" name="experience" value="<?= htmlspecialchars($doctor['experience']) ?>" required>
                        </div>

                        <div class="form-row">
                            <label>Gender</label>
                            <select name="gender" required>
                                <option value="Male" <?= $doctor['gender'] === 'Male' ? 'selected' : '' ?>>Male</option>
                                <option value="Female" <?= $doctor['gender'] === 'Female' ? 'selected' : '' ?>>Female</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <label>Phone Number</label>
                        <input type="text" name="number" value="<?= htmlspecialchars($doctor['number']) ?>" required>
                    </div>

                    <div class="form-row">
                        <label>Profile Description</label>
                        <textarea name="profile_desk" rows="4"><?= htmlspecialchars($doctor['profile_desk']) ?></textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" name="update_submit" class="btn">Save Changes</button>
                        <a href="manage_doctors.php" class="option-btn">Cancel</a>
                    </div>

                </form>
            </div>

        </main>
    </div>

</body>
</html>