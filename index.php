<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>TaxiGunj - Your Reliable Ride Partner</title>

  <!-- FONTS -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 50%, #16213e 100%);
      color: #fff;
      overflow-x: hidden;
    }

    /* ANIMATED BACKGROUND */
    .bg-animation {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: -1;
      background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 50%, #16213e 100%);
    }

    .bg-animation::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="%23ffc107" opacity="0.1"><animate attributeName="opacity" values="0.1;0.8;0.1" dur="3s" repeatCount="indefinite"/></circle><circle cx="80" cy="40" r="1.5" fill="%23ffc107" opacity="0.15"><animate attributeName="opacity" values="0.15;0.6;0.15" dur="2s" repeatCount="indefinite"/></circle><circle cx="40" cy="80" r="1" fill="%23ffc107" opacity="0.2"><animate attributeName="opacity" values="0.2;0.7;0.2" dur="4s" repeatCount="indefinite"/></circle></svg>') repeat;
      animation: float 20s ease-in-out infinite;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0px) rotate(0deg); }
      50% { transform: translateY(-20px) rotate(180deg); }
    }

    /* NAVBAR */
    .nav-bar {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-bottom: 1px solid rgba(255, 193, 7, 0.2);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 15px 5vw;
      position: sticky;
      top: 0;
      z-index: 1000;
      transition: all 0.3s ease;
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .logo i {
      font-size: 2.5rem;
      color: #ffc107;
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.1); }
    }

    .logo-text {
      font-size: 1.8rem;
      font-weight: 800;
      color: #1a1a2e;
      text-decoration: none;
    }

    .nav-center {
      display: flex;
      align-items: center;
      gap: 40px;
    }

    .nav-links {
      display: flex;
      gap: 30px;
      list-style: none;
      margin: 0;
      padding: 0;
    }

    .nav-links li a {
      text-decoration: none;
      color: #1a1a2e;
      font-weight: 600;
      font-size: 1rem;
      position: relative;
      transition: all 0.3s ease;
      padding: 8px 0;
    }

    .nav-links li a::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 0;
      height: 2px;
      background: linear-gradient(90deg, #ffc107, #ff9800);
      transition: width 0.3s ease;
    }

    .nav-links li a:hover::after {
      width: 100%;
    }

    .nav-links li a:hover {
      color: #ffc107;
      transform: translateY(-2px);
    }

    /* ENHANCED SEARCH BAR */
    .search-bar {
      display: flex;
      align-items: center;
      background: rgba(241, 241, 241, 0.9);
      border-radius: 25px;
      padding: 8px 20px;
      border: 2px solid transparent;
      transition: all 0.3s ease;
      min-width: 300px;
    }

    .search-bar:focus-within {
      border-color: #ffc107;
      box-shadow: 0 0 20px rgba(255, 193, 7, 0.3);
      transform: scale(1.02);
    }

    .search-bar input {
      border: none;
      background: transparent;
      outline: none;
      padding: 8px 10px;
      font-size: 1rem;
      width: 100%;
      color: #333;
    }

    .search-bar button {
      border: none;
      background: #ffc107;
      color: #fff;
      padding: 8px 12px;
      border-radius: 50%;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .search-bar button:hover {
      background: #ff9800;
      transform: rotate(360deg);
    }

    /* NAV ACTIONS */
    .nav-actions {
      display: flex;
      gap: 15px;
    }

    .nav-actions button {
      background: linear-gradient(135deg, #ffc107, #ff9800);
      color: #fff;
      border: none;
      border-radius: 25px;
      font-weight: 600;
      font-size: 0.9rem;
      padding: 12px 24px;
      cursor: pointer;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .nav-actions button:first-child {
      background: transparent;
      color: #ffc107;
      border: 2px solid #ffc107;
    }

    .nav-actions button::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: left 0.5s;
    }

    .nav-actions button:hover::before {
      left: 100%;
    }

    .nav-actions button:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 20px rgba(255, 193, 7, 0.4);
    }

    /* HAMBURGER MENU */
    .hamburger {
      display: none;
      flex-direction: column;
      gap: 4px;
      cursor: pointer;
      padding: 10px;
    }

    .hamburger span {
      width: 25px;
      height: 3px;
      background: #1a1a2e;
      border-radius: 2px;
      transition: all 0.3s ease;
    }

    .hamburger.active span:nth-child(1) {
      transform: rotate(45deg) translate(6px, 6px);
    }

    .hamburger.active span:nth-child(2) {
      opacity: 0;
    }

    .hamburger.active span:nth-child(3) {
      transform: rotate(-45deg) translate(6px, -6px);
    }

    /* HERO SECTION */
    .hero-section {
      padding: 100px 5vw;
      min-height: 90vh;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 60px;
      max-width: 1400px;
      margin: 0 auto;
      position: relative;
    }

    .hero-text {
      flex: 1;
      max-width: 600px;
      animation: slideInLeft 1s ease-out;
    }

    @keyframes slideInLeft {
      from {
        opacity: 0;
        transform: translateX(-50px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    .hero-text h5 {
      color: #ffc107;
      font-weight: 600;
      font-size: 1.1rem;
      letter-spacing: 2px;
      text-transform: uppercase;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 10px;
      animation: fadeInUp 1s ease-out 0.3s both;
    }

    .hero-text h1 {
      font-size: 3.5rem;
      background: linear-gradient(135deg, #ffc107, #ff9800, #ffd600);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin: 20px 0;
      font-weight: 800;
      line-height: 1.2;
      animation: fadeInUp 1s ease-out 0.5s both;
    }

    .hero-text p {
      color: #b8b8d1;
      font-size: 1.2rem;
      line-height: 1.8;
      margin-bottom: 40px;
      animation: fadeInUp 1s ease-out 0.7s both;
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* HERO ACTIONS */
    .hero-actions {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
      animation: fadeInUp 1s ease-out 0.9s both;
    }

    .hero-actions button {
      padding: 15px 30px;
      font-size: 1.1rem;
      border-radius: 50px;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.4s ease;
      position: relative;
      overflow: hidden;
      min-width: 180px;
    }

    .hero-actions .primary {
      background: linear-gradient(135deg, #ffc107, #ff9800);
      color: #fff;
      border: none;
      box-shadow: 0 10px 30px rgba(255, 193, 7, 0.4);
    }

    .hero-actions .secondary {
      border: 2px solid #ffc107;
      background: rgba(255, 193, 7, 0.1);
      color: #ffc107;
      backdrop-filter: blur(10px);
    }

    .hero-actions button:hover {
      transform: translateY(-5px);
      box-shadow: 0 20px 40px rgba(255, 193, 7, 0.6);
    }

    .hero-actions .secondary:hover {
      background: #ffc107;
      color: #1a1a2e;
    }

    /* FLOATING ICONS */
    .hero-icons {
      display: flex;
      flex-direction: column;
      gap: 30px;
      animation: slideInRight 1s ease-out 0.5s both;
    }

    @keyframes slideInRight {
      from {
        opacity: 0;
        transform: translateX(50px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    .icon-item {
      background: rgba(255, 193, 7, 0.1);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 193, 7, 0.3);
      border-radius: 20px;
      padding: 25px;
      text-align: center;
      transition: all 0.4s ease;
      cursor: pointer;
    }

    .icon-item:hover {
      transform: translateY(-10px) scale(1.05);
      background: rgba(255, 193, 7, 0.2);
      box-shadow: 0 20px 40px rgba(255, 193, 7, 0.3);
    }

    .icon-item i {
      font-size: 3rem;
      color: #ffc107;
      margin-bottom: 10px;
      transition: all 0.3s ease;
    }

    .icon-item:hover i {
      transform: rotateY(360deg);
    }

    .icon-item span {
      display: block;
      font-size: 0.9rem;
      color: #b8b8d1;
      font-weight: 600;
    }

    /* FEATURES SECTION */
    .features-section {
      padding: 80px 5vw;
      background: rgba(255, 255, 255, 0.02);
      backdrop-filter: blur(10px);
    }

    .features-container {
      max-width: 1200px;
      margin: 0 auto;
      text-align: center;
    }

    .features-title {
      font-size: 2.5rem;
      color: #ffc107;
      margin-bottom: 50px;
      font-weight: 700;
    }

    .features-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
      margin-top: 50px;
    }

    .feature-card {
      background: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 193, 7, 0.2);
      border-radius: 15px;
      padding: 40px 30px;
      transition: all 0.4s ease;
      cursor: pointer;
    }

    .feature-card:hover {
      transform: translateY(-10px);
      border-color: #ffc107;
      box-shadow: 0 20px 40px rgba(255, 193, 7, 0.2);
    }

    .feature-card i {
      font-size: 3rem;
      color: #ffc107;
      margin-bottom: 20px;
    }

    .feature-card h3 {
      font-size: 1.5rem;
      margin-bottom: 15px;
      color: #fff;
    }

    .feature-card p {
      color: #b8b8d1;
      line-height: 1.6;
    }

    /* FOOTER */
    .footer {
      background: rgba(0, 0, 0, 0.3);
      backdrop-filter: blur(20px);
      border-top: 1px solid rgba(255, 193, 7, 0.2);
      padding: 60px 5vw 30px;
      margin-top: 80px;
    }

    .footer-content {
      max-width: 1200px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 40px;
    }

    .footer-section h3 {
      color: #ffc107;
      font-size: 1.3rem;
      margin-bottom: 20px;
      font-weight: 700;
    }

    .footer-section p,
    .footer-section a {
      color: #b8b8d1;
      text-decoration: none;
      margin-bottom: 10px;
      transition: color 0.3s ease;
    }

    .footer-section a:hover {
      color: #ffc107;
    }

    .social-links {
      display: flex;
      gap: 15px;
      margin-top: 20px;
    }

    .social-link {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-size: 1.2rem;
      transition: all 0.3s ease;
      text-decoration: none;
    }

    .social-link.facebook { background: #1877f2; }
    .social-link.instagram { background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888); }
    .social-link.twitter { background: #000; }

    .social-link:hover {
      transform: translateY(-5px) scale(1.1);
      box-shadow: 0 10px 20px rgba(255, 193, 7, 0.3);
    }

    .footer-bottom {
      text-align: center;
      margin-top: 40px;
      padding-top: 30px;
      border-top: 1px solid rgba(255, 193, 7, 0.1);
      color: #888;
    }

    /* RESPONSIVE DESIGN */
    @media (max-width: 1024px) {
      .hero-section {
        flex-direction: column;
        text-align: center;
        padding: 80px 5vw;
      }
      
      .hero-icons {
        flex-direction: row;
        justify-content: center;
      }
      
      .hero-text h1 {
        font-size: 3rem;
      }
    }

    @media (max-width: 768px) {
      .hamburger {
        display: flex;
      }
      
      .nav-center,
      .nav-actions {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        width: 100%;
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(20px);
        flex-direction: column;
        padding: 20px;
        border-top: 1px solid rgba(255, 193, 7, 0.3);
      }
      
      .nav-center.show,
      .nav-actions.show {
        display: flex;
      }
      
      .nav-links {
        flex-direction: column;
        gap: 20px;
        width: 100%;
      }
      
      .search-bar {
        width: 100%;
        margin-top: 20px;
      }
      
      .hero-text h1 {
        font-size: 2.5rem;
      }
      
      .hero-actions {
        justify-content: center;
      }
      
      .hero-actions button {
        min-width: 160px;
      }
    }

    @media (max-width: 480px) {
      .hero-text h1 {
        font-size: 2rem;
      }
      
      .hero-actions {
        flex-direction: column;
        align-items: center;
      }
      
      .hero-actions button {
        width: 100%;
        max-width: 300px;
      }
      
      .icon-item {
        padding: 20px 15px;
      }
    }

    /* SCROLL ANIMATIONS */
    .scroll-animate {
      opacity: 0;
      transform: translateY(30px);
      transition: all 0.8s ease;
    }

    .scroll-animate.show {
      opacity: 1;
      transform: translateY(0);
    }
  </style>
</head>

<body>
  <div class="bg-animation"></div>

  <!-- NAVIGATION -->
  <nav class="nav-bar">
    <div class="logo">
      <i class="fas fa-taxi"></i>
      <a href="#" class="logo-text">TaxiGunj</a>
    </div>

    <div class="nav-center">
      <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="service.php">Services</a></li>
        <li><a href="about.php">About Us</a></li>
        <li><a href="contact.php">Contact</a></li>
      </ul>
      <form class="search-bar" onsubmit="handleSearch(event)">
        <input type="text" placeholder="Search destinations..." />
        <button type="submit"><i class="fas fa-search"></i></button>
      </form>
    </div>

    <div class="nav-actions">
      <button type="button" onclick="showLogin()">LOG IN</button>
      <button type="button" onclick="showSignup()">SIGN UP</button>
    </div>

    <div class="hamburger" onclick="toggleMenu()">
      <span></span>
      <span></span>
      <span></span>
    </div>
  </nav>

  <!-- HERO SECTION -->
  <section class="hero-section">
    <div class="hero-text">
      <h5><i class="fas fa-map-marker-alt"></i> RELIABLE TRANSPORTATION IN NEPALGUNJ</h5>
      <h1>
        THE SMARTEST WAY TO<br>
        <span>Travel Around Town</span>
      </h1>
      <p>Experience seamless, fast, and reliable transportation with TaxiGunj. We connect passengers with professional drivers through cutting-edge technology for the safest and most convenient rides in Nepalgunj.</p>
      <div class="hero-actions">
        <button class="secondary" onclick="passengerLogin()">
          <i class="fas fa-user"></i> PASSENGER LOGIN
        </button>
        <button class="secondary" onclick="driverLogin()">
          <i class="fas fa-car"></i> DRIVER LOGIN
        </button>
        <button class="primary" onclick="bookTaxi()">
          <i class="fas fa-taxi"></i> BOOK NOW
        </button>
      </div>
    </div>

    <div class="hero-icons">
      <div class="icon-item">
        <i class="fas fa-car"></i>
        <span>Taxi</span>
      </div>
      <div class="icon-item">
        <i class="fas fa-motorcycle"></i>
        <span>Bike</span>
      </div>
      <div class="icon-item">
        <i class="fas fa-shuttle-van"></i>
        <span>Van</span>
      </div>
    </div>
  </section>

  <!-- FEATURES SECTION -->
  <section class="features-section scroll-animate">
    <div class="features-container">
      <h2 class="features-title">Why Choose TaxiGunj?</h2>
      <div class="features-grid">
        <div class="feature-card">
          <i class="fas fa-clock"></i>
          <h3>24/7 Availability</h3>
          <p>Round-the-clock service to ensure you reach your destination anytime, anywhere in Nepalgunj.</p>
        </div>
        <div class="feature-card">
          <i class="fas fa-shield-alt"></i>
          <h3>Safe & Secure</h3>
          <p>All our drivers are verified and trained professionals committed to your safety and comfort.</p>
        </div>
        <div class="feature-card">
          <i class="fas fa-mobile-alt"></i>
          <h3>Easy Booking</h3>
          <p>Book your ride with just a few taps. Track your driver in real-time and enjoy hassle-free travel.</p>
        </div>
        <div class="feature-card">
          <i class="fas fa-money-bill-wave"></i>
          <h3>Affordable Rates</h3>
          <p>Transparent pricing with no hidden fees. Get the best value for your money with competitive rates.</p>
        </div>
        <div class="feature-card">
          <i class="fas fa-route"></i>
          <h3>Smart Routes</h3>
          <p>AI-powered route optimization to ensure the fastest and most efficient journey to your destination.</p>
        </div>
        <div class="feature-card">
          <i class="fas fa-headset"></i>
          <h3>24/7 Support</h3>
          <p>Dedicated customer support team available round-the-clock to assist you with any queries or concerns.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="footer-content">
      <div class="footer-section">
        <h3>Contact Information</h3>
        <p><i class="fas fa-map-marker-alt"></i> Nepalgunj, Banke Province, Nepal</p>
        <p><i class="fas fa-envelope"></i> <a href="mailto:info@taxigunj.com">info@taxigunj.com</a></p>
        <p><i class="fas fa-phone"></i> +977-9812345678</p>
        <p><i class="fas fa-clock"></i> Available 24/7</p>
      </div>
      
      <div class="footer-section">
        <h3>Quick Links</h3>
        <p><a href="service.php">Our Services</a></p>
        <p><a href="about.php">About TaxiGunj</a></p>
        <p><a href="contact.php">Contact Us</a></p>
        <p><a href="terms.php">Terms & Conditions</a></p>
        <p><a href="privacy.php">Privacy Policy</a></p>
      </div>
      
      <div class="footer-section">
        <h3>For Drivers</h3>
        <p><a href="driver_register.php">Join as Driver</a></p>
        <p><a href="driver_login.php">Driver Login</a></p>
      </div>
      
      <div class="footer-section">
        <h3>Connect With Us</h3>
        <p>Follow us on social media for updates and special offers</p>
        <div class="social-links">
          <a href="https://facebook.com/taxigunj" class="social-link facebook" target="_blank">
            <i class="fab fa-facebook-f"></i>
          </a>
          <a href="https://instagram.com/taxigunj" class="social-link instagram" target="_blank">
            <i class="fab fa-instagram"></i>
          </a>
          <a href="https://twitter.com/taxigunj" class="social-link twitter" target="_blank">
            <i class="fab fa-x-twitter"></i>
          </a>
        </div>
      </div>
    </div>
    
    <div class="footer-bottom">
      <p>&copy; 2025 TaxiGunj. All rights reserved.</p>
    </div>
  </footer>

  <script>
    // Toggle mobile menu
    function toggleMenu() {
      const navCenter = document.querySelector('.nav-center');
      const navActions = document.querySelector('.nav-actions');
      const hamburger = document.querySelector('.hamburger');
      
      navCenter.classList.toggle('show');
      navActions.classList.toggle('show');
      hamburger.classList.toggle('active');
    }

    // Handle search functionality
    function handleSearch(event) {
      event.preventDefault();
      const searchTerm = event.target.querySelector('input').value;
      if (searchTerm.trim()) {
        alert(`Searching for: "${searchTerm}"\nThis feature will be implemented with your backend!`);
        // Here you would typically send the search request to your backend
      }
    }

    // Button click handlers
    function showLogin() {
      window.location.href = 'adminlogin.php';
    }

    function showSignup() {
      window.location.href = 'adminregister.php';
    }

    function passengerLogin() {
      window.location.href = 'passenger_login.php';
    }

    function driverLogin() {
      window.location.href = 'driver_login.php';
    }

    function bookTaxi() {
      window.location.href = 'booking.php';
    }

    // Scroll animations
    function handleScrollAnimation() {
      const elements = document.querySelectorAll('.scroll-animate');
      const windowHeight = window.innerHeight;
      
      elements.forEach(element => {
        const elementTop = element.getBoundingClientRect().top;
        const elementVisible = 150;
        
        if (elementTop < windowHeight - elementVisible) {
          element.classList.add('show');
        }
      });
    }

    // Navbar scroll effect
    function handleNavbarScroll() {
      const navbar = document.querySelector('.nav-bar');
      if (window.scrollY > 50) {
        navbar.style.background = 'rgba(255, 255, 255, 0.98)';
        navbar.style.boxShadow = '0 5px 20px rgba(0, 0, 0, 0.1)';
      } else {
        navbar.style.background = 'rgba(255, 255, 255, 0.95)';
        navbar.style.boxShadow = 'none';
      }
    }

    // Event listeners
    window.addEventListener('scroll', () => {
      handleScrollAnimation();
      handleNavbarScroll();
    });

    // Close mobile menu when clicking outside
    document.addEventListener('click', function(event) {
      const navbar = document.querySelector('.nav-bar');
      const hamburger = document.querySelector('.hamburger');
      const navCenter = document.querySelector('.nav-center');
      const navActions = document.querySelector('.nav-actions');
      
      if (!navbar.contains(event.target)) {
        navCenter.classList.remove('show');
        navActions.classList.remove('show');
        hamburger.classList.remove('active');
      }
    });

    // Initialize animations on page load
    window.addEventListener('load', () => {
      handleScrollAnimation();
      
      // Add stagger animation to feature cards
      const featureCards = document.querySelectorAll('.feature-card');
      featureCards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.2}s`;
        card.style.animation = 'fadeInUp 0.8s ease-out forwards';
      });
    });

    // Smooth scrolling for navigation links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      });
    });

    // Add loading animation
    window.addEventListener('load', function() {
      document.body.style.opacity = '0';
      document.body.style.transition = 'opacity 0.5s ease-in-out';
      
      setTimeout(() => {
        document.body.style.opacity = '1';
      }, 100);
    });

    // Interactive icon animations
    document.querySelectorAll('.icon-item').forEach(item => {
      item.addEventListener('mouseenter', function() {
        const icon = this.querySelector('i');
        icon.style.transform = 'scale(1.2) rotateY(180deg)';
      });
      
      item.addEventListener('mouseleave', function() {
        const icon = this.querySelector('i');
        icon.style.transform = 'scale(1) rotateY(0deg)';
      });
    });

    // Add typing effect to hero title
    function typeWriter() {
      const text = "THE SMARTEST WAY TO";
      const element = document.querySelector('.hero-text h1');
      if (element) {
        let i = 0;
        const originalHTML = element.innerHTML;
        element.innerHTML = '';
        
        function type() {
          if (i < text.length) {
            element.innerHTML += text.charAt(i);
            i++;
            setTimeout(type, 100);
          } else {
            setTimeout(() => {
              element.innerHTML = originalHTML;
            }, 500);
          }
        }
        
        setTimeout(type, 1000);
      }
    }

    // Parallax effect for background
    window.addEventListener('scroll', () => {
      const scrolled = window.pageYOffset;
      const parallax = document.querySelector('.bg-animation');
      const speed = scrolled * 0.5;
      
      if (parallax) {
        parallax.style.transform = `translateY(${speed}px)`;
      }
    });

    // Add floating animation to hero icons
    document.querySelectorAll('.icon-item').forEach((item, index) => {
      item.style.animation = `float 3s ease-in-out ${index * 0.5}s infinite`;
    });
  </script>

  <style>
    /* Additional animations */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes float {
      0%, 100% {
        transform: translateY(0px);
      }
      50% {
        transform: translateY(-10px);
      }
    }

    /* Loading spinner */
    .loading {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: #1a1a2e;
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 9999;
    }

    .spinner {
      width: 50px;
      height: 50px;
      border: 5px solid #333;
      border-top: 5px solid #ffc107;
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    /* Hover effects for buttons */
    .hero-actions button:hover {
      transform: translateY(-3px);
      box-shadow: 0 15px 35px rgba(255, 193, 7, 0.4);
    }

    .hero-actions button:active {
      transform: translateY(-1px);
    }

    /* Custom scrollbar */
    ::-webkit-scrollbar {
      width: 8px;
    }

    ::-webkit-scrollbar-track {
      background: #1a1a2e;
    }

    ::-webkit-scrollbar-thumb {
      background: linear-gradient(135deg, #ffc107, #ff9800);
      border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: linear-gradient(135deg, #ff9800, #ffc107);
    }

    /* Enhanced mobile responsiveness */
    @media (max-width: 480px) {
      .features-section {
        padding: 60px 3vw;
      }
      
      .features-grid {
        grid-template-columns: 1fr;
        gap: 20px;
      }
      
      .feature-card {
        padding: 30px 20px;
      }
      
      .nav-bar {
        padding: 15px 3vw;
      }
      
      .logo-text {
        font-size: 1.5rem;
      }
    }

    /* Print styles */
    @media print {
      .nav-bar,
      .hero-icons,
      .social-links {
        display: none;
      }
      
      body {
        background: white;
        color: black;
      }
    }
  </style>
</body>
</html>