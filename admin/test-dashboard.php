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
    <title>DEVI CMS - Test Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #f8f9fa;
            color: #333;
            line-height: 1.6;
        }
        
        .admin-header {
            background: linear-gradient(135deg, #e31e24 0%, #c41e24 100%);
            color: white;
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
        }
        
        .admin-header-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .admin-logo h1 {
            margin: 0;
            font-size: 1.8rem;
            font-weight: 700;
        }
        
        .admin-logo span {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        
        .admin-user {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .user-name {
            font-weight: 500;
        }
        
        .logout-btn {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }
        
        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        
        .admin-nav {
            background: white;
            border-bottom: 1px solid #e9ecef;
            position: fixed;
            top: 100px;
            left: 0;
            right: 0;
            z-index: 999;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        
        .admin-nav-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        
        .admin-menu {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            gap: 0;
        }
        
        .admin-menu li {
            margin: 0;
        }
        
        .admin-menu a {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem 1.5rem;
            color: #6c757d;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            border-bottom: 3px solid transparent;
        }
        
        .admin-menu a:hover {
            color: #e31e24;
            background: #f8f9fa;
        }
        
        .admin-menu li.active a {
            color: #e31e24;
            background: #fff5f5;
            border-bottom-color: #e31e24;
        }
        
        .admin-main {
            margin-top: 160px;
            padding: 2rem;
            max-width: 1400px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .section-header {
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #e9ecef;
        }
        
        .section-header h2 {
            margin: 0 0 0.5rem 0;
            font-size: 2rem;
            font-weight: 700;
            color: #333;
        }
        
        .section-header p {
            margin: 0;
            color: #6c757d;
            font-size: 1.1rem;
        }
        
        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            background: linear-gradient(135deg, #e31e24 0%, #c41e24 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
        }
        
        .stat-content h3 {
            margin: 0 0 0.25rem 0;
            font-size: 2rem;
            font-weight: 700;
            color: #333;
        }
        
        .stat-content p {
            margin: 0;
            color: #6c757d;
            font-size: 1rem;
        }
        
        .dashboard-content {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
        }
        
        .dashboard-card {
            padding: 1.5rem;
            border-right: 1px solid #e9ecef;
        }
        
        .dashboard-card:last-child {
            border-right: none;
        }
        
        .dashboard-card h3 {
            margin: 0 0 1rem 0;
            font-size: 1.2rem;
            font-weight: 600;
            color: #333;
        }
        
        .activity-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        .activity-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .activity-item i {
            color: #e31e24;
            font-size: 1.2rem;
            margin-top: 0.2rem;
        }
        
        .activity-content p {
            margin: 0 0 0.25rem 0;
            font-size: 0.9rem;
            color: #333;
        }
        
        .activity-content span {
            font-size: 0.8rem;
            color: #6c757d;
        }
        
        .quick-actions {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }
        
        .quick-action {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 8px;
            text-decoration: none;
            color: #333;
            transition: all 0.3s ease;
        }
        
        .quick-action:hover {
            background: #e9ecef;
            transform: translateX(5px);
        }
        
        .quick-action i {
            color: #e31e24;
            font-size: 1.2rem;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
        }
        
        .btn-primary {
            background: #e31e24;
            color: white;
        }
        
        .btn-primary:hover {
            background: #c41e24;
        }
        
        @media (max-width: 1200px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            
            .dashboard-card {
                border-right: none;
                border-bottom: 1px solid #e9ecef;
            }
            
            .dashboard-card:last-child {
                border-bottom: none;
            }
        }
        
        @media (max-width: 768px) {
            .admin-header-content {
                padding: 0 1rem;
            }
            
            .admin-nav-content {
                padding: 0 1rem;
            }
            
            .admin-main {
                padding: 1rem;
                margin-top: 140px;
            }
            
            .admin-menu {
                flex-wrap: wrap;
            }
            
            .admin-menu a {
                padding: 0.75rem 1rem;
                font-size: 0.9rem;
            }
            
            .dashboard-stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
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
                    Zurück zum vollständigen Dashboard
                </a>
            </div>
        </section>
    </main>
</body>
</html> 