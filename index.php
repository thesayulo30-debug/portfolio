<?php include 'header.php'; ?>

<!-- ===== HERO ===== -->
<section id="home">
    <div class="hero-container">
        <div class="hero-left">
            <div class="hero-tag">
                <i class="fas fa-circle" style="color:var(--pink)"></i>
                Available for opportunities
            </div>
            <h1 class="hero-name">Hi, I'm<br><em>Thesa</em> Shane</h1>
            <p class="hero-title">Frontend Developer &amp; IT Student</p>
            <div class="typing-wrapper">
                <span class="typing" id="typingText"></span><span class="cursor"></span>
            </div>
            <p class="hero-desc">
                A passionate 3rd year Information Technology student crafting clean,
                responsive, and user-friendly web experiences — turning ideas into elegant digital reality.
            </p>
            <div class="hero-btns">
                <a href="#contact" class="btn-primary">
                    <i class="fas fa-envelope"></i> Hire Me
                </a>
                <a href="#projects" class="btn-outline">
                    <i class="fas fa-folder-open"></i> View Projects
                </a>
                <a href="#" class="btn-outline" onclick="downloadCV(event)">
                    <i class="fas fa-download"></i> Download CV
                </a>
            </div>
        </div>

        <div class="hero-right">
            <div class="hero-img-wrap">
                <img src="THESA.png" alt="Thesa Shane Yulo">
                <div class="hero-badge">
                    <div class="badge-icon"><i class="fas fa-code"></i></div>
                    <div class="badge-text">
                        <strong>3rd Year</strong>
                        <span>IT Student</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="scroll-hint">
        <div class="scroll-line"></div>
        <span>Scroll</span>
    </div>
</section>

<div class="divider"></div>

<!-- ===== ABOUT ===== -->
<section id="about">
    <div class="section-wrap">
        <div class="section-label">About Me</div>
        <h2 class="section-title">Who I <em>Am</em></h2>
        <p class="section-sub">A curious learner with a passion for building beautiful things on the web.</p>

        <div class="about-grid">
            <div class="about-bio reveal">
                <p>I'm <strong>Thesa Shane Yulo</strong>, a 3rd year Information Technology student with a deep passion for frontend development. I love transforming ideas into clean, functional, and visually appealing interfaces.</p>
                <p>My interests span across web development, networking, and UI/UX design. I believe that great design and solid code go hand-in-hand to create meaningful user experiences.</p>
                <p>Outside of coding, I'm constantly learning — whether it's exploring new frameworks, studying network configurations, or sketching out design concepts.</p>
                <div class="hero-btns" style="margin-top:30px;">
                    <a href="https://t.me/thesayulo" class="btn-primary"><i class="fas fa-paper-plane"></i> Get In Touch</a>
                </div>
            </div>

            <div class="about-details reveal">
                <div class="detail-card">
                    <div class="detail-icon"><i class="fas fa-graduation-cap"></i></div>
                    <div class="detail-info">
                        <strong>Education</strong>
                        <span>BS Information Technology — 3rd Year</span>
                    </div>
                </div>
                <div class="detail-card">
                    <div class="detail-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="detail-info">
                        <strong>Location</strong>
                        <span>Philippines</span>
                    </div>
                </div>
                <div class="detail-card">
                    <div class="detail-icon"><i class="fas fa-heart"></i></div>
                    <div class="detail-info">
                        <strong>Interests</strong>
                        <span>Web Dev · Networking · UI/UX · Programming</span>
                    </div>
                </div>
                <div class="detail-card">
                    <div class="detail-icon"><i class="fas fa-bullseye"></i></div>
                    <div class="detail-info">
                        <strong>Goal</strong>
                        <span>Become a skilled Full-Stack Developer</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="divider"></div>

<!-- ===== SKILLS ===== -->
<section id="skills">
    <div class="section-wrap">
        <div class="section-label">Skills</div>
        <h2 class="section-title">My <em>Expertise</em></h2>
        <p class="section-sub">Technologies and tools I work with to bring projects to life.</p>

        <div class="skills-grid">
            <?php
            $skills = [
                ['icon' => '🌐', 'name' => 'HTML',                'level' => 90],
                ['icon' => '🎨', 'name' => 'CSS',                 'level' => 85],
                ['icon' => '⚡', 'name' => 'JavaScript',          'level' => 70],
                ['icon' => '🐘', 'name' => 'PHP',                 'level' => 65],
                ['icon' => '🗄️', 'name' => 'MySQL',               'level' => 60],
                ['icon' => '🔗', 'name' => 'Networking',          'level' => 70],
                ['icon' => '🖧', 'name' => 'Cisco Packet Tracer', 'level' => 65],
                ['icon' => '✏️', 'name' => 'UI/UX Design',        'level' => 75],
            ];
            foreach ($skills as $skill):
                $label = ($skill['level'] >= 80) ? 'Advanced' : 'Intermediate';
            ?>
            <div class="skill-card reveal">
                <span class="skill-icon"><?php echo $skill['icon']; ?></span>
                <div class="skill-name"><?php echo $skill['name']; ?></div>
                <div class="skill-bar-wrap">
                    <div class="skill-bar" data-width="<?php echo $skill['level']; ?>"></div>
                </div>
                <div class="skill-level"><?php echo $label; ?> — <?php echo $skill['level']; ?>%</div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<div class="divider"></div>

<!-- ===== PROJECTS ===== -->
<section id="projects">
    <div class="section-wrap">
        <div class="section-label">Portfolio</div>
        <h2 class="section-title">My <em>Projects</em></h2>
        <p class="section-sub">Real-world systems and academic work I've built.</p>

        <!-- ── FEATURED: GNCI CLINIC SYSTEM ── -->
        <div class="project-featured reveal">
            <div class="project-featured-badge">
                <i class="fas fa-star"></i> Featured Project
            </div>
            <div class="project-featured-inner">
                <div class="project-featured-left">
                    <div class="project-live-dot"></div>
                    <div class="pf-status-row">
                        <span class="pf-status deployed">
                            <i class="fas fa-circle"></i> Live System
                        </span>
                        <span class="pf-status-label">Deployed Project</span>
                    </div>
                    <h3 class="pf-title">GNCI Clinic Management System</h3>
                    <p class="pf-desc">
                        A full-stack clinic management system built for Guagua National Colleges Inc. 
                        Features role-based authentication, medicine & supply inventory management, 
                        transaction recording, patient logs, and admin user management — all deployed 
                        on a live server.
                    </p>
                    <div class="pf-tech-stack">
                        <span class="tech-badge php">PHP</span>
                        <span class="tech-badge mysql">MySQL</span>
                        <span class="tech-badge js">JavaScript</span>
                        <span class="tech-badge html">HTML</span>
                        <span class="tech-badge css">CSS</span>
                    </div>
                    <div class="pf-features">
                        <div class="pf-feature"><i class="fas fa-check-circle"></i> Role-based login (Admin / User)</div>
                        <div class="pf-feature"><i class="fas fa-check-circle"></i> Inventory & stock tracking</div>
                        <div class="pf-feature"><i class="fas fa-check-circle"></i> Transaction & history records</div>
                        <div class="pf-feature"><i class="fas fa-check-circle"></i> User management dashboard</div>
                    </div>
                    <div class="pf-actions">
                        <a href="https://clinicgnc.infinityfreeapp.com/" target="_blank" rel="noopener" class="pf-btn-live">
                            <i class="fas fa-external-link-alt"></i> Open Live System
                        </a>
                    </div>
                </div>
                <div class="project-featured-right">
                    <div class="pf-mockup">
                        <div class="pf-mockup-bar">
                            <span></span><span></span><span></span>
                            <div class="pf-mockup-url">clinicgnc.infinityfreeapp.com</div>
                        </div>
                        <div class="pf-mockup-screen">
                            <div class="pf-screen-header">
                                <i class="fas fa-hospital-user"></i>
                                <span>GNCI CLINIC MANAGEMENT SYSTEM</span>
                            </div>
                            <div class="pf-screen-body">
                                <div class="pf-screen-sidebar">
                                    <div class="pf-nav-item active"><i class="fas fa-chart-pie"></i></div>
                                    <div class="pf-nav-item"><i class="fas fa-boxes"></i></div>
                                    <div class="pf-nav-item"><i class="fas fa-receipt"></i></div>
                                    <div class="pf-nav-item"><i class="fas fa-users"></i></div>
                                </div>
                                <div class="pf-screen-content">
                                    <div class="pf-stat-row">
                                        <div class="pf-stat green">
                                            <div class="pf-stat-num">124</div>
                                            <div class="pf-stat-label">Items</div>
                                        </div>
                                        <div class="pf-stat pink">
                                            <div class="pf-stat-num">38</div>
                                            <div class="pf-stat-label">Transactions</div>
                                        </div>
                                        <div class="pf-stat blue">
                                            <div class="pf-stat-num">7</div>
                                            <div class="pf-stat-label">Users</div>
                                        </div>
                                    </div>
                                    <div class="pf-table-mock">
                                        <div class="pf-table-row header"><span>Item</span><span>Stock</span><span>Status</span></div>
                                        <div class="pf-table-row"><span>Paracetamol</span><span>80</span><span class="s-normal">Normal</span></div>
                                        <div class="pf-table-row"><span>Ibuprofen</span><span>8</span><span class="s-low">Low</span></div>
                                        <div class="pf-table-row"><span>Bandage</span><span>0</span><span class="s-out">Out</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── OTHER PROJECTS GRID ── -->
        <div class="projects-grid" style="margin-top: 40px;">

            <!-- Portfolio -->
            <div class="project-card reveal">
                <div class="project-thumb">
                    <i class="fas fa-globe"></i>
                    <div class="project-status concept">UI Concept</div>
                </div>
                <div class="project-body">
                    <div class="project-tags">
                        <span class="tag">HTML</span>
                        <span class="tag">CSS</span>
                        <span class="tag">PHP</span>
                    </div>
                    <h3 class="project-name">Personal Portfolio</h3>
                    <p class="project-desc">The very site you're viewing — a responsive dark-themed portfolio built from scratch, showcasing skills, projects, and contact info.</p>
                    <div class="project-tech-row">
                        <span class="tech-mini">HTML</span>
                        <span class="tech-mini">CSS</span>
                        <span class="tech-mini">PHP</span>
                        <span class="tech-mini">JavaScript</span>
                    </div>
                    <div class="project-actions">
                        <a href="#home" class="btn-sm solid"><i class="fas fa-eye"></i> You're Here</a>
                    </div>
                </div>
            </div>

            <!-- Campus Network -->
            <div class="project-card reveal">
                <div class="project-thumb">
                    <i class="fas fa-network-wired"></i>
                    <div class="project-status academic">Academic</div>
                </div>
                <div class="project-body">
                    <div class="project-tags">
                        <span class="tag">Cisco</span>
                        <span class="tag">Networking</span>
                    </div>
                    <h3 class="project-name">Campus Network Design</h3>
                    <p class="project-desc">A simulated campus network topology using Cisco Packet Tracer — implementing VLANs, routing protocols, and security policies.</p>
                    <div class="project-tech-row">
                        <span class="tech-mini">Cisco PT</span>
                        <span class="tech-mini">VLANs</span>
                        <span class="tech-mini">Routing</span>
                    </div>
                    <div class="project-actions">
                        <a href="#" class="btn-sm ghost" onclick="return false;"><i class="fas fa-file-alt"></i> Report (Soon)</a>
                    </div>
                </div>
            </div>

            <!-- Coming Soon -->
            <div class="project-card reveal project-card-soon">
                <div class="project-thumb">
                    <i class="fas fa-plus-circle"></i>
                    <div class="project-status coming">Coming Soon</div>
                </div>
                <div class="project-body">
                    <div class="project-tags">
                        <span class="tag">PHP</span>
                        <span class="tag">MySQL</span>
                        <span class="tag">JS</span>
                    </div>
                    <h3 class="project-name">More Projects Loading...</h3>
                    <p class="project-desc">Currently building real-world projects. Stay tuned — new work drops soon. Open to collaboration!</p>
                    <div class="project-actions">
                        <a href="#contact" class="btn-sm solid"><i class="fas fa-handshake"></i> Collaborate</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<div class="divider"></div>

<!-- ===== SERVICES ===== -->
<section id="services">
    <div class="section-wrap">
        <div class="section-label">Services</div>
        <h2 class="section-title">What I <em>Offer</em></h2>
        <p class="section-sub">Areas where I can add value to your project or team.</p>

        <div class="services-grid">
            <div class="service-card reveal">
                <div class="service-num">01</div>
                <i class="fas fa-laptop-code service-icon"></i>
                <div class="service-name">Web Design &amp; Development</div>
                <p class="service-desc">Clean, responsive websites built with HTML, CSS, JavaScript, and PHP — optimized for all devices.</p>
            </div>
            <div class="service-card reveal">
                <div class="service-num">02</div>
                <i class="fas fa-project-diagram service-icon"></i>
                <div class="service-name">Network Design</div>
                <p class="service-desc">Basic network topology design and simulation using Cisco Packet Tracer with proper documentation.</p>
            </div>
            <div class="service-card reveal">
                <div class="service-num">03</div>
                <i class="fas fa-database service-icon"></i>
                <div class="service-name">Database Management</div>
                <p class="service-desc">Database design, ERD modeling, and MySQL implementation for web-based systems and applications.</p>
            </div>
            <div class="service-card reveal">
                <div class="service-num">04</div>
                <i class="fas fa-paint-brush service-icon"></i>
                <div class="service-name">UI/UX Design</div>
                <p class="service-desc">User-centered interface design with focus on accessibility, aesthetics, and intuitive user experience.</p>
            </div>
        </div>
    </div>
</section>

<div class="divider"></div>

<!-- ===== CONTACT ===== -->
<section id="contact">
    <div class="section-wrap">
        <div class="section-label">Contact</div>
        <h2 class="section-title">Let's <em>Connect</em></h2>
        <p class="section-sub">Have a project in mind or want to collaborate? Reach out — I'd love to hear from you.</p>

        <div class="contact-layout">
            <div class="contact-info reveal">
                <a href="mailto:thesayulo2@gmail.com" class="contact-card">
                    <div class="contact-card-icon"><i class="fas fa-envelope"></i></div>
                    <div class="contact-card-text"><strong>Email</strong><span>thesayulo2@gmail.com</span></div>
                </a>
                <a href="https://www.facebook.com/thesa.shane.gangcuangco.yulo" class="contact-card">
                    <div class="contact-card-icon"><i class="fab fa-facebook"></i></div>
                    <div class="contact-card-text"><strong>Facebook</strong><span>Thesa Shane Gangcuangco Yulo</span></div>
                </a>
                <a href="https://github.com/thesayulo2-prog" class="contact-card">
                    <div class="contact-card-icon"><i class="fab fa-github"></i></div>
                    <div class="contact-card-text"><strong>GitHub</strong><span>@thesayulo</span></div>
                </a>
                <a href="https://www.linkedin.com/in/thesa-yulo-5504b5304/" class="contact-card">
                    <div class="contact-card-icon"><i class="fab fa-linkedin"></i></div>
                    <div class="contact-card-text"><strong>LinkedIn</strong><span>Thesa Yulo</span></div>
                </a>
            </div>

            <div class="contact-form reveal">
                <div class="form-row">
                    <div class="form-group">
                        <label>Your Name</label>
                        <input type="text" placeholder="e.g. Juan dela Cruz">
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" placeholder="email@example.com">
                    </div>
                </div>
                <div class="form-group">
                    <label>Subject</label>
                    <input type="text" placeholder="What's this about?">
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <textarea placeholder="Tell me about your project or idea..."></textarea>
                </div>
                <button class="btn-primary" onclick="handleSubmit(this)" style="width:100%;justify-content:center;">
                    <i class="fas fa-paper-plane"></i> Send Message
                </button>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
