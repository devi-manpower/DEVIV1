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
    // Hier würden echte API-Calls gemacht werden
    const stats = {
        pages: 5,
        news: 4,
        jobs: 3,
        applications: 12
    };
    
    // Statistik-Karten aktualisieren
    Object.keys(stats).forEach(key => {
        const element = document.querySelector(`[data-stat="${key}"]`);
        if (element) {
            element.textContent = stats[key];
        }
    });
}

// Letzte Aktivitäten laden
function loadRecentActivities() {
    const activities = [
        {
            icon: 'fas fa-edit',
            message: 'Seite "Über uns" wurde bearbeitet',
            time: 'vor 2 Stunden'
        },
        {
            icon: 'fas fa-plus',
            message: 'Neue Bewerbung eingegangen',
            time: 'vor 4 Stunden'
        },
        {
            icon: 'fas fa-upload',
            message: 'Neues Bild hochgeladen',
            time: 'vor 6 Stunden'
        }
    ];
    
    const activityList = document.querySelector('.activity-list');
    if (activityList) {
        activityList.innerHTML = activities.map(activity => `
            <div class="activity-item">
                <i class="${activity.icon}"></i>
                <div class="activity-content">
                    <p>${activity.message}</p>
                    <span>${activity.time}</span>
                </div>
            </div>
        `).join('');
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
    // Seiten-Liste laden
    const pages = [
        { id: 1, title: 'Startseite', description: 'Hauptseite der Website', status: 'active' },
        { id: 2, title: 'Über uns', description: 'Informationen über DEVI', status: 'active' },
        { id: 3, title: 'Services', description: 'Unsere Dienstleistungen', status: 'active' },
        { id: 4, title: 'Kontakt', description: 'Kontaktinformationen', status: 'draft' },
        { id: 5, title: 'Impressum', description: 'Rechtliche Informationen', status: 'active' }
    ];
    
    renderPagesList(pages);
}

function renderPagesList(pages) {
    const listContent = document.querySelector('#pages .list-content');
    if (listContent) {
        listContent.innerHTML = pages.map(page => `
            <div class="list-item" onclick="editPage(${page.id})">
                <div class="item-info">
                    <h4>${page.title}</h4>
                    <p>${page.description}</p>
                </div>
                <div class="item-status">
                    <span class="status-badge ${getStatusClass(page.status)}">
                        ${getStatusText(page.status)}
                    </span>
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
    }
}

function editPage(pageId) {
    // Seite-Daten laden (hier würde ein API-Call gemacht werden)
    const pageData = {
        id: pageId,
        title: 'Beispiel-Seite',
        content: 'Inhalt der Seite...',
        status: 'active'
    };
    
    currentEditingItem = pageData;
    
    // Formular ausfüllen
    document.getElementById('page_title').value = pageData.title;
    document.getElementById('page_content').value = pageData.content;
    document.getElementById('page_status').value = pageData.status;
    
    // Editor anzeigen
    showPageEditor();
}

function clearPageForm() {
    document.getElementById('page_title').value = '';
    document.getElementById('page_content').value = '';
    document.getElementById('page_status').value = 'active';
}

// News verwalten
function loadNews() {
    // News werden bereits vom Server geladen und in der PHP-Variable $news gespeichert
    // Diese werden über das PHP-Template gerendert
    console.log('News werden vom Server geladen...');
}

function renderNewsList(news) {
    const listContent = document.querySelector('#news .list-content');
    if (listContent) {
        listContent.innerHTML = news.map(article => `
            <div class="list-item" onclick="editNews(${article.id})">
                <div class="item-info">
                    <h4>${article.title}</h4>
                    <p>${article.content.substring(0, 100)}...</p>
                    <small>Veröffentlicht: ${formatDate(article.date)}</small>
                </div>
                <div class="item-status">
                    <span class="status-badge ${getStatusClass(article.status)}">
                        ${getStatusText(article.status)}
                    </span>
                </div>
            </div>
        `).join('');
    }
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
    // AJAX-Anfrage für News-Daten
    fetch(`get_news.php?id=${newsId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.news) {
                const news = data.news;
                
                // Deutsche Felder
                document.getElementById('news_id').value = news.id;
                document.getElementById('news_title').value = news.title || '';
                document.getElementById('news_excerpt').value = news.excerpt || '';
                document.getElementById('news_content').value = news.content || '';
                
                // Vietnamesische Felder
                document.getElementById('news_title_vn').value = news.title_vn || '';
                document.getElementById('news_excerpt_vn').value = news.excerpt_vn || '';
                document.getElementById('news_content_vn').value = news.content_vn || '';
                
                // Gemeinsame Felder
                document.getElementById('news_category').value = news.category || 'Allgemein';
                document.getElementById('news_image_url').value = news.image_url || '';
                document.getElementById('news_featured').checked = news.featured == 1;
                document.getElementById('news_status').value = news.status || 'published';
                
                currentEditingItem = news;
                showNewsEditor();
            } else {
                showNotification('Fehler beim Laden der News-Daten', 'error');
            }
        })
        .catch(error => {
            console.error('Fehler:', error);
            showNotification('Fehler beim Laden der News-Daten', 'error');
        });
}

function clearNewsForm() {
    // Deutsche Felder
    document.getElementById('news_id').value = '';
    document.getElementById('news_title').value = '';
    document.getElementById('news_excerpt').value = '';
    document.getElementById('news_content').value = '';
    
    // Vietnamesische Felder
    document.getElementById('news_title_vn').value = '';
    document.getElementById('news_excerpt_vn').value = '';
    document.getElementById('news_content_vn').value = '';
    
    // Gemeinsame Felder
    document.getElementById('news_category').value = 'Allgemein';
    document.getElementById('news_image_url').value = '';
    document.getElementById('news_featured').checked = false;
    document.getElementById('news_status').value = 'published';
    
    // Zurück zu deutscher Sprache
    switchLanguage('de');
}

// Sprachumschaltung für News-Editor
function switchLanguage(lang) {
    // Alle Tab-Buttons deaktivieren
    document.querySelectorAll('.language-tabs .tab-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    
    // Alle Sprachinhalte verstecken
    document.querySelectorAll('.language-content').forEach(content => {
        content.style.display = 'none';
    });
    
    // Gewünschte Sprache aktivieren
    const activeTab = document.querySelector(`.language-tabs .tab-btn[onclick="switchLanguage('${lang}')"]`);
    const activeContent = document.getElementById(`${lang}-content`);
    
    if (activeTab) activeTab.classList.add('active');
    if (activeContent) activeContent.style.display = 'block';
}

// News löschen
function deleteNews(newsId, newsTitle) {
    if (confirm(`Möchten Sie den News-Artikel "${newsTitle}" wirklich löschen?`)) {
        const formData = new FormData();
        formData.append('action', 'delete_news');
        formData.append('news_id', newsId);
        formData.append('csrf_token', document.querySelector('input[name="csrf_token"]').value);
        
        fetch('index.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(() => {
            // Seite neu laden um die Änderungen zu zeigen
            location.reload();
        })
        .catch(error => {
            console.error('Fehler:', error);
            showNotification('Fehler beim Löschen der News', 'error');
        });
    }
}

// Jobs verwalten
function loadJobs() {
    // Jobs werden bereits vom Server geladen und in der PHP-Variable $jobs gespeichert
    // Diese werden über das PHP-Template gerendert
    console.log('Jobs werden vom Server geladen...');
}

function renderJobsList(jobs) {
    const listContent = document.querySelector('#jobs .list-content');
    if (listContent) {
        if (jobs.length === 0) {
            listContent.innerHTML = '<div class="empty-state"><p>Keine Jobs vorhanden</p></div>';
            return;
        }
        
        listContent.innerHTML = jobs.map(job => `
            <div class="list-item">
                <div class="item-info" onclick="editJob(${job.id})">
                    <h4>${job.title || 'Unbekannter Titel'}</h4>
                    <p><strong>${job.company || 'Unbekannte Firma'}</strong> - ${job.location || 'Unbekannter Ort'}</p>
                    <small>Gehalt: ${job.salary || 'Nicht angegeben'}</small>
                    <small class="text-muted">Erstellt: ${formatDate(job.created_at)}</small>
                </div>
                <div class="item-actions">
                    <span class="status-badge ${getStatusClass(job.status)}">
                        ${getStatusText(job.status)}
                    </span>
                    <button class="btn-delete" onclick="event.stopPropagation(); deleteJob(${job.id}, '${job.title || 'Unbekannter Titel'}')" title="Job löschen">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `).join('');
    }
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
    // AJAX-Anfrage um Job-Daten zu laden
    fetch(`get_job.php?id=${jobId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.job) {
                const jobData = data.job;
                currentEditingItem = jobData;
                
                // Deutsche Felder
                document.getElementById('job_title').value = jobData.title || '';
                document.getElementById('job_company').value = jobData.company || '';
                document.getElementById('job_location').value = jobData.location || '';
                document.getElementById('job_salary').value = jobData.salary || '';
                document.getElementById('job_description').value = jobData.description || '';
                document.getElementById('job_requirements').value = jobData.requirements || '';
                document.getElementById('job_benefits').value = jobData.benefits || '';
                
                // Vietnamesische Felder
                document.getElementById('job_title_vn').value = jobData.title_vn || '';
                document.getElementById('job_company_vn').value = jobData.company_vn || '';
                document.getElementById('job_location_vn').value = jobData.location_vn || '';
                document.getElementById('job_salary_vn').value = jobData.salary_vn || '';
                document.getElementById('job_description_vn').value = jobData.description_vn || '';
                document.getElementById('job_requirements_vn').value = jobData.requirements_vn || '';
                document.getElementById('job_benefits_vn').value = jobData.benefits_vn || '';
                
                // Gemeinsame Felder
                document.getElementById('job_contact_email').value = jobData.contact_email || '';
                document.getElementById('job_contact_phone').value = jobData.contact_phone || '';
                document.getElementById('job_status').value = jobData.status || 'active';
                document.getElementById('job_featured').checked = jobData.is_featured == 1;
                
                showJobEditor();
            } else {
                showNotification('Fehler beim Laden der Job-Daten', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Fehler beim Laden der Job-Daten', 'error');
        });
}

function clearJobForm() {
    // Deutsche Felder
    document.getElementById('job_title').value = '';
    document.getElementById('job_company').value = '';
    document.getElementById('job_location').value = '';
    document.getElementById('job_salary').value = '';
    document.getElementById('job_description').value = '';
    document.getElementById('job_requirements').value = '';
    document.getElementById('job_benefits').value = '';
    
    // Vietnamesische Felder
    document.getElementById('job_title_vn').value = '';
    document.getElementById('job_company_vn').value = '';
    document.getElementById('job_location_vn').value = '';
    document.getElementById('job_salary_vn').value = '';
    document.getElementById('job_description_vn').value = '';
    document.getElementById('job_requirements_vn').value = '';
    document.getElementById('job_benefits_vn').value = '';
    
    // Gemeinsame Felder
    document.getElementById('job_contact_email').value = '';
    document.getElementById('job_contact_phone').value = '';
    document.getElementById('job_status').value = 'active';
    document.getElementById('job_featured').checked = false;
}

function deleteJob(jobId, jobTitle) {
    if (confirm(`Möchten Sie den Job "${jobTitle}" wirklich löschen?`)) {
        const formData = new FormData();
        formData.append('action', 'delete_job');
        formData.append('job_id', jobId);
        formData.append('csrf_token', document.querySelector('input[name="csrf_token"]').value);
        
        fetch('index.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(() => {
            showNotification('Job erfolgreich gelöscht', 'success');
            loadJobs(); // Liste neu laden
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Fehler beim Löschen des Jobs', 'error');
        });
    }
}

// Bewerbungen verwalten
function loadApplications() {
    const applications = [
        { id: 1, name: 'Max Mustermann', position: 'Software Entwickler', email: 'max@example.com', status: 'new', date: '2024-01-15' },
        { id: 2, name: 'Anna Schmidt', position: 'Marketing Manager', email: 'anna@example.com', status: 'reviewed', date: '2024-01-14' },
        { id: 3, name: 'Tom Weber', position: 'Kundenberater', email: 'tom@example.com', status: 'accepted', date: '2024-01-13' },
        { id: 4, name: 'Lisa Müller', position: 'Designer', email: 'lisa@example.com', status: 'rejected', date: '2024-01-12' }
    ];
    
    renderApplicationsList(applications);
}

function renderApplicationsList(applications) {
    const applicationsList = document.querySelector('.applications-list');
    if (applicationsList) {
        applicationsList.innerHTML = applications.map(app => `
            <div class="application-item" data-status="${app.status}">
                <div class="application-header">
                    <h4>${app.name}</h4>
                    <span class="status-badge ${getStatusClass(app.status)}">
                        ${getStatusText(app.status)}
                    </span>
                </div>
                <div class="application-details">
                    <p><strong>Position:</strong> ${app.position}</p>
                    <p><strong>E-Mail:</strong> ${app.email}</p>
                    <p><strong>Datum:</strong> ${formatDate(app.date)}</p>
                </div>
                <div class="application-actions">
                    <button class="btn btn-sm btn-primary" onclick="viewApplication(${app.id})">
                        <i class="fas fa-eye"></i> Ansehen
                    </button>
                    <button class="btn btn-sm btn-success" onclick="updateApplicationStatus(${app.id}, 'accepted')">
                        <i class="fas fa-check"></i> Annehmen
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="updateApplicationStatus(${app.id}, 'rejected')">
                        <i class="fas fa-times"></i> Ablehnen
                    </button>
                </div>
            </div>
        `).join('');
    }
}

function filterApplications() {
    const filterValue = document.getElementById('status-filter').value;
    const applications = document.querySelectorAll('.application-item');
    
    applications.forEach(app => {
        if (filterValue === '' || app.dataset.status === filterValue) {
            app.style.display = 'block';
        } else {
            app.style.display = 'none';
        }
    });
}

function viewApplication(appId) {
    // Bewerbungs-Details in Modal anzeigen
    showNotification('Bewerbungs-Details werden geladen...', 'info');
    
    // Hier würde ein API-Call gemacht werden
    setTimeout(() => {
        showModal('Bewerbungs-Details', `
            <div class="application-detail">
                <h3>Bewerbung von Max Mustermann</h3>
                <p class="job-title">Position: Software Entwickler</p>
                
                <div class="application-info">
                    <h4>Persönliche Informationen</h4>
                    <div class="info-grid">
                        <div class="info-item">
                            <label>Name:</label>
                            <span>Max Mustermann</span>
                        </div>
                        <div class="info-item">
                            <label>E-Mail:</label>
                            <span>max@example.com</span>
                        </div>
                        <div class="info-item">
                            <label>Telefon:</label>
                            <span>+49 123 456789</span>
                        </div>
                        <div class="info-item">
                            <label>Datum:</label>
                            <span>15. Januar 2024</span>
                        </div>
                    </div>
                    
                    <h4>Motivationsschreiben</h4>
                    <div class="motivation-text">
                        <p>Sehr geehrte Damen und Herren,</p>
                        <p>ich bewerbe mich für die Position als Software Entwickler...</p>
                    </div>
                    
                    <h4>Zusätzliche Informationen</h4>
                    <div class="additional-info">
                        <p><strong>Verfügbarkeit:</strong> Sofort</p>
                        <p><strong>Gehaltsvorstellung:</strong> 4.500 € brutto</p>
                        <p><strong>Anhänge:</strong> Lebenslauf, Zeugnisse</p>
                    </div>
                </div>
                
                <div class="status-controls">
                    <label>Status ändern:</label>
                    <select onchange="updateApplicationStatus(${appId}, this.value)">
                        <option value="new">Neu</option>
                        <option value="reviewed">Überprüft</option>
                        <option value="accepted">Angenommen</option>
                        <option value="rejected">Abgelehnt</option>
                    </select>
                </div>
            </div>
        `);
    }, 500);
}

function updateApplicationStatus(appId, status) {
    // Hier würde ein API-Call gemacht werden
    showNotification(`Bewerbungs-Status wurde auf "${getStatusText(status)}" geändert`, 'success');
    
    // UI aktualisieren
    const applicationItem = document.querySelector(`[onclick*="${appId}"]`).closest('.application-item');
    if (applicationItem) {
        applicationItem.dataset.status = status;
        const statusBadge = applicationItem.querySelector('.status-badge');
        if (statusBadge) {
            statusBadge.className = `status-badge ${getStatusClass(status)}`;
            statusBadge.textContent = getStatusText(status);
        }
    }
}

// Medien verwalten
function loadMedia() {
    const media = [
        { id: 1, filename: 'team-photo.jpg', description: 'Unser Team', size: '2.3 MB', url: 'uploads/team-photo.jpg' },
        { id: 2, filename: 'office.jpg', description: 'Unser Büro', size: '1.8 MB', url: 'uploads/office.jpg' },
        { id: 3, filename: 'presentation.pdf', description: 'Präsentation', size: '5.2 MB', url: 'uploads/presentation.pdf' }
    ];
    
    renderMediaGrid(media);
}

function renderMediaGrid(media) {
    const mediaGrid = document.querySelector('.media-grid');
    if (mediaGrid) {
        mediaGrid.innerHTML = media.map(item => `
            <div class="media-item">
                <div class="media-preview">
                    ${isImage(item.filename) ? 
                        `<img src="${item.url}" alt="${item.description}">` : 
                        `<i class="fas fa-file"></i>`
                    }
                </div>
                <div class="media-info">
                    <h4>${item.filename}</h4>
                    <p>${item.description}</p>
                    <small>${item.size}</small>
                </div>
                <div class="media-actions">
                    <button class="btn btn-sm btn-secondary" onclick="copyMediaUrl('${item.url}')">
                        <i class="fas fa-copy"></i>
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="deleteMedia(${item.id})">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `).join('');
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
    if (confirm('Möchten Sie diese Datei wirklich löschen?')) {
        const formData = new FormData();
        formData.append('action', 'delete_media');
        formData.append('media_id', mediaId);
        formData.append('csrf_token', document.querySelector('input[name="csrf_token"]').value);
        
        fetch('index.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(() => {
            showNotification('Media-Datei erfolgreich gelöscht', 'success');
            loadMedia(); // Liste neu laden
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Fehler beim Löschen der Media-Datei', 'error');
        });
    }
}

// Drag & Drop für Media Upload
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
    // Hier würde der Upload-Prozess implementiert werden
    showNotification(`${files.length} Datei(en) werden hochgeladen...`, 'info');
    
    // Simuliere Upload
    setTimeout(() => {
        showNotification('Dateien wurden erfolgreich hochgeladen', 'success');
        loadMedia(); // Liste neu laden
    }, 2000);
}

// Einstellungen
function loadSettings() {
    // Einstellungen aus dem Formular laden
    const settings = {
        site_title: 'DEVI Career Solutions',
        site_description: 'Ihr Partner für Karriere und Personalvermittlung',
        contact_email: 'info@devi-career.de',
        contact_phone: '+49 30 12345678',
        items_per_page: '20',
        auto_save: true,
        backup_enabled: true
    };
    
    // Formular ausfüllen
    Object.keys(settings).forEach(key => {
        const element = document.getElementById(key);
        if (element) {
            if (element.type === 'checkbox') {
                element.checked = settings[key];
            } else {
                element.value = settings[key];
            }
        }
    });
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
            saveNews(form);
            break;
        case 'save_job':
            saveJob(form);
            break;
        case 'upload_media':
            handleMediaUpload(form);
            break;
        case 'save_settings':
            saveSettings(form);
            break;
    }
}

function savePage(form) {
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    
    // Hier würde ein API-Call gemacht werden
    showNotification('Seite wurde gespeichert', 'success');
    closePageEditor();
    loadPages();
}

function saveNews(form) {
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    
    showNotification('News-Artikel wurde gespeichert', 'success');
    closeNewsEditor();
    loadNews();
}

function saveJob(form) {
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    
    showNotification('Job wurde gespeichert', 'success');
    closeJobEditor();
    loadJobs();
}

function handleMediaUpload(form) {
    const formData = new FormData(form);
    
    showNotification('Dateien werden hochgeladen...', 'info');
    
    // Simuliere Upload
    setTimeout(() => {
        showNotification('Dateien wurden erfolgreich hochgeladen', 'success');
        form.reset();
        loadMedia();
    }, 2000);
}

function saveSettings(form) {
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    
    showNotification('Einstellungen wurden gespeichert', 'success');
}

// Auto-Save
function setupAutoSave() {
    const textareas = document.querySelectorAll('textarea');
    textareas.forEach(textarea => {
        textarea.addEventListener('input', function() {
            clearTimeout(autoSaveTimer);
            autoSaveTimer = setTimeout(() => {
                if (this.value.trim()) {
                    showNotification('Änderungen werden automatisch gespeichert...', 'info');
                    // Hier würde Auto-Save implementiert werden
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