<?php
session_start();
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
    <title>DEVI CMS - Zweisprachige Jobs</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="blue-green-theme.css">
</head>
<body>
    <div class="admin-header">
        <div class="admin-header-content">
            <h1><i class="fas fa-globe"></i> DEVI CMS - Zweisprachige Jobs</h1>
            <p>Demonstration der zweisprachigen Job-Verwaltung (Deutsch / Vietnamesisch)</p>
        </div>
    </div>

    <div class="admin-main">
        <div class="language-toggle" style="text-align: center; margin-bottom: 2rem;">
            <button class="btn btn-primary" onclick="switchLanguage('de')" id="btn-de">
                <i class="fas fa-flag"></i> Deutsch
            </button>
            <button class="btn btn-secondary" onclick="switchLanguage('vn')" id="btn-vn">
                <i class="fas fa-flag"></i> Tiếng Việt
            </button>
        </div>

        <div class="jobs-grid" id="jobs-container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 2rem;">
            <!-- Jobs werden hier dynamisch geladen -->
        </div>
    </div>

    <script>
        const jobsData = [
            {
                id: 1,
                title: { de: 'Softwareentwickler (m/w/d)', vn: 'Lập trình viên phần mềm (m/w/d)' },
                company: { de: 'TechCorp GmbH', vn: 'TechCorp GmbH' },
                location: { de: 'München', vn: 'München' },
                salary: { de: '4.500 - 5.400 € monatlich brutto', vn: '4.500 - 5.400 € lương tháng gộp' },
                description: { 
                    de: 'Speziell für vietnamesische Facharbeiter: Wir suchen einen erfahrenen Softwareentwickler.',
                    vn: 'Đặc biệt dành cho nhân lực Việt Nam: Chúng tôi đang tìm kiếm một lập trình viên có kinh nghiệm.'
                },
                requirements: { 
                    de: 'Erfahrung mit React, Node.js, JavaScript. B2 Deutsch erforderlich.',
                    vn: 'Kinh nghiệm với React, Node.js, JavaScript. Yêu cầu tiếng Đức B2.'
                },
                benefits: { 
                    de: 'Flexible Arbeitszeiten, Homeoffice, Weiterbildungsmöglichkeiten',
                    vn: 'Thời gian làm việc linh hoạt, làm việc tại nhà, cơ hội đào tạo'
                },
                is_featured: true
            },
            {
                id: 2,
                title: { de: 'Krankenpfleger (m/w/d)', vn: 'Điều dưỡng viên (m/w/d)' },
                company: { de: 'Charité Universitätsmedizin', vn: 'Charité Universitätsmedizin' },
                location: { de: 'Berlin', vn: 'Berlin' },
                salary: { de: '3.800 - 4.600 € monatlich brutto', vn: '3.800 - 4.600 € lương tháng gộp' },
                description: { 
                    de: 'Speziell für vietnamesische Facharbeiter: Verstärken Sie unser Team in der Intensivmedizin.',
                    vn: 'Đặc biệt dành cho nhân lực Việt Nam: Tăng cường đội ngũ của chúng tôi trong lĩnh vực y tế chuyên sâu.'
                },
                requirements: { 
                    de: 'Ausbildung als Krankenpfleger, Erfahrung in der Intensivmedizin erwünscht.',
                    vn: 'Đào tạo điều dưỡng, kinh nghiệm trong lĩnh vực y tế chuyên sâu được ưu tiên.'
                },
                benefits: { 
                    de: 'Tarifvertrag, Zusatzversicherung, Fortbildungen',
                    vn: 'Thỏa ước lao động, bảo hiểm bổ sung, đào tạo nâng cao'
                },
                is_featured: false
            }
        ];

        let currentLanguage = 'de';

        function switchLanguage(lang) {
            currentLanguage = lang;
            
            document.getElementById('btn-de').className = lang === 'de' ? 'btn btn-primary' : 'btn btn-secondary';
            document.getElementById('btn-vn').className = lang === 'vn' ? 'btn btn-primary' : 'btn btn-secondary';
            
            renderJobs();
        }

        function renderJobs() {
            const container = document.getElementById('jobs-container');
            
            container.innerHTML = jobsData.map(job => `
                <div class="content-card" style="background: white; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow: hidden;">
                    ${job.is_featured ? '<div class="featured-badge" style="position: absolute; top: 1rem; right: 1rem; background: #ffd700; color: #333; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.7rem; font-weight: 600;"><i class="fas fa-star"></i> Hervorgehoben</div>' : ''}
                    
                    <div style="background: linear-gradient(135deg, var(--primary-blue), var(--primary-green)); color: white; padding: 1.5rem;">
                        <div style="font-size: 1.3rem; font-weight: 600; margin-bottom: 0.5rem;">${job.title[currentLanguage]}</div>
                        <div style="font-size: 1rem; opacity: 0.9;">${job.company[currentLanguage]}</div>
                    </div>
                    
                    <div style="padding: 1.5rem;">
                        <div style="color: var(--primary-blue); font-weight: 600; margin-bottom: 1rem;">
                            <i class="fas fa-map-marker-alt"></i> ${job.location[currentLanguage]}
                        </div>
                        
                        <div style="background: var(--light-blue); color: var(--dark-blue); padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600; margin-bottom: 1rem; display: inline-block;">
                            <i class="fas fa-euro-sign"></i> ${job.salary[currentLanguage]}
                        </div>
                        
                        <div style="color: #6c757d; line-height: 1.6; margin-bottom: 1rem;">
                            ${job.description[currentLanguage]}
                        </div>
                        
                        <div style="background: var(--light-green); padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                            <h4 style="color: var(--dark-green); margin-bottom: 0.5rem; font-size: 1rem;">
                                <i class="fas fa-list-check"></i> ${currentLanguage === 'de' ? 'Anforderungen' : 'Yêu cầu'}
                            </h4>
                            <p style="color: #6c757d; font-size: 0.9rem;">${job.requirements[currentLanguage]}</p>
                        </div>
                        
                        <div style="background: var(--light-green); padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                            <h4 style="color: var(--dark-green); margin-bottom: 0.5rem; font-size: 1rem;">
                                <i class="fas fa-gift"></i> ${currentLanguage === 'de' ? 'Vorteile' : 'Lợi ích'}
                            </h4>
                            <p style="color: #6c757d; font-size: 0.9rem;">${job.benefits[currentLanguage]}</p>
                        </div>
                    </div>
                    
                    <div style="padding: 1rem 1.5rem; background: #f8f9fa; border-top: 1px solid #e9ecef; display: flex; justify-content: space-between; align-items: center;">
                        <span style="background: var(--light-green); color: var(--dark-green); padding: 0.25rem 0.75rem; border-radius: 4px; font-size: 0.8rem; font-weight: 600;">
                            ${currentLanguage === 'de' ? 'Aktiv' : 'Đang tuyển'}
                        </span>
                        <a href="#" style="background: var(--primary-blue); color: white; padding: 0.5rem 1rem; border-radius: 6px; text-decoration: none; font-weight: 600;">
                            ${currentLanguage === 'de' ? 'Jetzt bewerben' : 'Ứng tuyển ngay'}
                        </a>
                    </div>
                </div>
            `).join('');
        }

        document.addEventListener('DOMContentLoaded', function() {
            renderJobs();
        });
    </script>
</body>
</html> 