<?php
include 'components/connect.php';  

if (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id']; 
} else {
    $user_id = '';
}
?>

<?php include 'components/user_header.php'; ?>

<!-- PAGE BANNER -->
<div class="banner doctors-banner">
    <div class="detail">
        <h1>Meet Our Doctors</h1>
        <p>
            A team of certified specialists dedicated to giving you expert,
            compassionate care at every visit.
        </p>
        <span><a href="contact.php">Book an Appointment</a><i class="bx bxs-right-arrow-alt"></i></span>
    </div>
</div>

<!-- FULL DOCTOR ROSTER -->
<div class="team">

    <div class="heading">
        <span class="tag">Our Specialists</span>
        <h1>The Doctors Behind Every Smile</h1>
        <p>Certified, experienced, and genuinely invested in your comfort — get to know the team caring for you.</p>
    </div>

    <div class="box-container">

        <?php
        $stmt = $CONN->query("SELECT * FROM doctors WHERE status = 'Active' ORDER BY name ASC");
        $doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($doctors):
            foreach ($doctors as $doc): ?>

            <div class="card">
                <div class="card-image">
                    <img src="image/<?php echo htmlspecialchars($doc['profile']); ?>"
                         alt="<?php echo htmlspecialchars($doc['name']); ?>"
                         onerror="this.src='image/doctor 1.avif'">
                    <div class="social">
                        <a href="#"><i class="bx bxl-facebook"></i></a>
                        <a href="#"><i class="bx bxl-twitter"></i></a>
                        <a href="#"><i class="bx bxl-instagram"></i></a>
                    </div>
                </div>
                <div class="card-content">
                    <h3><?php echo htmlspecialchars($doc['name']); ?></h3>
                    <span><?php echo htmlspecialchars($doc['specialization']); ?></span>
                    <p><?php echo htmlspecialchars($doc['profile_desk']); ?></p>
                </div>
            </div>

        <?php endforeach;
        else: ?>
            <p style="text-align:center; color:var(--text-secondary);">No doctors available at the moment.</p>
        <?php endif; ?>

    </div>

</div>

<!-- CLOSING CTA BANNER -->
<div class="cta-banner">
    <div class="cta-content">
        <h2>Ready to Meet Your New Dentist?</h2>
        <p>Book an appointment with any of our specialists and experience care built around you.</p>
        <a href="contact.php" class="btn">Book an Appointment</a>
    </div>
</div>

<?php include 'components/user_footer.php'; ?>

</body>
</html>