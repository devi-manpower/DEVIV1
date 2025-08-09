<?php include 'includes/header.php'; ?>

<main>
    <section class="jobs-hero">
        <div class="container">
            <div class="hero-content">
                <h1 data-lang-key="nav-jobs">Jobs</h1>
                <p data-lang-key="featured-jobs-subtitle">Entdecken Sie unsere neuesten Jobangebote für vietnamesische Fachkräfte in Deutschland.</p>
            </div>
        </div>
    </section>

    <section class="search-filter-section">
        <div class="container search-filter-container">
            <form id="job-search-form" class="search-filter-form">
                <div class="search-row">
                    <div class="form-group search-field">
                        <input type="text" id="search-term" placeholder="Stellentitel, Unternehmen, Stichwort..." data-lang-key="search-jobs-placeholder">
                    </div>
                    <div class="form-group filter-field">
                        <input type="text" id="location-filter" placeholder="Ort" data-lang-key="location-filter-placeholder">
                    </div>
                    <div class="search-button">
                        <button type="submit" class="btn btn-primary" data-lang-key="search-button">Suchen</button>
                    </div>
                    <div class="clear-button">
                        <button type="button" id="clear-filters" class="btn btn-secondary" data-lang-key="clear-filters">Filter löschen</button>
                    </div>
                </div>
                <!-- Active filters display (optional, can be added later) -->
                <!-- <div class="active-filters">
                    <span class="filter-tag">IT-Branche <i class="fas fa-times"></i></span>
                    <span class="filter-tag">Berlin <i class="fas fa-times"></i></span>
                    <a href="#" class="clear-all-filters">Alle Filter löschen</a>
                </div> -->
            </form>
        </div>
    </section>

    <section class="jobs-list-section">
        <div class="container">
            <div class="jobs-header">
                <h2 data-lang-key="featured-jobs-title">Alle Stellenangebote</h2>
                <p class="jobs-count"><span id="total-jobs-count">0</span> <span data-lang-key="total-jobs-found">Jobs gefunden</span></p>
                <div class="jobs-controls">
                    <div class="view-toggle">
                        <button class="view-btn active" data-view="grid" data-lang-key="grid-view"><i class="fas fa-th-large"></i> Rasteransicht</button>
                        <button class="view-btn" data-view="list" data-lang-key="list-view"><i class="fas fa-list"></i> Listenansicht</button>
                    </div>
                </div>
            </div>
            <div id="jobs-grid" class="jobs-grid">
                <!-- Job cards will be loaded dynamically by js/jobs.js -->
            </div>
            <div class="pagination">
                <!-- Pagination will be loaded dynamically by js/jobs.js -->
            </div>
        </div>
    </section>

    <section class="jobs-page-cta cta">
        <div class="container">
            <div class="cta-content">
                <h2 data-lang-key="cta-title">Bereit für den nächsten Schritt?</h2>
                <p data-lang-key="cta-description">
                    Kontaktieren Sie uns noch heute, um Ihre Möglichkeiten zu besprechen und Ihre Zukunft zu gestalten.
                </p>
                <div class="cta-buttons">
                    <a href="jobs.php" class="btn btn-primary" data-lang-key="cta-btn-jobs">Jobs entdecken</a>
                    <a href="contact.php" class="btn btn-secondary" data-lang-key="cta-btn-contact">Kontakt aufnehmen</a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>

<script type="module" src="script.js"></script>
<script src="js/jobs.js"></script>
</body>
</html>