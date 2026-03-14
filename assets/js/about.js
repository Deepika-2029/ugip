// about.js - JavaScript functionality for the about page

document.addEventListener('DOMContentLoaded', function() {
    console.log('About page JavaScript loaded');
    
    // Initialize AOS animations
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });
    }
    
    // Initialize counter animations
    initCounters();
    
   
});

// Initialize counter animations
function initCounters() {
    const counters = document.querySelectorAll('.stat-number');
    
    // Check if counters exist
    if (counters.length === 0) return;
    
    // Set up intersection observer for counters
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counter = entry.target;
                const target = parseInt(counter.getAttribute('data-count'));
                animateCounter(counter, target);
                observer.unobserve(counter); // Stop observing after animation
            }
        });
    }, {
        threshold: 0.5 // Trigger when 50% of the element is visible
    });
    
    // Observe each counter
    counters.forEach(counter => {
        observer.observe(counter);
    });
}

// Animate counter from 0 to target value
function animateCounter(element, target) {
    let current = 0;
    const duration = 2000; // 2 seconds
    const increment = target / (duration / 16); // ~60fps
    
    const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
            current = target;
            clearInterval(timer);
        }
        element.textContent = Math.floor(current);
    }, 16); // ~60fps
}