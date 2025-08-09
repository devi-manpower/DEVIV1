// News Integration JavaScript
class NewsManager {
    constructor() {
        this.apiBase = '/api/news.php';
        this.currentPage = 1;
        this.currentCategory = null;
        this.isLoading = false;
    }

    async fetchNews(action = 'list', params = {}) {
        try {
            const url = new URL(this.apiBase, window.location.origin);
            url.searchParams.set('action', action);
            
            Object.keys(params).forEach(key => {
                url.searchParams.set(key, params[key]);
            });

            const response = await fetch(url);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const data = await response.json();
            return data;
        } catch (error) {
            console.error('Error fetching news:', error);
            return { success: false, error: error.message };
        }
    }

    async loadFeaturedNews(container, limit = 3) {
        const data = await this.fetchNews('featured', { limit });
        
        if (data.success && data.data.length > 0) {
            this.renderNewsGrid(container, data.data, 'featured');
        } else {
            this.showNoNewsMessage(container);
        }
    }

    async loadLatestNews(container, limit = 6) {
        const data = await this.fetchNews('latest', { limit });
        
        if (data.success && data.data.length > 0) {
            this.renderNewsGrid(container, data.data, 'latest');
        } else {
            this.showNoNewsMessage(container);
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
        
        const date = this.formatDate(article.created_at);
        const imageUrl = article.image_url || 'images/default-news.jpg';
        const category = article.category || 'Allgemein';
        
        card.innerHTML = `
            <div class="news-image">
                <img src="${imageUrl}" alt="${article.title}" loading="lazy">
                <div class="news-date">
                    <span class="day">${date.day}</span>
                    <span class="month">${date.month}</span>
                </div>
            </div>
            <div class="news-content">
                <div class="news-category">${category}</div>
                <h3>${article.title}</h3>
                <p>${article.excerpt || article.content.substring(0, 120)}...</p>
                <a href="news-detail.php?id=${article.id}" class="news-link">
                    <span>Weiterlesen</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        `;
        
        return card;
    }

    formatDate(dateString) {
        const date = new Date(dateString);
        const months = ['Jan', 'Feb', 'Mär', 'Apr', 'Mai', 'Jun', 
                       'Jul', 'Aug', 'Sep', 'Okt', 'Nov', 'Dez'];
        
        return {
            day: date.getDate().toString().padStart(2, '0'),
            month: months[date.getMonth()],
            full: date.toLocaleDateString('de-DE')
        };
    }

    showNoNewsMessage(container, message = 'Keine News verfügbar.') {
        if (!container) return;
        
        container.innerHTML = `
            <div class="no-news-message">
                <i class="fas fa-newspaper"></i>
                <p>${message}</p>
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
});

// Export for global use
window.NewsManager = NewsManager;
window.newsManager = newsManager; 