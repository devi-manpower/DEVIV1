// DEVI CMS - Admin JavaScript
// Vollständige Implementierung aller Funktionen

// Globale Variablen
let currentSection = 'dashboard';
let currentEditingItem = null;
let autoSaveTimer = null;

// Quill editor instances
let pageContentEditor = null;
let pageContentEditorVn = null;
let newsContentEditor = null;
let newsContentEditorVn = null;
let jobDescriptionEditor = null;
let jobDescriptionEditorVn = null;
let jobRequirementsEditor = null;
let jobRequirementsEditorVn = null;
let jobBenefitsEditor = null;
let jobBenefitsEditorVn = null;


// Quill toolbar options
const quillToolbarOptions = [
    ['bold', 'italic', 'underline', 'strike'],        // toggled buttons
    ['blockquote', 'code-block'],

    [{ 'header': 1 }, { 'header': 2 }],               // custom button values
    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
    [{ 'script': 'sub'}, { 'script': 'super' }],      // superscript/subscript
    [{ 'indent': '-1'}, { 'indent': '+1' }],          // outdent/indent
    [{ 'direction': 'rtl' }],                         // text direction

    [{ 'size': ['small', false, 'large', 'huge'] }],  // custom dropdown
    [{ 'header': [1, 2, 3, 4, 5, 6, false] }],

    [{ 'color': [] }, { 'background': [] }],          // dropdown with defaults from theme
    [{ 'font': [] }],
    [{ 'align': [] }],

    ['link', 'image', 'video'],

    ['clean']                                         // remove formatting button
];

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
    // All sections hide
    document.querySelectorAll('.admin-section').forEach(section => {
        section.classList.remove('active');
    });
    
    // All navigation links deactivate
    document.querySelectorAll('.admin-menu li').forEach(li => {
        li.classList.remove('active');
    });
    
    // Show desired section
    const targetSection = document.getElementById(sectionName);
    if (targetSection) {
        targetSection.classList.add('active');
    }
    
    // Activate navigation link
    const navLink = document.querySelector(`[href="#${sectionName}"]`);
    if (navLink) {
        navLink.parentElement.classList.add('active');
    }
    
    currentSection = sectionName;
    
    // Section-specific initialization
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

// Dashboard Data Load
function loadDashboardData() {
    // Update statistics cards
    updateDashboardStats();
    
    // Load recent activities
    loadRecentActivities();
    
    // Setup quick access buttons
    setupQuickActions();
}

// Update Dashboard Statistics
function updateDashboardStats() {
    // Fetch actual counts from backend for dashboard stats
    Promise.all([
        fetch('functions.php?action=get_pages').then(res => res.json()),
        fetch('functions.php?action=get_news').then(res => res.json()),
        fetch('functions.php?action=get_jobs').then(res => res.json()),
        fetch('functions.php?action=get_applications').then(res => res.json())
    ]).then(([pagesData, newsData, jobsData, applicationsData]) => {
        if (pagesData.success) updateDashboardStat('pages', pagesData.pages.length);
        if (newsData.success) updateDashboardStat('news', newsData.news.length);
        if (jobsData.success) updateDashboardStat('jobs', jobsData.jobs.length);
        if (applicationsData.success) updateDashboardStat('applications', applicationsData.applications.length);
    }).catch(error => {
        console.error('Error fetching dashboard stats:', error);
        showNotification('Fehler beim Laden der Dashboard-Statistiken.', 'error');
    });
}

// Load Recent Activities
function loadRecentActivities() {
    const activityList = document.querySelector('.activity-list');
    if (activityList) {
        activityList.innerHTML = '<div class="empty-state"><p>Keine Aktivitäten vorhanden</p></div>'; // Placeholder for now
    }
}

// Setup Quick Access Buttons
function setupQuickActions() {
    document.querySelectorAll('.quick-action').forEach(action => {
        action.addEventListener('click', function(e) {
            e.preventDefault();
            const targetSection = this.getAttribute('href').substring(1);
            showSection(targetSection);
        });
    });
}

// Manage Pages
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
                    <button class="btn-delete" onclick="event.stopPropagation(); deletePage(${page.id}, '${escapeHtml(page.title)}')" title="Seite löschen">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `).join('');
    }
}

// Helper to escape HTML for use in JS strings
function escapeHtml(unsafe) {
    return unsafe
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}

// Page Editor
function showPageEditor() {
    const editor = document.getElementById('page-editor');
    if (editor) {
        editor.style.display = 'block';
        currentEditingItem = null;
        clearPageForm();
        initQuillEditorsForPage();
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

function initQuillEditorsForPage() {
    if (!pageContentEditor) {
        pageContentEditor = new Quill('#page_content_editor', {
            theme: 'snow',
            modules: {
                toolbar: quillToolbarOptions
            }
        });
    }
    if (!pageContentEditorVn) {
        pageContentEditorVn = new Quill('#page_content_editor_vn', {
            theme: 'snow',
            modules: {
                toolbar: quillToolbarOptions
            }
        });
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
                document.getElementById('page_meta_description').value = pageData.meta_description || '';
                document.getElementById('page_meta_keywords').value = pageData.meta_keywords || '';
                document.getElementById('page_status').value = pageData.status || 'draft';
                
                initQuillEditorsForPage(); // Ensure editors are initialized
                pageContentEditor.root.innerHTML = pageData.content || '';
                pageContentEditorVn.root.innerHTML = pageData.content_vn || '';
                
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
    document.getElementById('page_meta_description').value = '';
    document.getElementById('page_meta_keywords').value = '';
    document.getElementById('page_status').value = 'draft';
    
    if (pageContentEditor) pageContentEditor.root.innerHTML = '';
    if (pageContentEditorVn) pageContentEditorVn.root.innerHTML = '';
    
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

// Manage News
function loadNews() {
    fetch('functions.php?action=get_news')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderNewsList(data.news);
                updateDashboardStat('news', data.news.length);
            } else {
                showNotification('Fehler beim Laden der News: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error fetching news:', error);
            showNotification('Netzwerkfehler beim Laden der News.', 'error');
        });
}

function renderNewsList(news) {
    const listContent = document.querySelector('#news .list-content');
    if (listContent) {
        if (news.length === 0) {
            listContent.innerHTML = '<div class="empty-state"><p>Keine News-Artikel vorhanden</p></div>';
            return;
        }
        listContent.innerHTML = news.map(article => `
            <div class="list-item">
                <div class="item-info" onclick="editNews(${article.id})">
                    <h4>${article.title || 'Unbekannter Titel'}</h4>
                    <p>${article.category || 'Keine Kategorie'}</p>
                    <small>Zuletzt aktualisiert: ${formatDate(article.updated_at)}</small>
                </div>
                <div class="item-actions">
                    <span class="status-badge ${getStatusClass(article.status)}">
                        ${getStatusText(article.status)}
                    </span>
                    <button class="btn-delete" onclick="event.stopPropagation(); deleteNews(${article.id}, '${escapeHtml(article.title)}')" title="Artikel löschen">
                        <i class="fas fa-trash"></i>
                    </button>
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
        initQuillEditorsForNews();
        switchLanguage('de'); // Default to German tab
    }
}

function closeNewsEditor() {
    const editor = document.getElementById('news-editor');
    if (editor) {
        editor.style.display = 'none';
        currentEditingItem = null;
        loadNews(); // Reload news list after closing editor
    }
}

function initQuillEditorsForNews() {
    if (!newsContentEditor) {
        newsContentEditor = new Quill('#news_content_editor', {
            theme: 'snow',
            modules: {
                toolbar: quillToolbarOptions
            }
        });
    }
    if (!newsContentEditorVn) {
        newsContentEditorVn = new Quill('#news_content_editor_vn', {
            theme: 'snow',
            modules: {
                toolbar: quillToolbarOptions
            }
        });
    }
}

function editNews(newsId) {
    fetch(`functions.php?action=get_news&id=${newsId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.news) {
                const newsData = data.news;
                currentEditingItem = newsData;
                
                document.getElementById('news_title').value = newsData.title || '';
                document.getElementById('news_excerpt').value = newsData.excerpt || '';
                document.getElementById('news_title_vn').value = newsData.title_vn || '';
                document.getElementById('news_excerpt_vn').value = newsData.excerpt_vn || '';
                document.getElementById('news_category').value = newsData.category || 'Allgemein';
                document.getElementById('news_image_url').value = newsData.image_url || '';
                document.getElementById('news_featured').checked = newsData.featured == 1;
                document.getElementById('news_status').value = newsData.status || 'draft';
                
                initQuillEditorsForNews(); // Ensure editors are initialized
                newsContentEditor.root.innerHTML = newsData.content || '';
                newsContentEditorVn.root.innerHTML = newsData.content_vn || '';
                
                showNewsEditor();
            } else {
                showNotification('Fehler beim Laden der News-Daten: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error fetching news:', error);
            showNotification('Netzwerkfehler beim Laden der News-Daten.', 'error');
        });
}

function clearNewsForm() {
    document.getElementById('news_title').value = '';
    document.getElementById('news_excerpt').value = '';
    if (newsContentEditor) newsContentEditor.root.innerHTML = '';
    document.getElementById('news_title_vn').value = '';
    document.getElementById('news_excerpt_vn').value = '';
    if (newsContentEditorVn) newsContentEditorVn.root.innerHTML = '';
    document.getElementById('news_category').value = 'Allgemein';
    document.getElementById('news_image_url').value = '';
    document.getElementById('news_featured').checked = false;
    document.getElementById('news_status').value = 'draft';
    currentEditingItem = null;
}

function deleteNews(newsId, newsTitle) {
    if (confirm(`Möchten Sie den News-Artikel "${newsTitle}" wirklich löschen?`)) {
        const formData = new FormData();
        formData.append('action', 'delete_news');
        formData.append('id', newsId);
        formData.append('csrf_token', document.getElementById('csrf_token').value);
        
        fetch('functions.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('News-Artikel erfolgreich gelöscht', 'success');
                loadNews(); // Reload list
            } else {
                showNotification('Fehler beim Löschen des News-Artikels: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error deleting news:', error);
            showNotification('Netzwerkfehler beim Löschen des News-Artikels.', 'error');
        });
    }
}

// Manage Jobs
function loadJobs() {
    fetch('functions.php?action=get_jobs')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderJobsList(data.jobs);
                updateDashboardStat('jobs', data.jobs.length);
            } else {
                showNotification('Fehler beim Laden der Jobs: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error fetching jobs:', error);
            showNotification('Netzwerkfehler beim Laden der Jobs.', 'error');
        });
}

function renderJobsList(jobs) {
    const listContent = document.querySelector('#jobs .list-content');
    if (listContent) {
        if (jobs.length === 0) {
            listContent.innerHTML = '<div class="empty-state"><p>Keine Job-Angebote vorhanden</p></div>';
            return;
        }
        listContent.innerHTML = jobs.map(job => `
            <div class="list-item">
                <div class="item-info" onclick="editJob(${job.id})">
                    <h4>${job.title || 'Unbekannter Titel'}</h4>
                    <p>${job.company || 'Unbekanntes Unternehmen'} - ${job.location || 'Unbekannter Standort'}</p>
                    <small>Zuletzt aktualisiert: ${formatDate(job.updated_at)}</small>
                </div>
                <div class="item-actions">
                    <span class="status-badge ${getStatusClass(job.status)}">
                        ${getStatusText(job.status)}
                    </span>
                    ${job.is_featured == 1 ? '<span class="status-badge featured">Featured</span>' : ''}
                    <button class="btn-delete" onclick="event.stopPropagation(); deleteJob(${job.id}, '${escapeHtml(job.title)}')" title="Job löschen">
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
        initQuillEditorsForJob();
        switchLanguage('de'); // Default to German tab
    }
}

function closeJobEditor() {
    const editor = document.getElementById('job-editor');
    if (editor) {
        editor.style.display = 'none';
        currentEditingItem = null;
        loadJobs(); // Reload jobs list after closing editor
    }
}

function initQuillEditorsForJob() {
    if (!jobDescriptionEditor) {
        jobDescriptionEditor = new Quill('#job_description_editor', { theme: 'snow', modules: { toolbar: quillToolbarOptions } });
    }
    if (!jobDescriptionEditorVn) {
        jobDescriptionEditorVn = new Quill('#job_description_editor_vn', { theme: 'snow', modules: { toolbar: quillToolbarOptions } });
    }
    if (!jobRequirementsEditor) {
        jobRequirementsEditor = new Quill('#job_requirements_editor', { theme: 'snow', modules: { toolbar: quillToolbarOptions } });
    }
    if (!jobRequirementsEditorVn) {
        jobRequirementsEditorVn = new Quill('#job_requirements_editor_vn', { theme: 'snow', modules: { toolbar: quillToolbarOptions } });
    }
    if (!jobBenefitsEditor) {
        jobBenefitsEditor = new Quill('#job_benefits_editor', { theme: 'snow', modules: { toolbar: quillToolbarOptions } });
    }
    if (!jobBenefitsEditorVn) {
        jobBenefitsEditorVn = new Quill('#job_benefits_editor_vn', { theme: 'snow', modules: { toolbar: quillToolbarOptions } });
    }
}

function editJob(jobId) {
    fetch(`functions.php?action=get_jobs&id=${jobId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.job) {
                const jobData = data.job;
                currentEditingItem = jobData;
                
                document.getElementById('job_title').value = jobData.title || '';
                document.getElementById('job_company').value = jobData.company || '';
                document.getElementById('job_location').value = jobData.location || '';
                document.getElementById('job_salary').value = jobData.salary || '';
                document.getElementById('job_title_vn').value = jobData.title_vn || '';
                document.getElementById('job_company_vn').value = jobData.company_vn || '';
                document.getElementById('job_location_vn').value = jobData.location_vn || '';
                document.getElementById('job_salary_vn').value = jobData.salary_vn || '';
                document.getElementById('job_contact_email').value = jobData.contact_email || '';
                document.getElementById('job_contact_phone').value = jobData.contact_phone || '';
                document.getElementById('job_status').value = jobData.status || 'draft';
                document.getElementById('job_featured').checked = jobData.is_featured == 1;
                
                initQuillEditorsForJob(); // Ensure editors are initialized
                jobDescriptionEditor.root.innerHTML = jobData.description || '';
                jobDescriptionEditorVn.root.innerHTML = jobData.description_vn || '';
                jobRequirementsEditor.root.innerHTML = jobData.requirements || '';
                jobRequirementsEditorVn.root.innerHTML = jobData.requirements_vn || '';
                jobBenefitsEditor.root.innerHTML = jobData.benefits || '';
                jobBenefitsEditorVn.root.innerHTML = jobData.benefits_vn || '';
                
                showJobEditor();
            } else {
                showNotification('Fehler beim Laden der Job-Daten: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error fetching job:', error);
            showNotification('Netzwerkfehler beim Laden der Job-Daten.', 'error');
        });
}

function clearJobForm() {
    document.getElementById('job_title').value = '';
    document.getElementById('job_company').value = '';
    document.getElementById('job_location').value = '';
    document.getElementById('job_salary').value = '';
    if (jobDescriptionEditor) jobDescriptionEditor.root.innerHTML = '';
    if (jobRequirementsEditor) jobRequirementsEditor.root.innerHTML = '';
    if (jobBenefitsEditor) jobBenefitsEditor.root.innerHTML = '';

    document.getElementById('job_title_vn').value = '';
    document.getElementById('job_company_vn').value = '';
    document.getElementById('job_location_vn').value = '';
    document.getElementById('job_salary_vn').value = '';
    if (jobDescriptionEditorVn) jobDescriptionEditorVn.root.innerHTML = '';
    if (jobRequirementsEditorVn) jobRequirementsEditorVn.root.innerHTML = '';
    if (jobBenefitsEditorVn) jobBenefitsEditorVn.root.innerHTML = '';

    document.getElementById('job_contact_email').value = '';
    document.getElementById('job_contact_phone').value = '';
    document.getElementById('job_status').value = 'draft';
    document.getElementById('job_featured').checked = false;
    currentEditingItem = null;
}

function deleteJob(jobId, jobTitle) {
    if (confirm(`Möchten Sie den Job "${jobTitle}" wirklich löschen?`)) {
        const formData = new FormData();
        formData.append('action', 'delete_job');
        formData.append('id', jobId);
        formData.append('csrf_token', document.getElementById('csrf_token').value);
        
        fetch('functions.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Job erfolgreich gelöscht', 'success');
                loadJobs(); // Reload list
            } else {
                showNotification('Fehler beim Löschen des Jobs: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error deleting job:', error);
            showNotification('Netzwerkfehler beim Löschen des Jobs.', 'error');
        });
    }
}

// Manage Applications
function loadApplications(filterStatus = null) {
    let url = 'functions.php?action=get_applications';
    if (filterStatus && filterStatus !== 'all') {
        url += `&status=${filterStatus}`;
    }

    fetch(url)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderApplicationsList(data.applications);
                updateDashboardStat('applications', data.applications.length);
            } else {
                showNotification('Fehler beim Laden der Bewerbungen: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error fetching applications:', error);
            showNotification('Netzwerkfehler beim Laden der Bewerbungen.', 'error');
        });
}

function renderApplicationsList(applications) {
    const applicationsList = document.querySelector('.applications-list');
    if (applicationsList) {
        if (applications.length === 0) {
            applicationsList.innerHTML = '<div class="empty-state"><p>Keine Bewerbungen vorhanden.</p></div>';
            return;
        }
        applicationsList.innerHTML = applications.map(app => `
            <div class="application-item">
                <div class="application-content">
                    <div class="application-header">
                        <h3>${app.name || 'Unbekannt'}</h3>
                        <span class="application-status status-${app.status}">${getStatusText(app.status)}</span>
                    </div>
                    <p class="application-job">Bewirbt sich für: ${app.job_title || app.job_title_vn || 'N/A'}</p>
                    <div class="application-meta">
                        <span><i class="fas fa-envelope"></i> ${app.email}</span>
                        <span><i class="fas fa-phone"></i> ${app.phone || 'N/A'}</span>
                        <span><i class="fas fa-calendar-alt"></i> ${formatDate(app.created_at)}</span>
                    </div>
                </div>
                <div class="application-actions">
                    <button class="btn btn-primary btn-sm" onclick="viewApplication(${app.id})"><i class="fas fa-eye"></i> Details</button>
                    <select class="status-controls" onchange="updateApplicationStatus(${app.id}, this.value)">
                        <option value="new" ${app.status === 'new' ? 'selected' : ''}>Neu</option>
                        <option value="reviewed" ${app.status === 'reviewed' ? 'selected' : ''}>Überprüft</option>
                        <option value="accepted" ${app.status === 'accepted' ? 'selected' : ''}>Angenommen</option>
                        <option value="rejected" ${app.status === 'rejected' ? 'selected' : ''}>Abgelehnt</option>
                    </select>
                </div>
            </div>
        `).join('');
    }
}

function filterApplications() {
    const filterValue = document.getElementById('status-filter').value;
    loadApplications(filterValue);
}

function viewApplication(appId) {
    fetch(`functions.php?action=get_application&id=${appId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.application) {
                const app = data.application;
                const modalContent = `
                    <div class="application-detail">
                        <h3>Bewerbung von ${app.name}</h3>
                        <p class="job-title">für die Position: ${app.job_title || app.job_title_vn || 'N/A'}</p>
                        
                        <div class="info-grid">
                            <div class="info-item">
                                <label>E-Mail:</label>
                                <span>${app.email}</span>
                            </div>
                            <div class="info-item">
                                <label>Telefon:</label>
                                <span>${app.phone || 'N/A'}</span>
                            </div>
                            <div class="info-item">
                                <label>Nationalität:</label>
                                <span>${app.nationality || 'N/A'}</span>
                            </div>
                            <div class="info-item">
                                <label>Bildung:</label>
                                <span>${app.education || 'N/A'}</span>
                            </div>
                            <div class="info-item">
                                <label>Erfahrung (Jahre):</label>
                                <span>${app.experience_years || 'N/A'}</span>
                            </div>
                            <div class="info-item">
                                <label>Verfügbarkeit:</label>
                                <span>${app.availability || 'N/A'}</span>
                            </div>
                        </div>

                        <h4>Motivationsschreiben:</h4>
                        <div class="motivation-text">
                            <p>${app.cover_letter ? app.cover_letter.replace(/\n/g, '<br>') : 'Nicht angegeben.'}</p>
                        </div>

                        <h4>Erfahrungsbeschreibung:</h4>
                        <div class="additional-info">
                            <p>${app.experience_description ? app.experience_description.replace(/\n/g, '<br>') : 'Nicht angegeben.'}</p>
                        </div>

                        <h4>Dateien:</h4>
                        <div class="additional-info">
                            <p>CV: ${app.cv_filename ? `<a href="../uploads/cvs/${app.cv_filename}" target="_blank">${app.cv_filename}</a>` : 'Nicht hochgeladen.'}</p>
                            <p>Zusätzliche Dateien: ${app.additional_files ? `<a href="../uploads/additional_files/${app.additional_files}" target="_blank">${app.additional_files}</a>` : 'Keine zusätzlichen Dateien.'}</p>
                        </div>

                        <div class="status-controls">
                            <label for="modal-status-select">Status ändern:</label>
                            <select id="modal-status-select" onchange="updateApplicationStatus(${app.id}, this.value)">
                                <option value="new" ${app.status === 'new' ? 'selected' : ''}>Neu</option>
                                <option value="reviewed" ${app.status === 'reviewed' ? 'selected' : ''}>Überprüft</option>
                                <option value="accepted" ${app.status === 'accepted' ? 'selected' : ''}>Angenommen</option>
                                <option value="rejected" ${app.status === 'rejected' ? 'selected' : ''}>Abgelehnt</option>
                            </select>
                        </div>
                    </div>
                `;
                showModal('Bewerbungsdetails', modalContent);
            } else {
                showNotification('Fehler beim Laden der Bewerbungsdetails: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error fetching application details:', error);
            showNotification('Netzwerkfehler beim Laden der Bewerbungsdetails.', 'error');
        });
}

function updateApplicationStatus(appId, newStatus) {
    const formData = new FormData();
    formData.append('action', 'update_application_status');
    formData.append('id', appId);
    formData.append('status', newStatus);
    formData.append('csrf_token', document.getElementById('csrf_token').value); // Assuming CSRF token is available

    fetch('functions.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Bewerbungsstatus erfolgreich aktualisiert', 'success');
            loadApplications(document.getElementById('status-filter')?.value); // Reload list with current filter
            closeModal(); // Close modal after update
        } else {
            showNotification('Fehler beim Aktualisieren des Status: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error updating application status:', error);
        showNotification('Netzwerkfehler beim Aktualisieren des Status.', 'error');
    });
}

// Manage Media
function loadMedia() {
    fetch('functions.php?action=get_media')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderMediaGrid(data.media);
            } else {
                showNotification('Fehler beim Laden der Medien: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error fetching media:', error);
            showNotification('Netzwerkfehler beim Laden der Medien.', 'error');
        });
}

function renderMediaGrid(media) {
    const mediaGrid = document.querySelector('.media-grid');
    if (mediaGrid) {
        if (media.length === 0) {
            mediaGrid.innerHTML = '<div class="empty-state"><p>Keine Medien-Dateien vorhanden.</p></div>';
            return;
        }
        mediaGrid.innerHTML = media.map(item => `
            <div class="media-item">
                <div class="media-preview">
                    ${isImage(item.filename) ? `<img src="../${item.upload_path}" alt="${item.original_name}">` : `<i class="fas fa-file"></i>`}
                </div>
                <div class="media-info">
                    <h4>${item.original_name}</h4>
                    <p>${item.file_type}</p>
                    <small>${(item.file_size / 1024 / 1024).toFixed(2)} MB</small>
                </div>
                <div class="media-actions">
                    <button class="btn btn-info btn-sm" onclick="copyMediaUrl('../${item.upload_path}')"><i class="fas fa-copy"></i> URL kopieren</button>
                    <button class="btn btn-danger btn-sm" onclick="deleteMedia(${item.id}, '${escapeHtml(item.original_name)}')"><i class="fas fa-trash"></i> Löschen</button>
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

function deleteMedia(mediaId, mediaName) {
    if (confirm(`Möchten Sie die Datei "${mediaName}" wirklich löschen?`)) {
        const formData = new FormData();
        formData.append('action', 'delete_media');
        formData.append('id', mediaId);
        formData.append('csrf_token', document.getElementById('csrf_token').value);
        
        fetch('functions.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Medien-Datei erfolgreich gelöscht', 'success');
                loadMedia(); // Reload list
            } else {
                showNotification('Fehler beim Löschen der Medien-Datei: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error deleting media:', error);
            showNotification('Netzwerkfehler beim Löschen der Medien-Datei.', 'error');
        });
    }
}

// Drag & Drop for Media Upload
function setupDragAndDrop() {
    const uploadArea = document.getElementById('upload-area');
    const mediaFilesInput = document.getElementById('media_files');
    const uploadForm = document.getElementById('media-upload-form');

    if (uploadArea && mediaFilesInput && uploadForm) {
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
            mediaFilesInput.files = files; // Assign dropped files to input
            handleFileUpload(files);
        });
        
        uploadArea.addEventListener('click', function() {
            mediaFilesInput.click();
        });

        mediaFilesInput.addEventListener('change', function() {
            handleFileUpload(this.files);
        });
    }
}

function handleFileUpload(files) {
    if (files.length === 0) {
        return;
    }

    const formData = new FormData();
    formData.append('action', 'upload_media');
    formData.append('csrf_token', document.getElementById('csrf_token').value);
    for (let i = 0; i < files.length; i++) {
        formData.append('media_files[]', files[i]);
    }

    showNotification('Dateien werden hochgeladen...', 'info');

    fetch('functions.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            let successCount = 0;
            let errorMessages = [];
            data.results.forEach(result => {
                if (result.success) {
                    successCount++;
                } else {
                    errorMessages.push(result.message);
                }
            });

            if (successCount > 0) {
                showNotification(`${successCount} Datei(en) erfolgreich hochgeladen!`, 'success');
            }
            if (errorMessages.length > 0) {
                showNotification(`Fehler beim Hochladen: ${errorMessages.join(', ')}`, 'error');
            }
            loadMedia(); // Reload media list
        } else {
            showNotification('Fehler beim Hochladen: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error uploading files:', error);
        showNotification('Netzwerkfehler beim Hochladen der Dateien.', 'error');
    });
}

// Manage Settings
function loadSettings() {
    fetch('functions.php?action=get_settings')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.settings) {
                const settings = data.settings;
                // Populate general settings
                document.getElementById('site_title').value = settings.site_title?.de || '';
                document.getElementById('site_description').value = settings.site_description?.de || '';
                document.getElementById('contact_email').value = settings.contact_email?.de || '';
                document.getElementById('contact_phone').value = settings.contact_phone?.de || '';

                // Populate CMS settings
                document.getElementById('items_per_page').value = settings.items_per_page?.de || 10;
                document.getElementById('auto_save').checked = settings.auto_save?.de === '1';
                document.getElementById('backup_enabled').checked = settings.backup_enabled?.de === '1';

                // Populate Email settings
                document.getElementById('smtp_host').value = settings.smtp_host?.de || '';
                document.getElementById('smtp_port').value = settings.smtp_port?.de || 587;
                document.getElementById('smtp_user').value = settings.smtp_user?.de || '';
                document.getElementById('smtp_pass').value = settings.smtp_pass?.de || ''; // Password might not be returned for security
                document.getElementById('admin_email').value = settings.admin_email?.de || '';
                document.getElementById('smtp_secure').checked = settings.smtp_secure?.de === '1';

                showNotification('Einstellungen erfolgreich geladen.', 'success');
            } else {
                showNotification('Fehler beim Laden der Einstellungen: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error fetching settings:', error);
            showNotification('Netzwerkfehler beim Laden der Einstellungen.', 'error');
        });
}

function saveSettings(form) {
    const formData = new FormData(form);
    formData.append('action', 'save_settings');
    formData.append('csrf_token', document.getElementById('csrf_token').value);

    // Manually add checkbox values if not checked (FormData only includes checked checkboxes)
    if (!document.getElementById('auto_save').checked) {
        formData.append('auto_save', '0');
    }
    if (!document.getElementById('backup_enabled').checked) {
        formData.append('backup_enabled', '0');
    }
    if (!document.getElementById('smtp_secure').checked) {
        formData.append('smtp_secure', '0');
    }

    fetch('functions.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Einstellungen erfolgreich gespeichert!', 'success');
        } else {
            showNotification('Fehler beim Speichern der Einstellungen: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error saving settings:', error);
        showNotification('Netzwerkfehler beim Speichern der Einstellungen.', 'error');
    });
}

function testEmailSettings() {
    const testResultsDiv = document.getElementById('email-test-results');
    testResultsDiv.style.display = 'block';
    testResultsDiv.className = 'email-test-results email-test-info';
    testResultsDiv.innerHTML = 'E-Mail-Einstellungen werden getestet...';

    const formData = new FormData();
    formData.append('action', 'test_email_settings');
    formData.append('csrf_token', document.getElementById('csrf_token').value);
    formData.append('smtp_host', document.getElementById('smtp_host').value);
    formData.append('smtp_port', document.getElementById('smtp_port').value);
    formData.append('smtp_user', document.getElementById('smtp_user').value);
    formData.append('smtp_pass', document.getElementById('smtp_pass').value);
    formData.append('admin_email', document.getElementById('admin_email').value);
    formData.append('smtp_secure', document.getElementById('smtp_secure').checked ? '1' : '0');

    fetch('functions.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            testResultsDiv.className = 'email-test-results email-test-success';
            testResultsDiv.innerHTML = data.message;
        } else {
            testResultsDiv.className = 'email-test-results email-test-error';
            testResultsDiv.innerHTML = data.message;
        }
    })
    .catch(error => {
        console.error('Error testing email settings:', error);
        testResultsDiv.className = 'email-test-results email-test-error';
        testResultsDiv.innerHTML = 'Netzwerkfehler beim Testen der E-Mail-Einstellungen.';
    });
}


// Form Handler
function handleFormSubmit(e) {
    e.preventDefault();
    
    const form = e.target;
    const action = form.querySelector('input[name="action"]')?.value;
    
    // Before submitting, update hidden textareas with Quill content
    if (pageContentEditor) document.getElementById('page_content').value = pageContentEditor.root.innerHTML;
    if (pageContentEditorVn) document.getElementById('page_content_vn').value = pageContentEditorVn.root.innerHTML;
    
    if (newsContentEditor) document.getElementById('news_content').value = newsContentEditor.root.innerHTML;
    if (newsContentEditorVn) document.getElementById('news_content_vn').value = newsContentEditorVn.root.innerHTML;

    if (jobDescriptionEditor) document.getElementById('job_description').value = jobDescriptionEditor.root.innerHTML;
    if (jobDescriptionEditorVn) document.getElementById('job_description_vn').value = jobDescriptionEditorVn.root.innerHTML;
    if (jobRequirementsEditor) document.getElementById('job_requirements').value = jobRequirementsEditor.root.innerHTML;
    if (jobRequirementsEditorVn) document.getElementById('job_requirements_vn').value = jobRequirementsEditorVn.root.innerHTML;
    if (jobBenefitsEditor) document.getElementById('job_benefits').value = jobBenefitsEditor.root.innerHTML;
    if (jobBenefitsEditorVn) document.getElementById('job_benefits_vn').value = jobBenefitsEditorVn.root.innerHTML;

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
            // This case is handled by handleFileUpload directly now
            break;
        case 'save_settings':
            saveSettings(form);
            break;
        default:
            showNotification('Unbekannte Formularaktion.', 'error');
            break;
    }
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

// Modal Functions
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
    
    // Close button
    modal.querySelector('.modal-close').addEventListener('click', () => {
        closeModal();
    });
    
    // Click outside to close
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
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        if (notification.parentElement) {
            notification.remove();
        }
    }, 5000);
}

// Helper Functions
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
    // Ctrl/Cmd + S for Save
    if ((e.ctrlKey || e.metaKey) && e.key === 's') {
        e.preventDefault();
        const activeForm = document.querySelector('.editor-form');
        if (activeForm) {
            activeForm.dispatchEvent(new Event('submit'));
        }
    }
    
    // Escape to close modal
    if (e.key === 'Escape') {
        closeModal();
    }
    
    // Ctrl + N for new Page/News/Job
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

// Language tab switching for News and Jobs editors
function switchLanguage(lang) {
    const tabs = document.querySelectorAll('.language-tabs .tab-btn');
    const contents = document.querySelectorAll('.language-content');

    tabs.forEach(tab => tab.classList.remove('active'));
    contents.forEach(content => content.style.display = 'none');

    // Determine which editor is currently active (news or job)
    let currentEditorPrefix = '';
    if (document.getElementById('news-editor').style.display === 'block') {
        currentEditorPrefix = 'news-';
    } else if (document.getElementById('job-editor').style.display === 'block') {
        currentEditorPrefix = 'job-';
    }

    document.querySelector(`.language-tabs .tab-btn[onclick="switchLanguage('${lang}')"]`).classList.add('active');
    document.getElementById(`${currentEditorPrefix}${lang}-content`).style.display = 'block';
}


// Export for global use
window.showSection = showSection;
window.showPageEditor = showPageEditor;
window.closePageEditor = closePageEditor;
window.editPage = editPage;
window.deletePage = deletePage;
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
window.switchLanguage = switchLanguage;
window.testEmailSettings = testEmailSettings; // Export for global use