// ==============================================
// Government Polytechnic Nainital – index.js
// Handles sidebar notices, events grid, carousel,
// animations, lazy loading, sticky sidebars, etc.
// ==============================================

document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // ---------- 1. Load real data from JSON ----------
    loadSidebarNotices();   // from /json/notices.json
    loadEventsGrid();       // from /json/events.json

    // ---------- 2. UI enhancements ----------
    enhanceCarousel();
    animateDepartmentCards();
    initializeLazyLoading();
    monitorPerformance();
    setStickySidebarTop();  // set top based on header height
    window.addEventListener('resize', setStickySidebarTop);

    console.log('✅ GPN index initialised');
});

// ========== NOTICES (sidebar, latest 6) ==========
function loadSidebarNotices() {
    const noticeList = document.getElementById('noticeList');
    if (!noticeList) {
        console.warn('⚠️ #noticeList not found – sidebar missing');
        return;
    }

    // Show loading spinner
    noticeList.innerHTML = `
        <div class="notice-loading text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 mb-0 text-muted">Loading notices...</p>
        </div>
    `;

    const NOTICES_URL = 'json/notices.json';  // adjust path if needed

    fetch(NOTICES_URL)
        .then(res => {
            if (!res.ok) throw new Error(`HTTP ${res.status} – ${res.statusText}`);
            return res.json();
        })
        .then(data => {
            const notices = data.notices || [];
            // Sort by date descending, take latest 6
            const latest = notices
                .sort((a, b) => new Date(b.date) - new Date(a.date))
                .slice(0, 6);

            if (latest.length === 0) {
                noticeList.innerHTML = `<div class="notice-empty text-center py-4">
                    <i class="bi bi-megaphone text-muted fs-2"></i>
                    <p class="mt-2 mb-0 text-muted">No notices available</p>
                </div>`;
                return;
            }

            noticeList.innerHTML = ''; // clear spinner

            latest.forEach(notice => {
                const item = document.createElement('a');
                const hasDocuments = notice.documents && notice.documents.length > 0;

                // ----- Link behaviour -----
                if (hasDocuments) {
                    item.href = notice.documents[0].url;
                    item.setAttribute('download', '');
                } else {
                    item.href = `notice.html#${notice.id}`;
                }

                item.className = 'list-group-item list-group-item-action notice-item';

                // ----- Format date -----
                const formattedDate = new Date(notice.date).toLocaleDateString('en-IN', {
                    day: 'numeric', month: 'short', year: 'numeric'
                });

                // ----- "New" badge (last 30 days) -----
                const isNew = (new Date(notice.date) > new Date(Date.now() - 30 * 24 * 60 * 60 * 1000));
                const newBadge = isNew ? '<span class="badge bg-danger ms-1">New</span>' : '';

                // ----- Document badge -----
                const docBadge = hasDocuments
                    ? '<span class="badge bg-info ms-1"><i class="bi bi-file-earmark-text"></i> Doc</span>'
                    : '';

                // ----- Title class for document notices -----
                const titleClass = hasDocuments ? 'notice-title-doc' : 'notice-title';

                // ----- Build HTML -----
                item.innerHTML = `
                    <div class="d-flex w-100 justify-content-between align-items-start mb-2">
                        <div>
                            <span class="notice-category badge bg-primary">${notice.category || 'General'}</span>
                            ${newBadge}
                            ${docBadge}
                        </div>
                        <small class="notice-date text-muted">${formattedDate}</small>
                    </div>
                    <h6 class="${titleClass} mb-1">${notice.title}</h6>
                `;

                noticeList.appendChild(item);
            });
        })
        .catch(err => {
            console.error('❌ Failed to load notices:', err);
            noticeList.innerHTML = `<div class="notice-empty text-center py-4">
                <i class="bi bi-exclamation-triangle text-danger fs-2"></i>
                <p class="mt-2 mb-0 text-muted">Could not load notices.</p>
                <small class="text-muted">${err.message}</small>
            </div>`;
        });
}

// ========== EVENTS (grid, latest 6) ==========
function loadEventsGrid() {
    const eventsGrid = document.getElementById('eventsGrid');
    const loadingEl = document.getElementById('eventsLoading');

    if (!eventsGrid) {
        console.warn('⚠️ #eventsGrid not found – did you add the events section to index.html?');
        return;
    }

    const EVENTS_URL = 'json/events.json';  // adjust path if needed

    fetch(EVENTS_URL)
        .then(res => {
            if (!res.ok) throw new Error(`HTTP ${res.status} – ${res.statusText}`);
            return res.json();
        })
        .then(data => {
            const events = data.events || [];
            const latest = events
                .sort((a, b) => new Date(b.date) - new Date(a.date))
                .slice(0, 6);

            if (loadingEl) loadingEl.remove();

            if (latest.length === 0) {
                eventsGrid.innerHTML = `<div class="col-12 text-center py-4">
                    <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
                    <p class="mt-3 text-muted">No upcoming events at the moment.</p>
                </div>`;
                return;
            }

            eventsGrid.innerHTML = '';
            latest.forEach((event, idx) => {
                const col = document.createElement('div');
                col.className = 'col-md-6 col-lg-4';
                col.setAttribute('data-aos', 'zoom-in');
                col.setAttribute('data-aos-delay', (idx * 100).toString());

                const formattedDate = new Date(event.date).toLocaleDateString('en-IN', {
                    day: 'numeric', month: 'short', year: 'numeric'
                });

                const imgSrc = event.main_image || 'assets/images/event-placeholder.jpg';
                const description = event.short_description ||
                    (event.description ? event.description.substring(0, 80) + '…' : '');

                col.innerHTML = `
                    <div class="event-card h-100 shadow-sm rounded hover-animate">
                        <div class="event-img-wrapper">
                            <img src="${imgSrc}" class="card-img-top" alt="${event.title}"
                                 onerror="this.src='assets/images/event-placeholder.jpg'">
                            <span class="event-badge bg-${event.status === 'upcoming' ? 'success' : 'primary'}">
                                ${event.status || 'upcoming'}
                            </span>
                        </div>
                        <div class="event-body p-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-light text-dark">${event.tag || 'Event'}</span>
                                <small class="text-muted"><i class="bi bi-calendar3 me-1"></i>${formattedDate}</small>
                            </div>
                            <h5 class="event-title fw-bold mb-2">${event.title}</h5>
                            <p class="event-description text-muted small">${description}</p>
                            <a href="event.html?id=${event.id}" class="btn btn-outline-primary btn-sm w-100">
                                View Details <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                `;
                eventsGrid.appendChild(col);
            });
        })
        .catch(err => {
            console.error('❌ Failed to load events:', err);
            if (loadingEl) loadingEl.remove();
            eventsGrid.innerHTML = `<div class="col-12 text-center py-4">
                <i class="bi bi-exclamation-triangle text-danger" style="font-size: 3rem;"></i>
                <p class="mt-3 text-muted">Could not load events. Please refresh.</p>
                <small class="text-muted">${err.message}</small>
            </div>`;
        });
}

// ========== CAROUSEL AUTO‑ADVANCE ==========
function enhanceCarousel() {
    const carousel = document.getElementById('heroCarousel');
    if (carousel) {
        setInterval(() => {
            const instance = bootstrap.Carousel.getInstance(carousel);
            if (instance) instance.next();
        }, 5000);
    }
}

// ========== DEPARTMENT CARDS ANIMATION ==========
function animateDepartmentCards() {
    document.querySelectorAll('.department-card').forEach((card, i) => {
        card.style.animationDelay = `${i * 0.1}s`;
    });
}

// ========== LAZY LOADING (images with data-src) ==========
function initializeLazyLoading() {
    const images = document.querySelectorAll('img[data-src]');
    if (!images.length) return;

    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove('lazy');
                obs.unobserve(img);
            }
        });
    });

    images.forEach(img => observer.observe(img));
}

// ========== PERFORMANCE MONITORING ==========
function monitorPerformance() {
    window.addEventListener('load', () => {
        if (performance.timing) {
            const loadTime = performance.timing.loadEventEnd - performance.timing.navigationStart;
            console.log(`📊 Page loaded in ${loadTime}ms`);
            if (loadTime > 3000) console.warn('⏱️ Load time exceeds 3 seconds – consider optimising');
        }
    });
}

// ========== STICKY SIDEBAR TOP OFFSET ==========
function setStickySidebarTop() {
    const header = document.querySelector('.site-header');
    const leftSidebar = document.querySelector('.left-sidebar-container');
    const rightSidebar = document.querySelector('.right-sidebar-container');

    if (header && leftSidebar && rightSidebar) {
        const headerHeight = header.offsetHeight;
        const topOffset = headerHeight + 20; // 20px extra gap
        leftSidebar.style.top = topOffset + 'px';
        rightSidebar.style.top = topOffset + 'px';
    }
}