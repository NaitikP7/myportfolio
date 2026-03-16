<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Naitik Patel</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="certification.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Noto+Serif+Display:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>
<body>
    <!-- Loading Screen -->
    <div id="loader">
        <div class="loader-content">
            <div class="loader-monogram">NP</div>
            <div class="loader-bar"><div class="loader-bar-fill"></div></div>
        </div>
    </div>
    <nav>
        <div id="nav-links">
            <a href="#home" class="nav-link">Home</a><span class="nav-sep">&#124;</span>
            <a href="#about" class="nav-link">About Me</a><span class="nav-sep">&#124;</span>
            <a href="#skills" class="nav-link">Skills</a><span class="nav-sep">&#124;</span>
            <a href="#certifications" class="nav-link">Certifications</a><span class="nav-sep">&#124;</span>
            <a href="#qualification" class="nav-link">Qualifications</a><span class="nav-sep">&#124;</span>
            <a href="#projects" class="nav-link">Projects</a><span class="nav-sep">&#124;</span>
            <a href="#contact" class="nav-link">Contact Me</a>
        </div>
        <button id="hamburger" aria-label="Toggle menu">
            <span></span><span></span><span></span>
        </button>
    </nav>
    <section id="home">
        <div class="home-content">
            <h1 class="first-name">NAITIK</h1>
            <h1 class="last-name">PATEL</h1>
        </div>
        <img src="assets/images/naitikHome.jpg" alt="Home_Image">
        <a href="#about" class="scroll">
            <i class="fa-solid fa-circle-chevron-down"></i>    
        </a>

    </section>


    <section id="about">
        <div id="about-sub">
            <div class="about-text">
                <h1 class="heading">About Me</h1>
                <p><span class="about-intro">Hello!<br> I&apos;m Naitik</span></p>
                <p>I am passionate about Cloud Computing, DevOps, and Backend Engineering, with a focus on building scalable and reliable systems using Docker, Kubernetes, Java, and Spring Boot. I enjoy understanding how modern applications run in production and how infrastructure, automation, and backend services work together to power large-scale systems.</p>
                <p>I actively explore containerization, cloud infrastructure, distributed systems, and modern DevOps workflows, building projects that reflect real-world engineering practices.</p>
                <p>While my primary focus is backend and cloud technologies, I also work with web development and design to create complete and functional applications.</p>
                <p>My goal is to build scalable, efficient, and impactful systems using cloud-native technologies.</p>
            </div>
            <div class="about-img">
                <div class="rectangle">
                    <div class="center-frame">
                        <img src="assets/images/Naitik.jpg" alt="">
                    </div>
                </div>      
            </div>
        </div>
    </section>


    <section id="skills">
        <h1 class="heading">Skills</h1>
        <div id="skills-container">
            <!-- Skills will be dynamically loaded here -->
        </div>
        
        
    </section>


    <section id="certifications">
    <div class="certifications-container">
        <h1 class="certifications-title heading" style="text-align: center;">Certifications</h1>
        
        <div class="certifications-wrapper">
            <i id="cert-left" class="fas fa-angle-left"></i>
            
            <ul class="certifications-carousel" id="certifications-carousel">
                <!-- Cards will be dynamically added here -->
            </ul>
            
            <i id="cert-right" class="fas fa-angle-right"></i>
        </div>
    </div>

    <!-- Modal -->
    <div id="cert-modal">
        <div id="cert-modal-content">
            <div id="cert-modal-img" class="cert-modal-img"></div>
            <div class="cert-modal-details">
                <span id="cert-close">&times;</span>
                <h2 id="cert-modal-title"></h2>
                <p id="cert-modal-desc"></p>
                <p id="cert-modal-year"></p>
            </div>
        </div>
    </div>
</section>


    <section id="qualification">
        <div id="q-left">
            <h1 class="heading">Study &amp; Qualifications</h1>
            <div id="q-desp" class="details"></div>               
        </div>
        <div id="q-right">
            <img src="assets/images/work.png" alt="">
        </div>
    </section>


    <section id="projects">
        <img src="assets/images/projects.png" alt="">
        <div id="notify">
            <!-- <button class="notify-btn">NOTIFY</button> -->
        </div>
    </section>
    <section id="contact">
        <div id="form">
            <div class="heading">Contact Me</div>
            <form action="enquire.php" method="post">
                <div class="name">
                    <p>First Name</p>
                    <p>Last Name</p>
                    <input type="text" name="firstName" id="name" placeholder="Nick" class="input">
                    <input type="text" name="lastName" id="name" placeholder="Smith" class="input">
                </div>
                <div class="extra">
                    <p>Email address</p>
                    <input type="email" name="email" id="email" placeholder="nick.smith@domain.com" class="input">
                    <p>Your Message</p>
                    <textarea name="message" id="message" placeholder="Enter a message or question" class="input"></textarea>
                    <input type="submit" id="submit" value="Submit" class="input" name="submit">
                </div>

            </form>
        </div>
        <div id="resume">
            <div class="bar"></div>
            <div id="resume-space"></div>
        </div>
    </section>

    <!-- Back to Top Button -->
    <button id="back-to-top" aria-label="Back to top">
        <i class="fa-solid fa-arrow-up"></i>
    </button>

    <!-- Footer -->
    <footer id="footer">
        <div class="footer-content">
            <div class="footer-brand">
                <h2 class="footer-logo">Naitik Patel</h2>
                <p>Building scalable, efficient, and impactful systems.</p>
            </div>
            <div class="footer-links">
                <h3>Quick Links</h3>
                <a href="#home">Home</a>
                <a href="#about">About</a>
                <a href="#skills">Skills</a>
                <a href="#projects">Projects</a>
                <a href="#contact">Contact</a>
            </div>
            <div class="footer-social">
                <h3>Connect</h3>
                <div class="social-icons">
                    <a href="https://github.com/NaitikP7" target="_blank" aria-label="GitHub"><i class="fa-brands fa-github"></i></a>
                    <a href="https://www.linkedin.com/in/naitik-patel-528ab3320?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app" target="_blank" aria-label="LinkedIn"><i class="fa-brands fa-linkedin"></i></a>
                    <a href="https://instagram.com/" target="_blank" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="mailto:itsnaitikpatel@gmail.com" aria-label="Email"><i class="fa-solid fa-envelope"></i></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Naitik Patel. All rights reserved.</p>
        </div>
    </footer>

    <script src="script.js"></script>
    <script src="certification.js"></script>
</body>
</html>