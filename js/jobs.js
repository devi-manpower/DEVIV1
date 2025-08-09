// Job Integration JavaScript
class JobManager {
    constructor() {
        this.apiBase = '/api/jobs.php';
        this.currentPage = 1;
        this.currentSearchTerm = '';
        this.currentLocation = '';
        this.currentView = 'grid'; // 'grid' or 'list'
        this.isLoading = false;
        this.languageManager = window.languageManager; // Access global LanguageManager
    }

    async fetchJobs(action = 'list', params = {}) {
        if (this.isLoading) return;
        this.isLoading = true;

        try {
            const url = new URL(this.apiBase, window.location.origin);
            url.searchParams.set('action', action);
            
            Object.keys(params).forEach(key => {
                if (params[key]) { // Only add if not empty
                    url.searchParams.set(key, params[key]);
                }
            });
            url.searchParams.set('lang', this.languageManager.currentLang); // Pass current language

            const response = await fetch(url);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const data = await response.json();
            return data;
        } catch (error) {
            console.error('Error fetching jobs:', error);
            return { success: false, error: error.message };
        } finally {
            this.isLoading = false;
        }
    }

    async loadFeaturedJobs(container, limit = 3) {
        const data = await this.fetchJobs('featured', { limit });
        
        if (data.success && data.data.length > 0) {
            this.renderJobGrid(container, data.data);
        } else {
            this.showNoJobsMessage(container, this.languageManager.getTranslation('no-featured-jobs'));
        }
    }

    async loadAllJobs(container, page = 1, searchTerm = '', location = '') {
        this.currentPage = page;
        this.currentSearchTerm = searchTerm;
        this.currentLocation = location;

        const data = await this.fetchJobs('list', { 
            limit: 12, // Example: 12 jobs per page
            offset: (page - 1) * 12,
            search: searchTerm,
            location: location
        });
        
        if (data.success && data.data.length > 0) {
            this.renderJobGrid(container, data.data);
            // TODO: Implement pagination logic here based on total count from API
        } else {
            this.showNoJobsMessage(container, this.languageManager.getTranslation('no-jobs-found'));
        }
    }

    async loadSingleJob(jobId, container) {
        const data = await this.fetchJobs('single', { id: jobId });

        if (data.success && data.data) {
            this.renderJobDetail(container, data.data);
        } else {
            this.showNoJobsMessage(container, this.languageManager.getTranslation('job-not-found'));
        }
    }

    renderJobGrid(container, jobs) {
        if (!container) return;

        container.innerHTML = '';
        
        jobs.forEach(job => {
            const jobCard = this.createJobCard(job);
            container.appendChild(jobCard);
        });

        // Apply current view mode
        if (this.currentView === 'list') {
            container.classList.add('jobs-list-view');
        } else {
            container.classList.remove('jobs-list-view');
        }
    }

    createJobCard(job) {
        const card = document.createElement('div');
        card.className = 'job-card';
        card.setAttribute('data-id', job.id);
        
        const lang = this.languageManager.currentLang;
        const title = job[`title${lang === 'vi' ? '_vn' : ''}`] || job.title;
        const company = job[`company${lang === 'vi' ? '_vn' : ''}`] || job.company;
        const location = job[`location${lang === 'vi' ? '_vn' : ''}`] || job.location;
        const salary = job[`salary${lang === 'vi' ? '_vn' : ''}`] || job.salary || this.languageManager.getTranslation('not-specified');
        const description = job[`description${lang === 'vi' ? '_vn' : ''}`] || job.description;

        card.innerHTML = `
            <div class="job-card-header">
                <span class="job-card-badge">
                    <i class="fas fa-briefcase"></i> ${job.status === 'active' ? this.languageManager.getTranslation('job-status-active') : this.languageManager.getTranslation('job-status-closed')}
                </span>
                ${job.is_featured == 1 ? `<span class="job-card-badge featured"><i class="fas fa-star"></i> ${this.languageManager.getTranslation('job-featured')}</span>` : ''}
            </div>
            <div class="job-card-content">
                <h3 class="job-card-title">${title}</h3>
                <p class="job-card-company"><i class="fas fa-building"></i> ${company}</p>
                <p class="job-card-location"><i class="fas fa-map-marker-alt"></i> ${location}</p>
                <p class="job-card-salary"><i class="fas fa-money-bill-wave"></i> ${salary}</p>
                <p class="job-card-desc">${description.substring(0, 150)}...</p>
            </div>
            <div class="job-card-footer">
                <a href="job-detail.php?id=${job.id}" class="btn btn-primary btn-sm job-card-apply">
                    ${this.languageManager.getTranslation('view-details')} <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        `;
        
        return card;
    }

    renderJobDetail(container, job) {
        if (!container) return;

        const lang = this.languageManager.currentLang;
        const title = job[`title${lang === 'vi' ? '_vn' : ''}`] || job.title;
        const company = job[`company${lang === 'vi' ? '_vn' : ''}`] || job.company;
        const location = job[`location${lang === 'vi' ? '_vn' : ''}`] || job.location;
        const salary = job[`salary${lang === 'vi' ? '_vn' : ''}`] || job.salary || this.languageManager.getTranslation('not-specified');
        const description = job[`description${lang === 'vi' ? '_vn' : ''}`] || job.description;
        const requirements = job[`requirements${lang === 'vi' ? '_vn' : ''}`] || job.requirements;
        const benefits = job[`benefits${lang === 'vi' ? '_vn' : ''}`] || job.benefits;

        container.innerHTML = `
            <div class="job-detail-hero container">
                <div class="job-detail-header">
                    <div class="job-detail-badges">
                        <span class="job-category-badge">${job.status === 'active' ? this.languageManager.getTranslation('job-status-active') : this.languageManager.getTranslation('job-status-closed')}</span>
                        ${job.is_featured == 1 ? `<span class="job-status-badge featured">${this.languageManager.getTranslation('job-featured')}</span>` : ''}
                    </div>
                    <h1 class="job-detail-title">${title}</h1>
                    <p class="job-detail-company"><i class="fas fa-building"></i> ${company}</p>
                    <p class="job-detail-location"><i class="fas fa-map-marker-alt"></i> ${location}</p>
                    <div class="job-detail-meta">
                        <span><i class="fas fa-money-bill-wave"></i> ${salary}</span>
                        <span><i class="fas fa-envelope"></i> ${job.contact_email || this.languageManager.getTranslation('not-specified')}</span>
                        <span><i class="fas fa-phone"></i> ${job.contact_phone || this.languageManager.getTranslation('not-specified')}</span>
                    </div>
                </div>
            </div>

            <div class="job-detail-content container">
                <div class="job-detail-layout">
                    <div class="job-detail-main-content">
                        <div class="job-detail-section">
                            <h2>${this.languageManager.getTranslation('job-description-title')}</h2>
                            <div class="job-description-content">${description}</div>
                        </div>

                        <div class="job-detail-section">
                            <h2>${this.languageManager.getTranslation('job-requirements-title')}</h2>
                            <ul class="job-requirements-list">${requirements}</ul>
                        </div>

                        <div class="job-detail-section">
                            <h2>${this.languageManager.getTranslation('job-benefits-title')}</h2>
                            <ul class="job-benefits-list">${benefits}</ul>
                        </div>
                    </div>

                    <div class="job-detail-sidebar">
                        <div class="sidebar-card">
                            <h3>${this.languageManager.getTranslation('apply-now')}</h3>
                            <a href="contact.php?job_id=${job.id}&job_title=${encodeURIComponent(title)}" class="btn btn-primary btn-block">${this.languageManager.getTranslation('apply-for-job')}</a>
                        </div>

                        <div class="sidebar-card">
                            <h3>${this.languageManager.getTranslation('company-info-title')}</h3>
                            <div class="company-info">
                                <div class="company-logo"><i class="fas fa-building"></i></div>
                                <div class="company-details">
                                    <h4>${company}</h4>
                                    <p>${location}</p>
                                    <a href="#" class="company-link">${this.languageManager.getTranslation('visit-company-website')}</a>
                                </div>
                            </div>
                        </div>

                        <!-- Similar Jobs (Placeholder) -->
                        <div class="sidebar-card">
                            <h3>${this.languageManager.getTranslation('similar-jobs-title')}</h3>
                            <div class="similar-jobs">
                                <div class="similar-job-item">
                                    <h4><a href="#">${this.languageManager.getTranslation('example-job-title')}</a></h4>
                                    <p>${this.languageManager.getTranslation('example-company')}</p>
                                    <span class="similar-job-location">${this.languageManager.getTranslation('example-location')}</span>
                                </div>
                                <div class="similar-job-item">
                                    <h4><a href="#">${this.languageManager.getTranslation('example-job-title-2')}</a></h4>
                                    <p>${this.languageManager.getTranslation('example-company-2')}</p>
                                    <span class="similar-job-location">${this.languageManager.getTranslation('example-location-2')}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    showNoJobsMessage(container, message = 'No jobs available.') {
        if (!container) return;
        
        container.innerHTML = `
            <div class="no-results">
                <i class="fas fa-briefcase"></i>
                <h3>${message}</h3>
                <p>${this.languageManager.getTranslation('try-different-search')}</p>
            </div>
        `;
    }

    // Initialize search and filter functionality
    initSearchAndFilter() {
        const searchForm = document.getElementById('job-search-form');
        if (searchForm) {
            searchForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const searchTerm = document.getElementById('search-term').value;
                const location = document.getElementById('location-filter').value;
                this.loadAllJobs(document.getElementById('jobs-grid'), 1, searchTerm, location);
            });
        }

        const clearFiltersBtn = document.getElementById('clear-filters');
        if (clearFiltersBtn) {
            clearFiltersBtn.addEventListener('click', (e) => {
                e.preventDefault();
                document.getElementById('search-term').value = '';
                document.getElementById('location-filter').value = '';
                this.loadAllJobs(document.getElementById('jobs-grid'));
            });
        }
    }

    // Initialize view toggle functionality (from script.js, but now integrated here)
    initViewToggle() {
        const viewButtons = document.querySelectorAll('.view-btn');
        const jobsGrid = document.querySelector('.jobs-grid');
        
        if (!viewButtons.length || !jobsGrid) {
            console.log('View toggle elements not found');
            return;
        }
            
        viewButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                // Remove active class from all buttons
                viewButtons.forEach(b => b.classList.remove('active'));
                
                // Add active class to clicked button
                btn.classList.add('active');
                
                // Update grid class
                this.currentView = btn.dataset.view;
                if (this.currentView === 'list') {
                    jobsGrid.classList.add('jobs-list-view');
                } else {
                    jobsGrid.classList.remove('jobs-list-view');
                }
                
                console.log('View changed to:', this.currentView);
            });
        });
        
        console.log('View toggle initialized');
    }
}

// Initialize Job Manager
const jobManager = new JobManager();

// Auto-initialize for featured jobs on homepage
document.addEventListener('DOMContentLoaded', function() {
    // Load featured jobs on homepage
    const featuredJobsContainer = document.querySelector('.featured-jobs .jobs-grid');
    if (featuredJobsContainer) {
        jobManager.loadFeaturedJobs(featuredJobsContainer, 3);
    }
    
    // Load all jobs on jobs page
    const allJobsContainer = document.querySelector('#jobs-grid');
    if (allJobsContainer) {
        jobManager.loadAllJobs(allJobsContainer);
        jobManager.initSearchAndFilter();
        jobManager.initViewToggle(); // Re-initialize view toggle for jobs page
    }

    // Load single job on job detail page
    const jobDetailContainer = document.getElementById('job-detail-container');
    if (jobDetailContainer) {
        const urlParams = new URLSearchParams(window.location.search);
        const jobId = urlParams.get('id');
        if (jobId) {
            jobManager.loadSingleJob(jobId, jobDetailContainer);
        } else {
            jobManager.showNoJobsMessage(jobDetailContainer, jobManager.languageManager.getTranslation('job-id-missing'));
        }
    }
});

// Export for global use
window.JobManager = JobManager;
window.jobManager = jobManager;