<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Contact Us - TaxiGunj</title>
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
      --success: #10b981;
      --error: #ef4444;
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

    /* CONTACT CONTAINER */
    .contact-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 5%;
    }

    .contact-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 60px;
      margin-bottom: 60px;
    }

    /* CONTACT INFO CARDS */
    .contact-info {
      display: grid;
      gap: 30px;
    }

    .info-card {
      background: var(--bg-card);
      border-radius: 20px;
      padding: 30px;
      border: 1px solid var(--border);
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .info-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(135deg, var(--primary), var(--accent));
    }

    .info-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
      border-color: var(--primary);
    }

    .info-icon {
      width: 50px;
      height: 50px;
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 20px;
      font-size: 1.2rem;
      color: #fff;
    }

    .info-title {
      font-size: 1.2rem;
      font-weight: 600;
      color: var(--primary);
      margin-bottom: 12px;
    }

    .info-text {
      color: var(--text-muted);
      line-height: 1.6;
    }

    .info-text a {
      color: var(--primary);
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .info-text a:hover {
      color: #fff;
      text-shadow: 0 0 10px var(--primary);
    }

    /* CONTACT FORM */
    .contact-form-container {
      background: var(--bg-card);
      border-radius: 20px;
      padding: 40px;
      border: 1px solid var(--border);
      position: relative;
      overflow: hidden;
    }

    .contact-form-container::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(135deg, var(--primary), var(--accent));
    }

    .form-title {
      font-size: 1.8rem;
      font-weight: 700;
      color: var(--primary);
      margin-bottom: 24px;
      text-align: center;
    }

    .contact-form {
      display: flex;
      flex-direction: column;
      gap: 24px;
    }

    .form-group {
      position: relative;
    }

    .form-label {
      color: var(--text-light);
      font-size: 0.9rem;
      font-weight: 500;
      margin-bottom: 8px;
      display: block;
    }

    .form-input, .form-textarea {
      width: 100%;
      background: var(--bg-dark);
      border: 2px solid var(--border);
      border-radius: 12px;
      padding: 16px 20px;
      color: var(--text-light);
      font-size: 1rem;
      transition: all 0.3s ease;
      resize: vertical;
    }

    .form-input:focus, .form-textarea:focus {
      outline: none;
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(255, 193, 7, 0.1);
      transform: translateY(-2px);
    }

    .form-textarea {
      min-height: 120px;
      font-family: inherit;
    }

    .submit-btn {
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      color: #fff;
      border: none;
      border-radius: 12px;
      padding: 16px 32px;
      font-size: 1.1rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
      position: relative;
      overflow: hidden;
    }

    .submit-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(255, 193, 7, 0.4);
    }

    .submit-btn:active {
      transform: translateY(0);
    }

    .submit-btn::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 50%;
      transform: translate(-50%, -50%);
      transition: width 0.6s, height 0.6s;
    }

    .submit-btn:active::before {
      width: 300px;
      height: 300px;
    }

    /* SUCCESS/ERROR MESSAGES */
    .message {
      padding: 16px 20px;
      border-radius: 12px;
      margin-bottom: 24px;
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 12px;
      animation: slideIn 0.5s ease;
    }

    .message.success {
      background: rgba(16, 185, 129, 0.1);
      border: 1px solid var(--success);
      color: var(--success);
    }

    .message.error {
      background: rgba(239, 68, 68, 0.1);
      border: 1px solid var(--error);
      color: var(--error);
    }

    @keyframes slideIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* MAP SECTION */
    .map-section {
      background: var(--bg-card);
      border-radius: 20px;
      overflow: hidden;
      margin: 60px 0;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
      border: 1px solid var(--border);
    }

    .map-header {
      padding: 30px;
      text-align: center;
      border-bottom: 1px solid var(--border);
    }

    .map-title {
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--primary);
      margin-bottom: 8px;
    }

    .map-subtitle {
      color: var(--text-muted);
    }

    .map-container {
      position: relative;
      height: 400px;
    }

    .map-container iframe {
      width: 100%;
      height: 100%;
      border: none;
      filter: grayscale(0.2) contrast(1.1);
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
      
      .contact-grid {
        grid-template-columns: 1fr;
        gap: 40px;
      }
      
      .contact-info {
        order: 2;
      }
      
      .contact-form-container {
        order: 1;
      }
      
      .hero-section { padding: 60px 5% 40px; }
      .contact-form-container, .info-card { padding: 30px 20px; }
      .map-container { height: 300px; }
    }
    
    @media (max-width: 480px) {
      .nav-bar { padding: 15px 5%; }
      .logo img { height: 50px; }
      .contact-form-container, .info-card { padding: 25px 15px; }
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
      <li><a href="about.php">About Us</a></li>
      <li class="active"><a href="contact.php">Contact</a></li>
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
    <h1 class="hero-title">Contact Us</h1>
    <p class="hero-subtitle">Have questions or need assistance? We're here to help you 24/7</p>
  </section>

  <!-- Contact Content -->
  <div class="contact-container">
    <div class="contact-grid">
      <!-- Contact Form -->
      <div class="contact-form-container animate-on-scroll">
        <h2 class="form-title">Send Us a Message</h2>
        
        <!-- Simulated Messages (replace with actual PHP) -->
        <div id="messageContainer"></div>
        
        <form class="contact-form" id="contactForm">
          <div class="form-group">
            <label for="fullname" class="form-label">Full Name</label>
            <input type="text" id="fullname" name="fullname" class="form-input" required>
          </div>
          
          <div class="form-group">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" id="email" name="email" class="form-input" required>
          </div>
          
          <div class="form-group">
            <label for="message" class="form-label">Message</label>
            <textarea id="message" name="message" class="form-textarea" required placeholder="Tell us how we can help you..."></textarea>
          </div>
          
          <button type="submit" class="submit-btn">
            <i class="fas fa-paper-plane"></i> Send Message
          </button>
        </form>
      </div>

      <!-- Contact Information -->
      <div class="contact-info animate-on-scroll">
        <div class="info-card">
          <div class="info-icon">
            <i class="fas fa-map-marker-alt"></i>
          </div>
          <h3 class="info-title">Our Location</h3>
          <p class="info-text">Nepalgunj, Banke, Nepal<br>Available throughout the city</p>
        </div>

        <div class="info-card">
          <div class="info-icon">
            <i class="fas fa-phone"></i>
          </div>
          <h3 class="info-title">Call Us</h3>
          <p class="info-text">
            <a href="tel:+9779812345678">+977-9812345678</a><br>
            24/7 Customer Support
          </p>
        </div>

        <div class="info-card">
          <div class="info-icon">
            <i class="fas fa-envelope"></i>
          </div>
          <h3 class="info-title">Email Us</h3>
          <p class="info-text">
            <a href="mailto:info@taxigunj.com">info@taxigunj.com</a><br>
            We'll respond within 24 hours
          </p>
        </div>

        <div class="info-card">
          <div class="info-icon">
            <i class="fas fa-clock"></i>
          </div>
          <h3 class="info-title">Service Hours</h3>
          <p class="info-text">24/7 Service Available<br>Always ready to serve you</p>
        </div>
      </div>
    </div>

    <!-- Map Section -->
    <div class="map-section animate-on-scroll">
      <div class="map-header">
        <h3 class="map-title">Find Us on Map</h3>
        <p class="map-subtitle">Located in the heart of Nepalgunj</p>
      </div>
      <div class="map-container">
        <iframe 
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3532.123456789!2d81.6181!3d28.0505!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3997951abcdef123:0xabcdef1234567890!2sNepalgunj%2C%20Banke%2C%20Nepal!5e0!3m2!1sen!2snp!4v1692000000000!5m2!1sen!2snp" 
          allowfullscreen="" 
          loading="lazy" 
          referrerpolicy="no-referrer-when-downgrade">
        </iframe>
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
      <p>&copy; 2025 TaxiGunj. All rights reserved. | Designed with ❤️ for Nepalgunj</p>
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

    // Form handling with enhanced UX
    function setupForm() {
      const form = document.getElementById('contactForm');
      const messageContainer = document.getElementById('messageContainer');
      
      form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Get form data
        const formData = new FormData(form);
        const fullname = formData.get('fullname');
        const email = formData.get('email');
        const message = formData.get('message');
        
        // Basic validation
        if (!fullname || !email || !message) {
          showMessage('Please fill in all fields.', 'error');
          return;
        }
        
        if (!isValidEmail(email)) {
          showMessage('Please enter a valid email address.', 'error');
          return;
        }
        
        // Simulate form submission
        const submitBtn = form.querySelector('.submit-btn');
        const originalText = submitBtn.innerHTML;
        
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
        submitBtn.disabled = true;
        
        // Simulate API call
        setTimeout(() => {
          showMessage('Thank you! Your message has been sent successfully.', 'success');
          form.reset();
          submitBtn.innerHTML = originalText;
          submitBtn.disabled = false;
        }, 2000);
      });
    }
    
    function showMessage(text, type) {
      const messageContainer = document.getElementById('messageContainer');
      const messageDiv = document.createElement('div');
      messageDiv.className = `message ${type}`;
      
      const icon = type === 'success' ? 'fas fa-check-circle' : 'fas fa-exclamation-circle';
      messageDiv.innerHTML = `<i class="${icon}"></i> ${text}`;
      
      messageContainer.innerHTML = '';
      messageContainer.appendChild(messageDiv);
      
      // Auto-hide after 5 seconds
      setTimeout(() => {
        messageDiv.style.animation = 'slideOut 0.5s ease forwards';
        setTimeout(() => messageDiv.remove(), 500);
      }, 5000);
    }
    
    function isValidEmail(email) {
      return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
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

    // Form field animations
    function setupFormAnimations() {
      const inputs = document.querySelectorAll('.form-input, .form-textarea');
      
      inputs.forEach(input => {
        input.addEventListener('focus', function() {
          this.parentElement.classList.add('focused');
        });
        
        input.addEventListener('blur', function() {
          if (!this.value) {
            this.parentElement.classList.remove('focused');
          }
        });
        
        // Check if field has value on load
        if (input.value) {
          input.parentElement.classList.add('focused');
        }
      });
    }

    // Initialize everything
    document.addEventListener('DOMContentLoaded', function() {
      createParticles();
      setupForm();
      setupScrollAnimations();
      setupNavbarScroll();
      setupFormAnimations();
      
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

    // Add slideOut animation for messages
    const style = document.createElement('style');
    style.textContent = `
      @keyframes slideOut {
        from { opacity: 1; transform: translateY(0); }
        to { opacity: 0; transform: translateY(-20px); }
      }
    `;
    document.head.appendChild(style);