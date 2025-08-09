// Language Management and Translations

class LanguageManager {
    constructor() {
        this.currentLang = this.getPreferredLanguage();
        this.translations = {
            de: {
                'nav-home': 'Startseite',
                'nav-about': 'Über uns',
                'nav-services': 'Dienstleistungen',
                'nav-jobs': 'Jobs',
                'nav-news': 'News',
                'nav-contact': 'Kontakt',
                'nav-services-personalvermittlung': 'Personalvermittlung',
                'nav-services-sprachkurse': 'Sprachkurse',
                'nav-services-relocation': 'Relocation',
                'nav-services-coaching': 'Coaching',
                'nav-services-it': 'IT-Dienstleistungen',
                'nav-services-geschaefte': 'Geschäftsberatung',
                'hero-badge': 'Ihr Partner für Fachkräfte',
                'hero-title': 'Vietnamesische Fachkräfte für Deutschland',
                'hero-description': 'Wir vermitteln qualifizierte Auszubildende und Fachkräfte aus Vietnam an deutsche Unternehmen. Gemeinsam gestalten wir Ihre Zukunft.',
                'hero-btn-jobs': 'Jobs entdecken',
                'hero-btn-contact': 'Kontakt aufnehmen',
                'hero-scroll-text': 'Mehr erfahren',
                'stats-title': 'DEVI in Zahlen',
                'stat-years': 'Jahre Erfahrung',
                'stat-placements': 'Erfolgreiche Vermittlungen',
                'stat-partners': 'Zufriedene Partner',
                'stat-countries': 'Länder abgedeckt',
                'about-section-badge': 'Über DEVI',
                'about-section-title': 'Wir sind Ihr Brückenbauer nach Deutschland',
                'about-section-subtitle': 'DEVI Career Solutions GmbH ist Ihr zuverlässiger Partner für die Vermittlung vietnamesischer Talente.',
                'about-feature-1-title': 'Expertise & Erfahrung',
                'about-feature-1-description': 'Jahrelange Erfahrung in der internationalen Personalvermittlung.',
                'about-feature-2-title': 'Individuelle Betreuung',
                'about-feature-2-description': 'Persönliche Beratung für Unternehmen und Kandidaten.',
                'about-feature-3-title': 'Umfassendes Netzwerk',
                'about-feature-3-description': 'Breites Netzwerk in Vietnam und Deutschland.',
                'about-feature-4-title': 'Nachhaltige Integration',
                'about-feature-4-description': 'Unterstützung bei der Integration in Deutschland.',
                'services-section-badge': 'Unsere Dienstleistungen',
                'services-section-title': 'Maßgeschneiderte Lösungen für Ihre Bedürfnisse',
                'services-section-subtitle': 'Wir bieten ein breites Spektrum an Dienstleistungen, um Unternehmen und Fachkräfte zusammenzubringen.',
                'service-card-1-title': 'Personalvermittlung',
                'service-card-1-description': 'Finden Sie qualifizierte Fachkräfte aus Vietnam für Ihr Unternehmen.',
                'service-card-1-link': 'Mehr erfahren',
                'service-card-2-title': 'Sprachkurse & Vorbereitung',
                'service-card-2-description': 'Intensive Deutschkurse und kulturelle Vorbereitung für Kandidaten.',
                'service-card-2-link': 'Mehr erfahren',
                'service-card-3-title': 'Relocation & Integration',
                'service-card-3-description': 'Umfassende Unterstützung beim Umzug und der Integration in Deutschland.',
                'service-card-3-link': 'Mehr erfahren',
                'featured-jobs-title': 'Aktuelle Stellenangebote',
                'featured-jobs-subtitle': 'Entdecken Sie unsere neuesten Jobangebote für vietnamesische Fachkräfte in Deutschland.',
                'latest-news-title': 'Aktuelle News & Artikel',
                'latest-news-subtitle': 'Bleiben Sie auf dem Laufenden mit den neuesten Nachrichten und Entwicklungen.',
                'cta-title': 'Bereit für den nächsten Schritt?',
                'cta-description': 'Kontaktieren Sie uns noch heute, um Ihre Möglichkeiten zu besprechen und Ihre Zukunft zu gestalten.',
                'cta-btn-jobs': 'Jobs entdecken',
                'cta-btn-contact': 'Kontakt aufnehmen',
                'footer-tagline': 'Ihr Partner für vietnamesische Fachkräfte in Deutschland',
                'footer-about-us': 'Über uns',
                'footer-about-us-text': 'DEVI Career Solutions GmbH ist ein führender Personaldienstleister, der sich auf die Vermittlung vietnamesischer Fachkräfte nach Deutschland spezialisiert hat.',
                'footer-quick-links': 'Schnell-Links',
                'footer-link-home': 'Startseite',
                'footer-link-services': 'Dienstleistungen',
                'footer-link-jobs': 'Jobs',
                'footer-link-news': 'News',
                'footer-link-contact': 'Kontakt',
                'footer-contact-info': 'Kontaktinformationen',
                'footer-address': 'Chemnitzer Str. 200, 12621 Berlin, Deutschland',
                'footer-newsletter-title': 'Newsletter abonnieren',
                'footer-newsletter-description': 'Erhalten Sie die neuesten Updates und Jobangebote direkt in Ihr Postfach.',
                'footer-newsletter-placeholder': 'Ihre E-Mail-Adresse',
                'footer-newsletter-btn': 'Abonnieren',
                'footer-newsletter-feature-1': 'Exklusive Jobangebote',
                'footer-newsletter-feature-2': 'Markt-Insights',
                'footer-newsletter-feature-3': 'Kostenlos & jederzeit kündbar',
                'footer-copyright': '© 2025 DEVI Career Solutions GmbH. Alle Rechte vorbehalten.',
                'footer-legal-imprint': 'Impressum',
                'footer-legal-privacy': 'Datenschutz',
                'footer-legal-terms': 'AGB',
                'cookie-consent-title': 'Cookie-Einstellungen',
                'cookie-consent-description': 'Wir verwenden Cookies, um die Funktionalität unserer Website zu gewährleisten und die Benutzererfahrung zu verbessern.',
                'cookie-consent-accept-all': 'Alle akzeptieren',
                'cookie-consent-accept-necessary': 'Nur notwendige akzeptieren',
                'cookie-consent-settings': 'Einstellungen',
                'cookie-settings-modal-title': 'Cookie-Einstellungen',
                'cookie-settings-necessary-title': 'Notwendige Cookies',
                'cookie-settings-necessary-description': 'Diese Cookies sind für den Betrieb der Website unerlässlich und können nicht deaktiviert werden.',
                'cookie-settings-analytics-title': 'Analyse-Cookies',
                'cookie-settings-analytics-description': 'Diese Cookies helfen uns zu verstehen, wie Besucher mit unserer Website interagieren.',
                'cookie-settings-marketing-title': 'Marketing-Cookies',
                'cookie-settings-marketing-description': 'Diese Cookies werden verwendet, um relevante Werbung anzuzeigen.',
                'cookie-settings-save': 'Einstellungen speichern',
                'cookie-settings-cancel': 'Abbrechen',
                // Job-specific translations
                'job-status-active': 'Aktiv',
                'job-status-closed': 'Geschlossen',
                'job-featured': 'Hervorgehoben',
                'view-details': 'Details ansehen',
                'no-featured-jobs': 'Keine hervorgehobenen Jobs verfügbar.',
                'no-jobs-found': 'Keine Jobs gefunden, die Ihren Kriterien entsprechen.',
                'job-not-found': 'Job nicht gefunden.',
                'job-id-missing': 'Job-ID fehlt.',
                'try-different-search': 'Bitte versuchen Sie eine andere Suche oder passen Sie die Filter an.',
                'job-description-title': 'Jobbeschreibung',
                'job-requirements-title': 'Anforderungen',
                'job-benefits-title': 'Vorteile',
                'apply-now': 'Jetzt bewerben',
                'apply-for-job': 'Für diesen Job bewerben',
                'company-info-title': 'Unternehmensinformationen',
                'visit-company-website': 'Website besuchen',
                'similar-jobs-title': 'Ähnliche Jobs',
                'example-job-title': 'Beispiel Jobtitel',
                'example-company': 'Beispiel Unternehmen',
                'example-location': 'Beispiel Ort',
                'example-job-title-2': 'Beispiel Jobtitel 2',
                'example-company-2': 'Beispiel Unternehmen 2',
                'example-location-2': 'Beispiel Ort 2',
                'search-jobs-placeholder': 'Stellentitel, Unternehmen, Stichwort...',
                'location-filter-placeholder': 'Ort',
                'search-button': 'Suchen',
                'clear-filters': 'Filter löschen',
                'total-jobs-found': 'Jobs gefunden',
                'list-view': 'Listenansicht',
                'grid-view': 'Rasteransicht',
                'not-specified': 'Nicht angegeben',
                // News-specific translations
                'no-news-available': 'Keine News verfügbar.',
                'news-not-found': 'News-Artikel nicht gefunden.',
                'news-id-missing': 'News-ID fehlt.',
                'general-category': 'Allgemein',
                'read-more': 'Weiterlesen',
                'views': 'Aufrufe',
                'news-featured': 'Hervorgehoben',
                'share-this-article': 'Teilen:',
                'related-news-title': 'Ähnliche Artikel',
                'no-related-news': 'Keine ähnlichen Artikel gefunden.',
                'check-back-later': 'Bitte schauen Sie später noch einmal vorbei.',
                'current-news-title': 'Aktueller News-Artikel', // Placeholder for dynamic title
                // Months for date formatting
                'month-jan': 'Jan', 'month-feb': 'Feb', 'month-mar': 'Mär', 'month-apr': 'Apr', 'month-may': 'Mai', 'month-jun': 'Jun',
                'month-jul': 'Jul', 'month-aug': 'Aug', 'month-sep': 'Sep', 'month-oct': 'Okt', 'month-nov': 'Nov', 'month-dec': 'Dez',
            },
            vi: {
                'nav-home': 'Trang chủ',
                'nav-about': 'Về chúng tôi',
                'nav-services': 'Dịch vụ',
                'nav-jobs': 'Việc làm',
                'nav-news': 'Tin tức',
                'nav-contact': 'Liên hệ',
                'nav-services-personalvermittlung': 'Giới thiệu nhân sự',
                'nav-services-sprachkurse': 'Khóa học tiếng Đức',
                'nav-services-relocation': 'Hỗ trợ định cư',
                'nav-services-coaching': 'Tư vấn nghề nghiệp',
                'nav-services-it': 'Dịch vụ IT',
                'nav-services-geschaefte': 'Tư vấn kinh doanh',
                'hero-badge': 'Đối tác của bạn về nhân lực',
                'hero-title': 'Nhân lực Việt Nam cho Đức',
                'hero-description': 'Chúng tôi kết nối học viên và chuyên gia có trình độ từ Việt Nam với các công ty Đức. Cùng nhau, chúng ta xây dựng tương lai của bạn.',
                'hero-btn-jobs': 'Tìm việc làm',
                'hero-btn-contact': 'Liên hệ ngay',
                'hero-scroll-text': 'Tìm hiểu thêm',
                'stats-title': 'DEVI qua những con số',
                'stat-years': 'Năm kinh nghiệm',
                'stat-placements': 'Vị trí thành công',
                'stat-partners': 'Đối tác hài lòng',
                'stat-countries': 'Quốc gia được hỗ trợ',
                'about-section-badge': 'Về DEVI',
                'about-section-title': 'Chúng tôi là cầu nối của bạn đến Đức',
                'about-section-subtitle': 'DEVI Career Solutions GmbH là đối tác đáng tin cậy của bạn trong việc giới thiệu nhân tài Việt Nam.',
                'about-feature-1-title': 'Chuyên môn & Kinh nghiệm',
                'about-feature-1-description': 'Nhiều năm kinh nghiệm trong lĩnh vực giới thiệu nhân sự quốc tế.',
                'about-feature-2-title': 'Hỗ trợ cá nhân',
                'about-feature-2-description': 'Tư vấn cá nhân cho doanh nghiệp và ứng viên.',
                'about-feature-3-title': 'Mạng lưới rộng khắp',
                'about-feature-3-description': 'Mạng lưới rộng lớn tại Việt Nam và Đức.',
                'about-feature-4-title': 'Hội nhập bền vững',
                'about-feature-4-description': 'Hỗ trợ hội nhập tại Đức.',
                'services-section-badge': 'Dịch vụ của chúng tôi',
                'services-section-title': 'Giải pháp phù hợp với nhu cầu của bạn',
                'services-section-subtitle': 'Chúng tôi cung cấp nhiều loại dịch vụ để kết nối doanh nghiệp và chuyên gia.',
                'service-card-1-title': 'Giới thiệu nhân sự',
                'service-card-1-description': 'Tìm kiếm chuyên gia có trình độ từ Việt Nam cho công ty của bạn.',
                'service-card-1-link': 'Tìm hiểu thêm',
                'service-card-2-title': 'Khóa học tiếng Đức & Chuẩn bị',
                'service-card-2-description': 'Các khóa học tiếng Đức chuyên sâu và chuẩn bị văn hóa cho ứng viên.',
                'service-card-2-link': 'Tìm hiểu thêm',
                'service-card-3-title': 'Hỗ trợ định cư & Hội nhập',
                'service-card-3-description': 'Hỗ trợ toàn diện trong việc di chuyển và hội nhập tại Đức.',
                'service-card-3-link': 'Tìm hiểu thêm',
                'featured-jobs-title': 'Cơ hội việc làm nổi bật',
                'featured-jobs-subtitle': 'Khám phá các cơ hội việc làm mới nhất của chúng tôi dành cho chuyên gia Việt Nam tại Đức.',
                'latest-news-title': 'Tin tức & Bài viết mới nhất',
                'latest-news-subtitle': 'Luôn cập nhật những tin tức và phát triển mới nhất.',
                'cta-title': 'Sẵn sàng cho bước tiếp theo?',
                'cta-description': 'Liên hệ với chúng tôi ngay hôm nay để thảo luận về các lựa chọn của bạn và định hình tương lai của bạn.',
                'cta-btn-jobs': 'Tìm việc làm',
                'cta-btn-contact': 'Liên hệ ngay',
                'footer-tagline': 'Đối tác của bạn về nhân lực Việt Nam tại Đức',
                'footer-about-us': 'Về chúng tôi',
                'footer-about-us-text': 'DEVI Career Solutions GmbH là nhà cung cấp dịch vụ nhân sự hàng đầu, chuyên giới thiệu chuyên gia Việt Nam đến Đức.',
                'footer-quick-links': 'Liên kết nhanh',
                'footer-link-home': 'Trang chủ',
                'footer-link-services': 'Dịch vụ',
                'footer-link-jobs': 'Việc làm',
                'footer-link-news': 'Tin tức',
                'footer-link-contact': 'Liên hệ',
                'footer-contact-info': 'Thông tin liên hệ',
                'footer-address': 'Chemnitzer Str. 200, 12621 Berlin, Đức',
                'footer-newsletter-title': 'Đăng ký nhận bản tin',
                'footer-newsletter-description': 'Nhận các cập nhật và cơ hội việc làm mới nhất trực tiếp vào hộp thư của bạn.',
                'footer-newsletter-placeholder': 'Địa chỉ email của bạn',
                'footer-newsletter-btn': 'Đăng ký',
                'footer-newsletter-feature-1': 'Cơ hội việc làm độc quyền',
                'footer-newsletter-feature-2': 'Thông tin thị trường',
                'footer-newsletter-feature-3': 'Miễn phí & có thể hủy bất cứ lúc nào',
                'footer-copyright': '© 2025 DEVI Career Solutions GmbH. Mọi quyền được bảo lưu.',
                'footer-legal-imprint': 'Thông tin pháp lý',
                'footer-legal-privacy': 'Chính sách bảo mật',
                'footer-legal-terms': 'Điều khoản & Điều kiện',
                'cookie-consent-title': 'Cài đặt Cookie',
                'cookie-consent-description': 'Chúng tôi sử dụng cookie để đảm bảo chức năng của trang web và cải thiện trải nghiệm người dùng.',
                'cookie-consent-accept-all': 'Chấp nhận tất cả',
                'cookie-consent-accept-necessary': 'Chỉ chấp nhận cần thiết',
                'cookie-consent-settings': 'Cài đặt',
                'cookie-settings-modal-title': 'Cài đặt Cookie',
                'cookie-settings-necessary-title': 'Cookie cần thiết',
                'cookie-settings-necessary-description': 'Những cookie này rất cần thiết cho hoạt động của trang web và không thể tắt.',
                'cookie-settings-analytics-title': 'Cookie phân tích',
                'cookie-settings-analytics-description': 'Những cookie này giúp chúng tôi hiểu cách khách truy cập tương tác với trang web của chúng tôi.',
                'cookie-settings-marketing-title': 'Cookie tiếp thị',
                'cookie-settings-marketing-description': 'Những cookie này được sử dụng để hiển thị quảng cáo có liên quan.',
                'cookie-settings-save': 'Lưu cài đặt',
                'cookie-settings-cancel': 'Hủy bỏ',
                // Job-specific translations
                'job-status-active': 'Đang tuyển',
                'job-status-closed': 'Đã đóng',
                'job-featured': 'Nổi bật',
                'view-details': 'Xem chi tiết',
                'no-featured-jobs': 'Không có việc làm nổi bật nào.',
                'no-jobs-found': 'Không tìm thấy việc làm nào phù hợp với tiêu chí của bạn.',
                'job-not-found': 'Không tìm thấy việc làm.',
                'job-id-missing': 'Thiếu ID việc làm.',
                'try-different-search': 'Vui lòng thử tìm kiếm khác hoặc điều chỉnh bộ lọc.',
                'job-description-title': 'Mô tả công việc',
                'job-requirements-title': 'Yêu cầu',
                'job-benefits-title': 'Quyền lợi',
                'apply-now': 'Ứng tuyển ngay',
                'apply-for-job': 'Ứng tuyển cho vị trí này',
                'company-info-title': 'Thông tin công ty',
                'visit-company-website': 'Truy cập trang web công ty',
                'similar-jobs-title': 'Việc làm tương tự',
                'example-job-title': 'Tiêu đề việc làm mẫu',
                'example-company': 'Công ty mẫu',
                'example-location': 'Địa điểm mẫu',
                'example-job-title-2': 'Tiêu đề việc làm mẫu 2',
                'example-company-2': 'Công ty mẫu 2',
                'example-location-2': 'Địa điểm mẫu 2',
                'search-jobs-placeholder': 'Chức danh, công ty, từ khóa...',
                'location-filter-placeholder': 'Địa điểm',
                'search-button': 'Tìm kiếm',
                'clear-filters': 'Xóa bộ lọc',
                'total-jobs-found': 'Việc làm được tìm thấy',
                'list-view': 'Chế độ danh sách',
                'grid-view': 'Chế độ lưới',
                'not-specified': 'Không xác định',
                // News-specific translations
                'no-news-available': 'Không có tin tức nào.',
                'news-not-found': 'Không tìm thấy bài viết tin tức.',
                'news-id-missing': 'Thiếu ID tin tức.',
                'general-category': 'Chung',
                'read-more': 'Đọc thêm',
                'views': 'Lượt xem',
                'news-featured': 'Nổi bật',
                'share-this-article': 'Chia sẻ:',
                'related-news-title': 'Bài viết liên quan',
                'no-related-news': 'Không tìm thấy bài viết liên quan.',
                'check-back-later': 'Vui lòng kiểm tra lại sau.',
                'current-news-title': 'Bài viết tin tức hiện tại', // Placeholder for dynamic title
                // Months for date formatting
                'month-jan': 'Thg 1', 'month-feb': 'Thg 2', 'month-mar': 'Thg 3', 'month-apr': 'Thg 4', 'month-may': 'Thg 5', 'month-jun': 'Thg 6',
                'month-jul': 'Thg 7', 'month-aug': 'Thg 8', 'month-sep': 'Thg 9', 'month-oct': 'Thg 10', 'month-nov': 'Thg 11', 'month-dec': 'Thg 12',
            }
        };
        this.init();
    }

    init() {
        this.applyTranslations();
        this.setupLanguageToggle();
    }

    getPreferredLanguage() {
        if (typeof localStorage !== 'undefined' && localStorage.getItem('devi_lang')) {
            return localStorage.getItem('devi_lang');
        }
        // Default to German if no preference is set
        return 'de';
    }

    setPreferredLanguage(lang) {
        if (typeof localStorage !== 'undefined') {
            localStorage.setItem('devi_lang', lang);
        }
        this.currentLang = lang;
        this.applyTranslations();
        // Update URL if needed, but for now, just update content
        // window.location.hash = `#${lang}`; // Optional: update URL hash
    }

    getTranslation(key) {
        return this.translations[this.currentLang][key] || this.translations['de'][key] || `[${key}]`;
    }

    applyTranslations() {
        document.documentElement.lang = this.currentLang; // Set HTML lang attribute

        document.querySelectorAll('[data-lang-key]').forEach(element => {
            const key = element.getAttribute('data-lang-key');
            const translation = this.getTranslation(key);

            // Handle different element types
            if (element.tagName === 'INPUT' || element.tagName === 'TEXTAREA') {
                if (element.placeholder) {
                    element.placeholder = translation;
                } else {
                    element.value = translation;
                }
            } else if (element.tagName === 'IMG') {
                element.alt = translation;
            } else {
                element.textContent = translation;
            }
        });

        // Update language toggle button text
        const langToggle = document.getElementById('language-toggle-button');
        if (langToggle) {
            langToggle.textContent = this.currentLang === 'de' ? 'VI' : 'DE';
        }
        const mobileLangToggle = document.getElementById('mobile-language-toggle');
        if (mobileLangToggle) {
            mobileLangToggle.textContent = this.currentLang === 'de' ? 'VI' : 'DE';
        }
        
        // Re-render dynamic content if managers exist
        if (window.newsManager) {
            const allNewsContainer = document.querySelector('#news-container');
            if (allNewsContainer) {
                window.newsManager.loadLatestNews(allNewsContainer, 12);
            }
            const featuredNewsContainer = document.querySelector('.latest-news .news-grid');
            if (featuredNewsContainer) {
                window.newsManager.loadFeaturedNews(featuredNewsContainer, 3);
            }
            // For news-detail page
            const newsDetailContainer = document.getElementById('news-detail-container');
            if (newsDetailContainer) {
                const urlParams = new URLSearchParams(window.location.search);
                const newsId = urlParams.get('id');
                if (newsId) {
                    window.newsManager.loadSingleNews(newsId, newsDetailContainer);
                }
            }
        }

        if (window.jobManager) {
            const allJobsContainer = document.querySelector('#jobs-grid');
            if (allJobsContainer) {
                window.jobManager.loadAllJobs(allJobsContainer, 1, window.jobManager.currentSearchTerm, window.jobManager.currentLocation);
            }
            const featuredJobsContainer = document.querySelector('.featured-jobs .jobs-grid');
            if (featuredJobsContainer) {
                window.jobManager.loadFeaturedJobs(featuredJobsContainer, 3);
            }
            // For job-detail page
            const jobDetailContainer = document.getElementById('job-detail-container');
            if (jobDetailContainer) {
                const urlParams = new URLSearchParams(window.location.search);
                const jobId = urlParams.get('id');
                if (jobId) {
                    window.jobManager.loadSingleJob(jobId, jobDetailContainer);
                }
            }
        }
    }

    setupLanguageToggle() {
        const langToggle = document.getElementById('language-toggle-button');
        if (langToggle) {
            langToggle.addEventListener('click', () => {
                const newLang = this.currentLang === 'de' ? 'vi' : 'de';
                this.setPreferredLanguage(newLang);
            });
        }

        const mobileLangToggle = document.getElementById('mobile-language-toggle');
        if (mobileLangToggle) {
            mobileLangToggle.addEventListener('click', () => {
                const newLang = this.currentLang === 'de' ? 'vi' : 'de';
                this.setPreferredLanguage(newLang);
                // Close mobile menu after language change
                const mobileMenu = document.getElementById('mobile-menu');
                const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
                if (mobileMenu && mobileMenuToggle) {
                    mobileMenu.classList.remove('active');
                    mobileMenuToggle.classList.remove('active');
                    document.body.style.overflow = '';
                }
            });
        }
    }
}

// Export for global use
window.LanguageManager = LanguageManager;