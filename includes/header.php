<?php
// Header für alle Seiten
?>

    <!-- Header -->
    <header class="header">
        <div class="header-content">
            <div class="logo">
                <img src="Logo.png" alt="DEVI Career Solutions GmbH Logo">
                <span class="logo-text">DEVI Career Solutions</span>
            </div>
            
            <nav class="nav">
                <ul class="nav-menu">
                    <li><a href="index.php" class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>"><?php echo t('nav-home'); ?></a></li>
                    <li><a href="about.php" class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'about.php') ? 'active' : ''; ?>"><?php echo t('nav-about'); ?></a></li>
                    <li class="dropdown">
                        <a href="services.php" class="nav-link <?php echo (strpos($_SERVER['PHP_SELF'], 'services/') !== false || basename($_SERVER['PHP_SELF']) == 'services.php') ? 'active' : ''; ?>"><?php echo t('nav-services'); ?></a>
                        <ul class="dropdown-menu">
                            <li><a href="services/personalvermittlung.php"><?php echo t('nav-service-1'); ?></a></li>
                            <li><a href="services/it-services.php"><?php echo t('nav-service-2'); ?></a></li>
                            <li><a href="services/geschaefte.php"><?php echo t('nav-service-3'); ?></a></li>
                            <li><a href="services/sprachkurse.php"><?php echo t('nav-service-4'); ?></a></li>
                            <li><a href="services/coaching.php"><?php echo t('nav-service-5'); ?></a></li>
                            <li><a href="services/relocation.php"><?php echo t('nav-service-6'); ?></a></li>
                        </ul>
                    </li>
                    <li><a href="jobs.php" class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'jobs.php') ? 'active' : ''; ?>"><?php echo t('nav-jobs'); ?></a></li>
                    <li><a href="news.php" class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'news.php') ? 'active' : ''; ?>"><?php echo t('nav-news'); ?></a></li>
                    <li><a href="contact.php" class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'contact.php') ? 'active' : ''; ?>"><?php echo t('nav-contact'); ?></a></li>
                </ul>
            </nav>
            
            <div class="header-actions">
                <a href="<?php echo getLanguageToggleUrl(); ?>" class="language-toggle">
                    <span><?php echo t('language-toggle'); ?></span>
                </a>
                                 <button class="mobile-menu-toggle" id="mobile-menu-toggle" onclick="toggleMobileMenu()">
                     <span></span>
                     <span></span>
                     <span></span>
                 </button>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div class="mobile-menu" id="mobile-menu">
            <div class="mobile-menu-content">
                                 <button class="mobile-menu-close" id="mobile-menu-close" onclick="closeMobileMenu()">
                     <i class="fas fa-times"></i>
                 </button>
                <ul class="mobile-nav-menu">
                    <li><a href="index.php" class="mobile-nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>"><?php echo t('nav-home'); ?></a></li>
                    <li><a href="about.php" class="mobile-nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'about.php') ? 'active' : ''; ?>"><?php echo t('nav-about'); ?></a></li>
                    <li class="mobile-dropdown">
                        <button class="mobile-dropdown-btn">
                            <?php echo t('nav-services'); ?>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <ul class="mobile-dropdown-menu">
                            <li><a href="services/personalvermittlung.php"><?php echo t('nav-service-1'); ?></a></li>
                            <li><a href="services/it-services.php"><?php echo t('nav-service-2'); ?></a></li>
                            <li><a href="services/geschaefte.php"><?php echo t('nav-service-3'); ?></a></li>
                            <li><a href="services/sprachkurse.php"><?php echo t('nav-service-4'); ?></a></li>
                            <li><a href="services/coaching.php"><?php echo t('nav-service-5'); ?></a></li>
                            <li><a href="services/relocation.php"><?php echo t('nav-service-6'); ?></a></li>
                        </ul>
                    </li>
                    <li><a href="jobs.php" class="mobile-nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'jobs.php') ? 'active' : ''; ?>"><?php echo t('nav-jobs'); ?></a></li>
                    <li><a href="news.php" class="mobile-nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'news.php') ? 'active' : ''; ?>"><?php echo t('nav-news'); ?></a></li>
                    <li><a href="contact.php" class="mobile-nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'contact.php') ? 'active' : ''; ?>"><?php echo t('nav-contact'); ?></a></li>
                </ul>
                <div class="mobile-menu-footer">
                    <a href="<?php echo getLanguageToggleUrl(); ?>" class="mobile-language-toggle">
                        <span><?php echo t('language-toggle'); ?></span>
                    </a>
                </div>
            </div>
        </div>
    </header> 