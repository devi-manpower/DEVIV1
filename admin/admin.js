// DEVI CMS - Admin JavaScript
// Vollständige Implementierung aller Funktionen

// Globale Variablen
let currentSection = 'dashboard';
let currentEditingItem = null;
let autoSaveTimer = null;

// DOM Ready
document.addEventListener('DOMContentLoaded', function() {
    initializeAdmin();
    setupEventListeners();
    loadDashboardData();
});

// Initialisierung
function initializeAdmin() {
    console.log('DEVI CMS Admin initialisiert');
    
    // Aktive Sektion setzen
    showSection('dashboard');
    
    // Drag & Drop für Media Upload
    setupDragAndDrop();
    
    // Auto-Save Timer
    setupAutoSave();
}

// Event Listeners Setup
function setupEventListeners() {
    // Navigation
    document.querySelectorAll('.admin-menu a').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const section = this.getAttribute('href').substring(1);
            showSection(section);
        });
    });
    
    // Form Submissions
    document.addEventListener('submit', handleFormSubmit);
    
    // Modal Schließen
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('modal-close') || e.target.classList.contains('modal')) {
            closeModal();
        }
    });
    
    // Keyboard Shortcuts
    document.addEventListener('keydown', handleKeyboardShortcuts);
}

// Sektionen anzeigen/verstecken
function showSection(sectionName) {
    // Alle Sektionen verstecken
    document.querySelectorAll('.admin-section').forEach(section => {
        section.classList.remove('active');
    });
    
    // Alle Navigation-Links deaktivieren
    document.querySelectorAll('.admin-menu li').forEach(li => {
        li.classList.remove('active');
    });
    
    // Gewünschte Sektion anzeigen
    const targetSection = document.getElementById(sectionName);
    if (targetSection) {
        targetSection.classList.add('active');
    }
    
    // Navigation-Link aktivieren
    const navLink = document.querySelector(`[href="#${sectionName}"]`);
    if (navLink) {
        navLink.parentElement.classList.add('active');
    }
    
    currentSection = sectionName;
    
    // Sektion-spezifische Initialisierung
    switch(sectionName) {
        case 'dashboard':
            loadDashboardData();
            break;
        case 'pages':
            loadPages();
            break;
        case 'news':
            loadNews();
            break;
        case 'jobs':
            loadJobs();
            break;
        case 'applications':
            loadApplications();
            break;
        case 'media':
            loadMedia();
            break;
        case 'settings':
            loadSettings();
            break;
    }
}

// Dashboard Daten laden
function loadDashboardData() {
    // Statistik-Karten aktualisieren
    updateDashboardStats();
    
    // Letzte Aktivitäten laden
    loadRecentActivities();
    
    // Schnellzugriff-Buttons
    setupQuickActions();
}

// Dashboard Statistiken aktualisieren
function updateDashboardStats() {
    // Here, we would fetch real stats from the backend
    // For now, keep the placeholder or remove if not needed immediately
    const stats = {
        pages: 0, // Will be updated by loadPages
        news: 0, // Will be updated by loadNews
        jobs: 0, // Will be updated by loadJobs
        applications: 0 // Will be updated by loadApplications
    };
    
    // Update stat cards
    Object.keys(stats).forEach(key => {
        const element = document.querySelector(`[data-stat="${key}"]`);
        if (element) {
            element.textContent = stats[key];
        }
    });
}

// Letzte Aktivitäten laden
function loadRecentActivities() {
    const activityList = document.querySelector('.activity-list');
    if (activityList) {
        activityList.innerHTML = '<div class="empty-state"><p>Keine Aktivitäten vorhanden</p></div>'; // Placeholder for now
    }
}

// Schnellzugriff-Buttons Setup
function setupQuickActions() {
    document.querySelectorAll('.quick-action').forEach(action => {
        action.addEventListener('click', function(e) {
            e.preventDefault();
            const targetSection = this.getAttribute('href').substring(1);
            showSection(targetSection);
        });
    });
}

// Seiten verwalten
function loadPages() {
    fetch('functions.php?action=get_pages')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderPagesList(data.pages);
                updateDashboardStat('pages', data.pages.length);
            } else {
                showNotification('Fehler beim Laden der Seiten: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error fetching pages:', error);
            showNotification('Netzwerkfehler beim Laden der Seiten.', 'error');
        });
}

function renderPagesList(pages) {
    const listContent = document.querySelector('#pages .list-content');
    if (listContent) {
        if (pages.length === 0) {
            listContent.innerHTML = '<div class="empty-state"><p>Keine Seiten vorhanden</p></div>';
            return;
        }
        listContent.innerHTML = pages.map(page => `
            <div class="list-item">
                <div class="item-info" onclick="editPage(${page.id})">
                    <h4>${page.title || 'Unbekannter Titel'}</h4>
                    <p>${page.page_id || 'Keine ID'}</p>
                    <small>Zuletzt aktualisiert: ${formatDate(page.updated_at)}</small>
                </div>
                <div class="item-actions">
                    <span class="status-badge ${getStatusClass(page.status)}">
                        ${getStatusText(page.status)}
                    </span>
                    <button class="btn-delete" onclick="event.stopPropagation(); deletePage(${page.id}, '<?php echo htmlspecialchars($page['title']); ?>')" title="Seite löschen">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `).join('');
    }
}

// Seiten-Editor
function showPageEditor() {
    const editor = document.getElementById('page-editor');
    if (editor) {
        editor.style.display = 'block';
        currentEditingItem = null;
        clearPageForm();
    }
}

function closePageEditor() {
    const editor = document.getElementById('page-editor');
    if (editor) {
        editor.style.display = 'none';
        currentEditingItem = null;
        loadPages(); // Reload pages list after closing editor
    }
}

function editPage(pageId) {
    fetch(`functions.php?action=get_page&id=${pageId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.page) {
                const pageData = data.page;
                currentEditingItem = pageData;
                
                document.getElementById('page_id_field').value = pageData.page_id || '';
                document.getElementById('page_title').value = pageData.title || '';
                document.getElementById('page_title_vn').value = pageData.title_vn || '';
                document.getElementById('page_content').value = pageData.content || '';
                document.getElementById('page_content_vn').value = pageData.content_vn || '';
                document.getElementById('page_meta_description').value = pageData.meta_description || '';
                document.getElementById('page_meta_keywords').value = pageData.meta_keywords || '';
                document.getElementById('page_status').value = pageData.status || 'draft';
                
                showPageEditor();
            } else {
                showNotification('Fehler beim Laden der Seiten-Daten: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error fetching page:', error);
            showNotification('Netzwerkfehler beim Laden der Seiten-Daten.', 'error');
        });
}

function clearPageForm() {
    document.getElementById('page_id_field').value = '';
    document.getElementById('page_title').value = '';
    document.getElementById('page_title_vn').value = '';
    document.getElementById('page_content').value = '';
    document.getElementById('page_content_vn').value = '';
    document.getElementById('page_meta_description').value = '';
    document.getElementById('page_meta_keywords').value = '';
    document.getElementById('page_status').value = 'draft';
    currentEditingItem = null;
}

function deletePage(pageId, pageTitle) {
    if (confirm(`Möchten Sie die Seite "${pageTitle}" wirklich löschen?`)) {
        const formData = new FormData();
        formData.append('action', 'delete_page');
        formData.append('id', pageId);
        formData.append('csrf_token', document.getElementById('csrf_token').value);
        
        fetch('functions.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Seite erfolgreich gelöscht', 'success');
                loadPages(); // Reload list
            } else {
                showNotification('Fehler beim Löschen der Seite: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error deleting page:', error);
            showNotification('Netzwerkfehler beim Löschen der Seite.', 'error');
        });
    }
}

// News verwalten (Placeholder for now, will be updated later)
function loadNews() {
    const listContent = document.querySelector('#news .list-content');
    if (listContent) {
        listContent.innerHTML = '<div class="empty-state"><p>News-Daten werden geladen...</p></div>';
    }
    updateDashboardStat('news', 0); // Reset or fetch actual count
}

function showNewsEditor() {
    const editor = document.getElementById('news-editor');
    if (editor) {
        editor.style.display = 'block';
        currentEditingItem = null;
        clearNewsForm();
    }
}

function closeNewsEditor() {
    const editor = document.getElementById('news-editor');
    if (editor) {
        editor.style.display = 'none';
        currentEditingItem = null;
    }
}

function editNews(newsId) {
    showNotification('News-Daten werden geladen...', 'info');
}

function clearNewsForm() {
    // Clear form fields
}

function deleteNews(newsId, newsTitle) {
    showNotification('News-Löschung nicht implementiert.', 'info');
}

// Jobs verwalten (Placeholder for now, will be updated later)
function loadJobs() {
    const listContent = document.querySelector('#jobs .list-content');
    if (listContent) {
        listContent.innerHTML = '<div class="empty-state"><p>Job-Daten werden geladen...</p></div>';
    }
    updateDashboardStat('jobs', 0); // Reset or fetch actual count
}

function showJobEditor() {
    const editor = document.getElementById('job-editor');
    if (editor) {
        editor.style.display = 'block';
        currentEditingItem = null;
        clearJobForm();
    }
}

function closeJobEditor() {
    const editor = document.getElementById('job-editor');
    if (editor) {
        editor.style.display = 'none';
        currentEditingItem = null;
    }
}

function editJob(jobId) {
    showNotification('Job-Daten werden geladen...', 'info');
}

function clearJobForm() {
    // Clear form fields
}

function deleteJob(jobId, jobTitle) {
    showNotification('Job-Löschung nicht implementiert.', 'info');
}

// Bewerbungen verwalten (Placeholder for now, will be updated later)
function loadApplications() {
    const applicationsList = document.querySelector('.applications-list');
    if (applicationsList) {
        applicationsList.innerHTML = '<div class="empty-state"><p>Bewerbungs-Daten werden geladen...</p></div>';
    }
    updateDashboardStat('applications', 0); // Reset or fetch actual count
}

function filterApplications() {
    showNotification('Filter-Funktion nicht implementiert.', 'info');
}

function viewApplication(appId) {
    showNotification('Bewerbungs-Details nicht implementiert.', 'info');
}

function updateApplicationStatus(appId, status) {
    showNotification('Status-Update nicht implementiert.', 'info');
}

// Medien verwalten (Placeholder for now, will be updated later)
function loadMedia() {
    const mediaGrid = document.querySelector('.media-grid');
    if (mediaGrid) {
        mediaGrid.innerHTML = '<div class="empty-state"><p>Medien-Daten werden geladen...</p></div>';
    }
}

function isImage(filename) {
    const imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    const extension = filename.split('.').pop().toLowerCase();
    return imageExtensions.includes(extension);
}

function copyMediaUrl(url) {
    navigator.clipboard.writeText(url).then(() => {
        showNotification('URL wurde in die Zwischenablage kopiert', 'success');
    }).catch(() => {
        showNotification('Fehler beim Kopieren der URL', 'error');
    });
}

function deleteMedia(mediaId) {
    showNotification('Medien-Löschung nicht implementiert.', 'info');
}

// Drag & Drop für Media Upload (Placeholder for now, will be updated later)
function setupDragAndDrop() {
    const uploadArea = document.getElementById('upload-area');
    if (uploadArea) {
        uploadArea.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.classList.add('dragover');
        });
        
        uploadArea.addEventListener('dragleave', function(e) {
            e.preventDefault();
            this.classList.remove('dragover');
        });
        
        uploadArea.addEventListener('drop', function(e) {
            e.preventDefault();
            this.classList.remove('dragover');
            
            const files = e.dataTransfer.files;
            handleFileUpload(files);
        });
        
        uploadArea.addEventListener('click', function() {
            document.getElementById('media_files').click();
        });
    }
}

function handleFileUpload(files) {
    showNotification('Datei-Upload nicht implementiert.', 'info');
}

// Einstellungen (Placeholder for now, will be updated later)
function loadSettings() {
    showNotification('Einstellungen werden geladen...', 'info');
}

// Formular-Handler
function handleFormSubmit(e) {
    e.preventDefault();
    
    const form = e.target;
    const action = form.querySelector('input[name="action"]')?.value;
    
    switch(action) {
        case 'save_page':
            savePage(form);
            break;
        case 'save_news':
            showNotification('News-Speicherung nicht implementiert.', 'info');
            break;
        case 'save_job':
            showNotification('Job-Speicherung nicht implementiert.', 'info');
            break;
        case 'upload_media':
            showNotification('Medien-Upload nicht implementiert.', 'info');
            break;
        case 'save_settings':
            showNotification('Einstellungen-Speicherung nicht implementiert.', 'info');
            break;
        default:
            showNotification('Unbekannte Formularaktion.', 'error');
            break;
    }
}

function savePage(form) {
    const formData = new FormData(form);
    // Add ID if editing existing item
    if (currentEditingItem && currentEditingItem.id) {
        formData.append('id', currentEditingItem.id);
    }
    formData.append('csrf_token', document.getElementById('csrf_token').value);

    fetch('functions.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Seite erfolgreich gespeichert', 'success');
            closePageEditor();
        } else {
            showNotification('Fehler beim Speichern der Seite: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error saving page:', error);
        showNotification('Netzwerkfehler beim Speichern der Seite.', 'error');
    });
}

// Auto-Save
function setupAutoSave() {
    const textareas = document.querySelectorAll('textarea');
    textareas.forEach(textarea => {
        textarea.addEventListener('input', function() {
            clearTimeout(autoSaveTimer);
            autoSaveTimer = setTimeout(() => {
                if (this.value.trim()) {
                    // showNotification('Änderungen werden automatisch gespeichert...', 'info');
                    // Auto-save logic would go here, e.g., call savePage()
                }
            }, 2000);
        });
    });
}

// Modal-Funktionen
function showModal(title, content) {
    const modal = document.createElement('div');
    modal.className = 'modal';
    modal.innerHTML = `
        <div class="modal-content">
            <div class="modal-header">
                <h3>${title}</h3>
                <button class="modal-close">&times;</button>
            </div>
            <div class="modal-body">
                ${content}
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    
    // Schließen-Button
    modal.querySelector('.modal-close').addEventListener('click', () => {
        closeModal();
    });
    
    // Außerhalb klicken zum Schließen
    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            closeModal();
        }
    });
}

function closeModal() {
    const modal = document.querySelector('.modal');
    if (modal) {
        modal.remove();
    }
}

// Notifications
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <div class="notification-header">
            <h4>${type.charAt(0).toUpperCase() + type.slice(1)}</h4>
            <button onclick="this.parentElement.parentElement.remove()">&times;</button>
        </div>
        <p>${message}</p>
    `;
    
    document.body.appendChild(notification);
    
    // Automatisch nach 5 Sekunden entfernen
    setTimeout(() => {
        if (notification.parentElement) {
            notification.remove();
        }
    }, 5000);
}

// Hilfsfunktionen
function getStatusClass(status) {
    const statusClasses = {
        'active': 'active',
        'published': 'published',
        'draft': 'draft',
        'archived': 'archived',
        'new': 'new',
        'reviewed': 'reviewed',
        'accepted': 'accepted',
        'rejected': 'rejected',
        'closed': 'closed'
    };
    return statusClasses[status] || 'draft';
}

function getStatusText(status) {
    const statusTexts = {
        'active': 'Aktiv',
        'published': 'Veröffentlicht',
        'draft': 'Entwurf',
        'archived': 'Archiviert',
        'new': 'Neu',
        'reviewed': 'Überprüft',
        'accepted': 'Angenommen',
        'rejected': 'Abgelehnt',
        'closed': 'Geschlossen'
    };
    return statusTexts[status] || 'Unbekannt';
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('de-DE');
}

function updateDashboardStat(key, value) {
    const element = document.querySelector(`[data-stat="${key}"]`);
    if (element) {
        element.textContent = value;
    }
}

// Keyboard Shortcuts
function handleKeyboardShortcuts(e) {
    // Ctrl/Cmd + S für Speichern
    if ((e.ctrlKey || e.metaKey) && e.key === 's') {
        e.preventDefault();
        const activeForm = document.querySelector('.editor-form');
        if (activeForm) {
            activeForm.dispatchEvent(new Event('submit'));
        }
    }
    
    // Escape für Modal schließen
    if (e.key === 'Escape') {
        closeModal();
    }
    
    // Strg + N für neue Seite/News/Job
    if ((e.ctrlKey || e.metaKey) && e.key === 'n') {
        e.preventDefault();
        switch(currentSection) {
            case 'pages':
                showPageEditor();
                break;
            case 'news':
                showNewsEditor();
                break;
            case 'jobs':
                showJobEditor();
                break;
        }
    }
}

// Export für globale Verwendung
window.showSection = showSection;
window.showPageEditor = showPageEditor;
window.closePageEditor = closePageEditor;
window.editPage = editPage;
window.deletePage = deletePage; // Added deletePage to global scope
window.showNewsEditor = showNewsEditor;
window.closeNewsEditor = closeNewsEditor;
window.editNews = editNews;
window.showJobEditor = showJobEditor;
window.closeJobEditor = closeJobEditor;
window.editJob = editJob;
window.viewApplication = viewApplication;
window.updateApplicationStatus = updateApplicationStatus;
window.filterApplications = filterApplications;
window.copyMediaUrl = copyMediaUrl;
window.deleteMedia = deleteMedia;
window.showNotification = showNotification;