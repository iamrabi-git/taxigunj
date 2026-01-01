<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>About Us - TaxiGunj</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    
    :root {
      --primary: #ffc107;
      --primary-dark: #ff9800;
      --secondary: #17171c;
      --accent: #6c5ce7;
      --bg-dark: #1a1a1f;
      --bg-card: #242429;
      --text-light: #e2e8f0;
      --text-muted: #94a3b8;
      --border: #334155;
    }

    body { 
      font-family: 'Inter', sans-serif; 
      background: linear-gradient(135deg, var(--bg-dark) 0%, #2d2d35 100%); 
      color: var(--text-light); 
      min-height: 100vh; 
      overflow-x: hidden;
    }

    /* Animated background particles */
    .bg-particles {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: -1;
    }
    
    .particle {
      position: absolute;
      width: 4px;
      height: 4px;
      background: var(--primary);
      border-radius: 50%;
      opacity: 0.1;
      animation: float 20s infinite linear;
    }
    
    @keyframes float {
      0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
      10% { opacity: 0.1; }
      90% { opacity: 0.1; }
      100% { transform: translateY(-100vh) rotate(360deg); opacity: 0; }
    }

    /* ENHANCED NAVBAR */
    .nav-bar {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-bottom: 1px solid rgba(255, 193, 7, 0.1);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 20px 5%;
      position: sticky;
      top: 0;
      z-index: 1000;
      transition: all 0.3s ease;
    }
    
    .logo { display: flex; align-items: center; gap: 12px; }
    .logo img { 
      height: 60px; 
      filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
      transition: transform 0.3s ease;
    }
    .logo img:hover { transform: scale(1.05); }
    
    .nav-links { 
      display: flex; 
      gap: 40px; 
      list-style: none; 
      font-weight: 500; 
      font-size: 1rem; 
    }
    
    .nav-links li a { 
      text-decoration: none; 
      color: var(--secondary); 
      padding: 8px 16px;
      border-radius: 25px;
      transition: all 0.3s ease;
      position: relative;
    }
    
    .nav-links li a:hover, .nav-links li.active a { 
      color: var(--primary); 
      background: rgba(255, 193, 7, 0.1);
      transform: translateY(-2px);
    }
    
    .nav-actions { display: flex; gap: 16px; }
    .nav-actions button {
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      color: #fff;
      border: none;
      border-radius: 25px;
      font-weight: 600;
      font-size: 0.9rem;
      padding: 12px 24px;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
    }
    
    .nav-actions button:first-child { 
      background: transparent;
      color: var(--primary);
      border: 2px solid var(--primary);
      box-shadow: none;
    }
    
    .nav-actions button:hover { 
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(255, 193, 7, 0.4);
    }

    .hamburger { 
      display: none; 
      flex-direction: column; 
      gap: 4px; 
      cursor: pointer;
      padding: 8px;
      border-radius: 8px;
      transition: all 0.3s ease;
    }
    .hamburger:hover { background: rgba(255, 193, 7, 0.1); }
    .hamburger span { 
      width: 25px; 
      height: 3px; 
      background: var(--secondary); 
      border-radius: 2px;
      transition: all 0.3s ease;
    }

    /* HERO SECTION */
    .hero-section {
      text-align: center;
      padding: 80px 5% 60px;
      position: relative;
    }
    
    .hero-section::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: radial-gradient(circle at 50% 50%, rgba(255, 193, 7, 0.1) 0%, transparent 70%);
      z-index: -1;
    }
    
    .hero-title {
      font-size: clamp(2.5rem, 6vw, 4rem);
      font-weight: 800;
      background: linear-gradient(135deg, var(--primary), #fff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin-bottom: 24px;
      animation: slideUp 1s ease-out;
    }
    
    .hero-subtitle {
      font-size: 1.25rem;
      color: var(--text-muted);
      max-width: 600px;
      margin: 0 auto 40px;
      animation: slideUp 1s ease-out 0.2s both;
    }

    /* ABOUT CONTENT */
    .about-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 5%;
    }
    
    .about-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
      gap: 40px;
      margin-bottom: 80px;
    }
    
    .about-card {
      background: var(--bg-card);
      border-radius: 20px;
      padding: 40px;
      border: 1px solid var(--border);
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }
    
    .about-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(135deg, var(--primary), var(--accent));
    }
    
    .about-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
      border-color: var(--primary);
    }
    
    .card-icon {
      width: 60px;
      height: 60px;
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      border-radius: 15px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 24px;
      font-size: 1.5rem;
      color: #fff;
    }
    
    .card-title {
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--primary);
      margin-bottom: 16px;
    }
    
    .card-text {
      color: var(--text-muted);
      line-height: 1.7;
      font-size: 1rem;
    }

    /* STATS SECTION */
    .stats-section {
      background: var(--bg-card);
      border-radius: 20px;
      padding: 60px 40px;
      margin: 60px 0;
      border: 1px solid var(--border);
    }
    
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 40px;
      text-align: center;
    }
    
    .stat-item {
      transition: transform 0.3s ease;
    }
    
    .stat-item:hover {
      transform: scale(1.05);
    }
    
    .stat-number {
      font-size: 3rem;
      font-weight: 800;
      background: linear-gradient(135deg, var(--primary), #fff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin-bottom: 8px;
      display: block;
    }
    
    .stat-label {
      color: var(--text-muted);
      font-size: 1rem;
      font-weight: 500;
    }

    /* FOUNDER SECTION */
    .founder-section {
      background: var(--bg-card);
      border-radius: 20px;
      padding: 50px;
      border: 1px solid var(--border);
      margin: 60px 0;
    }
    
    .founder-content {
      display: flex;
      align-items: center;
      gap: 40px;
      flex-wrap: wrap;
    }
    
    .founder-image {
      width: 150px;
      height: 150px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      overflow: hidden;
      box-shadow: 0 0 30px rgba(255, 193, 7, 0.3);
      position: relative;
      flex-shrink: 0;
    }
    
    .founder-image::before {
      content: '';
      position: absolute;
      inset: 4px;
      border-radius: 50%;
      background: var(--bg-card);
    }
    
    .founder-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      position: relative;
      z-index: 1;
      border-radius: 50%;
    }
    
    .founder-info {
      flex: 1;
      min-width: 300px;
    }
    
    .founder-name {
      font-size: 2rem;
      font-weight: 700;
      color: var(--primary);
      margin-bottom: 8px;
    }
    
    .founder-title {
      color: var(--text-muted);
      font-size: 1.1rem;
      margin-bottom: 20px;
    }
    
    .founder-quote {
      font-style: italic;
      color: var(--text-light);
      line-height: 1.7;
      font-size: 1rem;
    }

    /* ENHANCED FOOTER */
    footer {
      background: var(--secondary);
      margin-top: 100px;
      padding: 60px 5% 30px;
      border-top: 1px solid var(--border);
    }
    
    .footer-content {
      max-width: 1200px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 40px;
      margin-bottom: 40px;
    }
    
    .footer-section h3 {
      color: var(--primary);
      margin-bottom: 20px;
      font-size: 1.2rem;
      font-weight: 600;
    }
    
    .footer-section p {
      color: var(--text-muted);
      margin-bottom: 12px;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    
    .footer-section a {
      color: var(--primary);
      text-decoration: none;
      transition: all 0.3s ease;
    }
    
    .footer-section a:hover {
      color: #fff;
      text-shadow: 0 0 10px var(--primary);
    }
    
    .social-links {
      display: flex;
      gap: 16px;
      margin-top: 16px;
    }
    
    .social-links a {
      width: 45px;
      height: 45px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      font-size: 18px;
      text-decoration: none;
      transition: all 0.3s ease;
    }
    
    .social-links a:hover {
      transform: translateY(-3px) scale(1.1);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }
    
    .facebook { background: #1877f2; color: #fff; }
    .instagram { background: radial-gradient(circle at 30% 107%, #fdf497 0%, #fdf497 5%, #fd5949 45%, #d6249f 60%, #285AEB 90%); color: #fff; }
    .twitter { background: #000; color: #fff; }
    
    .footer-bottom {
      text-align: center;
      padding-top: 30px;
      border-top: 1px solid var(--border);
      color: var(--text-muted);
    }

    /* ANIMATIONS */
    @keyframes slideUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    
    .animate-on-scroll {
      opacity: 0;
      transform: translateY(30px);
      transition: all 0.8s ease;
    }
    
    .animate-on-scroll.visible {
      opacity: 1;
      transform: translateY(0);
    }

    /* RESPONSIVE DESIGN */
    @media (max-width: 768px) {
      .nav-links, .nav-actions { 
        display: none; 
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        flex-direction: column;
        padding: 20px;
        border-radius: 0 0 20px 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      }
      
      .nav-links li, .nav-actions { 
        width: 100%; 
        text-align: center;
        margin-bottom: 10px;
      }
      
      .nav-links.show, .nav-actions.show { 
        display: flex; 
        animation: slideDown 0.3s ease;
      }
      
      @keyframes slideDown {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
      }
      
      .hamburger { display: flex; }
      
      .about-grid { grid-template-columns: 1fr; gap: 30px; }
      .about-card { padding: 30px; }
      
      .founder-content {
        flex-direction: column;
        text-align: center;
        gap: 30px;
      }
      
      .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 30px; }
      
      .hero-section { padding: 60px 5% 40px; }
      .founder-section, .stats-section { padding: 40px 25px; }
    }
    
    @media (max-width: 480px) {
      .stats-grid { grid-template-columns: 1fr; }
      .nav-bar { padding: 15px 5%; }
      .logo img { height: 50px; }
    }
  </style>
</head>
<body>
  <!-- Background Particles -->
  <div class="bg-particles" id="particles"></div>

  <!-- Navigation bar -->
  <nav class="nav-bar">
    <div class="logo">
      <a href="index.php"><img src="logo.png" alt="TaxiGunj Logo" /></a>
    </div>
    <ul class="nav-links" id="navLinks">
      <li><a href="index.php">Home</a></li>
      <li><a href="service.php">Service</a></li>
      <li class="active"><a href="about.php">About Us</a></li>
      <li><a href="contact.php">Contact</a></li>
    </ul>
    <div class="nav-actions" id="navActions">
      <a href="adminlogin.php"><button type="button">LOG IN</button></a>
      <a href="adminregister.php"><button type="button">SIGN UP</button></a>
    </div>
    <div class="hamburger" onclick="toggleMenu()">
      <span></span>
      <span></span>
      <span></span>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero-section">
    <h1 class="hero-title">About TaxiGunj</h1>
    <p class="hero-subtitle">Revolutionizing transportation in Nepalgunj with innovation, safety, and exceptional service</p>
  </section>

  <!-- About Content -->
  <div class="about-container">
    <!-- About Cards -->
    <div class="about-grid">
      <div class="about-card animate-on-scroll">
        <div class="card-icon">
          <i class="fas fa-rocket"></i>
        </div>
        <h3 class="card-title">Our Mission</h3>
        <p class="card-text">
          To revolutionize local transportation in Nepalgunj by providing fast, reliable, and affordable taxi services that connect communities and enhance daily commutes with cutting-edge technology.
        </p>
      </div>

      <div class="about-card animate-on-scroll">
        <div class="card-icon">
          <i class="fas fa-shield-alt"></i>
        </div>
        <h3 class="card-title">Safety First</h3>
        <p class="card-text">
          Our fleet consists of thoroughly vetted, professional drivers who undergo comprehensive background checks. We prioritize passenger safety above everything else with 24/7 support and real-time tracking.
        </p>
      </div>

      <div class="about-card animate-on-scroll">
        <div class="card-icon">
          <i class="fas fa-lightbulb"></i>
        </div>
        <h3 class="card-title">Innovation Driven</h3>
        <p class="card-text">
          We leverage cutting-edge technology to simplify booking, ensure transparent pricing, and enhance every aspect of your journey experience with smart algorithms and user-friendly interfaces.
        </p>
      </div>
    </div>

    <!-- Stats Section -->
    <div class="stats-section animate-on-scroll">
      <div class="stats-grid">
        <div class="stat-item">
          <span class="stat-number" data-target="500">0</span>
          <span class="stat-label">Happy Customers</span>
        </div>
        <div class="stat-item">
          <span class="stat-number" data-target="50">0</span>
          <span class="stat-label">Professional Drivers</span>
        </div>
        <div class="stat-item">
          <span class="stat-number" data-target="1000">0</span>
          <span class="stat-label">Rides Completed</span>
        </div>
        <div class="stat-item">
          <span class="stat-number" data-target="24">0</span>
          <span class="stat-label">Hours Service</span>
        </div>
      </div>
    </div>

    <!-- Founder Section -->
    <div class="founder-section animate-on-scroll">
      <div class="founder-content">
        <div class="founder-image">
          <img src="ramu.jpg" alt="Founder Photo" />
        </div>
        <div class="founder-info">
          <h3 class="founder-name">Ram Prasad Dhobi</h3>
          <p class="founder-title">CEO & Founder of TaxiGunj</p>
          <p class="founder-quote">
            "Our vision is to create a seamless transportation ecosystem that brings people closer together while ensuring their safety and comfort. TaxiGunj isn't just about rides—it's about building a community of trust, reliability, and innovation in Nepalgunj."
          </p>
        </div>
      </div>
    </div>
  </div>

  <!-- Enhanced Footer -->
  <footer>
    <div class="footer-content">
      <div class="footer-section">
        <h3><i class="fas fa-map-marker-alt"></i> Contact Information</h3>
        <p><i class="fas fa-location-dot"></i> Nepalgunj, Banke, Nepal</p>
        <p><i class="fas fa-envelope"></i> <a href="mailto:info@taxigunj.com">info@taxigunj.com</a></p>
        <p><i class="fas fa-phone"></i> +977-9812345678</p>
        <p><i class="fas fa-clock"></i> 24/7 Service Available</p>
      </div>
      
      <div class="footer-section">
        <h3><i class="fas fa-share-alt"></i> Connect With Us</h3>
        <p>Follow us on social media for updates and special offers</p>
        <div class="social-links">
          <a href="https://facebook.com" target="_blank" class="facebook">
            <i class="fab fa-facebook-f"></i>
          </a>
          <a href="https://instagram.com" target="_blank" class="instagram">
            <i class="fab fa-instagram"></i>
          </a>
          <a href="https://x.com" target="_blank" class="twitter">
            <i class="fab fa-x-twitter"></i>
          </a>
        </div>
      </div>
      
      <div class="footer-section">
        <h3><i class="fas fa-info-circle"></i> Quick Info</h3>
        <p><i class="fas fa-star"></i> Rated 4.8/5 by customers</p>
        <p><i class="fas fa-car"></i> Modern fleet of vehicles</p>
        <p><i class="fas fa-money-bill"></i> Transparent pricing</p>
        <p><i class="fas fa-mobile-alt"></i> Easy mobile booking</p>
      </div>
    </div>
    
    <div class="footer-bottom">
      <p>&copy; 2025 TaxiGunj. All rights reserved.</p>
    </div>
  </footer>

  <script>
    // Create animated background particles
    function createParticles() {
      const container = document.getElementById('particles');
      const particleCount = 50;
      
      for (let i = 0; i < particleCount; i++) {
        const particle = document.createElement('div');
        particle.className = 'particle';
        particle.style.left = Math.random() * 100 + '%';
        particle.style.animationDelay = Math.random() * 20 + 's';
        particle.style.animationDuration = (Math.random() * 10 + 15) + 's';
        container.appendChild(particle);
      }
    }

    // Animated counter for stats
    function animateCounters() {
      const counters = document.querySelectorAll('.stat-number');
      const options = { threshold: 0.7 };
      
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            const target = parseInt(entry.target.dataset.target);
            animateCounter(entry.target, target);
            observer.unobserve(entry.target);
          }
        });
      }, options);
      
      counters.forEach(counter => observer.observe(counter));
    }
    
    function animateCounter(element, target) {
      let current = 0;
      const increment = target / 50;
      const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
          element.textContent = target + (target === 24 ? '' : '+');
          clearInterval(timer);
        } else {
          element.textContent = Math.floor(current);
        }
      }, 40);
    }

    // Scroll animations
    function setupScrollAnimations() {
      const elements = document.querySelectorAll('.animate-on-scroll');
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
          }
        });
      }, { threshold: 0.1 });
      
      elements.forEach(el => observer.observe(el));
    }

    // Enhanced menu toggle
    function toggleMenu() {
      const navLinks = document.getElementById('navLinks');
      const navActions = document.getElementById('navActions');
      const hamburger = document.querySelector('.hamburger');
      
      navLinks.classList.toggle('show');
      navActions.classList.toggle('show');
      hamburger.classList.toggle('active');
    }

    // Smooth navbar on scroll
    function setupNavbarScroll() {
      let lastScrollTop = 0;
      const navbar = document.querySelector('.nav-bar');
      
      window.addEventListener('scroll', () => {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        if (scrollTop > lastScrollTop && scrollTop > 100) {
          navbar.style.transform = 'translateY(-100%)';
        } else {
          navbar.style.transform = 'translateY(0)';
        }
        
        lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
      });
    }

    // Initialize everything
    document.addEventListener('DOMContentLoaded', function() {
      createParticles();
      animateCounters();
      setupScrollAnimations();
      setupNavbarScroll();
      
      // Add loading animation
      document.body.style.opacity = '0';
      setTimeout(() => {
        document.body.style.transition = 'opacity 0.5s ease';
        document.body.style.opacity = '1';
      }, 100);
    });

    // Close mobile menu when clicking outside
    document.addEventListener('click', function(event) {
      const navbar = document.querySelector('.nav-bar');
      const hamburger = document.querySelector('.hamburger');
      
      if (!navbar.contains(event.target) && !hamburger.contains(event.target)) {
        document.getElementById('navLinks').classList.remove('show');
        document.getElementById('navActions').classList.remove('show');
      }
    });
  </script>
</body>
</html>