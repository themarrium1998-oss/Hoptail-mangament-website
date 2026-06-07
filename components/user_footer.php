<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DentiCare</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="./css/user_style.css?v=<?php echo time(); ?>">
    <script src="js/user_script.js"></script>  
</head>
<body>

<section class="newsletter">

    <div class="box-detail">
        <h1>Subscribe to our <span>Newsletter</span></h1>

        <p>
            Get the latest updates, hospital news,
            health tips and announcements directly in your inbox.
        </p>

        <div class="input-field">
            <input type="email" class="email-input" placeholder="Enter your email address...">


            <button>Subscribe</button>
        </div>

        <div class="social-icons">
            <i class="bx bxl-facebook"></i>
            <i class="bx bxl-twitter"></i>
            <i class="bx bxl-instagram"></i>
            <i class="bx bxl-linkedin"></i>
        </div>
    </div>
</section>
<section class="client">
    <h3>Some of our valuable clients</h3>
    <div class="client-track">
        <div class="client-box">
            <img src="./image/client1.png" alt="client1">
        </div>
        <div class="client-box">
            <img src="./image/client2.webp" alt="client2">
        </div>
        <div class="client-box">
            <img src="./image/client3.png" alt="client3">
        </div>
        <div class="client-box">
            <img src="./image/client4.png" alt="client4">
        </div>
    </div>
</section>
<footer class="footer">
    <div class="content">

        <div class="box-footer">
            <img src="./image/header_logo.avif" width="130" alt="hospital logo">
            <p>We are always in search for talented and motivated people. Don't be shy, introduce yourself!</p>
            <a href="contact.php" class="btn">Contact Us</a>
        </div>

        <div class="box-footer">
            <h3>My Account</h3>
            <a href=""><i class="bx bx-chevron-right"></i>My Account</a>
            <a href="patient/dashboard.php"><i class="bx bx-chevron-right"></i>Appointments</a>
            <a href="contact.php"><i class="bx bx-chevron-right"></i>Contact Us</a>
            <a href=""><i class="bx bx-chevron-right"></i>Newsletter</a>
        </div>

        <div class="box-footer">
            <h3>Information</h3>
            <a href="about.php"><i class="bx bx-chevron-right"></i>About Us</a>
            <a href="team.php"><i class="bx bx-chevron-right"></i>Our Team</a>
            <a href=""><i class="bx bx-chevron-right"></i>Privacy Policy</a>
            <a href=""><i class="bx bx-chevron-right"></i>Terms & Conditions</a>
        </div>

        <div class="box-footer">
            <h3>Our Services</h3>
            <a href="services.php"><i class="bx bx-chevron-right"></i>Our Doctors</a>
            <a href=""><i class="bx bx-chevron-right"></i>Affiliation</a>
            <a href=""><i class="bx bx-chevron-right"></i>Special Offers</a>
            <a href=""><i class="bx bx-chevron-right"></i>Newsletter</a>
        </div>

        <div class="box-footer">
            <h3>Contact Us</h3>
            <a href="tel:1234567890"><i class="bx bxs-phone"></i>123-456-7890</a>
            <a href="mailto:info@denticare.com"><i class="bx bxs-envelope"></i>info@denticare.com</a>
            <a href=""><i class="bx bxs-location-plus"></i>123 Main St, City, State 12345</a>
            <div class="social-icons">
                <i class="bx bxl-facebook"></i>
                <i class="bx bxl-twitter"></i>
                <i class="bx bxl-instagram"></i>
                <i class="bx bxl-linkedin"></i>
            </div>
        </div>

    </div>

    <!-- copyright bar -->
    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> DentiCare. All rights reserved.</p>
    </div>

</footer>
<script src="js/user_script.js"></script>
</body>
</html>