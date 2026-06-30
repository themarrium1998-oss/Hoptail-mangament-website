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
<div class="banner services-banner">
    <div class="detail">
        <h1>Our Dental Services</h1>
        <p>
            Comprehensive, modern dental care — from routine checkups to
            advanced restorative treatments, all under one roof.
        </p>
        <span><a href="contact.php">Book an Appointment</a><i class="bx bxs-right-arrow-alt"></i></span>
    </div>
</div>

<!-- FULL SERVICES LIST -->
<div class="service-list">
    <div class="heading">
        <span class="tag">Treatments We Offer</span>
        <h2>Complete Dental Care, All in One Place</h2>
        <p>
            From preventive checkups to advanced restorative and cosmetic
            procedures, our specialists are equipped to handle every stage
            of your oral health journey.
        </p>
    </div>

    <div class="service-grid">

        <div class="service-card">
            <div class="service-icon"><i class="bx bx-search-alt"></i></div>
            <h3>General Checkups &amp; Cleaning</h3>
            <p>Routine examinations and professional cleaning to catch issues early and keep your smile healthy.</p>
            <a href="contact.php" class="service-link">Book This Service <i class="bx bx-right-arrow-alt"></i></a>
        </div>

        <div class="service-card">
            <div class="service-icon"><i class="bx bx-sun"></i></div>
            <h3>Teeth Whitening</h3>
            <p>Professional whitening treatments for a noticeably brighter, more confident smile.</p>
            <a href="contact.php" class="service-link">Book This Service <i class="bx bx-right-arrow-alt"></i></a>
        </div>

        <div class="service-card">
            <div class="service-icon"><i class="bx bx-smile"></i></div>
            <h3>Orthodontics &amp; Braces</h3>
            <p>Braces and clear aligners to straighten teeth, correct bite issues, and improve long-term oral health.</p>
            <a href="contact.php" class="service-link">Book This Service <i class="bx bx-right-arrow-alt"></i></a>
        </div>

        <div class="service-card">
            <div class="service-icon"><i class="bx bx-plus-medical"></i></div>
            <h3>Dental Implants</h3>
            <p>Permanent, natural-looking solutions for missing teeth that restore function and confidence.</p>
            <a href="contact.php" class="service-link">Book This Service <i class="bx bx-right-arrow-alt"></i></a>
        </div>

        <div class="service-card">
            <div class="service-icon"><i class="bx bx-pulse"></i></div>
            <h3>Root Canal Treatment</h3>
            <p>Pain-free root canal therapy to save infected teeth and relieve discomfort.</p>
            <a href="contact.php" class="service-link">Book This Service <i class="bx bx-right-arrow-alt"></i></a>
        </div>

        <div class="service-card">
            <div class="service-icon"><i class="bx bx-child"></i></div>
            <h3>Pediatric Dentistry</h3>
            <p>Gentle, kid-friendly dental care designed to keep young patients calm and comfortable.</p>
            <a href="contact.php" class="service-link">Book This Service <i class="bx bx-right-arrow-alt"></i></a>
        </div>

        <div class="service-card">
            <div class="service-icon"><i class="bx bx-scan"></i></div>
            <h3>Digital X-Ray &amp; Diagnostics</h3>
            <p>Low-radiation digital imaging for fast, accurate diagnosis and treatment planning.</p>
            <a href="contact.php" class="service-link">Book This Service <i class="bx bx-right-arrow-alt"></i></a>
        </div>

        <div class="service-card">
            <div class="service-icon"><i class="bx bx-injection"></i></div>
            <h3>Oral &amp; Maxillofacial Surgery</h3>
            <p>Surgical care for complex extractions, jaw issues, and facial trauma from our specialist surgeons.</p>
            <a href="contact.php" class="service-link">Book This Service <i class="bx bx-right-arrow-alt"></i></a>
        </div>

    </div>
</div>

<!-- HOW IT WORKS -->
<div class="process">
    <div class="heading">
        <span class="tag">Getting Started</span>
        <h2>Your Visit, Simplified</h2>
        <p>Getting the care you need shouldn't be complicated. Here's what to expect from booking to treatment.</p>
    </div>

    <div class="process-grid">

        <div class="process-step">
            <div class="step-number">1</div>
            <h4>Book Your Appointment</h4>
            <p>Choose a time that works for you online or by phone — including evening and weekend slots.</p>
        </div>

        <div class="process-step">
            <div class="step-number">2</div>
            <h4>Consultation &amp; Exam</h4>
            <p>We assess your needs, walk you through options, and give you transparent pricing before anything begins.</p>
        </div>

        <div class="process-step">
            <div class="step-number">3</div>
            <h4>Receive Treatment</h4>
            <p>Our specialists deliver your care using modern, comfort-focused techniques from start to finish.</p>
        </div>

    </div>
</div>

<!-- CLOSING CTA BANNER -->
<div class="cta-banner">
    <div class="cta-content">
        <h2>Ready to Get Started?</h2>
        <p>Book your appointment today and let our specialists take care of the rest.</p>
        <a href="contact.php" class="btn">Book an Appointment</a>
    </div>
</div>

<?php include 'components/user_footer.php'; ?>

</body>
</html>