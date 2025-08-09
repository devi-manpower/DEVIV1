<?php
require_once 'functions.php';
require_once 'dashboard-improvements.php';

// Require login
requireLogin();

// Get enhanced data
$stats = getEnhancedDashboardStats();
$activities = getRecentActivities(10);
$quickActions = getQuickActions();
$systemStatus = getSystemStatus();
$notifications = getNotifications();
$performanceMetrics = getPerformanceMetrics();
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DEVI CMS - Enhanced Dashboard</title>
    <link rel="stylesheet" href="blue-green-theme.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="admin-body">
    <!-- Admin Header -->
    <header class="admin-header">
        <div class="admin-header-content">
            <div class="admin-logo">
                <h1>DEVI CMS</h1>
                <span>Enhanced Dashboard</span>
            </div>
            <div class="admin-user">
                <span class="user-name"><?php echo htmlspecialchars(getCurrentUser()); ?></span>
                <a href="index.php?logout=1" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    Abmelden
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="admin-main">
        <!-- Notifications -->
        <?php if (!empty($notifications)): ?>
            <div class="notifications-section">
                <?php foreach ($notifications as $notification): ?>
                    <div class="notification notification-<?php echo $notification['type']; ?>">
                        <i class="fas fa-<?php echo $notification['type'] === 'warning' ? 'exclamation-triangle' : 'info-circle'; ?>"></i>
                        <div class="notification-content">
                            <h4><?php echo $notification['title']; ?></h4>
                            <p><?php echo $notification['message']; ?></p>
                        </div>
                        <a href="<?php echo $notification['url']; ?>" class="notification-action">Anzeigen</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Enhanced Statistics -->
        <div class="dashboard-stats">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-briefcase"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo $stats['active_jobs']; ?></h3>
                    <p>Aktive Jobs</p>
                    <small><?php echo $stats['jobs_this_month']; ?> diesen Monat</small>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-paper-plane"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo $stats['new_applications']; ?></h3>
                    <p>Neue Bewerbungen</p>
                    <small><?php echo $stats['applications_this_month']; ?> diesen Monat</small>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-newspaper"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo $stats['published_news']; ?></h3>
                    <p>Veröffentlichte News</p>
                    <small><?php echo $stats['avg_views_per_news']; ?> Ø Aufrufe</small>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-star"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo $stats['featured_jobs']; ?></h3>
                    <p>Featured Jobs</p>
                    <small>Hervorgehobene Stellen</small>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions-section">
            <h3>Schnellaktionen</h3>
            <div class="quick-actions-grid">
                <?php foreach ($quickActions as $action): ?>
                    <button class="quick-action-btn btn-<?php echo $action['color']; ?>" onclick="<?php echo $action['action']; ?>">
                        <i class="<?php echo $action['icon']; ?>"></i>
                        <span><?php echo $action['title']; ?></span>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Dashboard Grid -->
        <div class="dashboard-grid">
            <!-- Recent Activities -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h3><i class="fas fa-clock"></i> Letzte Aktivitäten</h3>
                </div>
                <div class="card-content">
                    <?php if (!empty($activities)): ?>
                        <div class="activities-list">
                            <?php foreach ($activities as $activity): ?>
                                <div class="activity-item">
                                    <div class="activity-icon activity-<?php echo $activity['type']; ?>">
                                        <i class="fas fa-<?php echo $activity['type'] === 'application' ? 'user' : ($activity['type'] === 'job' ? 'briefcase' : 'newspaper'); ?>"></i>
                                    </div>
                                    <div class="activity-content">
                                        <div class="activity-title"><?php echo $activity['action']; ?></div>
                                        <div class="activity-description"><?php echo htmlspecialchars($activity['description']); ?></div>
                                        <div class="activity-time"><?php echo date('d.m.Y H:i', strtotime($activity['date'])); ?></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="no-data">Keine aktuellen Aktivitäten</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- System Status -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h3><i class="fas fa-server"></i> System-Status</h3>
                </div>
                <div class="card-content">
                    <?php foreach ($systemStatus as $component => $status): ?>
                        <div class="status-item">
                            <div class="status-indicator status-<?php echo $status['status']; ?>"></div>
                            <div class="status-content">
                                <div class="status-name"><?php echo ucfirst($component); ?></div>
                                <div class="status-message"><?php echo $status['message']; ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Performance Metrics -->
        <div class="metrics-section">
            <div class="metrics-grid">
                <!-- Top News Chart -->
                <div class="metric-card">
                    <h3>Top News nach Aufrufen</h3>
                    <canvas id="topNewsChart" width="400" height="200"></canvas>
                </div>
                
                <!-- Job Categories Chart -->
                <div class="metric-card">
                    <h3>Job-Kategorien Verteilung</h3>
                    <canvas id="jobCategoriesChart" width="400" height="200"></canvas>
                </div>
                
                <!-- Application Status Chart -->
                <div class="metric-card">
                    <h3>Bewerbungs-Status</h3>
                    <canvas id="applicationStatusChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>
    </main>

    <style>
        .notifications-section {
            margin-bottom: 2rem;
        }
        
        .notification {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 8px;
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .notification-warning {
            border-left: 4px solid #f59e0b;
        }
        
        .notification-info {
            border-left: 4px solid #3b82f6;
        }
        
        .quick-actions-section {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }
        
        .quick-actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .quick-action-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
            padding: 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1rem;
        }
        
        .btn-primary { background: #2563eb; color: white; }
        .btn-success { background: #059669; color: white; }
        .btn-warning { background: #f59e0b; color: white; }
        .btn-info { background: #3b82f6; color: white; }
        
        .quick-action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }
        
        .activities-list {
            max-height: 400px;
            overflow-y: auto;
        }
        
        .activity-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 0;
            border-bottom: 1px solid #e9ecef;
        }
        
        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
        
        .activity-application { background: #059669; }
        .activity-job { background: #2563eb; }
        .activity-news { background: #f59e0b; }
        
        .status-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.75rem 0;
            border-bottom: 1px solid #e9ecef;
        }
        
        .status-indicator {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }
        
        .status-online { background: #059669; }
        .status-error { background: #dc2626; }
        
        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .metric-card {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
    </style>

    <script>
        // Charts
        document.addEventListener('DOMContentLoaded', function() {
            // Top News Chart
            const topNewsCtx = document.getElementById('topNewsChart').getContext('2d');
            new Chart(topNewsCtx, {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode(array_column($performanceMetrics['top_news'], 'title')); ?>,
                    datasets: [{
                        label: 'Aufrufe',
                        data: <?php echo json_encode(array_column($performanceMetrics['top_news'], 'view_count')); ?>,
                        backgroundColor: '#2563eb'
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
            
            // Job Categories Chart
            const jobCategoriesCtx = document.getElementById('jobCategoriesChart').getContext('2d');
            new Chart(jobCategoriesCtx, {
                type: 'doughnut',
                data: {
                    labels: <?php echo json_encode(array_column($performanceMetrics['job_categories'], 'category')); ?>,
                    datasets: [{
                        data: <?php echo json_encode(array_column($performanceMetrics['job_categories'], 'count')); ?>,
                        backgroundColor: ['#2563eb', '#059669', '#f59e0b', '#dc2626', '#8b5cf6']
                    }]
                }
            });
            
            // Application Status Chart
            const applicationStatusCtx = document.getElementById('applicationStatusChart').getContext('2d');
            new Chart(applicationStatusCtx, {
                type: 'pie',
                data: {
                    labels: <?php echo json_encode(array_column($performanceMetrics['application_status'], 'status')); ?>,
                    datasets: [{
                        data: <?php echo json_encode(array_column($performanceMetrics['application_status'], 'count')); ?>,
                        backgroundColor: ['#059669', '#f59e0b', '#dc2626', '#6b7280']
                    }]
                }
            });
        });
    </script>
</body>
</html> 