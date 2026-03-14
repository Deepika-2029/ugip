// Event Manager - Simplified Version
document.addEventListener('DOMContentLoaded', function() {
    console.log('✅ Script.js loaded');
    
    // Filter functionality is already in event.php
    // This file can be used for additional features
    
    // Back to top button (if exists)
    const backToTop = document.getElementById('backToTop');
    if (backToTop) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                backToTop.classList.add('visible');
            } else {
                backToTop.classList.remove('visible');
            }
        });
        
        backToTop.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
});