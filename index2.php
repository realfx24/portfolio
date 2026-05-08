<?php include 'includes/header.php'; ?>

<main class="container">
    <section class="hero">
        <div class="profile-img-container">
            <img src="assets/profil.jpg" alt="Foto Wahyu Permana" class="profile-img">
        </div>
        
        <h1>Halo, Saya <span>Wahyu</span></h1>
        <p>Software Developer | Web Scraper | Backend Enthusiast</p>
    </section>


    <section id="projects">
        <h2 style="margin-bottom: 20px; border-left: 4px solid var(--accent); padding-left: 10px;">Proyek Saya</h2>
        
        <div class="project-grid">
            <div class="project-card">
                <h3>Automation Scraper</h3>
                <p>Script Python untuk mengambil data secara otomatis menggunakan BeautifulSoup/Selenium/Playwright.</p>
                <div class="tags">
                    <span>Python</span>
                    <span>Automation</span>
                </div>
            </div>

            <div class="project-card">
                <h3>Termux Env Setup</h3>
                <p>Konfigurasi lingkungan development PHP & MySQL secara Backend.</p>
                <div class="tags">
                    <span>Shell</span>
                    <span>Termux</span>
                </div>
            </div>

            <div class="project-card">
                <h3>Digital Dashboard</h3>
                <p>Sistem arsip dan SOP digital untuk manajemen dokumen yang efisien.</p>
                <div class="tags">
                    <span>PHP</span>
                    <span>HTML/CSS</span>
                </div>
            </div>
        </div>
    </section>
        <section id="skills" style="margin-top: 50px;">
        <h2 style="margin-bottom: 20px; border-left: 4px solid var(--accent); padding-left: 10px;">Keahlian Teknis</h2>
        <div class="skills-container">
            <div class="skill-category">
                <h4>Languages & Backend</h4>
                <p>Python (Scrapy, Selenium), PHP, MySQL</p>
            </div>
            <div class="skill-category">
                <h4>Tools & Environment</h4>
                <p>Termux, Git/GitHub, Linux CLI</p>
            </div>
            <div class="skill-category">
                <h4>Lainnya</h4>
                <p>Administrasi Perkantoran, Driver Operational (SIM A)</p>
            </div>
        </div>
    </section>
        <section id="contact" style="padding: 50px 0; text-align: center;">
        <h2 style="margin-bottom: 20px;">Mari Berkolaborasi!</h2>
        <p style="color: var(--text-dim); margin-bottom: 30px;">
            Tertarik untuk membangun sesuatu bersama atau sekadar ingin bertanya?
        </p>
        <div class="contact-links">
            <a href="https://github.com/realfx24" class="btn">GitHub</a>
            <a href="mailto:permanaw40@gmail.com" class="btn outline">Email</a>
            <a href="https://wa.me/6287776492095" class="btn">WhatsApp</a>
        </div>
    </section>
    
</main>

<?php include 'includes/footer.php'; ?>
