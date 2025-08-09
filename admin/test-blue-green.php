<?php
session_start();

// Check if logged in
if (!isset($_SESSION['cms_logged_in']) || $_SESSION['cms_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

$current_user = $_SESSION['cms_user'] ?? 'Administrator';
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DEVI CMS - Blau-Grünes Theme</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="blue-green-theme.css">
</head>
<body>
    <!-- Admin Header -->
    <header class="admin-header">
        <div class="admin-header-content">
            <div class="admin-logo">
                <h1>DEVI CMS</h1>
                <span>Content Management System</span>
            </div>
            <div class="admin-user">
                <span class="user-name"><?php echo htmlspecialchars($current_user); ?></span>
                <a href="login.php?logout=1" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    Abmelden
                </a>
            </div>
        </div>
    </header>

    <!-- Admin Navigation -->
    <nav class="admin-nav">
        <div class="admin-nav-content">
            <ul class="admin-menu">
                <li class="active">
                    <a href="#dashboard">
                        <i class="fas fa-tachometer-alt"></i>
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="#pages">
                        <i class="fas fa-file-alt"></i>
                        Seiten
                    </a>
                </li>
                <li>
                    <a href="#news">
                        <i class="fas fa-newspaper"></i>
                        News
                    </a>
                </li>
                <li>
                    <a href="#jobs">
                        <i class="fas fa-briefcase"></i>
                        Jobs
                    </a>
                </li>
                <li>
                    <a href="#applications">
                        <i class="fas fa-paper-plane"></i>
                        Bewerbungen
                    </a>
                </li>
                <li>
                    <a href="#media">
                        <i class="fas fa-images"></i>
                        Medien
                    </a>
                </li>
                <li>
                    <a href="#settings">
                        <i class="fas fa-cog"></i>
                        Einstellungen
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Main Content Area -->
    <main class="admin-main">
        <!-- Dashboard Section -->
        <section id="dashboard">
            <div class="section-header">
                <h2>Dashboard</h2>
                <p>Willkommen im DEVI Content Management System</p>
            </div>

            <div class="dashboard-stats">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="stat-content">
                        <h3>5</h3>
                        <p>Seiten</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <div class="stat-content">
                        <h3>4</h3>
                        <p>News</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <div class="stat-content">
                        <h3>3</h3>
                        <p>Jobs</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-paper-plane"></i>
                    </div>
                    <div class="stat-content">
                        <h3>12</h3>
                        <p>Bewerbungen</p>
                    </div>
                </div>
            </div>

            <div class="dashboard-content">
                <div class="dashboard-grid">
                    <div class="dashboard-card">
                        <h3>Letzte Aktivitäten</h3>
                        <div class="activity-list">
                            <div class="activity-item">
                                <i class="fas fa-edit"></i>
                                <div class="activity-content">
                                    <p>Seite "Über uns" wurde bearbeitet</p>
                                    <span>vor 2 Stunden</span>
                                </div>
                            </div>
                            <div class="activity-item">
                                <i class="fas fa-plus"></i>
                                <div class="activity-content">
                                    <p>Neue Bewerbung eingegangen</p>
                                    <span>vor 4 Stunden</span>
                                </div>
                            </div>
                            <div class="activity-item">
                                <i class="fas fa-upload"></i>
                                <div class="activity-content">
                                    <p>Neues Bild hochgeladen</p>
                                    <span>vor 6 Stunden</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="dashboard-card">
                        <h3>Schnellzugriff</h3>
                        <div class="quick-actions">
                            <a href="#pages" class="quick-action">
                                <i class="fas fa-file-alt"></i>
                                <span>Seite bearbeiten</span>
                            </a>
                            <a href="#news" class="quick-action">
                                <i class="fas fa-newspaper"></i>
                                <span>News erstellen</span>
                            </a>
                            <a href="#jobs" class="quick-action">
                                <i class="fas fa-briefcase"></i>
                                <span>Job hinzufügen</span>
                            </a>
                            <a href="#media" class="quick-action">
                                <i class="fas fa-images"></i>
                                <span>Medien verwalten</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div style="margin-top: 2rem; text-align: center;">
                <a href="index.php" class="btn btn-primary">
                    <i class="fas fa-arrow-left"></i>
                    Zum vollständigen Dashboard
                </a>
                <a href="test-dashboard.php" class="btn btn-secondary" style="margin-left: 1rem;">
                    <i class="fas fa-eye"></i>
                    Altes Theme anzeigen
                </a>
            </div>
        </section>
    </main>

    <script>
        // Einfache Navigation
        document.querySelectorAll('.admin-menu a').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Navigation aktualisieren
                document.querySelectorAll('.admin-menu li').forEach(li => {
                    li.classList.remove('active');
                });
                this.parentElement.classList.add('active');
                
                // Sektion anzeigen
                const sectionName = this.getAttribute('href').substring(1);
                document.querySelectorAll('section').forEach(section => {
                    section.style.display = 'none';
                });
                document.getElementById(sectionName).style.display = 'block';
            });
        });
        
        // Quick Actions
        document.querySelectorAll('.quick-action').forEach(action => {
            action.addEventListener('click', function(e) {
                e.preventDefault();
                const targetSection = this.getAttribute('href').substring(1);
                
                // Navigation aktualisieren
                document.querySelectorAll('.admin-menu li').forEach(li => {
                    li.classList.remove('active');
                });
                document.querySelector(`[href="#${targetSection}"]`).parentElement.classList.add('active');
                
                // Sektion anzeigen
                document.querySelectorAll('section').forEach(section => {
                    section.style.display = 'none';
                });
                document.getElementById(targetSection).style.display = 'block';
            });
        });
    </script>
</body>
</html> 