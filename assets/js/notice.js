// ==================== CONFIGURATION ====================
const CONFIG = {
    JSON_URL: 'json/notices.json'   // or adjust based on actual location     // Path to your JSON file
};

const PAGE_SIZE = 10;                  // Notices per page
const NEW_DAYS_THRESHOLD = 30;        // Show "NEW" badge if notice is ≤30 days old

// ==================== GLOBAL STATE ====================
let notices = [];                     // All notices (original, sorted by date DESC)
let filteredNotices = [];             // Currently filtered list (for pagination)
let categories = new Set(['all']);
let currentNotice = null;
let selectedDocIndex = 0;
let currentPage = 1;
let totalPages = 0;

// ==================== INITIALISATION ====================
document.addEventListener('DOMContentLoaded', init);

async function init() {
    await loadNotices();
    setupEventListeners();
    updateStats();
}

// ==================== LOAD NOTICES FROM JSON ====================
async function loadNotices() {
    const loadingSpinner = document.getElementById('loadingSpinner');
    
    try {
        const response = await fetch(CONFIG.JSON_URL);
        const data = await response.json();
        
        if (!data?.notices) throw new Error('Invalid JSON format');
        
        // 1. Process each notice – add helper properties
        notices = data.notices.map((notice, index) => ({
            ...notice,
            hasDocuments: notice.documents && notice.documents.length > 0,
            category: notice.category || 'other',
            documentType: notice.documents?.[0]?.type
        }));
        
        // 2. 🔥 IMPORTANT: Sort notices by date (NEWEST FIRST)
        //    The display order is determined SOLELY by the 'date' field.
        //    The 'id' or original JSON order is IGNORED.
        notices.sort((a, b) => new Date(b.date) - new Date(a.date));
        
        // 3. Mark notices as "NEW" if published within the last 30 days
        //    Uses a simple one‑liner comparison.
        const THIRTY_DAYS_MS = 30 * 24 * 60 * 60 * 1000;
        notices.forEach(notice => {
            notice.isLatest = (new Date(notice.date) > new Date(Date.now() - THIRTY_DAYS_MS));
        });
        
        // 4. Initialise filtered list with all notices
        filteredNotices = [...notices];
        
        // 5. Extract unique categories
        extractCategories();
        
        // 6. Pagination calculation
        totalPages = Math.ceil(filteredNotices.length / PAGE_SIZE);
        currentPage = 1;
        
        // 7. Render UI
        renderFilters();
        renderNotices();          // uses filteredNotices & currentPage
        renderPagination();
        
    } catch (error) {
        console.error('Error loading notices:', error);
        showError('Failed to load notices. Please try again.');
    } finally {
        loadingSpinner.style.display = 'none';
    }
}

// ==================== CATEGORIES ====================
function extractCategories() {
    categories.clear();
    categories.add('all');
    notices.forEach(notice => categories.add(notice.category));
    document.getElementById('filterCount').textContent = `${categories.size - 1} categories available`;
}

// ==================== STATISTICS CARDS ====================
function updateStats() {
    const totalNotices = notices.length;
    const newNotices = notices.filter(n => n.isLatest).length;
    document.getElementById('totalNotices').textContent = totalNotices;
    document.getElementById('newNotices').textContent = newNotices;
}

// ==================== FILTER BUTTONS ====================
function renderFilters() {
    const filterContainer = document.getElementById('filterButtons');
    const filters = Array.from(categories)
        .sort()
        .map(category => `
            <button type="button" 
                    class="filter-btn ${category === 'all' ? 'active' : ''}" 
                    data-category="${category}">
                ${category.charAt(0).toUpperCase() + category.slice(1)}
            </button>
        `).join('');
    
    filterContainer.innerHTML = filters;
    
    filterContainer.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', () => handleFilter(btn.dataset.category));
    });
}

// ==================== FILTER HANDLER ====================
function handleFilter(category) {
    // Update active button state
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.remove('active');
        if (btn.dataset.category === category) {
            btn.classList.add('active');
        }
    });
    
    // Apply filter to the original notices list
    filteredNotices = category === 'all' 
        ? [...notices] 
        : notices.filter(n => n.category === category);
    
    // Reset to first page
    currentPage = 1;
    totalPages = Math.ceil(filteredNotices.length / PAGE_SIZE);
    
    // Re-render notices & pagination
    renderNotices();
    renderPagination();
}

// ==================== RENDER NOTICES (CURRENT PAGE) ====================
function renderNotices() {
    const grid = document.getElementById('noticesGrid');
    
    if (filteredNotices.length === 0) {
        grid.innerHTML = `
            <div class="col-12 text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted mb-3"></i>
                <p class="text-muted">No notices found</p>
            </div>
        `;
        return;
    }

    const start = (currentPage - 1) * PAGE_SIZE;
    const end = Math.min(start + PAGE_SIZE, filteredNotices.length);
    const noticesToRender = filteredNotices.slice(start, end);

    grid.innerHTML = noticesToRender.map(notice => `
        <div class="col-12 col-md-6 col-lg-4">
            <div class="notice-card">
                ${notice.isLatest ? '<div class="new-badge">NEW</div>' : ''}
                <div class="badges-container">
                    <span class="category-tag category-${notice.category}">
                        ${notice.category.toUpperCase()}
                    </span>
                    ${notice.hasDocuments ? `
                        <div class="document-badge ${getDocumentBadgeClass(notice.documentType)}" 
                             data-id="${notice.id}"
                             title="Click to download document">
                            ${getDocumentIcon(notice.documentType)}
                        </div>
                    ` : ''}
                </div>
                <div class="card-body">
                    <h6 class="card-title ${notice.hasDocuments ? 'has-document' : ''}" 
                        data-id="${notice.id}"
                        title="${notice.hasDocuments ? 'Click to download document' : ''}">
                        ${notice.title}
                    </h6>
                </div>
                <div class="card-footer">
                    <div class="publisher" title="Published by: ${notice.publishedBy}">
                        Published by: <strong>${notice.publishedBy}</strong>
                    </div>
                    <div class="date-compact" title="${formatDateFull(notice.date)}">
                        <span class="month">${formatMonth(notice.date)}</span>
                        <span class="day">${formatDay(notice.date)}</span>
                        <span class="year">${formatYear(notice.date)}</span>
                    </div>
                </div>
            </div>
        </div>
    `).join('');
    
    addCardEventListeners();
}

// ==================== PAGINATION CONTROLS ====================
function renderPagination() {
    const paginationContainer = document.getElementById('pagination');
    if (!paginationContainer) return;
    
    if (totalPages <= 1) {
        paginationContainer.innerHTML = '';
        return;
    }

    let html = '';

    // Previous button
    html += `<li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
                <a class="page-link" href="#" data-page="prev" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>`;

    // Page numbers with ellipsis
    const maxVisible = 5;
    let startPage = Math.max(1, currentPage - Math.floor(maxVisible / 2));
    let endPage = Math.min(totalPages, startPage + maxVisible - 1);
    
    if (endPage - startPage + 1 < maxVisible) {
        startPage = Math.max(1, endPage - maxVisible + 1);
    }

    // First page + ellipsis
    if (startPage > 1) {
        html += `<li class="page-item"><a class="page-link" href="#" data-page="1">1</a></li>`;
        if (startPage > 2) {
            html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
        }
    }

    // Visible pages
    for (let i = startPage; i <= endPage; i++) {
        html += `<li class="page-item ${i === currentPage ? 'active' : ''}">
                    <a class="page-link" href="#" data-page="${i}">${i}</a>
                </li>`;
    }

    // Last page + ellipsis
    if (endPage < totalPages) {
        if (endPage < totalPages - 1) {
            html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
        }
        html += `<li class="page-item"><a class="page-link" href="#" data-page="${totalPages}">${totalPages}</a></li>`;
    }

    // Next button
    html += `<li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
                <a class="page-link" href="#" data-page="next" aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                </a>
            </li>`;

    paginationContainer.innerHTML = html;

    // Attach click handlers
    paginationContainer.querySelectorAll('.page-link').forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const pageVal = link.dataset.page;
            
            if (pageVal === 'prev' && currentPage > 1) {
                currentPage--;
            } else if (pageVal === 'next' && currentPage < totalPages) {
                currentPage++;
            } else if (!isNaN(parseInt(pageVal))) {
                currentPage = parseInt(pageVal);
            } else {
                return;
            }
            
            renderNotices();
            renderPagination();
            // Smooth scroll to top of notices
            document.getElementById('noticesGrid').scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });
}

// ==================== HELPER FUNCTIONS (UNCHANGED) ====================

function formatMonth(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { month: 'short' });
}

function formatDay(dateString) {
    const date = new Date(dateString);
    return date.getDate();
}

function formatYear(dateString) {
    const date = new Date(dateString);
    return date.getFullYear();
}

function formatDateFull(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric' 
    });
}

function getDocumentBadgeClass(fileType) {
    if (!fileType) return 'other-badge';
    if (fileType.toLowerCase() === 'pdf') return 'pdf-badge';
    if (['doc', 'docx'].includes(fileType.toLowerCase())) return 'doc-badge';
    return 'other-badge';
}

function getDocumentIcon(fileType) {
    if (!fileType) return '<i class="bi bi-file-earmark"></i>';
    if (fileType.toLowerCase() === 'pdf') return '<i class="bi bi-file-pdf"></i>';
    if (['doc', 'docx'].includes(fileType.toLowerCase())) return '<i class="bi bi-file-word"></i>';
    return '<i class="bi bi-file-earmark"></i>';
}

function addCardEventListeners() {
    // Title click (only if has documents)
    document.querySelectorAll('.card-title.has-document').forEach(title => {
        const notice = notices.find(n => n.id == title.dataset.id);
        if (notice?.hasDocuments) {
            title.style.cursor = 'pointer';
            title.addEventListener('click', () => openModal(notice));
        }
    });

    // Document badge click
    document.querySelectorAll('.document-badge').forEach(badge => {
        const notice = notices.find(n => n.id == badge.dataset.id);
        if (notice?.hasDocuments) {
            badge.addEventListener('click', () => openModal(notice));
        }
    });
}

function openModal(notice) {
    currentNotice = notice;
    selectedDocIndex = 0;
    
    document.getElementById('modalNoticeTitle').textContent = notice.title;
    
    const optionsContainer = document.getElementById('documentOptions');
    optionsContainer.innerHTML = notice.documents.map((doc, index) => `
        <div class="document-item ${index === 0 ? 'selected' : ''}" data-index="${index}">
            <div class="file-icon">
                ${getDocumentIcon(doc.type)}
            </div>
            <div class="file-info">
                <h6>${doc.name}</h6>
                <small>${doc.type.toUpperCase()}</small>
            </div>
        </div>
    `).join('');
    
    optionsContainer.querySelectorAll('.document-item').forEach(item => {
        item.addEventListener('click', () => {
            selectedDocIndex = parseInt(item.dataset.index);
            optionsContainer.querySelectorAll('.document-item').forEach(el => {
                el.classList.remove('selected');
            });
            item.classList.add('selected');
        });
    });
    
    const modal = new bootstrap.Modal(document.getElementById('downloadModal'));
    modal.show();
}

function downloadDocument() {
    if (!currentNotice) return;
    
    const doc = currentNotice.documents[selectedDocIndex];
    const content = `Document: ${doc.name}\nType: ${doc.type}\n\nDownloaded from College Notice Board\nTimestamp: ${new Date().toLocaleString()}`;
    
    const blob = new Blob([content], { 
        type: getMimeType(doc.type) 
    });
    
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = doc.url || `document_${Date.now()}.${doc.type}`;
    document.body.appendChild(a);
    a.click();
    
    setTimeout(() => {
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    }, 100);
    
    bootstrap.Modal.getInstance(document.getElementById('downloadModal')).hide();
}

function getMimeType(fileType) {
    const types = {
        pdf: 'application/pdf',
        doc: 'application/msword',
        docx: 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        xls: 'application/vnd.ms-excel',
        xlsx: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        jpg: 'image/jpeg',
        png: 'image/png'
    };
    return types[fileType.toLowerCase()] || 'application/octet-stream';
}

function showError(message) {
    const grid = document.getElementById('noticesGrid');
    grid.innerHTML = `
        <div class="col-12">
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    `;
}

function setupEventListeners() {
    document.getElementById('downloadBtn').addEventListener('click', downloadDocument);
}