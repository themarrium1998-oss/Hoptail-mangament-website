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

$error   = '';
$success = '';

// Add prescription
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_prescription'])) {
    $appointment_id = trim($_POST['appointment_id'] ?? '');
    $name           = trim($_POST['name'] ?? '');
    $age            = trim($_POST['age'] ?? '');
    $diagnosis      = trim($_POST['diagnosis'] ?? '');
    $medication     = trim($_POST['medication'] ?? '');
    $instruction    = trim($_POST['instruction'] ?? '');
    $status         = 'Active';

    if ($appointment_id === '' || $name === '' || $age === '' || $diagnosis === '' || $medication === '') {
        $error = 'Please fill in all required fields.';
    } else {
        $id   = unique_id();
        $ins  = $CONN->prepare("INSERT INTO prescription (id, appointment_id, name, age, diagnosis, medication, instruction, status) VALUES (:id, :apt_id, :name, :age, :diagnosis, :medication, :instruction, :status)");
        $done = $ins->execute([
            ':id'          => $id,
            ':apt_id'      => $appointment_id,
            ':name'        => $name,
            ':age'         => $age,
            ':diagnosis'   => $diagnosis,
            ':medication'  => $medication,
            ':instruction' => $instruction,
            ':status'      => $status,
        ]);

        if ($done) {
            header('Location: prescriptions.php?added=1');
            exit;
        } else {
            $error = 'Something went wrong. Please try again.';
        }
    }
}

// Fetch confirmed/completed appointments for this doctor (to write prescriptions for)
$apt_list = $CONN->prepare("SELECT * FROM appointments WHERE doctor_id = :did AND booking_status IN ('Confirmed','Completed') ORDER BY date DESC");
$apt_list->execute([':did' => $doctor_id]);
$apt_options = $apt_list->fetchAll(PDO::FETCH_ASSOC);

// Fetch all prescriptions written for this doctor's appointments
$presc = $CONN->prepare("
    SELECT p.*, a.date as apt_date, a.departments, a.name as patient_name
    FROM prescription p
    JOIN appointments a ON p.appointment_id = a.id
    WHERE a.doctor_id = :did
    ORDER BY p.date DESC
");
$presc->execute([':did' => $doctor_id]);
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
        <a href="appointments.php"><i class="bx bx-calendar-check"></i> Appointments</a>
        <a href="prescriptions.php" class="active"><i class="bx bx-capsule"></i> Prescriptions</a>
        <a href="profile.php"><i class="bx bx-user"></i> Profile</a>
        <a href="logout.php" class="logout-link"><i class="bx bx-log-out"></i> Logout</a>
    </nav>
</div>

<!-- MAIN -->
<div class="panel-main">

    <div class="topbar">
        <h2>Prescriptions</h2>
        <div class="topbar-user">
            <i class="bx bx-user-circle"></i>
            <span>Dr. <?php echo htmlspecialchars($doctor['name']); ?></span>
        </div>
    </div>

    <?php if (isset($_GET['added'])): ?>
        <div class="form-alert success"><i class="bx bx-check-circle"></i> Prescription added successfully.</div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="form-alert error"><i class="bx bx-error-circle"></i> <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <!-- ADD PRESCRIPTION FORM -->
    <div class="panel-card" style="margin-bottom:1.5rem;">
        <div class="panel-card-head">
            <h3>Add New Prescription</h3>
        </div>

        <?php if (count($apt_options) > 0): ?>
        <form method="POST" action="prescriptions.php" class="profile-form">
            <div class="form-row">
                <div class="form-group">
                    <label>Select Appointment *</label>
                    <select name="appointment_id" required>
                        <option value="" disabled selected>Choose appointment</option>
                        <?php foreach ($apt_options as $apt): ?>
                            <option value="<?php echo htmlspecialchars($apt['id']); ?>">
                                <?php echo htmlspecialchars($apt['name']); ?> — <?php echo htmlspecialchars($apt['date']); ?> (<?php echo htmlspecialchars($apt['departments']); ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Patient Name *</label>
                    <input type="text" name="name" placeholder="Patient full name" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Patient Age *</label>
                    <input type="text" name="age" placeholder="e.g. 32" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Diagnosis *</label>
                    <textarea name="diagnosis" rows="3" placeholder="Enter diagnosis details..." required></textarea>
                </div>
                <div class="form-group">
                    <label>Medication *</label>
                    <textarea name="medication" rows="3" placeholder="List medications prescribed..." required></textarea>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Instructions</label>
                    <textarea name="instruction" rows="3" placeholder="Additional care instructions..."></textarea>
                </div>
            </div>
            <button type="submit" name="add_prescription" class="auth-btn" style="max-width:220px;">Add Prescription</button>
        </form>
        <?php else: ?>
            <p class="empty-msg">No confirmed or completed appointments found. Confirm an appointment first before adding a prescription.</p>
        <?php endif; ?>
    </div>

    <!-- EXISTING PRESCRIPTIONS -->
    <div class="panel-card">
        <div class="panel-card-head">
            <h3>All Prescriptions</h3>
        </div>

        <?php if (count($prescriptions) > 0): ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Patient</th>
                        <th>Age</th>
                        <th>Apt. Date</th>
                        <th>Diagnosis</th>
                        <th>Medication</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($prescriptions as $i => $p): ?>
                    <tr>
                        <td><?php echo $i + 1; ?></td>
                        <td><?php echo htmlspecialchars($p['patient_name']); ?></td>
                        <td><?php echo htmlspecialchars($p['age']); ?></td>
                        <td><?php echo htmlspecialchars($p['apt_date']); ?></td>
                        <td><?php echo htmlspecialchars(strlen($p['diagnosis']) > 40 ? substr($p['diagnosis'], 0, 40) . '...' : $p['diagnosis']); ?></td>
                        <td><?php echo htmlspecialchars(strlen($p['medication']) > 40 ? substr($p['medication'], 0, 40) . '...' : $p['medication']); ?></td>
                        <td><?php echo htmlspecialchars($p['date']); ?></td>
                        <td><span class="badge <?php echo strtolower($p['status']); ?>"><?php echo htmlspecialchars($p['status']); ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
            <p class="empty-msg">No prescriptions added yet.</p>
        <?php endif; ?>
    </div>

</div>

</body>
</html>
<?php ob_end_flush(); ?>