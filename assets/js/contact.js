
  // Initialize AOS
  AOS.init({
    duration: 800,
    easing: 'ease-in-out',
    once: true
  });

  // Header scroll behavior
  window.addEventListener('scroll', function() {
    const header = document.querySelector('.site-header');
    if (window.scrollY > 100) {
      header.classList.add('header-scrolled');
    } else {
      header.classList.remove('header-scrolled');
    }
  });


  // Contact Form Submission
  const contactForm = document.getElementById('contactForm');
  contactForm.addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Basic form validation
    const firstName = document.getElementById('firstName').value;
    const lastName = document.getElementById('lastName').value;
    const email = document.getElementById('email').value;
    const subject = document.getElementById('subject').value;
    const message = document.getElementById('message').value;
    
    if (!firstName || !lastName || !email || !subject || !message) {
      alert('Please fill in all required fields.');
      return;
    }
    
    // In a real application, you would send this data to a server
    // For now, we'll just show a success message
    alert('Thank you for your message! We will get back to you soon.');
    contactForm.reset();
  });

  // Newsletter Form Submission
  const newsletterForm = document.getElementById('newsletterForm');
  newsletterForm.addEventListener('submit', function(e) {
    e.preventDefault();
    const emailInput = newsletterForm.querySelector('input[type="email"]');
    
    if (emailInput.value) {
      alert('Thank you for subscribing to our newsletter!');
      newsletterForm.reset();
    }
  });

  // Theme Toggle Functionality
  function setupThemeToggle() {
    const desktopThemeToggle = document.getElementById('desktopThemeToggle');
    const mobileThemeToggle = document.getElementById('mobileThemeToggle');
    const desktopLightIcon = document.getElementById('desktopLightIcon');
    const desktopDarkIcon = document.getElementById('desktopDarkIcon');
    const mobileLightIcon = document.getElementById('mobileLightIcon');
    const mobileDarkIcon = document.getElementById('mobileDarkIcon');
    
    // Check for saved theme preference or default to light
    const currentTheme = localStorage.getItem('theme') || 'light';
    
    // Apply the theme
    document.documentElement.setAttribute('data-bs-theme', currentTheme);
    
    // Update toggle icons based on current theme
    function updateToggleIcons() {
      const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
      
      if (isDark) {
        desktopLightIcon.classList.remove('d-none');
        desktopDarkIcon.classList.add('d-none');
        mobileLightIcon.classList.remove('d-none');
        mobileDarkIcon.classList.add('d-none');
      } else {
        desktopLightIcon.classList.add('d-none');
        desktopDarkIcon.classList.remove('d-none');
        mobileLightIcon.classList.add('d-none');
        mobileDarkIcon.classList.remove('d-none');
      }
    }
    
    // Toggle theme function
    function toggleTheme() {
      const currentTheme = document.documentElement.getAttribute('data-bs-theme');
      const newTheme = currentTheme === 'light' ? 'dark' : 'light';
      
      document.documentElement.setAttribute('data-bs-theme', newTheme);
      localStorage.setItem('theme', newTheme);
      
      updateToggleIcons();
    }
    
    // Add event listeners
    if (desktopThemeToggle) {
      desktopThemeToggle.addEventListener('click', toggleTheme);
    }
    
    if (mobileThemeToggle) {
      mobileThemeToggle.addEventListener('click', toggleTheme);
    }
    
    // Initialize icons
    updateToggleIcons();
  }
  
  // Initialize theme toggle
  setupThemeToggle();

  // Mobile menu functionality
  document.addEventListener('DOMContentLoaded', function() {
    const navbarToggler = document.querySelector('.navbar-toggler');
    const navbarCollapse = document.querySelector('.navbar-collapse');
    const navbarBackdrop = document.getElementById('navbarBackdrop');
    const body = document.body;
    
    // Set header height for mobile menu positioning
    const headerHeight = document.querySelector('.navbar').offsetHeight;
    document.documentElement.style.setProperty('--header-height', headerHeight + 'px');
    
    // Toggle mobile menu
    navbarToggler.addEventListener('click', function() {
      const isExpanded = navbarToggler.getAttribute('aria-expanded') === 'true';
      
      if (!isExpanded) {
        // Opening menu
        navbarCollapse.classList.add('show');
        navbarBackdrop.classList.add('show');
        body.classList.add('no-scroll');
        document.documentElement.classList.add('no-scroll');
      } else {
        // Closing menu
        navbarCollapse.classList.remove('show');
        navbarBackdrop.classList.remove('show');
        body.classList.remove('no-scroll');
        document.documentElement.classList.remove('no-scroll');
      }
    });
    
    // Close menu when backdrop is clicked
    navbarBackdrop.addEventListener('click', function() {
      navbarCollapse.classList.remove('show');
      navbarBackdrop.classList.remove('show');
      body.classList.remove('no-scroll');
      document.documentElement.classList.remove('no-scroll');
      navbarToggler.setAttribute('aria-expanded', 'false');
    });
    
    // Close menu when a nav link is clicked (for mobile)
    const navLinks = document.querySelectorAll('.navbar-nav .nav-link, .dropdown-item');
    navLinks.forEach(link => {
      link.addEventListener('click', function() {
        if (window.innerWidth < 992) {
          navbarCollapse.classList.remove('show');
          navbarBackdrop.classList.remove('show');
          body.classList.remove('no-scroll');
          document.documentElement.classList.remove('no-scroll');
          navbarToggler.setAttribute('aria-expanded', 'false');
        }
      });
    });
    
    // Handle dropdown toggle on mobile
    const dropdownToggles = document.querySelectorAll('.dropdown-toggle');
    dropdownToggles.forEach(toggle => {
      toggle.addEventListener('click', function(e) {
        if (window.innerWidth < 992) {
          e.preventDefault();
          const dropdownMenu = this.nextElementSibling;
          
          // Close all other dropdowns
          document.querySelectorAll('.dropdown-menu').forEach(menu => {
            if (menu !== dropdownMenu) {
              menu.classList.remove('show');
            }
          });
          
          // Toggle current dropdown
          dropdownMenu.classList.toggle('show');
        }
      });
    });
  });
