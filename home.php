<?php
include 'components/connect.php';  

if (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id']; 
} else {
    $user_id = '';
}
?>

<?php include 'components/user_header.php'; ?>

<!----------------home section start---------------->
<section class="home-section">
    <div class="slider">

        <div class="slider_slider slide1">
            <div class="overlay"></div>
            <div class="slide-detail">
                <h1>Your Smile Deserves the Best Care</h1>
                <p>Expert dental treatments delivered with compassion, precision, and a gentle touch.</p>
                <a href="doctors.php" class="btn">Meet Our Team</a>
            </div>
            <div class="hero-dec-top"></div>
            <div class="hero-dec-bottom"></div>
        </div>
        <!-------slider end------->

        <div class="slider_slider slide2">
            <div class="overlay"></div>
            <div class="slide-detail">
                <h1>Welcome to DentiCare</h1>
                <p>A modern dental clinic built on trust, expertise, and patient-first care.</p>
                <a href="contact.php" class="btn">Contact Us</a>
            </div>
            <div class="hero-dec-top"></div>
            <div class="hero-dec-bottom"></div>
        </div>
        <!-------slider end------->

        <div class="slider_slider slide3">
            <div class="overlay"></div>
            <div class="slide-detail">
                <h1>Advanced Dental Technology</h1>
                <p>From digital X-rays to laser treatments — we use modern equipment for faster, pain-free results.</p>
                <a href="about.php" class="btn">Learn More</a>
            </div>
            <div class="hero-dec-top"></div>
            <div class="hero-dec-bottom"></div>
        </div>
        <!-------slider end------->

        <div class="slider_slider slide4">
            <div class="overlay"></div>
            <div class="slide-detail">
                <h1>Compassionate Care for Every Age</h1>
                <p>From children's first checkup to adult implants — we care for your whole family.</p>
                <a href="services.php" class="btn">Our Services</a>
            </div>
            <div class="hero-dec-top"></div>
            <div class="hero-dec-bottom"></div>
        </div>
        <!-------slider end------->

    </div>  
</section>
<!----------------home section end----------------->

<!----------------about section start----------------->
<div class="about-us">
    <div class="box-container">
        <div class="box">
            <div class="container">

                <div class="card">
                    <div class="icon"><i class="bx bx-calendar-check"></i></div>
                    <h2>Easy Booking</h2>
                    <p>Book an appointment online in minutes — no waiting on hold.</p>
                </div>

                <div class="card">
                    <div class="icon"><i class="bx bx-shield-quarter"></i></div>
                    <h2>Safe & Sterile</h2>
                    <p>Fully sanitized facilities and strict hygiene protocols at every visit.</p>
                </div>

                <div class="card">
                    <div class="icon"><i class="bx bx-user-voice"></i></div>
                    <h2>Expert Doctors</h2>
                    <p>Certified specialists with years of hands-on clinical experience.</p>
                </div>

                <div class="card">
                    <div class="icon"><i class="bx bx-wallet"></i></div>
                    <h2>Affordable Care</h2>
                    <p>Transparent pricing with no hidden fees or surprise charges.</p>
                </div>

            </div>  
        </div>  

        <div class="box">
            <h1>About Our Patients</h1>
            <p>We value every patient and believe that each smile tells a unique story. Our clients choose us for our professional expertise, friendly environment, and commitment to exceptional dental care. From children to adults, we are honored to help our patients achieve healthier, more confident smiles every day.</p>
            <div class="box-card">
                <div class="detail">
                    <h2>Dr. Richard Smith</h2>
                    <span>Head Doctor, Orthodontist</span>
                    <p>With a commitment to excellence in orthodontics, Dr. Richard offers comprehensive smile solutions tailored to patients of all ages. From traditional braces to innovative clear aligner treatments, he focuses on achieving lasting results while ensuring a positive and comfortable experience for every patient.</p>
                </div>
            </div>
        </div>

    </div>  
</div>  
<!----------------about section end----------------->

<!----------------help section start----------------->
<div class="help">
    <div class="box-container">

        <div class="box">
            <img src="image/help.png" alt="Healthcare illustration">
        </div>

        <div class="box">
            <span>We Take Care of Your Health</span>
            <h1>Best & Affordable Dental Care in the City</h1>
            <p>At DentiCare, we combine modern technology with a patient-first approach to deliver dental care that is effective, comfortable, and stress-free. Whether it's a routine checkup or a complex procedure, our specialists are here for you every step of the way.</p>
            <div class="flex-btn">
                <a href="about.php" class="btn">Read More</a>
                <a href="doctors.php" class="btn">Our Doctors</a>
            </div>
        </div>

    </div>
</div>
<!----------------help section end----------------->

<!-------------------feature section start---------------------------->
<div class="feature">
    <div class="heading">
        <h1>Skills and <span>Abilities</span></h1>
    </div>

    <div class="box-container">
        <div class="container">

            <div class="skill-box">
                <span class="title">Oral & Maxillofacial Surgery</span>
                <div class="skill-bar">
                    <span class="skill-per" style="width: 90%">
                        <span class="tooltip">90%</span>
                    </span>
                </div>
            </div>

            <div class="skill-box">
                <span class="title">Digital X-Ray Diagnosis</span>
                <div class="skill-bar">
                    <span class="skill-per" style="width: 85%">
                        <span class="tooltip">85%</span>
                    </span>
                </div>
            </div>

            <div class="skill-box">
                <span class="title">Orthodontics & Braces</span>
                <div class="skill-bar">
                    <span class="skill-per" style="width: 80%">
                        <span class="tooltip">80%</span>
                    </span>
                </div>
            </div>

            <div class="skill-box">
                <span class="title">Teeth Whitening</span>
                <div class="skill-bar">
                    <span class="skill-per" style="width: 95%">
                        <span class="tooltip">95%</span>
                    </span>
                </div>
            </div>

            <div class="skill-box">
                <span class="title">Dental Implants</span>
                <div class="skill-bar">
                    <span class="skill-per" style="width: 75%">
                        <span class="tooltip">75%</span>
                    </span>
                </div>
            </div>

            <div class="skill-box">
                <span class="title">Root Canal Treatment</span>
                <div class="skill-bar">
                    <span class="skill-per" style="width: 88%">
                        <span class="tooltip">88%</span>
                    </span>
                </div>
            </div>

            <div class="skill-box">
                <span class="title">Pediatric Dentistry</span>
                <div class="skill-bar">
                    <span class="skill-per" style="width: 82%">
                        <span class="tooltip">82%</span>
                    </span>
                </div>
            </div>

        </div>
    </div>
</div>
<!-------------------feature section end---------------------------->

<!----------------appointment section start---------------->
<div class="appointment">
    <div class="box-container">

        <div class="box">
            <img src="image/appointment1.jpg" alt="Make an appointment">
            <div class="box-content">
                <div class="box-icon">
                    <i class="bx bx-calendar-check"></i>
                </div>
                <h2>Make an Appointment</h2>
                <p>Schedule a visit with our specialists quickly and easily online.</p>
                <a href="contact.php" class="button">
                    <span class="icon"><i class="bx bxs-right-arrow-alt"></i></span>
                    <span class="text">Book Now</span>
                </a>
            </div>
        </div>

        <div class="box">
            <img src="image/meet our doctors.webp" alt="Meet our doctors">
            <div class="box-content">
                <div class="box-icon">
                    <i class="bx bx-user-plus"></i>
                </div>
                <h2>Meet Our Expert Doctors</h2>
                <p>Browse our team of experienced and certified dental professionals.</p>
                <a href="doctors.php" class="button">
                    <span class="icon"><i class="bx bxs-right-arrow-alt"></i></span>
                    <span class="text">View Doctors</span>
                </a>
            </div>
        </div>

    </div>
</div>
<!----------------appointment section end---------------->

<!----------------care section start---------------->
<div class="care">
    <div class="detail">

        <span class="tag">Your Health is Our Priority</span>
        <h2>We Take Care of <span>Your Smile</span></h2>
        <p>At DentiCare, we are committed to providing comprehensive and compassionate dental care to all our patients. Your comfort and wellbeing are at the heart of everything we do.</p>

        <ul class="care-list">
            <li><i class="bx bx-check-circle"></i> Same-Day Emergency Appointments</li>
            <li><i class="bx bx-check-circle"></i> Certified Dental Specialists</li>
            <li><i class="bx bx-check-circle"></i> Modern Equipment & Sterile Facilities</li>
            <li><i class="bx bx-check-circle"></i> Affordable & Transparent Pricing</li>
        </ul>

        <div class="care-stats">
            <div class="stat">
                <h3>5000<span>+</span></h3>
                <p>Patients Treated</p>
            </div>
            <div class="stat">
                <h3>4<span>+</span></h3>
                <p>Expert Doctors</p>
            </div>
            <div class="stat">
                <h3>15<span>+</span></h3>
                <p>Years Experience</p>
            </div>
        </div>

        <div class="flex-btn">
            <a href="about.php" class="btn">Read More</a>
            <a href="contact.php" class="btn">Contact Us</a>
        </div>

    </div>
</div>
<!----------------care section end---------------->

<!----------------services section start---------------->
<div class="services">

    <div class="heading">
        <span class="tag">What We Offer</span>
        <h1>Our <span>Dental Services</span></h1>
        <p>We provide a wide range of professional dental treatments to keep your smile healthy and beautiful.</p>
    </div>

    <div class="box-container">

        <div class="card">
            <div class="card-image">
                <img src="image/dental checkup.webp" alt="Dental Checkup">
            </div>
            <div class="card-content">
                <div class="card-icon"><i class="bx bx-search-alt"></i></div>
                <h3>Dental Checkup</h3>
                <p>Comprehensive oral examinations to catch issues early and maintain your dental health.</p>
                <a href="services.php" class="card-link">Learn More <i class="bx bx-right-arrow-alt"></i></a>
            </div>
        </div>

        <div class="card">
            <div class="card-image">
                <img src="image/WT.webp" alt="Teeth Whitening">
            </div>
            <div class="card-content">
                <div class="card-icon"><i class="bx bx-sun"></i></div>
                <h3>Teeth Whitening</h3>
                <p>Professional whitening treatments for a noticeably brighter, more confident smile.</p>
                <a href="services.php" class="card-link">Learn More <i class="bx bx-right-arrow-alt"></i></a>
            </div>
        </div>

        <div class="card">
            <div class="card-image">
                <img src="image/braces.png" alt="Orthodontics">
            </div>
            <div class="card-content">
                <div class="card-icon"><i class="bx bx-smile"></i></div>
                <h3>Orthodontics & Braces</h3>
                <p>Braces and clear aligners to straighten teeth and correct bite issues for all ages.</p>
                <a href="services.php" class="card-link">Learn More <i class="bx bx-right-arrow-alt"></i></a>
            </div>
        </div>

        <div class="card">
            <div class="card-image">
                <img src="image/implant.webp" alt="Dental Implants">
            </div>
            <div class="card-content">
                <div class="card-icon"><i class="bx bx-plus-medical"></i></div>
                <h3>Dental Implants</h3>
                <p>Permanent, natural-looking solutions for missing teeth that restore function and confidence.</p>
                <a href="services.php" class="card-link">Learn More <i class="bx bx-right-arrow-alt"></i></a>
            </div>
        </div>

    </div>

</div>
<!----------------services section end---------------->

<!----------------need section start---------------->
<div class="need">
    <div class="box-container">

        <div class="box">
            <span class="tag">Get Started Today</span>
            <h1>Book an Appointment & We'll Take Care of the Rest</h1>
            <p>Our team of specialists is ready to help you. Book online or give us a call — we make it easy.</p>

            <div class="flex-btn">
                <a href="contact.php" class="btn">
                    <i class="bx bx-calendar-check"></i> Make an Appointment
                </a>
                <a href="tel:1234567890" class="btn">
                    <i class="bx bx-phone-call"></i> (123) 456-7890
                </a>
            </div>
        </div>

        <div class="box">
            <div class="need-card">
                <div class="need-icon"><i class="bx bx-time-five"></i></div>
                <div>
                    <h3>Opening Hours</h3>
                    <p>Mon – Fri: 9:00am – 6:00pm</p>
                    <p>Saturday: 9:00am – 3:00pm</p>
                    <p>Sunday: Closed</p>
                </div>
            </div>

            <div class="need-card">
                <div class="need-icon"><i class="bx bx-map"></i></div>
                <div>
                    <h3>Our Location</h3>
                    <p>123 Main Street, City</p>
                    <p>State 12345, Country</p>
                </div>
            </div>

            <div class="need-card">
                <div class="need-icon"><i class="bx bx-phone"></i></div>
                <div>
                    <h3>Contact Us</h3>
                    <p>Phone: (123) 456-7890</p>
                    <p>Email: info@denticare.com</p>
                </div>
            </div>
        </div>

    </div>
</div>
<!----------------need section end---------------->

<!----------------team section start---------------->
<div class="team">

    <div class="heading">
        <span class="tag">Meet Our Experts</span>
        <h1>Our <span>Professional</span> Doctors</h1>
        <p>A dedicated team of experienced specialists committed to your dental health.</p>
    </div>

    <div class="box-container">

        <?php
        $stmt = $CONN->query("SELECT * FROM doctors WHERE status = 'Active' ORDER BY name ASC LIMIT 4");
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
                        <a href="#"><i class="bx bxl-linkedin"></i></a>
                    </div>
                </div>
                <div class="card-content">
                    <h3><?php echo htmlspecialchars($doc['name']); ?></h3>
                    <span><?php echo htmlspecialchars($doc['specialization']); ?></span>
                </div>
            </div>

        <?php endforeach;
        else: ?>
            <p style="text-align:center;">No doctors available at the moment.</p>
        <?php endif; ?>

    </div>

    <div class="team-btn">
        <a href="doctors.php" class="btn">View All Doctors</a>
    </div>

</div>
<!----------------team section end---------------->

<?php include 'components/user_footer.php'; ?>

</body>
</html>