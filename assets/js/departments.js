// departments.js - JavaScript functionality for department pages

document.addEventListener('DOMContentLoaded', function() {
    console.log('Departments page JavaScript loaded');
    
    // Initialize AOS animations if available
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 1000,
            once: true
        });
    }
    
    // Initialize department timeline from localStorage
    initDepartmentTimeline();
    
    // Initialize project showcase from localStorage
    initProjectShowcase();
    
    // Add any specific department page functionality here
    // For example, you might want to add interactive elements for department information
});

// Initialize department timeline from localStorage
function initDepartmentTimeline() {
    // Get department timeline data from localStorage (if available)
    const timelineData = JSON.parse(localStorage.getItem('departmentTimeline')) || [];
    
    // If we have timeline data, populate the timeline
    if (timelineData.length > 0) {
        const timelineContainer = document.querySelector('.timeline');
        
        // Clear existing timeline items (except the default ones)
        if (timelineContainer) {
            timelineContainer.innerHTML = '';
            
            // Add timeline items from localStorage
            timelineData.forEach(item => {
                const timelineItem = document.createElement('div');
                timelineItem.className = 'timeline-item';
                
                timelineItem.innerHTML = `
                    <div class="timeline-date">${item.year}</div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">${item.title}</h5>
                            <p class="card-text">${item.description}</p>
                        </div>
                    </div>
                `;
                
                timelineContainer.appendChild(timelineItem);
            });
        }
    }
}

// Initialize project showcase from localStorage
function initProjectShowcase() {
    // Get project data from localStorage (if available)
    const projectData = JSON.parse(localStorage.getItem('departmentProjects')) || [];
    
    // If we have project data, populate the showcase
    if (projectData.length > 0) {
        const projectContainer = document.querySelector('.row.g-4'); // Project container
        
        // Clear existing project cards (except the default ones)
        if (projectContainer) {
            projectContainer.innerHTML = '';
            
            // Add project cards from localStorage
            projectData.forEach(project => {
                const projectCol = document.createElement('div');
                projectCol.className = 'col-md-6 col-lg-3 mb-4';
                
                projectCol.innerHTML = `
                    <div class="project-card">
                        <div class="project-image" style="background-image: url('${project.image || 'https://images.unsplash.com/photo-1581094794329-c8112a89af12?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80'}');"></div>
                        <div class="project-content">
                            <h5>${project.title}</h5>
                            <p>${project.description}</p>
                            <div class="project-tags">
                                ${project.tags ? project.tags.map(tag => `<span class="project-tag">${tag}</span>`).join('') : ''}
                            </div>
                        </div>
                    </div>
                `;
                
                projectContainer.appendChild(projectCol);
            });
        }
    }
}