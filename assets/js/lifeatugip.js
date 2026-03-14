// lifeatugip.js - JavaScript functionality for Life at GPN page

document.addEventListener('DOMContentLoaded', function() {
    console.log('Life at GPN page JavaScript loaded');
    
    // Initialize AOS animations if available
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 1000,
            once: true
        });
    }
    
    // Initialize annual events from localStorage
    initAnnualEvents();
    
    // Initialize gallery from localStorage
    initLifeGallery();
    
    // Add any specific Life at GPN page functionality here
});

// Initialize annual events from localStorage
function initAnnualEvents() {
    // Get annual events data from localStorage (if available)
    const eventsData = JSON.parse(localStorage.getItem('annualEvents')) || [];
    
    // If we have events data, populate the events timeline
    if (eventsData.length > 0) {
        const eventsContainer = document.querySelector('.event-timeline');
        
        // Clear existing events (except the default ones)
        if (eventsContainer) {
            eventsContainer.innerHTML = '';
            
            // Add events from localStorage
            eventsData.forEach(event => {
                const eventItem = document.createElement('div');
                eventItem.className = 'event-item';
                
                eventItem.innerHTML = `
                    <h3>${event.title}</h3>
                    <span class="text-muted">${event.month}</span>
                    <p>${event.description}</p>
                `;
                
                eventsContainer.appendChild(eventItem);
            });
        }
    }
}

// Initialize gallery from localStorage
function initLifeGallery() {
    // Get gallery data from localStorage (if available)
    const galleryData = JSON.parse(localStorage.getItem('lifeGallery')) || [];
    
    // If we have gallery data, populate the gallery
    if (galleryData.length > 0) {
        const galleryContainer = document.querySelector('#gallery .row');
        
        // Clear existing gallery items (except the default ones)
        if (galleryContainer) {
            // Keep only the first child (the title section) and remove the rest
            while (galleryContainer.children.length > 1) {
                galleryContainer.removeChild(galleryContainer.lastChild);
            }
            
            // Add gallery items from localStorage
            galleryData.forEach(item => {
                const galleryCol = document.createElement('div');
                galleryCol.className = 'col-md-4';
                galleryCol.setAttribute('data-aos', 'zoom-in');
                
                galleryCol.innerHTML = `
                    <div class="gallery-item">
                        <img src="${item.image || 'https://images.unsplash.com/photo-1562774053-701939374585?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80'}" alt="${item.title}" class="img-fluid">
                        <div class="gallery-overlay">
                            <h4>${item.title}</h4>
                            <p>${item.description}</p>
                        </div>
                    </div>
                `;
                
                galleryContainer.appendChild(galleryCol);
            });
        }
    }
}