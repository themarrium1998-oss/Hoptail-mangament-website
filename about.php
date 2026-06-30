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
<div class="banner">
    <div class="detail">
        <h1>About DentiCare</h1>
        <p>
            A modern dental clinic built on one simple idea — your comfort and
            your smile should never be compromised.
        </p>
        <span><a href="home.php">Back to Home</a><i class="bx bxs-right-arrow-alt"></i></span>
    </div>
</div>

<!-- ABOUT SECTION -->
<div class="about">

    <div class="box-container">
        <span>About DentiCare</span>
        <h2>Where Expertise Meets Care &amp; Compassion — Your Journey to Optimal Oral Health</h2>
        <p>
            DentiCare was founded with a clear purpose: to make quality dental care
            accessible, comfortable, and stress-free. Too many people delay treatment
            out of fear or past bad experiences — we built our clinic to change that.
            Every member of our team, from our specialists to our front-desk staff,
            is trained to put patients at ease while delivering precise, modern care.
        </p>

        <ul class="about-points">
            <li><i class="bx bx-check-circle"></i> Certified &amp; experienced specialists</li>
            <li><i class="bx bx-check-circle"></i> Modern, patient-first treatment approach</li>
            <li><i class="bx bx-check-circle"></i> Advanced equipment &amp; sterile facilities</li>
        </ul>

        <a href="contact.php" class="btn">Book an Appointment</a>
    </div>

    <div class="image">
        <div class="shape"></div>
        <img src="image/doctor 1.avif" alt="Dentist examining a patient at DentiCare clinic">

        <div class="floating-badge">
            <i class="bx bx-badge-check"></i>
            <div>
                <h4>15+ Years</h4>
                <p>Of Trusted Care</p>
            </div>
        </div>
    </div>

</div>

<!-- MISSION & VALUES -->
<div class="mission">
    <div class="heading">
        <span class="tag">Our Purpose</span>
        <h2>The Values That Guide Every Treatment</h2>
        <p>
            Beyond clinical skill, what shapes your experience at DentiCare
            is the set of principles we hold ourselves to every single day.
        </p>
    </div>

    <div class="mission-grid">

        <div class="value-card">
            <i class="bx bx-heart"></i>
            <h4>Patient-First Care</h4>
            <p>Every decision, from scheduling to treatment planning, starts with what's best for you — not convenience for us.</p>
        </div>

        <div class="value-card">
            <i class="bx bx-shield-quarter"></i>
            <h4>Honesty &amp; Transparency</h4>
            <p>You'll always know what's happening with your treatment and why — no jargon, no surprises.</p>
        </div>

        <div class="value-card">
            <i class="bx bx-trending-up"></i>
            <h4>Continuous Excellence</h4>
            <p>Our team keeps learning and investing in better techniques, because "good enough" isn't part of our vocabulary.</p>
        </div>

        <div class="value-card">
            <i class="bx bx-group"></i>
            <h4>Community Commitment</h4>
            <p>We treat every patient like a neighbor, because most of you are — we're part of this community too.</p>
        </div>

    </div>
</div>

<!-- COUNTER / STATS -->
<div class="counter">
    <div class="box-container">

        <div class="item">
            <img src="image/satisfaction icon.jpg" alt="Doctor icon">
            <h1>98<span class="suffix">%</span></h1>
            <p>Patient Satisfaction</p>
        </div>

        <div class="item">
            <img src="image/happy icon.png" alt="Patient icon">
            <h1>5000<span class="suffix">+</span></h1>
            <p>Patients Treated</p>
        </div>

        <div class="item">
            <img src="image/award icon.webp" alt="Award icon">
            <h1>12<span class="suffix">+</span></h1>
            <p>Years of Service</p>
        </div>

    </div>
</div>

<!-- WHY CHOOSE US -->
<div class="best">
    <div class="detail">
        <span>Why Choose Us?</span>
        <h2>Experience the DentiCare Difference</h2>
        <p>
            Choosing a dental clinic is a decision built on trust. Here's what
            our patients consistently tell us sets DentiCare apart:
        </p>

        <div class="features">
            <div class="feature">
                <i class="bx bx-user-voice"></i>
                <div>
                    <h4>Experienced Specialists</h4>
                    <p>Every dentist on our team is certified, with years of real clinical practice — not just a diploma.</p>
                </div>
            </div>

            <div class="feature">
                <i class="bx bx-shield-quarter"></i>
                <div>
                    <h4>Modern Equipment</h4>
                    <p>From digital X-rays to laser treatment, we invest in technology that means less discomfort and faster recovery.</p>
                </div>
            </div>

            <div class="feature">
                <i class="bx bx-time-five"></i>
                <div>
                    <h4>Flexible Scheduling</h4>
                    <p>Evening and weekend slots available — because dental care shouldn't have to interrupt your work week.</p>
                </div>
            </div>

            <div class="feature">
                <i class="bx bx-wallet"></i>
                <div>
                    <h4>Transparent Pricing</h4>
                    <p>You'll know the full cost before treatment starts. No surprise charges, no hidden fees.</p>
                </div>
            </div>
        </div>

        <div class="flex-btn">
            <a href="contact.php" class="btn">Book an Appointment</a>
            <a href="services.php" class="option-btn">Our Services</a>
        </div>
    </div>
</div>

<!-- DOCTORS PREVIEW -->
<div class="team">

    <div class="heading">
        <span class="tag">Meet Our Specialists</span>
        <h1>The Team Behind Your Smile</h1>
        <p>Certified dental professionals dedicated to your comfort and care.</p>
    </div>

    <div class="box-container">

        <div class="card">
            <div class="card-image">
                <img src="image/doctor 1.avif" alt="Dr. Richard Smith">
                <div class="social">
                    <a href="#"><i class="bx bxl-facebook"></i></a>
                    <a href="#"><i class="bx bxl-twitter"></i></a>
                    <a href="#"><i class="bx bxl-instagram"></i></a>
                </div>
            </div>
            <div class="card-content">
                <h3>Dr. Richard Smith</h3>
                <span>Orthodontist</span>
            </div>
        </div>
        <!-------card end------->

        <div class="card">
            <div class="card-image">
                <img src="image/doctor 3.jpg" alt="Dr. James Wilson">
                <div class="social">
                    <a href="#"><i class="bx bxl-facebook"></i></a>
                    <a href="#"><i class="bx bxl-twitter"></i></a>
                    <a href="#"><i class="bx bxl-instagram"></i></a>
                </div>
            </div>
            <div class="card-content">
                <h3>Dr. James Wilson</h3>
                <span>Oral and Maxillofacial Surgeon</span>
            </div>
        </div>
        <!-------card end------->

        <div class="card">
            <div class="card-image">
                <img src="image/doctor 4.avif" alt="Dr. Emily Davis">
                <div class="social">
                    <a href="#"><i class="bx bxl-facebook"></i></a>
                    <a href="#"><i class="bx bxl-twitter"></i></a>
                    <a href="#"><i class="bx bxl-instagram"></i></a>
                </div>
            </div>
            <div class="card-content">
                <h3>Dr. Emily Davis</h3>
                <span>Pediatric Dentist</span>
            </div>
        </div>
        <!-------card end------->

    </div>

    <div class="team-btn">
        <a href="doctors.php" class="btn">View All Doctors</a>
    </div>

</div>

<!-- TESTIMONIALS (placeholder content — swap in real patient reviews later) -->
<div class="testimonials">
    <div class="heading">
        <span class="tag">Patient Stories</span>
        <h2>What Our Patients Are Saying</h2>
        <p>
            Real experiences from real visits — here's how DentiCare has
            helped patients feel more confident about their care.
        </p>
    </div>

    <div class="testimonial-grid">

        <div class="testimonial-card">
            <div class="stars">
                <i class="bx bxs-star"></i>
                <i class="bx bxs-star"></i>
                <i class="bx bxs-star"></i>
                <i class="bx bxs-star"></i>
                <i class="bx bxs-star"></i>
            </div>
            <p class="quote">"I used to dread the dentist, but the team here actually explained every step before doing it. First time I've left an appointment feeling calm instead of anxious."</p>
            <div class="patient">
                <div class="avatar">SK</div>
                <div>
                    <h4>Sarah K.</h4>
                    <span>Teeth Whitening Patient</span>
                </div>
            </div>
        </div>

        <div class="testimonial-card">
            <div class="stars">
                <i class="bx bxs-star"></i>
                <i class="bx bxs-star"></i>
                <i class="bx bxs-star"></i>
                <i class="bx bxs-star"></i>
                <i class="bx bxs-star"></i>
            </div>
            <p class="quote">"My son has dental anxiety and Dr. Davis was so patient with him. We finally found a clinic our whole family is comfortable going to."</p>
            <div class="patient">
                <div class="avatar">MT</div>
                <div>
                    <h4>Marcus T.</h4>
                    <span>Pediatric Patient's Parent</span>
                </div>
            </div>
        </div>

        <div class="testimonial-card">
            <div class="stars">
                <i class="bx bxs-star"></i>
                <i class="bx bxs-star"></i>
                <i class="bx bxs-star"></i>
                <i class="bx bxs-star"></i>
                <i class="bx bxs-star"></i>
            </div>
            <p class="quote">"Transparent pricing made all the difference. No surprise charges, and they walked me through my implant options without any pressure."</p>
            <div class="patient">
                <div class="avatar">JR</div>
                <div>
                    <h4>Jasmine R.</h4>
                    <span>Dental Implant Patient</span>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- CLOSING CTA BANNER -->
<div class="cta-banner">
    <div class="cta-content">
        <h2>Ready to Book Your Visit?</h2>
        <p>Schedule an appointment today and take the first step toward a healthier smile.</p>
        <a href="contact.php" class="btn">Book an Appointment</a>
    </div>
</div>

<?php include 'components/user_footer.php'; ?>

</body>
</html>