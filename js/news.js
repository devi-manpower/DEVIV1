// News Integration JavaScript
class NewsManager {
    constructor() {
        this.apiBase = '/api/news.php';
        this.currentPage = 1;
        this.currentCategory = null;
        this.isLoading = false;
        this.languageManager = window.languageManager; // Access global LanguageManager
    }

    async fetchNews(action = 'list', params = {}) {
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
            console.error('Error fetching news:', error);
            return { success: false, error: error.message };
        } finally {
            this.isLoading = false;
        }
    }

    async loadFeaturedNews(container, limit = 3) {
        const data = await this.fetchNews('featured', { limit });
        
        if (data.success && data.data.length > 0) {
            this.renderNewsGrid(container, data.data, 'featured');
        } else {
            this.showNoNewsMessage(container, this.languageManager.getTranslation('no-news-available'));
        }
    }

    async loadLatestNews(container, limit = 6) {
        const data = await this.fetchNews('latest', { limit });
        
        if (data.success && data.data.length > 0) {
            this.renderNewsGrid(container, data.data, 'latest');
        } else {
            this.showNoNewsMessage(container, this.languageManager.getTranslation('no-news-available'));
        }
    }

    async loadSingleNews(newsId, container) {
        const data = await this.fetchNews('single', { id: newsId });

        if (data.success && data.data) {
            this.renderNewsDetail(container, data.data);
        } else {
            this.showNoNewsMessage(container, this.languageManager.getTranslation('news-not-found'));
        }
    }

    renderNewsGrid(container, news, type = 'all') {
        if (!container) return;

        container.innerHTML = '';
        
        news.forEach(article => {
            const newsCard = this.createNewsCard(article, type);
            container.appendChild(newsCard);
        });
    }

    createNewsCard(article, type = 'all') {
        const card = document.createElement('div');
        card.className = 'news-card';
        card.setAttribute('data-id', article.id);
        
        const lang = this.languageManager.currentLang;
        const title = article[`title${lang === 'vi' ? '_vn' : ''}`] || article.title;
        const excerpt = article[`excerpt${lang === 'vi' ? '_vn' : ''}`] || article.excerpt || article.content.substring(0, 120);
        
        const date = this.formatDate(article.created_at);
        const imageUrl = article.image_url || 'images/default-news.jpg';
        const category = article.category || this.languageManager.getTranslation('general-category');
        
        card.innerHTML = `
            <div class="news-card-header">
                <span class="news-card-badge">${category}</span>
                <span class="news-card-date"><i class="fas fa-calendar-alt"></i> ${date.full}</span>
            </div>
            <div class="news-card-content">
                <h3 class="news-card-title">${title}</h3>
                <p class="news-card-excerpt">${excerpt}...</p>
            </div>
            <div class="news-card-footer">
                <a href="news-detail.php?id=${article.id}" class="btn btn-primary btn-sm news-card-read">
                    ${this.languageManager.getTranslation('read-more')} <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        `;
        
        return card;
    }

    renderNewsDetail(container, news) {
        if (!container) return;

        const lang = this.languageManager.currentLang;
        const title = news[`title${lang === 'vi' ? '_vn' : ''}`] || news.title;
        const excerpt = news[`excerpt${lang === 'vi' ? '_vn' : ''}`] || news.excerpt;
        const content = news[`content${lang === 'vi' ? '_vn' : ''}`] || news.content;
        const category = news.category || this.languageManager.getTranslation('general-category');
        const imageUrl = news.image_url || 'images/default-news.jpg';
        const date = this.formatDate(news.created_at);

        container.innerHTML = `
            <section class="breadcrumb-section">
                <div class="container">
                    <nav class="breadcrumb-nav">
                        <a href="index.php" data-lang-key="nav-home">Startseite</a>
                        <i class="fas fa-chevron-right"></i>
                        <a href="news.php" data-lang-key="nav-news">News</a>
                        <i class="fas fa-chevron-right"></i>
                        <span data-lang-key="current-news-title">${title}</span>
                    </nav>
                </div>
            </section>

            <section class="news-detail-section">
                <div class="news-detail-container container">
                    <div class="news-detail-main">
                        <article class="news-article">
                            <header class="article-header">
                                <div class="article-meta">
                                    <span class="article-category">${category}</span>
                                    <span class="article-date"><i class="fas fa-calendar-alt"></i> ${date.full}</span>
                                    <span class="article-views"><i class="fas fa-eye"></i> ${news.view_count || 0} ${this.languageManager.getTranslation('views')}</span>
                                </div>
                                <h1 class="article-title">${title}</h1>
                                <p class="article-excerpt">${excerpt}</p>
                            </header>
                            <figure class="article-image">
                                <img src="${imageUrl}" alt="${title}">
                            </figure>
                            <div class="article-content">
                                ${content}
                            </div>
                            <footer class="article-footer">
                                <div class="article-tags">
                                    <span class="tag">${category}</span>
                                    ${news.featured == 1 ? `<span class="tag featured">${this.languageManager.getTranslation('news-featured')}</span>` : ''}
                                </div>
                                <div class="article-share">
                                    <span data-lang-key="share-this-article">Teilen:</span>
                                    <a href="https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(window.location.href)}" target="_blank" class="share-link facebook"><i class="fab fa-facebook-f"></i></a>
                                    <a href="https://twitter.com/intent/tweet?url=${encodeURIComponent(window.location.href)}&text=${encodeURIComponent(title)}" target="_blank" class="share-link twitter"><i class="fab fa-twitter"></i></a>
                                    <a href="https://www.linkedin.com/shareArticle?mini=true&url=${encodeURIComponent(window.location.href)}&title=${encodeURIComponent(title)}" target="_blank" class="share-link linkedin"><i class="fab fa-linkedin-in"></i></a>
                                </div>
                            </footer>
                        </article>
                    </div>

                    <aside class="news-sidebar">
                        <div class="sidebar-widget">
                            <h3 class="widget-title" data-lang-key="related-news-title">Ähnliche Artikel</h3>
                            <div class="related-news-list">
                                <!-- Related news will be loaded here -->
                            </div>
                        </div>
                        <div class="sidebar-widget cta-widget">
                            <h3 data-lang-key="cta-title">Bereit für den nächsten Schritt?</h3>
                            <p data-lang-key="cta-description">Kontaktieren Sie uns noch heute, um Ihre Möglichkeiten zu besprechen und Ihre Zukunft zu gestalten.</p>
                            <a href="contact.php" class="btn btn-primary" data-lang-key="cta-btn-contact">Kontakt aufnehmen</a>
                        </div>
                    </aside>
                </div>
            </section>
        `;
        // Load related news after rendering the main article
        this.loadRelatedNews(news.id, news.category, container.querySelector('.related-news-list'), 3);
    }

    async loadRelatedNews(currentNewsId, category, container, limit = 3) {
        const data = await this.fetchNews('related', { id: currentNewsId, category: category, limit: limit });
        if (data.success && data.data.length > 0) {
            container.innerHTML = data.data.map(article => {
                const lang = this.languageManager.currentLang;
                const title = article[`title${lang === 'vi' ? '_vn' : ''}`] || article.title;
                const excerpt = article[`excerpt${lang === 'vi' ? '_vn' : ''}`] || article.excerpt || article.content.substring(0, 80);
                const date = this.formatDate(article.created_at);
                const imageUrl = article.image_url || 'images/default-news.jpg';

                return `
                    <div class="related-news-item">
                        <div class="related-news-image">
                            <img src="${imageUrl}" alt="${title}">
                        </div>
                        <div class="related-news-content">
                            <h4><a href="news-detail.php?id=${article.id}">${title}</a></h4>
                            <p>${excerpt}...</p>
                            <span class="related-news-meta">${date.full}</span>
                        </div>
                    </div>
                `;
            }).join('');
        } else {
            container.innerHTML = `<p>${this.languageManager.getTranslation('no-related-news')}</p>`;
        }
    }

    formatDate(dateString) {
        const date = new Date(dateString);
        const months = [
            this.languageManager.getTranslation('month-jan'),
            this.languageManager.getTranslation('month-feb'),
            this.languageManager.getTranslation('month-mar'),
            this.languageManager.getTranslation('month-apr'),
            this.languageManager.getTranslation('month-may'),
            this.languageManager.getTranslation('month-jun'),
            this.languageManager.getTranslation('month-jul'),
            this.languageManager.getTranslation('month-aug'),
            this.languageManager.getTranslation('month-sep'),
            this.languageManager.getTranslation('month-oct'),
            this.languageManager.getTranslation('month-nov'),
            this.languageManager.getTranslation('month-dec')
        ];
        
        return {
            day: date.getDate().toString().padStart(2, '0'),
            month: months[date.getMonth()],
            full: date.toLocaleDateString(this.languageManager.currentLang === 'de' ? 'de-DE' : 'vi-VN')
        };
    }

    showNoNewsMessage(container, message = 'Keine News verfügbar.') {
        if (!container) return;
        
        container.innerHTML = `
            <div class="no-results">
                <i class="fas fa-newspaper"></i>
                <h3>${message}</h3>
                <p>${this.languageManager.getTranslation('check-back-later')}</p>
            </div>
        `;
    }
}

// Initialize News Manager
const newsManager = new NewsManager();

// Auto-initialize for featured news on homepage
document.addEventListener('DOMContentLoaded', function() {
    // Load featured news on homepage
    const featuredNewsContainer = document.querySelector('.latest-news .news-grid');
    if (featuredNewsContainer) {
        newsManager.loadFeaturedNews(featuredNewsContainer, 3);
    }
    
    // Load all news on news page
    const allNewsContainer = document.querySelector('#news-container');
    if (allNewsContainer) {
        newsManager.loadLatestNews(allNewsContainer, 12);
    }

    // Load single news on news detail page
    const newsDetailContainer = document.getElementById('news-detail-container');
    if (newsDetailContainer) {
        const urlParams = new URLSearchParams(window.location.search);
        const newsId = urlParams.get('id');
        if (newsId) {
            newsManager.loadSingleNews(newsId, newsDetailContainer);
        } else {
            newsManager.showNoNewsMessage(newsDetailContainer, newsManager.languageManager.getTranslation('news-id-missing'));
        }
    }
});

// Export for global use
window.NewsManager = NewsManager;
window.newsManager = newsManager;