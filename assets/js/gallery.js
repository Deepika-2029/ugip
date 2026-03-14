// Gallery Filter Functionality
document.addEventListener('DOMContentLoaded', function() {
  // Initialize AOS
  AOS.init({
    duration: 800,
    easing: 'ease-in-out',
    once: true
  });
  
  // Initialize Lightbox
  lightbox.option({
    'resizeDuration': 200,
    'wrapAround': true,
    'imageFadeDuration': 300
  });
  
  // Load gallery items from API
  loadGalleryItems();
  
  // Gallery Filter Functionality
  const filterButtons = document.querySelectorAll('.filter-btn');
  
  filterButtons.forEach(button => {
    button.addEventListener('click', function() {
      // Remove active class from all buttons
      filterButtons.forEach(btn => btn.classList.remove('active'));
      
      // Add active class to clicked button
      this.classList.add('active');
      
      const filterValue = this.getAttribute('data-filter');
      
      // Filter gallery items
      filterGalleryItems(filterValue);
    });
  });
  
  // Video Modal Functionality
  const videoModal = document.getElementById('videoModal');
  const videoFrame = document.getElementById('videoFrame');
  
  if (videoModal && videoFrame) {
    videoModal.addEventListener('show.bs.modal', function(event) {
      const button = event.relatedTarget;
      const videoSrc = button.getAttribute('data-video-src');
      videoFrame.src = videoSrc;
    });
    
    videoModal.addEventListener('hide.bs.modal', function() {
      videoFrame.src = '';
    });
  }
  
  // Load More Functionality
  const loadMoreBtn = document.getElementById('loadMoreBtn');
  let currentItems = 12; // Initial number of items shown
  
  if (loadMoreBtn) {
    loadMoreBtn.addEventListener('click', function() {
      const galleryItems = document.querySelectorAll('.gallery-item');
      
      for (let i = currentItems; i < currentItems + 6; i++) {
        if (galleryItems[i]) {
          galleryItems[i].style.display = 'block';
        }
      }
      
      currentItems += 6;
      
      // Hide button if all items are shown
      if (currentItems >= galleryItems.length) {
        loadMoreBtn.style.display = 'none';
      }
    });
  }
});

// Load gallery items from API
async function loadGalleryItems() {
  try {
    // Fetch gallery items from the API
    const response = await fetch('/.netlify/functions/gallery');
    
    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`);
    }
    
    const result = await response.json();
    
    if (result.status === 'success') {
      const galleryImages = result.data.images || [];
      const galleryVideos = result.data.videos || [];
      
      // Clear existing gallery items
      const galleryGrid = document.getElementById('gallery-grid');
      if (galleryGrid) {
        galleryGrid.innerHTML = '';
        
        // Add images
        galleryImages.forEach(image => {
          const galleryItem = document.createElement('div');
          galleryItem.className = 'col-lg-4 col-md-6 gallery-item';
          galleryItem.setAttribute('data-category', image.category);
          
          galleryItem.innerHTML = `
            <div class="gallery-img-container">
              <img src="${image.url}" alt="${image.title}" class="gallery-img">
              <div class="gallery-overlay">
                <a href="${image.url}" data-lightbox="gallery" data-title="${image.title}" class="gallery-icon">
                  <i class="bi bi-zoom-in"></i>
                </a>
              </div>
            </div>
            <div class="gallery-info">
              <h5 class="gallery-title">${image.title}</h5>
              <div class="gallery-category">${image.category}</div>
            </div>
          `;
          
          galleryGrid.appendChild(galleryItem);
        });
        
        // Add videos (if you want to handle videos dynamically as well)
        // This would require a different approach since videos are typically embedded
      }
    } else {
      console.error('Error loading gallery items:', result.error);
    }
  } catch (error) {
    console.error('Error loading gallery items:', error);
    // Fallback to localStorage if API fails
    loadGalleryItemsFromLocalStorage();
  }
}

// Fallback function to load gallery items from localStorage
function loadGalleryItemsFromLocalStorage() {
  try {
    const galleryImages = JSON.parse(localStorage.getItem('galleryImages')) || [];
    const galleryVideos = JSON.parse(localStorage.getItem('galleryVideos')) || [];
    
    // If no items in localStorage, use default data
    if (galleryImages.length === 0 && galleryVideos.length === 0) {
      // Default data is already in the HTML, so we don't need to do anything
      return;
    }
    
    // Clear existing gallery items
    const galleryGrid = document.getElementById('gallery-grid');
    if (galleryGrid) {
      galleryGrid.innerHTML = '';
      
      // Add images
      galleryImages.forEach(image => {
        const galleryItem = document.createElement('div');
        galleryItem.className = 'col-lg-4 col-md-6 gallery-item';
        galleryItem.setAttribute('data-category', image.category);
        
        galleryItem.innerHTML = `
          <div class="gallery-img-container">
            <img src="${image.url}" alt="${image.title}" class="gallery-img">
            <div class="gallery-overlay">
              <a href="${image.url}" data-lightbox="gallery" data-title="${image.title}" class="gallery-icon">
                <i class="bi bi-zoom-in"></i>
              </a>
            </div>
          </div>
          <div class="gallery-info">
            <h5 class="gallery-title">${image.title}</h5>
            <div class="gallery-category">${image.category}</div>
          </div>
        `;
        
        galleryGrid.appendChild(galleryItem);
      });
    }
  } catch (error) {
    console.error('Error loading gallery items from localStorage:', error);
  }
}

// Filter gallery items
function filterGalleryItems(filterValue) {
  const galleryItems = document.querySelectorAll('.gallery-item');
  
  galleryItems.forEach(item => {
    if (filterValue === 'all' || item.getAttribute('data-category') === filterValue) {
      item.style.display = 'block';
    } else {
      item.style.display = 'none';
    }
  });
}