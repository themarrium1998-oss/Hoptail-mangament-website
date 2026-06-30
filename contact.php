<?php ob_start(); ?>
<?php
include 'components/connect.php';

if (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id'];
} else {
    $user_id = '';
}

$error = '';

function old($key, $default = '') {
    return isset($_POST[$key]) ? htmlspecialchars($_POST[$key]) : $default;
}

function old_selected($key, $value) {
    return (isset($_POST[$key]) && $_POST[$key] === $value) ? 'selected' : '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_appointment'])) {

    $name        = trim($_POST['name'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $number      = trim($_POST['number'] ?? '');
    $gender      = trim($_POST['gender'] ?? '');
    $departments = trim($_POST['departments'] ?? '');
    $doctor_id   = trim($_POST['doctor_id'] ?? '');
    $date        = trim($_POST['date'] ?? '');
    $time        = trim($_POST['time'] ?? '');

    if ($name === '' || $email === '' || $number === '' || $gender === '' || $departments === '' || $doctor_id === '' || $date === '' || $time === '') {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {

        // --- DOUBLE BOOKING CHECK ---
        $check = $CONN->prepare("SELECT id FROM appointments 
                                 WHERE doctor_id = :doctor_id 
                                 AND date = :date 
                                 AND time = :time
                                 AND booking_status != 'Cancelled'");
        $check->execute([
            ':doctor_id' => $doctor_id,
            ':date'      => $date,
            ':time'      => $time,
        ]);

        if ($check->fetch()) {
            $error = 'Sorry, this doctor is already booked at that date and time. Please choose a different time slot.';
        } else {

            $id             = unique_id();
            $booking_status = 'Pending';
            $status         = 'Pending';

            $sql = "INSERT INTO appointments
                        (id, user_id, name, email, number, gender, departments, doctor_id, date, time, booking_status, status)
                    VALUES
                        (:id, :user_id, :name, :email, :number, :gender, :departments, :doctor_id, :date, :time, :booking_status, :status)";

            $stmt = $CONN->prepare($sql);

            $inserted = $stmt->execute([
                ':id'             => $id,
                ':user_id'        => $user_id,
                ':name'           => $name,
                ':email'          => $email,
                ':number'         => $number,
                ':gender'         => $gender,
                ':departments'    => $departments,
                ':doctor_id'      => $doctor_id,
                ':date'           => $date,
                ':time'           => $time,
                ':booking_status' => $booking_status,
                ':status'         => $status,
            ]);

            if ($inserted) {
                header('Location: contact.php?success=1');
                exit;
            } else {
                $error = 'Something went wrong while saving your appointment. Please try again.';
            }

        } // end double booking check
    }
}

// Pull doctor list for the dropdown
$doctors = [];
$doc_result = $CONN->query("SELECT id, name, specialization FROM doctors ORDER BY name ASC");
if ($doc_result) {
    $doctors = $doc_result->fetchAll(PDO::FETCH_ASSOC);
}
?>

<?php include 'components/user_header.php'; ?>

<!-- PAGE BANNER -->
<div class="banner">
    <div class="detail">
        <h1>Contact &amp; Book an Appointment</h1>
        <p>
            Have a question, or ready to schedule a visit? Reach out below —
            our team will get back to you shortly.
        </p>
        <span><a href="home.php">Back to Home</a><i class="bx bxs-right-arrow-alt"></i></span>
    </div>
</div>

<!-- CONTACT + APPOINTMENT FORM -->
<div class="contact-section">
    <div class="box-container">

        <!-- CONTACT INFO -->
        <div class="contact-info">
            <span class="tag">Get In Touch</span>
            <h2>We'd Love to Hear From You</h2>
            <p>Reach out with any questions, or fill out the form to request an appointment with one of our specialists.</p>

            <div class="info-item">
                <i class="bx bx-map"></i>
                <div>
                    <h4>Our Location</h4>
                    <p>123 Main Street, City, State 12345</p>
                </div>
            </div>

            <div class="info-item">
                <i class="bx bx-phone"></i>
                <div>
                    <h4>Phone Number</h4>
                    <p>(123) 456-7890</p>
                </div>
            </div>

            <div class="info-item">
                <i class="bx bx-envelope"></i>
                <div>
                    <h4>Email Address</h4>
                    <p>info@denticare.com</p>
                </div>
            </div>

            <div class="info-item">
                <i class="bx bx-time-five"></i>
                <div>
                    <h4>Working Hours</h4>
                    <p>Mon – Fri: 9:00am – 6:00pm<br>Saturday: 9:00am – 3:00pm<br>Sunday: Closed</p>
                </div>
            </div>
        </div>

        <!-- APPOINTMENT FORM -->
        <div class="appointment-form-wrap">

            <?php if (isset($_GET['success'])): ?>
                <div class="form-alert success">
                    <i class="bx bx-check-circle"></i>
                    Your appointment request has been received! We'll contact you shortly to confirm.
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="form-alert error">
                    <i class="bx bx-error-circle"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form action="contact.php" method="POST" class="appointment-form">

                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" placeholder="Your full name" required value="<?php echo old('name'); ?>">
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="you@example.com" required value="<?php echo old('email'); ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="number">Phone Number</label>
                        <input type="tel" id="number" name="number" placeholder="(123) 456-7890" required value="<?php echo old('number'); ?>">
                    </div>
                    <div class="form-group">
                        <label for="gender">Gender</label>
                        <select id="gender" name="gender" required>
                            <option value="" disabled <?php echo isset($_POST['gender']) ? '' : 'selected'; ?>>Select</option>
                            <option value="Female" <?php echo old_selected('gender', 'Female'); ?>>Female</option>
                            <option value="Male" <?php echo old_selected('gender', 'Male'); ?>>Male</option>
                            <option value="Other" <?php echo old_selected('gender', 'Other'); ?>>Other</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="departments">Department / Treatment</label>
                        <select id="departments" name="departments" required>
                            <option value="" disabled <?php echo isset($_POST['departments']) ? '' : 'selected'; ?>>Select a treatment</option>
                            <option value="General Checkups & Cleaning" <?php echo old_selected('departments', 'General Checkups & Cleaning'); ?>>General Checkups &amp; Cleaning</option>
                            <option value="Teeth Whitening" <?php echo old_selected('departments', 'Teeth Whitening'); ?>>Teeth Whitening</option>
                            <option value="Orthodontics & Braces" <?php echo old_selected('departments', 'Orthodontics & Braces'); ?>>Orthodontics &amp; Braces</option>
                            <option value="Dental Implants" <?php echo old_selected('departments', 'Dental Implants'); ?>>Dental Implants</option>
                            <option value="Root Canal Treatment" <?php echo old_selected('departments', 'Root Canal Treatment'); ?>>Root Canal Treatment</option>
                            <option value="Pediatric Dentistry" <?php echo old_selected('departments', 'Pediatric Dentistry'); ?>>Pediatric Dentistry</option>
                            <option value="Digital X-Ray & Diagnostics" <?php echo old_selected('departments', 'Digital X-Ray & Diagnostics'); ?>>Digital X-Ray &amp; Diagnostics</option>
                            <option value="Oral & Maxillofacial Surgery" <?php echo old_selected('departments', 'Oral & Maxillofacial Surgery'); ?>>Oral &amp; Maxillofacial Surgery</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="doctor_id">Preferred Doctor</label>
                        <select id="doctor_id" name="doctor_id" required>
                            <option value="" disabled <?php echo isset($_POST['doctor_id']) ? '' : 'selected'; ?>>Select a doctor</option>
                            <?php if (count($doctors) > 0): ?>
                                <?php foreach ($doctors as $doc): ?>
                                    <option value="<?php echo htmlspecialchars($doc['id']); ?>" <?php echo old_selected('doctor_id', $doc['id']); ?>>
                                        <?php echo htmlspecialchars($doc['name']) . ' — ' . htmlspecialchars($doc['specialization']); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option value="" disabled>No doctors available yet</option>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="date">Preferred Date</label>
                        <input type="date" id="date" name="date" required min="<?php echo date('Y-m-d'); ?>" value="<?php echo old('date'); ?>">
                    </div>
                    <div class="form-group">
                        <label for="time">Preferred Time</label>
                        <select id="time" name="time" required>
                            <option value="" disabled <?php echo isset($_POST['time']) ? '' : 'selected'; ?>>Select a time</option>
                            <option value="09:00 AM" <?php echo old_selected('time', '09:00 AM'); ?>>09:00 AM</option>
                            <option value="10:00 AM" <?php echo old_selected('time', '10:00 AM'); ?>>10:00 AM</option>
                            <option value="11:00 AM" <?php echo old_selected('time', '11:00 AM'); ?>>11:00 AM</option>
                            <option value="12:00 PM" <?php echo old_selected('time', '12:00 PM'); ?>>12:00 PM</option>
                            <option value="02:00 PM" <?php echo old_selected('time', '02:00 PM'); ?>>02:00 PM</option>
                            <option value="03:00 PM" <?php echo old_selected('time', '03:00 PM'); ?>>03:00 PM</option>
                            <option value="04:00 PM" <?php echo old_selected('time', '04:00 PM'); ?>>04:00 PM</option>
                            <option value="05:00 PM" <?php echo old_selected('time', '05:00 PM'); ?>>05:00 PM</option>
                        </select>
                    </div>
                </div>

                <button type="submit" name="book_appointment" class="btn">Book Appointment</button>

            </form>
        </div>

    </div>
</div>

<?php include 'components/user_footer.php'; ?>

</body>
</html>
<?php ob_end_flush(); ?>