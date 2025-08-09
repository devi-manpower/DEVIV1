<?php
session_start();
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../includes/database.php'; // Ensure $pdo is available

// Check if user is logged in, otherwise redirect to login page
// This is a placeholder, actual authentication logic should be implemented
if (!isset($_SESSION['user_id'])) {
    // header('Location: login.php');
    // exit();
    $_SESSION['user_id'] = 1; // TEMPORARY: Set a default user for development
}

// Generate CSRF token for forms
$csrf_token = generateCsrfToken();

// Fetch initial data for sections
$pages = getPages();
// $news = getNews(); // No longer needed for initial render, JS will fetch
// $jobs = getJobs(); // No longer needed for initial render, JS will fetch
// $applications = getApplications(); // No longer needed for initial render, JS will fetch
// $media = getMedia(); // No longer needed for initial render, JS will fetch
// $settings = getSettings(); // No longer needed for initial render, JS will fetch

?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DEVI CMS - Admin Dashboard</title>
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Quill.js CSS -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
</head>
<body class="admin-body">
    <div class="admin-header">
        <div class="admin-header-content">
            <div class="admin-logo">
                <h1>DEVI CMS <span>Admin Panel</span></h1>
            </div>
            <div class="admin-user">
                <span class="user-name">Hallo, Admin!</span>
                <button class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </div>
        </div>
    </div>

    <div class="admin-nav">
        <div class="admin-nav-content">
            <ul class="admin-menu">
                <li class="active"><a href="#dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="#pages"><i class="fas fa-file-alt"></i> Seiten</a></li>
                <li><a href="#news"><i class="fas fa-newspaper"></i> News</a></li>
                <li><a href="#jobs"><i class="fas fa-briefcase"></i> Jobs</a></li>
                <li><a href="#applications"><i class="fas fa-users"></i> Bewerbungen</a></li>
                <li><a href="#media"><i class="fas fa-images"></i> Medien</a></li>
                <li><a href="#settings"><i class="fas fa-cog"></i> Einstellungen</a></li>
            </ul>
        </div>
    </div>

    <main class="admin-main">
        <!-- Dashboard Section -->
        <section id="dashboard" class="admin-section active">
            <div class="section-header">
                <div>
                    <h2>Dashboard Übersicht</h2>
                    <p>Willkommen im DEVI CMS Admin Panel. Hier finden Sie eine Zusammenfassung Ihrer Website-Daten.</p>
                </div>
                <div class="section-actions">
                    <button class="btn btn-primary quick-action" href="#pages"><i class="fas fa-plus"></i> Neue Seite</button>
                    <button class="btn btn-secondary quick-action" href="#news"><i class="fas fa-plus"></i> Neuer News-Artikel</button>
                </div>
            </div>

            <div class="dashboard-stats">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-file-alt"></i></div>
                    <div class="stat-content">
                        <h3 data-stat="pages">0</h3>
                        <p>Seiten</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-newspaper"></i></div>
                    <div class="stat-content">
                        <h3 data-stat="news">0</h3>
                        <p>News-Artikel</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-briefcase"></i></div>
                    <div class="stat-content">
                        <h3 data-stat="jobs">0</h3>
                        <p>Offene Jobs</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                    <div class="stat-content">
                        <h3 data-stat="applications">0</h3>
                        <p>Neue Bewerbungen</p>
                    </div>
                </div>
            </div>

            <div class="dashboard-content">
                <div class="quick-actions">
                    <h3>Schnellzugriff</h3>
                    <div class="action-buttons">
                        <button class="btn btn-primary quick-action" href="#pages"><i class="fas fa-plus"></i> Neue Seite erstellen</button>
                        <button class="btn btn-secondary quick-action" href="#news"><i class="fas fa-plus"></i> News-Artikel verfassen</button>
                        <button class="btn btn-info quick-action" href="#jobs"><i class="fas fa-plus"></i> Neuen Job posten</button>
                        <button class="btn btn-success quick-action" href="#applications"><i class="fas fa-eye"></i> Bewerbungen ansehen</button>
                    </div>
                </div>
                <div class="recent-activity">
                    <h3>Letzte Aktivitäten</h3>
                    <div class="activity-list">
                        <!-- Activities will be loaded here by JS -->
                    </div>
                </div>
            </div>
        </section>

        <!-- Pages Section -->
        <section id="pages" class="admin-section">
            <div class="section-header">
                <div>
                    <h2>Seitenverwaltung</h2>
                    <p>Verwalten Sie alle Inhalte Ihrer Website-Seiten.</p>
                </div>
                <div class="section-actions">
                    <button class="btn btn-primary" onclick="showPageEditor()"><i class="fas fa-plus"></i> Neue Seite</button>
                </div>
            </div>
            <div class="content-list">
                <div class="list-header">
                    <h3>Alle Seiten</h3>
                </div>
                <div class="list-content">
                    <!-- Pages will be loaded here by JS -->
                    <?php if (!empty($pages)): ?>
                        <?php foreach ($pages as $page): ?>
                            <div class="list-item">
                                <div class="item-info" onclick="editPage(<?php echo $page['id']; ?>)">
                                    <h4><?php echo htmlspecialchars($page['title']); ?></h4>
                                    <p><?php echo htmlspecialchars($page['page_id']); ?></p>
                                    <small>Zuletzt aktualisiert: <?php echo date('d.m.Y H:i', strtotime($page['updated_at'])); ?></small>
                                </div>
                                <div class="item-actions">
                                    <span class="status-badge <?php echo getStatusClass($page['status']); ?>">
                                        <?php echo getStatusText($page['status']); ?>
                                    </span>
                                    <button class="btn-delete" onclick="event.stopPropagation(); deletePage(<?php echo $page['id']; ?>, '<?php echo htmlspecialchars($page['title']); ?>')" title="Seite löschen">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-state"><p>Keine Seiten vorhanden.</p></div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- Page Editor Modal -->
        <div id="page-editor" class="modal" style="display: none;">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>Seite bearbeiten</h3>
                    <button class="modal-close">&times;</button>
                </div>
                <div class="modal-body">
                    <form id="page-form" class="editor-form">
                        <input type="hidden" name="action" value="save_page">
                        <input type="hidden" name="id" id="page_id_field">
                        <input type="hidden" name="csrf_token" id="csrf_token" value="<?php echo $csrf_token; ?>">

                        <div class="form-group">
                            <label for="page_id_field">Seiten-ID (z.B. 'home', 'about')</label>
                            <input type="text" id="page_id_field" name="page_id" required>
                        </div>

                        <div class="language-section">
                            <h4><i class="fas fa-globe"></i> Deutsche Inhalte</h4>
                            <div class="form-group">
                                <label for="page_title">Titel (Deutsch)</label>
                                <input type="text" id="page_title" name="title" required>
                            </div>
                            <div class="form-group">
                                <label for="page_content_editor">Inhalt (Deutsch)</label>
                                <div id="page_content_editor" class="quill-editor" style="height: 200px;"></div>
                                <textarea id="page_content" name="content" style="display:none;"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="page_meta_description">Meta-Beschreibung (Deutsch)</label>
                                <textarea id="page_meta_description" name="meta_description" rows="3"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="page_meta_keywords">Meta-Keywords (Deutsch)</label>
                                <input type="text" id="page_meta_keywords" name="meta_keywords">
                            </div>
                        </div>

                        <div class="language-section">
                            <h4><i class="fas fa-globe"></i> Vietnamesische Inhalte</h4>
                            <div class="form-group">
                                <label for="page_title_vn">Titel (Vietnamesisch)</label>
                                <input type="text" id="page_title_vn" name="title_vn">
                            </div>
                            <div class="form-group">
                                <label for="page_content_editor_vn">Inhalt (Vietnamesisch)</label>
                                <div id="page_content_editor_vn" class="quill-editor" style="height: 200px;"></div>
                                <textarea id="page_content_vn" name="content_vn" style="display:none;"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="page_meta_description_vn">Meta-Beschreibung (Vietnamesisch)</label>
                                <textarea id="page_meta_description_vn" name="meta_description_vn" rows="3"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="page_meta_keywords_vn">Meta-Keywords (Vietnamesisch)</label>
                                <input type="text" id="page_meta_keywords_vn" name="meta_keywords_vn">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="page_status">Status</label>
                            <select id="page_status" name="status">
                                <option value="draft">Entwurf</option>
                                <option value="active">Aktiv</option>
                                <option value="archived">Archiviert</option>
                            </select>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Speichern</button>
                            <button type="button" class="btn btn-secondary" onclick="closePageEditor()"><i class="fas fa-times"></i> Abbrechen</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- News Section -->
        <section id="news" class="admin-section">
            <div class="section-header">
                <div>
                    <h2>News-Verwaltung</h2>
                    <p>Erstellen und verwalten Sie Ihre News-Artikel und Blog-Posts.</p>
                </div>
                <div class="section-actions">
                    <button class="btn btn-primary" onclick="showNewsEditor()"><i class="fas fa-plus"></i> Neuer Artikel</button>
                </div>
            </div>
            <div class="content-list">
                <div class="list-header">
                    <h3>Alle Artikel</h3>
                </div>
                <div class="list-content">
                    <!-- News will be loaded here by JS -->
                </div>
            </div>
        </section>

        <!-- News Editor Modal -->
        <div id="news-editor" class="modal" style="display: none;">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>News-Artikel bearbeiten</h3>
                    <button class="modal-close">&times;</button>
                </div>
                <div class="modal-body">
                    <form id="news-form" class="editor-form">
                        <input type="hidden" name="action" value="save_news">
                        <input type="hidden" name="id" id="news_id">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">

                        <div class="language-tabs">
                            <button type="button" class="tab-btn active" onclick="switchLanguage('de')">Deutsch</button>
                            <button type="button" class="tab-btn" onclick="switchLanguage('vi')">Vietnamesisch</button>
                        </div>

                        <div id="news-de-content" class="language-content active">
                            <div class="form-group">
                                <label for="news_title">Titel (Deutsch)</label>
                                <input type="text" id="news_title" name="title" required>
                            </div>
                            <div class="form-group">
                                <label for="news_excerpt">Zusammenfassung (Deutsch)</label>
                                <textarea id="news_excerpt" name="excerpt" rows="3"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="news_content_editor">Inhalt (Deutsch)</label>
                                <div id="news_content_editor" class="quill-editor" style="height: 200px;"></div>
                                <textarea id="news_content" name="content" style="display:none;"></textarea>
                            </div>
                        </div>

                        <div id="news-vi-content" class="language-content" style="display: none;">
                            <div class="form-group">
                                <label for="news_title_vn">Titel (Vietnamesisch)</label>
                                <input type="text" id="news_title_vn" name="title_vn">
                            </div>
                            <div class="form-group">
                                <label for="news_excerpt_vn">Zusammenfassung (Vietnamesisch)</label>
                                <textarea id="news_excerpt_vn" name="excerpt_vn" rows="3"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="news_content_editor_vn">Inhalt (Vietnamesisch)</label>
                                <div id="news_content_editor_vn" class="quill-editor" style="height: 200px;"></div>
                                <textarea id="news_content_vn" name="content_vn" style="display:none;"></textarea>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="news_category">Kategorie</label>
                            <select id="news_category" name="category">
                                <option value="Allgemein">Allgemein</option>
                                <option value="Karriere">Karriere</option>
                                <option value="Bildung">Bildung</option>
                                <option value="Relocation">Relocation</option>
                                <option value="Partnerschaft">Partnerschaft</option>
                                <option value="Erfolg">Erfolg</option>
                                <option value="Industrie">Industrie</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="news_image_url">Bild URL</label>
                            <input type="text" id="news_image_url" name="image_url">
                        </div>
                        <div class="form-group checkbox-group">
                            <label class="checkbox-label">
                                <input type="checkbox" id="news_featured" name="featured" value="1">
                                <span>Als "Featured" markieren</span>
                            </label>
                        </div>
                        <div class="form-group">
                            <label for="news_status">Status</label>
                            <select id="news_status" name="status">
                                <option value="draft">Entwurf</option>
                                <option value="published">Veröffentlicht</option>
                                <option value="archived">Archiviert</option>
                            </select>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Speichern</button>
                            <button type="button" class="btn btn-secondary" onclick="closeNewsEditor()"><i class="fas fa-times"></i> Abbrechen</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Jobs Section -->
        <section id="jobs" class="admin-section">
            <div class="section-header">
                <div>
                    <h2>Jobs-Verwaltung</h2>
                    <p>Verwalten Sie alle Stellenangebote für Ihre Kandidaten.</p>
                </div>
                <div class="section-actions">
                    <button class="btn btn-primary" onclick="showJobEditor()"><i class="fas fa-plus"></i> Neuer Job</button>
                </div>
            </div>
            <div class="content-list">
                <div class="list-header">
                    <h3>Alle Jobs</h3>
                </div>
                <div class="list-content">
                    <!-- Jobs will be loaded here by JS -->
                </div>
            </div>
        </section>

        <!-- Job Editor Modal -->
        <div id="job-editor" class="modal" style="display: none;">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>Job bearbeiten</h3>
                    <button class="modal-close">&times;</button>
                </div>
                <div class="modal-body">
                    <form id="job-form" class="editor-form">
                        <input type="hidden" name="action" value="save_job">
                        <input type="hidden" name="id" id="job_id">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">

                        <div class="language-tabs">
                            <button type="button" class="tab-btn active" onclick="switchLanguage('de')">Deutsch</button>
                            <button type="button" class="tab-btn" onclick="switchLanguage('vi')">Vietnamesisch</button>
                        </div>

                        <div id="job-de-content" class="language-content active">
                            <div class="form-group">
                                <label for="job_title">Stellentitel (Deutsch)</label>
                                <input type="text" id="job_title" name="title" required>
                            </div>
                            <div class="form-group">
                                <label for="job_company">Unternehmen (Deutsch)</label>
                                <input type="text" id="job_company" name="company" required>
                            </div>
                            <div class="form-group">
                                <label for="job_location">Standort (Deutsch)</label>
                                <input type="text" id="job_location" name="location" required>
                            </div>
                            <div class="form-group">
                                <label for="job_salary">Gehalt (Deutsch)</label>
                                <input type="text" id="job_salary" name="salary">
                            </div>
                            <div class="form-group">
                                <label for="job_description_editor">Beschreibung (Deutsch)</label>
                                <div id="job_description_editor" class="quill-editor" style="height: 200px;"></div>
                                <textarea id="job_description" name="description" style="display:none;"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="job_requirements_editor">Anforderungen (Deutsch)</label>
                                <div id="job_requirements_editor" class="quill-editor" style="height: 150px;"></div>
                                <textarea id="job_requirements" name="requirements" style="display:none;"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="job_benefits_editor">Vorteile (Deutsch)</label>
                                <div id="job_benefits_editor" class="quill-editor" style="height: 150px;"></div>
                                <textarea id="job_benefits" name="benefits" style="display:none;"></textarea>
                            </div>
                        </div>

                        <div id="job-vi-content" class="language-content" style="display: none;">
                            <div class="form-group">
                                <label for="job_title_vn">Stellentitel (Vietnamesisch)</label>
                                <input type="text" id="job_title_vn" name="title_vn">
                            </div>
                            <div class="form-group">
                                <label for="job_company_vn">Unternehmen (Vietnamesisch)</label>
                                <input type="text" id="job_company_vn" name="company_vn">
                            </div>
                            <div class="form-group">
                                <label for="job_location_vn">Standort (Vietnamesisch)</label>
                                <input type="text" id="job_location_vn" name="location_vn">
                            </div>
                            <div class="form-group">
                                <label for="job_salary_vn">Gehalt (Vietnamesisch)</label>
                                <input type="text" id="job_salary_vn" name="salary_vn">
                            </div>
                            <div class="form-group">
                                <label for="job_description_editor_vn">Beschreibung (Vietnamesisch)</label>
                                <div id="job_description_editor_vn" class="quill-editor" style="height: 200px;"></div>
                                <textarea id="job_description_vn" name="description_vn" style="display:none;"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="job_requirements_editor_vn">Anforderungen (Vietnamesisch)</label>
                                <div id="job_requirements_editor_vn" class="quill-editor" style="height: 150px;"></div>
                                <textarea id="job_requirements_vn" name="requirements_vn" style="display:none;"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="job_benefits_editor_vn">Vorteile (Vietnamesisch)</label>
                                <div id="job_benefits_editor_vn" class="quill-editor" style="height: 150px;"></div>
                                <textarea id="job_benefits_vn" name="benefits_vn" style="display:none;"></textarea>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="job_contact_email">Kontakt E-Mail</label>
                            <input type="email" id="job_contact_email" name="contact_email">
                        </div>
                        <div class="form-group">
                            <label for="job_contact_phone">Kontakt Telefon</label>
                            <input type="text" id="job_contact_phone" name="contact_phone">
                        </div>
                        <div class="form-group">
                            <label for="job_status">Status</label>
                            <select id="job_status" name="status">
                                <option value="draft">Entwurf</option>
                                <option value="active">Aktiv</option>
                                <option value="closed">Geschlossen</option>
                            </select>
                        </div>
                        <div class="form-group checkbox-group">
                            <label class="checkbox-label">
                                <input type="checkbox" id="job_featured" name="is_featured" value="1">
                                <span>Als "Featured" markieren</span>
                            </label>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Speichern</button>
                            <button type="button" class="btn btn-secondary" onclick="closeJobEditor()"><i class="fas fa-times"></i> Abbrechen</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Applications Section -->
        <section id="applications" class="admin-section">
            <div class="section-header">
                <div>
                    <h2>Bewerbungsverwaltung</h2>
                    <p>Verwalten Sie alle eingehenden Bewerbungen.</p>
                </div>
                <div class="section-actions">
                    <select id="status-filter" onchange="filterApplications()">
                        <option value="all">Alle Status</option>
                        <option value="new">Neu</option>
                        <option value="reviewed">Überprüft</option>
                        <option value="accepted">Angenommen</option>
                        <option value="rejected">Abgelehnt</option>
                    </select>
                </div>
            </div>
            <div class="applications-container">
                <div class="applications-list">
                    <!-- Applications will be loaded here by JS -->
                </div>
            </div>
        </section>

        <!-- Media Section -->
        <section id="media" class="admin-section">
            <div class="section-header">
                <div>
                    <h2>Medienverwaltung</h2>
                    <p>Laden Sie Bilder und Dokumente hoch und verwalten Sie diese.</p>
                </div>
                <div class="section-actions">
                    <button class="btn btn-primary" onclick="document.getElementById('media_files').click()"><i class="fas fa-upload"></i> Medien hochladen</button>
                </div>
            </div>
            <div class="media-container">
                <div class="media-upload">
                    <form id="media-upload-form" class="upload-form">
                        <input type="hidden" name="action" value="upload_media">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                        <div id="upload-area" class="upload-area">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p>Dateien hierher ziehen oder klicken zum Hochladen</p>
                            <input type="file" id="media_files" name="media_files[]" multiple accept="image/*,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document">
                        </div>
                        <!-- The submit button is not strictly needed if handleFileUpload is triggered on change/drop -->
                        <!-- <button type="submit" class="btn btn-success" style="display: none;">Hochladen</button> -->
                    </form>
                </div>
                <div class="media-grid">
                    <!-- Media will be loaded here by JS -->
                </div>
            </div>
        </section>

        <!-- Settings Section -->
        <section id="settings" class="admin-section">
            <div class="section-header">
                <div>
                    <h2>Einstellungen</h2>
                    <p>Konfigurieren Sie die allgemeinen Website-Einstellungen und CMS-Optionen.</p>
                </div>
                <div class="section-actions">
                    <button type="submit" class="btn btn-primary" form="settings-form"><i class="fas fa-save"></i> Einstellungen speichern</button>
                </div>
            </div>
            <div class="settings-container">
                <form id="settings-form" class="settings-form">
                    <input type="hidden" name="action" value="save_settings">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">

                    <div class="settings-section">
                        <h3>Allgemeine Website-Einstellungen</h3>
                        <div class="form-group">
                            <label for="site_title">Website-Titel</label>
                            <input type="text" id="site_title" name="site_title">
                        </div>
                        <div class="form-group">
                            <label for="site_description">Website-Beschreibung</label>
                            <textarea id="site_description" name="site_description" rows="4"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="contact_email">Kontakt E-Mail</label>
                            <input type="email" id="contact_email" name="contact_email">
                        </div>
                        <div class="form-group">
                            <label for="contact_phone">Kontakt Telefon</label>
                            <input type="text" id="contact_phone" name="contact_phone">
                        </div>
                    </div>

                    <div class="settings-section">
                        <h3>CMS-Einstellungen</h3>
                        <div class="form-group">
                            <label for="items_per_page">Elemente pro Seite (Listen)</label>
                            <input type="number" id="items_per_page" name="items_per_page" min="5" max="100">
                        </div>
                        <div class="form-group checkbox-group">
                            <label class="checkbox-label">
                                <input type="checkbox" id="auto_save" name="auto_save" value="1">
                                <span>Auto-Save aktivieren</span>
                            </label>
                        </div>
                        <div class="form-group checkbox-group">
                            <label class="checkbox-label">
                                <input type="checkbox" id="backup_enabled" name="backup_enabled" value="1">
                                <span>Automatische Backups aktivieren</span>
                            </label>
                        </div>
                    </div>

                    <div class="settings-section">
                        <h3>E-Mail-Einstellungen (SMTP)</h3>
                        <div class="form-group">
                            <label for="smtp_host">SMTP Host</label>
                            <input type="text" id="smtp_host" name="smtp_host">
                        </div>
                        <div class="form-group">
                            <label for="smtp_port">SMTP Port</label>
                            <input type="number" id="smtp_port" name="smtp_port">
                        </div>
                        <div class="form-group checkbox-group">
                            <label class="checkbox-label">
                                <input type="checkbox" id="smtp_secure" name="smtp_secure" value="1">
                                <span>SSL/TLS (Secure) verwenden</span>
                            </label>
                        </div>
                        <div class="form-group">
                            <label for="smtp_user">SMTP Benutzername</label>
                            <input type="text" id="smtp_user" name="smtp_user">
                        </div>
                        <div class="form-group">
                            <label for="smtp_pass">SMTP Passwort</label>
                            <input type="password" id="smtp_pass" name="smtp_pass">
                        </div>
                        <div class="form-group">
                            <label for="admin_email">Admin E-Mail für Benachrichtigungen</label>
                            <input type="email" id="admin_email" name="admin_email">
                        </div>
                        <div class="form-group">
                            <button type="button" class="btn btn-info" onclick="testEmailSettings()"><i class="fas fa-paper-plane"></i> E-Mail-Einstellungen testen</button>
                            <div id="email-test-results" class="email-test-results" style="display: none;"></div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Einstellungen speichern</button>
                    </div>
                </form>
            </div>
        </section>
    </main>

    <!-- Quill.js JS -->
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    <script src="admin.js"></script>
    <script>
        // Initial load of pages when the DOM is ready
        document.addEventListener('DOMContentLoaded', function() {
            // The PHP already renders the initial list, but loadPages() will refresh it via AJAX
            // and update the dashboard stat.
            loadPages();
            loadNews(); // Load news dynamically
            loadJobs(); // Load jobs dynamically
            loadApplications(); // Load applications dynamically
            loadMedia(); // Load media dynamically
            loadSettings(); // Load settings dynamically
        });
    </script>
</body>
</html>