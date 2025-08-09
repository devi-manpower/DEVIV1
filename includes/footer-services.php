    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-brand">
                    <div class="footer-logo">
                        <img src="../Logo.png" alt="DEVI Career Solutions GmbH Logo">
                        <h3>DEVI Career Solutions GmbH</h3>
                    </div>
                    <p class="footer-tagline"><?php echo t('footer-tagline'); ?></p>
                    <p class="footer-desc"><?php echo t('footer-description'); ?></p>
                    
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-linkedin"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h4><?php echo t('footer-services'); ?></h4>
                    <ul class="footer-links-list">
                        <li><a href="personalvermittlung.php"><?php echo t('nav-service-1'); ?></a></li>
                        <li><a href="it-services.php"><?php echo t('nav-service-2'); ?></a></li>
                        <li><a href="geschaefte.php"><?php echo t('nav-service-3'); ?></a></li>
                        <li><a href="sprachkurse.php"><?php echo t('nav-service-4'); ?></a></li>
                        <li><a href="coaching.php"><?php echo t('nav-service-5'); ?></a></li>
                        <li><a href="relocation.php"><?php echo t('nav-service-6'); ?></a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4><?php echo t('footer-company'); ?></h4>
                    <ul class="footer-links-list">
                        <li><a href="../about.php"><?php echo t('nav-about'); ?></a></li>
                        <li><a href="../jobs.php"><?php echo t('nav-jobs'); ?></a></li>
                        <li><a href="../contact.php"><?php echo t('nav-contact'); ?></a></li>
                        <li><a href="../news.php"><?php echo t('nav-news'); ?></a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4><?php echo t('footer-contact'); ?></h4>
                    <div class="contact-info">
                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span><?php echo t('contact-address'); ?></span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <span><?php echo t('contact-phone'); ?></span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <span><?php echo t('contact-email'); ?></span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <div class="footer-bottom-content">
                    <p>&copy; <?php echo date('Y'); ?> DEVI Career Solutions GmbH. <?php echo t('footer-rights'); ?></p>
                    <div class="footer-legal">
                        <a href="../imprint.php"><?php echo t('footer-imprint'); ?></a>
                        <a href="../privacy.php"><?php echo t('footer-privacy'); ?></a>
                        <a href="../terms.php"><?php echo t('footer-terms'); ?></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="../script.js"></script>
    
    <!-- Cookie Consent -->
    <?php include '../includes/cookie-consent.php'; ?>
</body>
</html> 