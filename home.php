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
                <h1>Lorem ipsum dolor sit amet</h1>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptas, voluptate.</p>
                <a href="team.php" class="btn">meet our team</a>
            </div>
            <div class="hero-dec-top"></div>
            <div class="hero-dec-bottom"></div>
        </div>
        <!-------slider end------->

        <div class="slider_slider slide2">
            <div class="overlay"></div>8
            <div class="slide-detail">
                <h1>Welcome to Our Hospital</h1>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptas, voluptate.</p>
                <a href="team.php" class="btn">contact us</a>
            </div>
            <div class="hero-dec-top"></div>
            <div class="hero-dec-bottom"></div>
        </div>
        <!-------slider end------->

        <div class="slider_slider slide3">
            <div class="overlay"></div>
            <div class="slide-detail">
                <h1>Providing Quality Healthcare</h1>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptas, voluptate.</p>
                <a href="team.php" class="btn">learn more</a>
            </div>
            <div class="hero-dec-top"></div>
            <div class="hero-dec-bottom"></div>
        </div>
        <!-------slider end------->

        <div class="slider_slider slide4">
            <div class="overlay"></div>
            <div class="slide-detail">
                <h1>Compassionate Care for All</h1>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptas, voluptate.</p>
                <a href="team.php" class="btn">our services</a>
            </div>
            <div class="hero-dec-top"></div>
            <div class="hero-dec-bottom"></div>
        </div>
        <!-------slider end------->

    </div>  
</section>
<!----------------home section end----------------->
<div class="about-us">
    <div class="box-container">
        <div class="box">
            <div class="container">

                <div class="card">
                    <div class="icon"></div>
                    <h2>easy going</h2>
                    <p>Get an appointment with our specialists</p>
                </div>

                <div class="card">
                    <div class="icon"></div>
                    <h2>easy going</h2>
                    <p>Get an appointment with our specialists</p>
                </div>  

                <div class="card">
                    <div class="icon"></div>
                    <h2>easy going</h2>
                    <p>Get an appointment with our specialists</p>
                </div>

                <div class="card">
                    <div class="icon"></div>
                    <h2>easy going</h2>
                    <p>Get an appointment with our specialists</p>
                </div>

            </div>  
        </div>  

        <div class="box">
            <h1>about our clients</h1>
            <p>We value every patient and believe that each smile tells a unique story. Our clients choose us for our professional expertise, friendly environment, and commitment to exceptional orthodontic care. From children to adults, we are honored to help our patients achieve healthier, more confident smiles every day.
</p>
            <div class="box-card">
                <div class="detail">
                    <h2>Dr.Richard Smith</h2>
                    <span>head doctor, orthodontist</span>
                    <p>With a commitment to excellence in orthodontics, Dr. Richard offers comprehensive smile solutions tailored to patients of all ages. From traditional braces to innovative clear aligner treatments, Dr.Richard focuses on achieving lasting results while ensuring a positive and comfortable experience for every patient.
                   .</p>
                </div>
            </div>
        </div>

    </div>  
</div>  
<!----------------home  about section end----------------->
<div class="help">
    <div class="box-container">

        <div class="box">
            <img src="image/help.png" alt="Healthcare illustration">
        </div>

        <div class="box">
            <span>we take care of your health</span>
            <h1>We Are Providing Best and Affordable Health Care</h1>
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Minima et aut sit obcaecati tempora quis natus placeat officia! Ducimus officia, rerum eos inventore commodi ea quis ipsam a quod iure.</p>
            <div class="flex-btn">
                <a href="about.php" class="btn">read more</a>
                <a href="team.php" class="btn">team of doctor</a>
            </div>
        </div>

    </div>
</div>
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
            <!-----------skill box end--------------->

            <div class="skill-box">
                <span class="title">Digital X-Ray Diagnosis</span>
                <div class="skill-bar">
                    <span class="skill-per" style="width: 85%">
                        <span class="tooltip">85%</span>
                    </span>
                </div>
            </div>
            <!-----------skill box end--------------->

            <div class="skill-box">
                <span class="title">Orthodontics & Braces</span>
                <div class="skill-bar">
                    <span class="skill-per" style="width: 80%">
                        <span class="tooltip">80%</span>
                    </span>
                </div>
            </div>
            <!-----------skill box end--------------->

            <div class="skill-box">
                <span class="title">Teeth Whitening</span>
                <div class="skill-bar">
                    <span class="skill-per" style="width: 95%">
                        <span class="tooltip">95%</span>
                    </span>
                </div>
            </div>
            <!-----------skill box end--------------->

            <div class="skill-box">
                <span class="title">Dental Implants</span>
                <div class="skill-bar">
                    <span class="skill-per" style="width: 75%">
                        <span class="tooltip">75%</span>
                    </span>
                </div>
            </div>
            <!-----------skill box end--------------->

            <div class="skill-box">
                <span class="title">Root Canal Treatment</span>
                <div class="skill-bar">
                    <span class="skill-per" style="width: 88%">
                        <span class="tooltip">88%</span>
                    </span>
                </div>
            </div>
            <!-----------skill box end--------------->

            <div class="skill-box">
                <span class="title">Pediatric Dentistry</span>
                <div class="skill-bar">
                    <span class="skill-per" style="width: 82%">
                        <span class="tooltip">82%</span>
                    </span>
                </div>
            </div>
            <!-----------skill box end--------------->

        </div>
    </div>
</div>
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
                    <span class="text">read more</span>
                </a>
            </div>
        </div>
        <!-------box end------->

        <div class="box">
            <img src="image/meet our doctors.webp" alt="Meet our doctors">
            <div class="box-content">
                <div class="box-icon">
                    <i class="bx bx-user-plus"></i>
                </div>
                <h2>Meet Professional Expert Doctors</h2>
                <p>Browse our team of experienced and certified medical professionals.</p>
                <a href="team.php" class="button">
                    <span class="icon"><i class="bx bxs-right-arrow-alt"></i></span>
                    <span class="text">read more</span>
                </a>
            </div>
        </div>
        <!-------box end------->

    </div>
</div>
<!----------------appointment section end---------------->
<!----------------care section start---------------->
<div class="care">
    <div class="detail">

        <span class="tag">your health is our priority</span>

        <h2>We Take Care of <span>Your Health</span></h2>

        <p>At our clinic, we are committed to providing comprehensive 
        and compassionate healthcare to all our patients. Your wellbeing 
        is at the heart of everything we do.</p>

        <ul class="care-list">
            <li><i class="bx bx-check-circle"></i> 24/7 Emergency Services</li>
            <li><i class="bx bx-check-circle"></i> Expert Medical Specialists</li>
            <li><i class="bx bx-check-circle"></i> Modern Medical Equipment</li>
            <li><i class="bx bx-check-circle"></i> Affordable Treatment Plans</li>
        </ul>
        <!-- add this after .care-list and before .flex-btn -->
<div class="care-stats">
    <div class="stat">
        <h3>500<span>+</span></h3>
        <p>Patients Served</p>
    </div>
    <div class="stat">
        <h3>50<span>+</span></h3>
        <p>Expert Doctors</p>
    </div>
    <div class="stat">
        <h3>15<span>+</span></h3>
        <p>Years Experience</p>
    </div>
</div>

        <div class="flex-btn">
            <a href="about.php" class="btn">read more</a>
            <a href="contact.php" class="btn">contact us</a>
        </div>

    </div>
</div>
<!----------------care section end---------------->
<!----------------services section start---------------->
<div class="services">

    <div class="heading">
        <span class="tag">what we offer</span>
        <h1>Our <span>Dental Services</span></h1>
        <p>We provide a wide range of professional dental treatments
        to keep your smile healthy and beautiful.</p>
    </div>

    <div class="box-container">

        <div class="card">
            <div class="card-image">
                <img src="image/dental checkup.webp" alt="Dental Checkup">
            </div>
            <div class="card-content">
                <div class="card-icon"><i class="bx bx-search-alt"></i></div>
                <h3>Dental Checkup</h3>
                <p>Comprehensive oral examinations to maintain your dental health.</p>
                <a href="services.php" class="card-link">Learn More <i class="bx bx-right-arrow-alt"></i></a>
            </div>
        </div>
        <!-------card end------->

        <div class="card">
            <div class="card-image">
                <img src="image/WT.webp" alt="Teeth Whitening">
            </div>
            <div class="card-content">
                <div class="card-icon"><i class="bx bx-sun"></i></div>
                <h3>Teeth Whitening</h3>
                <p>Professional whitening treatments for a brighter, more confident smile.</p>
                <a href="services.php" class="card-link">Learn More <i class="bx bx-right-arrow-alt"></i></a>
            </div>
        </div>
        <!-------card end------->

        <div class="card">
            <div class="card-image">
                <img src="image/braces.png" alt="Orthodontics">
            </div>
            <div class="card-content">
                <div class="card-icon"><i class="bx bx-smile"></i></div>
                <h3>Orthodontics</h3>
                <p>Braces and aligners to straighten teeth and improve your bite.</p>
                <a href="services.php" class="card-link">Learn More <i class="bx bx-right-arrow-alt"></i></a>
            </div>
        </div>
        <!-------card end------->

        <div class="card">
            <div class="card-image">
                <img src="image/implant.webp" alt="Dental Implants">
            </div>
            <div class="card-content">
                <div class="card-icon"><i class="bx bx-plus-medical"></i></div>
                <h3>Dental Implants</h3>
                <p>Permanent solutions for missing teeth to restore your smile.</p>
                <a href="services.php" class="card-link">Learn More <i class="bx bx-right-arrow-alt"></i></a>
            </div>
        </div>
        <!-------card end------->

    </div>

</div>
<!----------------services section end---------------->
<!----------------need section start---------------->
<div class="need">
    <div class="box-container">

        <div class="box">
            <span class="tag">get started today</span>
            <h1>Just Make an Appointment & We'll Take Care of the Rest</h1>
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
        <!-------box end------->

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
        <!-------box end------->

    </div>
</div>
<!----------------need section end---------------->
<!----------------team section start---------------->
<div class="team">

    <div class="heading">
        <span class="tag">meet our experts</span>
        <h1>Our <span>Professional</span> Doctors</h1>
        <p>A dedicated team of experienced specialists committed to your dental health.</p>
    </div>

    <div class="box-container">

        <div class="card">
            <div class="card-image">
                <img src="image/doctor 1.avif" alt="Dr. Richard Smith">
                <div class="social">
                    <a href="#"><i class="bx bxl-facebook"></i></a>
                    <a href="#"><i class="bx bxl-twitter"></i></a>
                    <a href="#"><i class="bx bxl-linkedin"></i></a>
                </div>
            </div>
            <div class="card-content">
                <h3>Dr. Richard Smith</h3>
                <span>Head Doctor, Orthodontist</span>
            </div>
        </div>
        <!-------card end------->

        <div class="card">
            <div class="card-image">
                <img src="image/doctor 3.jpg" alt="Dr.Johnson">
                <div class="social">
                    <a href="#"><i class="bx bxl-facebook"></i></a>
                    <a href="#"><i class="bx bxl-twitter"></i></a>
                    <a href="#"><i class="bx bxl-linkedin"></i></a>
                </div>
            </div>
            <div class="card-content">
                <h3>Dr.Johnson</h3>
                <span>Dental Surgeon</span>
            </div>
        </div>
        <!-------card end------->

        <div class="card">
            <div class="card-image">
                <img src="image/doctor 3.webp" alt="Dr. Bella Wilson">
                <div class="social">
                    <a href="#"><i class="bx bxl-facebook"></i></a>
                    <a href="#"><i class="bx bxl-twitter"></i></a>
                    <a href="#"><i class="bx bxl-linkedin"></i></a>
                </div>
            </div>
            <div class="card-content">
                <h3>Dr. James Wilson</h3>
                <span>Oral & Maxillofacial Surgeon</span>
            </div>
        </div>
        <!-------card end------->

        <div class="card">
            <div class="card-image">
                <img src="image/doctor 4.avif" alt="Dr. Emily Davis">
                <div class="social">
                    <a href="#"><i class="bx bxl-facebook"></i></a>
                    <a href="#"><i class="bx bxl-twitter"></i></a>
                    <a href="#"><i class="bx bxl-linkedin"></i></a>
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
        <a href="team.php" class="btn">view all doctors</a>
    </div>

</div>
<!----------------team section end---------------->



































































     <?php include 'components/user_footer.php'; ?>
    
</body>
</html>