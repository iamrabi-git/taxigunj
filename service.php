</style>
</head>

<body>
  <!-- PAGE LOADER -->
  <div class="page-loader" id="pageLoader">
    <div class="loader-spinner"></div>
    <div class="loader-text">Loading TaxiGunj...</div>
  </div>

  <!-- BACKGROUND ELEMENTS -->
  <div class="bg-container">
    <div class="particles" id="particles"></div>
  </div>
  
  <div class="floating-orbs">
    <div class="orb"></div>
    <div class="orb"></div>
    <div class="orb"></div>
  </div>

  <!-- NAVIGATION -->
  <nav class="nav-bar" id="navbar">
    <div class="logo">
      <i class="fas fa-taxi"></i>
      <a href="#" class="logo-text">TaxiGunj</a>
    </div>

    <div class="nav-center" id="navCenter">
      <ul class="nav-links">
        <li class="active"><a href="index.php">Home</a></li>
        <li><a href="service.php">Services</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="contact.php">Contact</a></li>
      </ul>
      
      <div class="search-container">
        <form class="search-bar" onsubmit="handleSearch(event)">
          <input type="text" placeholder="Where do you want to go?" />
          <button type="submit" class="search-btn">
            <i class="fas fa-search"></i>
          </button>
        </form>
      </div>
    </div>

    <div class="nav-actions" id="navActions">
      <a href="adminlogin.php" class="nav-btn">LOG IN</a>
      <a href="adminregister.php" class="nav-btn primary">GET STARTED</a>
    </div>

    <div class="hamburger" id="hamburger" onclick="toggleMenu()">
      <span></span>
      <span></span>
      <span></span>
    </div>
  </nav>

  <!-- HERO SECTION -->
  <section class="hero-section">
    <div class="hero-text">
      <div class="hero-badge">
        <i class="fas fa-location-arrow"></i>
        Premium Transportation in Nepalgunj
      </div>
      
      <h1 class="hero-title">
        The Future of<br>
        Urban Mobility
      </h1>
      
      <p class="hero-subtitle">
        Experience next-generation transportation with TaxiGunj. Smart routing, professional drivers, and seamless booking for the ultimate travel experience in Nepalgunj and beyond.
      </p>
      
      <div class="hero-actions">
        <a href="#" class="hero-btn primary" onclick="showBooking()">
          <i class="fas fa-rocket"></i>
          Book Your Ride
        </a>
        <a href="#" class="hero-btn secondary" onclick="showPassengerPortal()">
          <i class="fas fa-user"></i>
          Passenger Portal
        </a>
        <a href="#" class="hero-btn secondary" onclick="showDriverDashboard()">
          <i class="fas fa-car"></i>
          Driver Dashboard
        </a>
      </div>
    </div>

    <div class="hero-visual">
      <div class="vehicle-card" onclick="showVehicleDetails('Premium Taxi')">
        <div class="vehicle-icon">
          <i class="fas fa-car"></i>
        </div>
        <div class="vehicle-name">Premium Taxi</div>
        <div class="vehicle-desc">Comfortable & Safe</div>
      </div>
      
      <div class="vehicle-card" onclick="showVehicleDetails('Quick Bike')">
        <div class="vehicle-icon">
          <i class="fas fa-motorcycle"></i>
        </div>
        <div class="vehicle-name">Quick Bike</div>
        <div class="vehicle-desc">Fast & Efficient</div>
      </div>
      
      <div class="vehicle-card" onclick="showVehicleDetails('Group Van')">
        <div class="vehicle-icon">
          <i class="fas fa-shuttle-van"></i>
        </div>
        <div class="vehicle-name">Group Van</div>
        <div class="vehicle-desc">Spacious & Reliable</div>
      </div>
    </div>
  </section>

  <!-- STATS SECTION -->
  <section class="stats-section scroll-reveal">
    <div class="stats-container">
      <div class="stat-card">
        <div class="stat-number" data-count="10000">0</div>
        <div class="stat-label">Happy Customers</div>
      </div>
      <div class="stat-card">
        <div class="stat-number" data-count="500">0</div>
        <div class="stat-label">Professional Drivers</div>
      </div>
      <div class="stat-card">
        <div class="stat-number" data-count="50000">0</div>
        <div class="stat-label">Completed Rides</div>
      </div>
      <div class="stat-card">
        <div class="stat-number" data-count="24">0</div>
        <div class="stat-label">Hours Service</div>
      </div>
    </div>
  </section>

  <!-- FEATURES SECTION -->
  <section class="features-section scroll-reveal">
    <div class="section-header">
      <h2 class="section-title">Why Choose TaxiGunj?</h2>
      <p class="section-subtitle">
        Experience the difference with our premium transportation services designed for modern travelers
      </p>
    </div>
    
    <div class="features-grid">
      <div class="feature-card">
        <div class="feature-icon">
          <i class="fas fa-clock"></i>
        </div>
        <h3 class="feature-title">24/7 Availability</h3>
        <p class="feature-description">
          Round-the-clock service ensuring you never have to wait. Our drivers are always ready to serve you, day or night.
        </p>
      </div>
      
      <div class="feature-card">
        <div class="feature-icon">
          <i class="fas fa-shield-check"></i>
        </div>
        <h3 class="feature-title">Safety First</h3>
        <p class="feature-description">
          All drivers undergo rigorous background checks and safety training. Your security is our top priority.
        </p>
      </div>
      
      <div class="feature-card">
        <div class="feature-icon">
          <i class="fas fa-mobile-screen-button"></i>
        </div>
        <h3 class="feature-title">Smart App</h3>
        <p class="feature-description">
          Advanced mobile app with real-time tracking, instant booking, and seamless payment integration.
        </p>
      </div>
      
      <div class="feature-card">
        <div class="feature-icon">
          <i class="fas fa-dollar-sign"></i>
        </div>
        <h3 class="feature-title">Fair Pricing</h3>
        <p class="feature-description">
          Transparent, competitive pricing with no hidden fees. Get the best value for your transportation needs.
        </p>
      </div>
      
      <div class="feature-card">
        <div class="feature-icon">
          <i class="fas fa-route"></i>
        </div>
        <h3 class="feature-title">Smart Routes</h3>
        <p class="feature-description">
          AI-powered route optimization ensures the fastest, most efficient journey to your destination.
        </p>
      </div>
      
      <div class="feature-card">
        <div class="feature-icon">
          <i class="fas fa-headset"></i>
        </div>
        <h3 class="feature-title">Premium Support</h3>
        <p class="feature-description">
          Dedicated customer support team available 24/7 to assist with any questions or concerns.
        </p>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="footer-content">
      <div class="footer-section">
        <div class="footer-brand">
          <i class="fas fa-taxi"></i>
          <span class="footer-brand-text">TaxiGunj</span>
        </div>
        <p class="footer-text">
          Revolutionizing urban transportation in Nepalgunj with technology-driven solutions and exceptional service quality.
        </p>
        <div class="newsletter">
          <h4 style="color: var(--primary); margin-bottom: 10px;">Stay Updated</h4>
          <p style="color: var(--text-light); font-size: 0.9rem; margin-bottom: 15px;">
            Get the latest updates and exclusive offers
          </p>
          <div class="newsletter-input">
            <input type="email" placeholder="Enter your email">
            <button type="submit">Subscribe</button>
          </div>
        </div>
      </div>
      
      <div class="footer-section">
        <h3 class="footer-title">Quick Links</h3>
        <ul class="footer-links">
          <li><a href="service.php"><i class="fas fa-chevron-right"></i>Our Services</a></li>
          <li><a href="about.php"><i class="fas fa-chevron-right"></i>About Us</a></li>
          <li><a href="#"><i class="fas fa-chevron-right"></i>Book a Ride</a></li>
          <li><a href="contact.php"><i class="fas fa-chevron-right"></i>Contact</a></li>
          <li><a href="#"><i class="fas fa-chevron-right"></i>Terms & Conditions</a></li>
          <li><a href="#"><i class="fas fa-chevron-right"></i>Privacy Policy</a></li>
        </ul>
      </div>
      
      <div class="footer-section">
        <h3 class="footer-title">For Drivers</h3>
        <ul class="footer-links">
          <li><a href="#"><i class="fas fa-user-plus"></i>Join as Driver</a></li>
          <li><a href="#"><i class="fas fa-sign-in-alt"></i>Driver Login</a></li>
          <li><a href="#"><i class="fas fa-life-ring"></i>Driver Support</a></li>
          <li><a href="#"><i class="fas fa-calculator"></i>Earnings Calculator</a></li>
          <li><a href="#"><i class="fas fa-list-check"></i>Requirements</a></li>
        </ul>
      </div>
      
      <div class="footer-section">
        <h3 class="footer-title">Contact Info</h3>
        <ul class="footer-links">
          <li class="footer-text"><i class="fas fa-map-marker-alt"></i>Nepalgunj, Banke Province, Nepal</li>
          <li><a href="mailto:info@taxigunj.com"><i class="fas fa-envelope"></i>info@taxigunj.com</a></li>
          <li><a href="tel:+977-9812345678"><i class="fas fa-phone"></i>+977-9812345678</a></li>
          <li class="footer-text"><i class="fas fa-clock"></i>Available 24/7</li>
        </ul>
        
        <div class="social-links">
          <a href="https://facebook.com/taxigunj" class="social-link facebook" target="_blank">
            <i class="fab fa-facebook-f"></i>
          </a>
          <a href="https://instagram.com/taxigunj" class="social-link instagram" target="_blank">
            <i class="fab fa-instagram"></i>
          </a>
          <a href="https://twitter.com/taxigunj" class="social-link twitter" target="_blank">
            <i class="fab fa-twitter"></i>
          </a>
        </div>
      </div>
    </div>
    
    <div class="footer-bottom">
      <p>&copy; 2025 TaxiGunj. All rights reserved.</p>
      <p>Designed with ❤️ for the people of Nepalgunj</p>
    </div>
  </footer>

  <!-- SCROLL TO TOP BUTTON -->
  <button class="scroll-top" id="scrollTop" onclick="scrollToTop()">
    <i class="fas fa-chevron-up"></i>
  </button>

  <script>
    // PARTICLE SYSTEM
    function createParticles() {
      const particlesContainer = document.getElementById('particles');
      const particleCount = 50;
      
      for (let i = 0; i < particleCount; i++) {
        const particle = document.createElement('div');
        particle.className = 'particle';
        particle.style.left = Math.random() * 100 + '%';
        particle.style.width = Math.random() * 4 + 2 + 'px';
        particle.style.height = particle.style.width;
        particle.style.animationDelay = Math.random() * 15 + 's';
        particle.style.animationDuration = (Math.random() * 10 + 10) + 's';
        particlesContainer.appendChild(particle);
      }
    }

    // MOBILE MENU TOGGLE
    function toggleMenu() {
      const navCenter = document.getElementById('navCenter');
      const navActions = document.getElementById('navActions');
      const hamburger = document.getElementById('hamburger');
      
      navCenter.classList.toggle('show');
      navActions.classList.toggle('show');
      hamburger.classList.toggle('active');
    }

    // SEARCH FUNCTIONALITY
    function handleSearch(event) {
      event.preventDefault();
      const searchTerm = event.target.querySelector('input').value.trim();
      if (searchTerm) {
        // Add loading animation
        const searchBtn = event.target.querySelector('.search-btn');
        const originalContent = searchBtn.innerHTML;
        searchBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        
        setTimeout(() => {
          searchBtn.innerHTML = originalContent;
          alert(`🔍 Searching for destinations: "${searchTerm}"\n\nThis will be connected to your backend search system!`);
        }, 1000);
      }
    }

    // NAVIGATION FUNCTIONS
    function showBooking() {
      alert('🚗 Redirecting to booking system...\n\nThis will connect to your booking.php page!');
    }

    function showPassengerPortal() {
      alert('👤 Opening passenger portal...\n\nThis will connect to your passenger login system!');
    }

    function showDriverDashboard() {
      alert('🚕 Opening driver dashboard...\n\nThis will connect to your driver management system!');
    }

    // SCROLL ANIMATIONS
    function handleScrollAnimations() {
      const elements = document.querySelectorAll('.scroll-reveal');
      const windowHeight = window.innerHeight;
      
      elements.forEach(element => {
        const elementTop = element.getBoundingClientRect().top;
        
        if (elementTop < windowHeight * 0.8) {
          element.classList.add('revealed');
        }
      });
    }

    // NAVBAR SCROLL EFFECT
    function handleNavbarScroll() {
      const navbar = document.getElementById('navbar');
      const scrollTop = document.getElementById('scrollTop');
      
      if (window.scrollY > 100) {
        navbar.classList.add('scrolled');
        scrollTop.classList.add('show');
      } else {
        navbar.classList.remove('scrolled');
        scrollTop.classList.remove('show');
      }
    }

    // COUNTER ANIMATION
    function animateCounters() {
      const counters = document.querySelectorAll('.stat-number[data-count]');
      
      counters.forEach(counter => {
        const target = parseInt(counter.getAttribute('data-count'));
        const increment = target / 100;
        let current = 0;
        
        const updateCounter = () => {
          if (current < target) {
            current += increment;
            counter.textContent = Math.floor(current).toLocaleString();
            requestAnimationFrame(updateCounter);
          } else {
            counter.textContent = target.toLocaleString();
          }
        };
        
        updateCounter();
      });
    }

    // SCROLL TO TOP
    function scrollToTop() {
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    }

    // PAGE LOADER
    function hideLoader() {
      const loader = document.getElementById('pageLoader');
      setTimeout(() => {
        loader.classList.add('hidden');
      }, 1500);
    }

    // INTERSECTION OBSERVER FOR ANIMATIONS
    function initIntersectionObserver() {
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            if (entry.target.classList.contains('stats-section')) {
              animateCounters();
            }
            entry.target.classList.add('revealed');
          }
        });
      }, { threshold: 0.1 });

      document.querySelectorAll('.scroll-reveal').forEach(el => {
        observer.observe(el);
      });
    }

    // VEHICLE DETAILS
    function showVehicleDetails(vehicleType) {
      const details = {
        'Premium Taxi': {
          features: ['Air Conditioned', 'Professional Driver', 'GPS Tracking', 'Safe & Comfortable'],
          pricing: 'Starting from NPR 50/km'
        },
        'Quick Bike': {
          features: ['Fast & Agile', 'Fuel Efficient', 'Beat Traffic', 'Affordable'],
          pricing: 'Starting from NPR 25/km'
        },
        'Group Van': {
          features: ['Spacious Interior', '8-12 Passengers', 'Luggage Space', 'Group Travel'],
          pricing: 'Starting from NPR 80/km'
        }
      };

      const detail = details[vehicleType];
      if (detail) {
        alert(`${vehicleType} Details:\n\nFeatures:\n${detail.features.map(f => `• ${f}`).join('\n')}\n\n${detail.pricing}\n\nClick "Book Now" to reserve your ride!`);
      }
    }

    // EVENT LISTENERS
    window.addEventListener('scroll', () => {
      handleScrollAnimations();
      handleNavbarScroll();
    });

    window.addEventListener('load', () => {
      hideLoader();
      createParticles();
      initIntersectionObserver();
    });

    // CLOSE MOBILE MENU ON OUTSIDE CLICK
    document.addEventListener('click', (event) => {
      const navbar = document.getElementById('navbar');
      const hamburger = document.getElementById('hamburger');
      
      if (!navbar.contains(event.target)) {
        document.getElementById('navCenter').classList.remove('show');
        document.getElementById('navActions').classList.remove('show');
        hamburger.classList.remove('active');
      }
    });

    // SMOOTH SCROLLING FOR ANCHOR LINKS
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

    // NEWSLETTER SUBSCRIPTION
    document.querySelector('.newsletter-input button').addEventListener('click', function(e) {
      e.preventDefault();
      const email = document.querySelector('.newsletter-input input').value;
      if (email && validateEmail(email)) {
        const button = this;
        const originalText = button.textContent;
        button.textContent = 'Subscribing...';
        button.style.opacity = '0.7';
        
        setTimeout(() => {
          button.textContent = 'Subscribed!';
          button.style.background = 'linear-gradient(135deg, #4caf50, #388e3c)';
          document.querySelector('.newsletter-input input').value = '';
          
          setTimeout(() => {
            button.textContent = originalText;
            button.style.background = 'linear-gradient(135deg, var(--primary), var(--primary-dark))';
            button.style.opacity = '1';
          }, 2000);
        }, 1500);
      } else {
        alert('Please enter a valid email address');
      }
    });

    // EMAIL VALIDATION
    function validateEmail(email) {
      const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      return re.test(email);
    }

    // ENHANCED HOVER EFFECTS FOR FEATURE CARDS
    document.querySelectorAll('.feature-card').forEach(card => {
      card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-15px) scale(1.02)';
        const icon = this.querySelector('.feature-icon');
        icon.style.transform = 'rotateY(360deg) scale(1.1)';
      });
      
      card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0) scale(1)';
        const icon = this.querySelector('.feature-icon');
        icon.style.transform = 'rotateY(0) scale(1)';
      });
    });

    // KEYBOARD NAVIGATION
    document.addEventListener('keydown', function(e) {
      // ESC key to close mobile menu
      if (e.key === 'Escape') {
        document.getElementById('navCenter').classList.remove('show');
        document.getElementById('navActions').classList.remove('show');
        document.getElementById('hamburger').classList.remove('active');
      }
      
      // Enter key to trigger search
      if (e.key === 'Enter' && document.activeElement.closest('.search-bar')) {
        e.preventDefault();
        const form = document.activeElement.closest('.search-bar');
        if (form) {
          handleSearch({ target: form });
        }
      }
    });

    // PROGRESSIVE LOADING OF IMAGES
    function lazyLoadImages() {
      const images = document.querySelectorAll('img[data-src]');
      const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            const img = entry.target;
            img.src = img.dataset.src;
            img.classList.remove('lazy');
            observer.unobserve(img);
          }
        });
      });

      images.forEach(img => imageObserver.observe(img));
    }

    // PERFORMANCE MONITORING
    function monitorPerformance() {
      if ('performance' in window) {
        window.addEventListener('load', () => {
          setTimeout(() => {
            const perfData = performance.getEntriesByType('navigation')[0];
            const loadTime = perfData.loadEventEnd - perfData.loadEventStart;
            console.log(`Page loaded in ${loadTime}ms`);
          }, 0);
        });
      }
    }

    // ACCESSIBILITY ENHANCEMENTS
    function enhanceAccessibility() {
      // Add skip link
      const skipLink = document.createElement('a');
      skipLink.href = '#main-content';
      skipLink.textContent = 'Skip to main content';
      skipLink.className = 'skip-link';
      skipLink.style.cssText = `
        position: absolute;
        top: -40px;
        left: 6px;
        background: var(--primary);
        color: #fff;
        padding: 8px;
        text-decoration: none;
        border-radius: 4px;
        z-index: 10000;
        transition: top 0.3s;
      `;
      
      skipLink.addEventListener('focus', () => {
        skipLink.style.top = '6px';
      });
      
      skipLink.addEventListener('blur', () => {
        skipLink.style.top = '-40px';
      });
      
      document.body.insertBefore(skipLink, document.body.firstChild);

      // Add main content ID
      document.querySelector('.hero-section').id = 'main-content';
    }

    // ERROR HANDLING
    window.addEventListener('error', function(e) {
      console.error('JavaScript Error:', e.error);
      // In production, you might want to send this to your error tracking service
    });

    // INITIALIZATION
    document.addEventListener('DOMContentLoaded', function() {
      // Initialize all features
      lazyLoadImages();
      monitorPerformance();
      enhanceAccessibility();
      
      // Add loading states to buttons
      document.querySelectorAll('button, .hero-btn').forEach(btn => {
        btn.addEventListener('click', function() {
          if (!this.classList.contains('loading')) {
            this.classList.add('loading');
            setTimeout(() => {
              this.classList.remove('loading');
            }, 2000);
          }
        });
      });
    });

    // ADDITIONAL CSS FOR LOADING STATES
    const additionalStyles = `
      <style>
        .loading {
          opacity: 0.7;
          pointer-events: none;
          position: relative;
        }
        
        .loading::after {
          content: '';
          position: absolute;
          top: 50%;
          left: 50%;
          width: 20px;
          height: 20px;
          margin: -10px 0 0 -10px;
          border: 2px solid transparent;
          border-top: 2px solid currentColor;
          border-radius: 50%;
          animation: spin 1s linear infinite;
        }
        
        .skip-link:focus {
          top: 6px !important;
        }
        
        .lazy {
          opacity: 0;
          transition: opacity 0.3s;
        }
        
        @media (prefers-reduced-motion: reduce) {
          *, *::before, *::after {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
          }
        }
        
        @media (max-width: 320px) {
          .hero-title {
            font-size: 2rem !important;
          }
          
          .hero-btn {
            min-width: 150px;
            padding: 15px 20px;
            font-size: 1rem;
          }
        }
      </style>
    `;
    
    document.head.insertAdjacentHTML('beforeend', additionalStyles);
  </script>
</body>
</html><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>TaxiGunj - Your Premium Ride Experience</title>

  <!-- FONTS -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    :root {
      --primary: #ffc107;
      --primary-dark: #ff9800;
      --secondary: #1a1a2e;
      --dark: #0f0f23;
      --accent: #16213e;
      --bg-dark: #1a1a1f;
      --bg-card: #242429;
      --text-light: #e2e8f0;
      --text-muted: #94a3b8;
      --glass: rgba(255, 255, 255, 0.1);
      --border: rgba(255, 193, 7, 0.2);
    }

    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, var(--dark) 0%, var(--secondary) 50%, var(--accent) 100%);
      color: #fff;
      overflow-x: hidden;
      scroll-behavior: smooth;
    }

    /* ANIMATED BACKGROUND WITH PARTICLES */
    .bg-container {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: -2;
      background: linear-gradient(135deg, var(--dark) 0%, var(--secondary) 50%, var(--accent) 100%);
    }

    .particles {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      overflow: hidden;
    }

    .particle {
      position: absolute;
      background: var(--primary);
      border-radius: 50%;
      opacity: 0.1;
      animation: float-particles 15s infinite linear;
    }

    @keyframes float-particles {
      0% {
        transform: translateY(100vh) translateX(0) rotate(0deg);
        opacity: 0;
      }
      10% {
        opacity: 0.1;
      }
      90% {
        opacity: 0.1;
      }
      100% {
        transform: translateY(-10vh) translateX(100px) rotate(360deg);
        opacity: 0;
      }
    }

    /* FLOATING ORBS */
    .floating-orbs {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: -1;
      pointer-events: none;
    }

    .orb {
      position: absolute;
      border-radius: 50%;
      background: radial-gradient(circle at 30% 30%, rgba(255, 193, 7, 0.3), rgba(255, 193, 7, 0.05));
      backdrop-filter: blur(20px);
      animation: float-orbs 20s ease-in-out infinite;
    }

    .orb:nth-child(1) {
      width: 300px;
      height: 300px;
      top: 10%;
      left: 80%;
      animation-delay: 0s;
    }

    .orb:nth-child(2) {
      width: 200px;
      height: 200px;
      top: 60%;
      left: 10%;
      animation-delay: -5s;
    }

    .orb:nth-child(3) {
      width: 150px;
      height: 150px;
      top: 80%;
      left: 70%;
      animation-delay: -10s;
    }

    @keyframes float-orbs {
      0%, 100% {
        transform: translate(0, 0) scale(1);
        opacity: 0.3;
      }
      33% {
        transform: translate(30px, -30px) scale(1.1);
        opacity: 0.5;
      }
      66% {
        transform: translate(-20px, 20px) scale(0.9);
        opacity: 0.4;
      }
    }

    /* NAVBAR WITH GLASSMORPHISM */
    .nav-bar {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(30px);
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 20px 6vw;
      position: sticky;
      top: 0;
      z-index: 1000;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    }

    .nav-bar.scrolled {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(40px);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 12px;
      cursor: pointer;
    }

    .logo i {
      font-size: 2.8rem;
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      animation: glow-pulse 3s ease-in-out infinite;
      filter: drop-shadow(0 0 10px rgba(255, 193, 7, 0.3));
    }

    @keyframes glow-pulse {
      0%, 100% {
        filter: drop-shadow(0 0 10px rgba(255, 193, 7, 0.3));
      }
      50% {
        filter: drop-shadow(0 0 20px rgba(255, 193, 7, 0.6));
      }
    }

    .logo-text {
      font-family: 'Space Grotesk', sans-serif;
      font-size: 2rem;
      font-weight: 700;
      background: linear-gradient(135deg, var(--secondary), var(--dark));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .nav-bar.scrolled .logo-text {
      background: linear-gradient(135deg, var(--secondary), var(--dark));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .nav-center {
      display: flex;
      align-items: center;
      gap: 50px;
    }

    .nav-links {
      display: flex;
      gap: 35px;
      list-style: none;
      margin: 0;
      padding: 0;
    }

    .nav-links li a {
      text-decoration: none;
      color: rgba(26, 26, 46, 0.8);
      font-weight: 600;
      font-size: 1rem;
      position: relative;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      padding: 12px 8px;
      border-radius: 8px;
    }

    .nav-bar.scrolled .nav-links li a {
      color: var(--secondary);
    }

    .nav-links li a::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      border-radius: 8px;
      opacity: 0;
      transform: scale(0.8);
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      z-index: -1;
    }

    .nav-links li a:hover::before, .nav-links li.active a::before {
      opacity: 0.1;
      transform: scale(1);
    }

    .nav-links li a:hover, .nav-links li.active a {
      color: var(--primary);
      transform: translateY(-2px);
    }

    /* ADVANCED SEARCH BAR */
    .search-container {
      position: relative;
    }

    .search-bar {
      display: flex;
      align-items: center;
      background: rgba(255, 255, 255, 0.2);
      backdrop-filter: blur(20px);
      border-radius: 50px;
      padding: 12px 24px;
      border: 2px solid transparent;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      min-width: 350px;
      position: relative;
      overflow: hidden;
    }

    .search-bar::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: left 0.6s;
    }

    .search-bar:focus-within::before {
      left: 100%;
    }

    .search-bar:focus-within {
      border-color: var(--primary);
      box-shadow: 0 0 30px rgba(255, 193, 7, 0.3), inset 0 0 0 1px rgba(255, 193, 7, 0.2);
      transform: scale(1.02);
      background: rgba(255, 255, 255, 0.3);
    }

    .search-bar input {
      border: none;
      background: transparent;
      outline: none;
      padding: 10px 15px;
      font-size: 1rem;
      width: 100%;
      color: var(--secondary);
      font-weight: 500;
    }

    .search-bar input::placeholder {
      color: rgba(26, 26, 46, 0.6);
    }

    .search-btn {
      border: none;
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      color: #fff;
      padding: 12px 16px;
      border-radius: 50%;
      cursor: pointer;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
    }

    .search-btn:hover {
      transform: rotate(360deg) scale(1.1);
      box-shadow: 0 6px 20px rgba(255, 193, 7, 0.5);
    }

    /* PREMIUM NAV ACTIONS */
    .nav-actions {
      display: flex;
      gap: 15px;
    }

    .nav-btn {
      background: transparent;
      color: var(--primary);
      border: 2px solid var(--primary);
      border-radius: 50px;
      font-weight: 600;
      font-size: 0.95rem;
      padding: 14px 28px;
      cursor: pointer;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      overflow: hidden;
      backdrop-filter: blur(10px);
      text-decoration: none;
      display: inline-flex;
      align-items: center;
    }

    .nav-btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      transition: left 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      z-index: -1;
    }

    .nav-btn:hover::before {
      left: 0;
    }

    .nav-btn:hover {
      color: #fff;
      transform: translateY(-3px);
      box-shadow: 0 10px 25px rgba(255, 193, 7, 0.4);
    }

    .nav-btn.primary {
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      color: #fff;
      border: none;
      box-shadow: 0 6px 20px rgba(255, 193, 7, 0.3);
    }

    .nav-btn.primary:hover {
      transform: translateY(-3px);
      box-shadow: 0 12px 30px rgba(255, 193, 7, 0.5);
    }

    /* HAMBURGER MENU */
    .hamburger {
      display: none;
      flex-direction: column;
      gap: 5px;
      cursor: pointer;
      padding: 12px;
      border-radius: 8px;
      transition: all 0.3s ease;
    }

    .hamburger:hover {
      background: rgba(255, 193, 7, 0.1);
    }

    .hamburger span {
      width: 28px;
      height: 3px;
      background: var(--secondary);
      border-radius: 2px;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .hamburger.active span:nth-child(1) {
      transform: rotate(45deg) translate(8px, 8px);
    }

    .hamburger.active span:nth-child(2) {
      opacity: 0;
      transform: scale(0);
    }

    .hamburger.active span:nth-child(3) {
      transform: rotate(-45deg) translate(8px, -8px);
    }

    /* HERO SECTION WITH ADVANCED ANIMATIONS */
    .hero-section {
      padding: 120px 6vw 150px;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 80px;
      max-width: 1600px;
      margin: 0 auto;
      position: relative;
    }

    .hero-text {
      flex: 1;
      max-width: 700px;
      z-index: 2;
    }

    .hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 12px;
      background: rgba(255, 193, 7, 0.15);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 193, 7, 0.3);
      border-radius: 50px;
      padding: 12px 24px;
      font-size: 0.9rem;
      font-weight: 600;
      color: var(--primary);
      text-transform: uppercase;
      letter-spacing: 1px;
      margin-bottom: 30px;
      animation: slideInDown 1s ease-out;
    }

    .hero-badge i {
      font-size: 1.1rem;
      animation: bounce 2s infinite;
    }

    @keyframes slideInDown {
      from {
        opacity: 0;
        transform: translateY(-30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes bounce {
      0%, 100% {
        transform: translateY(0);
      }
      50% {
        transform: translateY(-5px);
      }
    }

    .hero-title {
      font-family: 'Space Grotesk', sans-serif;
      font-size: 4.5rem;
      font-weight: 800;
      line-height: 1.1;
      margin: 25px 0 30px;
      background: linear-gradient(135deg, #fff 0%, var(--primary) 50%, var(--primary-dark) 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      animation: slideInLeft 1s ease-out 0.3s both;
      position: relative;
    }

    .hero-title::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 0;
      width: 0;
      height: 4px;
      background: linear-gradient(90deg, var(--primary), var(--primary-dark));
      border-radius: 2px;
      animation: expandLine 1.5s ease-out 1s forwards;
    }

    @keyframes expandLine {
      to {
        width: 200px;
      }
    }

    @keyframes slideInLeft {
      from {
        opacity: 0;
        transform: translateX(-60px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    .hero-subtitle {
      font-size: 1.3rem;
      line-height: 1.7;
      color: var(--text-light);
      margin-bottom: 50px;
      max-width: 600px;
      animation: fadeInUp 1s ease-out 0.6s both;
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(40px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* ADVANCED HERO ACTIONS */
    .hero-actions {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
      animation: fadeInUp 1s ease-out 0.9s both;
    }

    .hero-btn {
      padding: 18px 36px;
      font-size: 1.1rem;
      font-weight: 700;
      border-radius: 50px;
      cursor: pointer;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      overflow: hidden;
      min-width: 200px;
      display: flex;
      align-items: center;
      gap: 12px;
      text-decoration: none;
      border: none;
      backdrop-filter: blur(10px);
    }

    .hero-btn i {
      font-size: 1.2rem;
      transition: transform 0.3s ease;
    }

    .hero-btn:hover i {
      transform: scale(1.2);
    }

    .hero-btn.primary {
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      color: #fff;
      box-shadow: 0 10px 30px rgba(255, 193, 7, 0.4);
    }

    .hero-btn.primary::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: left 0.6s;
    }

    .hero-btn.primary:hover::before {
      left: 100%;
    }

    .hero-btn.primary:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 40px rgba(255, 193, 7, 0.6);
    }

    .hero-btn.secondary {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(20px);
      border: 2px solid rgba(255, 193, 7, 0.5);
      color: var(--primary);
    }

    .hero-btn.secondary:hover {
      background: var(--primary);
      color: #fff;
      transform: translateY(-5px);
      box-shadow: 0 15px 40px rgba(255, 193, 7, 0.4);
    }

    /* FLOATING VEHICLES */
    .hero-visual {
      flex: 1;
      display: flex;
      flex-direction: column;
      gap: 40px;
      animation: slideInRight 1s ease-out 0.5s both;
      position: relative;
    }

    @keyframes slideInRight {
      from {
        opacity: 0;
        transform: translateX(60px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    .vehicle-card {
      background: rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(30px);
      border: 1px solid rgba(255, 193, 7, 0.2);
      border-radius: 25px;
      padding: 35px;
      text-align: center;
      transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
      cursor: pointer;
      position: relative;
      overflow: hidden;
    }

    .vehicle-card::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle, rgba(255, 193, 7, 0.1) 0%, transparent 70%);
      opacity: 0;
      transition: opacity 0.5s ease;
    }

    .vehicle-card:hover::before {
      opacity: 1;
    }

    .vehicle-card:hover {
      transform: translateY(-15px) scale(1.05);
      border-color: var(--primary);
      box-shadow: 0 25px 50px rgba(255, 193, 7, 0.3);
      background: rgba(255, 255, 255, 0.12);
    }

    .vehicle-icon {
      font-size: 4rem;
      color: var(--primary);
      margin-bottom: 20px;
      transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
      filter: drop-shadow(0 0 20px rgba(255, 193, 7, 0.3));
    }

    .vehicle-card:hover .vehicle-icon {
      transform: rotateY(360deg) scale(1.2);
      color: #fff;
    }

    .vehicle-name {
      font-size: 1.1rem;
      font-weight: 600;
      color: #fff;
      transition: color 0.3s ease;
    }

    .vehicle-desc {
      font-size: 0.9rem;
      color: var(--text-light);
      margin-top: 8px;
      opacity: 0;
      transform: translateY(10px);
      transition: all 0.3s ease;
    }

    .vehicle-card:hover .vehicle-desc {
      opacity: 1;
      transform: translateY(0);
    }

    /* STATS SECTION */
    .stats-section {
      padding: 100px 6vw;
      background: rgba(255, 255, 255, 0.03);
      backdrop-filter: blur(20px);
      border-top: 1px solid var(--border);
      border-bottom: 1px solid var(--border);
      margin: 80px 0;
    }

    .stats-container {
      max-width: 1200px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 50px;
    }

    .stat-card {
      text-align: center;
      padding: 30px 20px;
      background: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(20px);
      border-radius: 20px;
      border: 1px solid rgba(255, 193, 7, 0.1);
      transition: all 0.4s ease;
      position: relative;
      overflow: hidden;
    }

    .stat-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 193, 7, 0.1), transparent);
      transition: left 0.6s;
    }

    .stat-card:hover::before {
      left: 100%;
    }

    .stat-card:hover {
      transform: translateY(-10px);
      border-color: var(--primary);
      box-shadow: 0 20px 40px rgba(255, 193, 7, 0.2);
    }

    .stat-number {
      font-size: 3.5rem;
      font-weight: 800;
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 10px;
      counter-reset: number;
    }

    .stat-label {
      font-size: 1.1rem;
      color: var(--text-light);
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    /* FEATURES GRID */
    .features-section {
      padding: 120px 6vw;
      position: relative;
    }

    .section-header {
      text-align: center;
      margin-bottom: 80px;
    }

    .section-title {
      font-family: 'Space Grotesk', sans-serif;
      font-size: 3.5rem;
      font-weight: 700;
      background: linear-gradient(135deg, #fff, var(--primary));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 20px;
    }

    .section-subtitle {
      font-size: 1.2rem;
      color: var(--text-light);
      max-width: 600px;
      margin: 0 auto;
      line-height: 1.6;
    }

    .features-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
      gap: 40px;
      max-width: 1400px;
      margin: 0 auto;
    }

    .feature-card {
      background: rgba(255, 255, 255, 0.06);
      backdrop-filter: blur(30px);
      border: 1px solid rgba(255, 193, 7, 0.2);
      border-radius: 25px;
      padding: 50px 40px;
      transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
      cursor: pointer;
      position: relative;
      overflow: hidden;
    }

    .feature-card::after {
      content: '';
      position: absolute;
      top: 0;
      right: 0;
      width: 100px;
      height: 100px;
      background: radial-gradient(circle, var(--primary) 0%, transparent 70%);
      opacity: 0;
      transition: opacity 0.5s ease;
      border-radius: 50%;
      transform: translate(50%, -50%);
    }

    .feature-card:hover::after {
      opacity: 0.1;
    }

    .feature-card:hover {
      transform: translateY(-15px);
      border-color: var(--primary);
      box-shadow: 0 30px 60px rgba(255, 193, 7, 0.2);
      background: rgba(255, 255, 255, 0.08);
    }

    .feature-icon {
      width: 80px;
      height: 80px;
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      border-radius: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 30px;
      transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .feature-card:hover .feature-icon {
      transform: rotateY(360deg) scale(1.1);
      box-shadow: 0 10px 30px rgba(255, 193, 7, 0.4);
    }

    .feature-icon i {
      font-size: 2.5rem;
      color: #fff;
    }

    .feature-title {
      font-size: 1.6rem;
      font-weight: 700;
      color: #fff;
      margin-bottom: 15px;
    }

    .feature-description {
      color: var(--text-light);
      line-height: 1.7;
      font-size: 1rem;
    }

    /* PREMIUM FOOTER */
    .footer {
      background: rgba(0, 0, 0, 0.4);
      backdrop-filter: blur(30px);
      border-top: 1px solid var(--border);
      padding: 80px 6vw 40px;
      position: relative;
      overflow: hidden;
    }

    .footer::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 1px;
      background: linear-gradient(90deg, transparent, var(--primary), transparent);
    }

    .footer-content {
      max-width: 1400px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 50px;
    }

    .footer-section {
      position: relative;
    }

    .footer-brand {
      display: flex;
      align-items: center;
      gap: 15px;
      margin-bottom: 25px;
    }

    .footer-brand i {
      font-size: 2.5rem;
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .footer-brand-text {
      font-family: 'Space Grotesk', sans-serif;
      font-size: 1.8rem;
      font-weight: 700;
      color: #fff;
    }

    .footer-title {
      color: var(--primary);
      font-size: 1.4rem;
      font-weight: 700;
      margin-bottom: 25px;
      position: relative;
    }

    .footer-title::after {
      content: '';
      position: absolute;
      bottom: -8px;
      left: 0;
      width: 40px;
      height: 3px;
      background: linear-gradient(90deg, var(--primary), var(--primary-dark));
      border-radius: 2px;
    }

    .footer-links {
      list-style: none;
    }

    .footer-links li {
      margin-bottom: 12px;
    }

    .footer-links a,
    .footer-text {
      color: var(--text-light);
      text-decoration: none;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 0.95rem;
    }

    .footer-links a:hover {
      color: var(--primary);
      transform: translateX(5px);
    }

    .footer-links i {
      width: 20px;
      color: var(--primary);
    }

    .social-links {
      display: flex;
      gap: 15px;
      margin-top: 25px;
    }

    .social-link {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-size: 1.3rem;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      text-decoration: none;
      position: relative;
      overflow: hidden;
    }

    .social-link::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      border-radius: 50%;
      background: inherit;
      opacity: 0.8;
      transform: scale(0.8);
      transition: transform 0.4s ease;
      z-index: -1;
    }

    .social-link:hover::before {
      transform: scale(1.2);
    }

    .social-link.facebook { 
      background: linear-gradient(135deg, #1877f2, #0d47a1);
    }
    
    .social-link.instagram { 
      background: linear-gradient(135deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);
    }
    
    .social-link.twitter { 
      background: linear-gradient(135deg, #1da1f2, #0d47a1);
    }

    .social-link:hover {
      transform: translateY(-8px);
      box-shadow: 0 15px 30px rgba(255, 193, 7, 0.3);
    }

    .newsletter {
      background: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(20px);
      border: 1px solid var(--border);
      border-radius: 15px;
      padding: 30px;
      margin-top: 20px;
    }

    .newsletter-input {
      display: flex;
      gap: 12px;
      margin-top: 15px;
    }

    .newsletter-input input {
      flex: 1;
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid var(--border);
      border-radius: 50px;
      padding: 12px 20px;
      color: #fff;
      font-size: 0.95rem;
      outline: none;
      transition: all 0.3s ease;
    }

    .newsletter-input input:focus {
      border-color: var(--primary);
      box-shadow: 0 0 20px rgba(255, 193, 7, 0.2);
    }

    .newsletter-input button {
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      border: none;
      border-radius: 50px;
      padding: 12px 24px;
      color: #fff;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .newsletter-input button:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(255, 193, 7, 0.4);
    }

    .footer-bottom {
      text-align: center;
      margin-top: 60px;
      padding-top: 40px;
      border-top: 1px solid rgba(255, 193, 7, 0.1);
      color: #888;
      font-size: 0.95rem;
    }

    .footer-bottom p {
      margin-bottom: 10px;
    }

    /* SCROLL TO TOP BUTTON */
    .scroll-top {
      position: fixed;
      bottom: 30px;
      right: 30px;
      width: 60px;
      height: 60px;
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      border: none;
      border-radius: 50%;
      color: #fff;
      font-size: 1.5rem;
      cursor: pointer;
      opacity: 0;
      transform: translateY(20px);
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      z-index: 1000;
      box-shadow: 0 8px 25px rgba(255, 193, 7, 0.3);
    }

    .scroll-top.show {
      opacity: 1;
      transform: translateY(0);
    }

    .scroll-top:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 30px rgba(255, 193, 7, 0.5);
    }

    /* RESPONSIVE DESIGN */
    @media (max-width: 1200px) {
      .hero-title {
        font-size: 3.8rem;
      }
      
      .section-title {
        font-size: 3rem;
      }
    }

    @media (max-width: 992px) {
      .hero-section {
        flex-direction: column;
        text-align: center;
        padding: 100px 5vw;
      }
      
      .hero-visual {
        flex-direction: row;
        justify-content: center;
        max-width: 600px;
      }
      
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
        backdrop-filter: blur(30px);
        flex-direction: column;
        padding: 30px;
        border-top: 1px solid var(--border);
        border-radius: 0 0 20px 20px;
      }
      
      .nav-center.show,
      .nav-actions.show {
        display: flex;
      }
      
      .nav-links {
        flex-direction: column;
        gap: 20px;
        width: 100%;
        margin-bottom: 20px;
      }
      
      .search-bar {
        width: 100%;
        margin-bottom: 20px;
      }
      
      .nav-actions {
        padding-top: 0;
      }
    }

    @media (max-width: 768px) {
      .hero-title {
        font-size: 3rem;
      }
      
      .hero-actions {
        flex-direction: column;
        align-items: center;
        width: 100%;
      }
      
      .hero-btn {
        width: 100%;
        max-width: 300px;
        justify-content: center;
      }
      
      .features-grid {
        grid-template-columns: 1fr;
      }
      
      .stats-container {
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
      }
      
      .section-title {
        font-size: 2.5rem;
      }
    }

    @media (max-width: 480px) {
      .nav-bar {
        padding: 15px 4vw;
      }
      
      .hero-section {
        padding: 80px 4vw;
      }
      
      .hero-title {
        font-size: 2.3rem;
      }
      
      .hero-badge {
        font-size: 0.8rem;
        padding: 10px 20px;
      }
      
      .vehicle-card {
        padding: 25px 20px;
      }
      
      .stats-container {
        grid-template-columns: 1fr;
      }
      
      .feature-card {
        padding: 35px 25px;
      }
      
      .footer {
        padding: 60px 4vw 30px;
      }
    }

    /* LOADING ANIMATION */
    .page-loader {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: var(--secondary);
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      z-index: 9999;
      transition: opacity 0.5s ease, visibility 0.5s ease;
    }

    .page-loader.hidden {
      opacity: 0;
      visibility: hidden;
    }

    .loader-spinner {
      width: 60px;
      height: 60px;
      border: 4px solid rgba(255, 193, 7, 0.2);
      border-top: 4px solid var(--primary);
      border-radius: 50%;
      animation: spin 1s linear infinite;
      margin-bottom: 20px;
    }

    .loader-text {
      color: var(--primary);
      font-size: 1.2rem;
      font-weight: 600;
      animation: pulse 2s ease-in-out infinite;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    /* CUSTOM ANIMATIONS */
    .scroll-reveal {
      opacity: 0;
      transform: translateY(50px);
      transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .scroll-reveal.revealed {
      opacity: 1;
      transform: translateY(0);
    }

    /* ENHANCED SCROLLBAR */
    ::-webkit-scrollbar {
      width: 10px;
    }

    ::-webkit-scrollbar-track {
      background: var(--secondary);
      border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb {
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      border-radius: 10px;
      border: 2px solid var(--secondary);
    }

    ::-webkit-scrollbar-thumb:hover {
      background: linear-gradient(135deg, var(--primary-dark), var(--primary));
    }

    /* SELECTION STYLING */
    ::selection {
      background: var(--primary);
      color: #fff;
    }

    ::-moz-selection {
      background: var(--primary);
      color: #fff;
    }