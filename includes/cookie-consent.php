<!-- Cookie Consent Banner -->
<div id="cookie-consent" class="cookie-consent">
    <div class="cookie-consent-content">
        <div class="cookie-consent-header">
            <h3 class="cookie-consent-title"><?php echo t('cookie-title'); ?></h3>
            <button class="cookie-consent-close" aria-label="Close cookie consent">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <p class="cookie-consent-message"><?php echo t('cookie-message'); ?></p>
        <div class="cookie-consent-actions">
            <button id="accept-all-cookies" class="cookie-consent-btn cookie-consent-btn-primary">
                <i class="fas fa-check"></i>
                <?php echo t('cookie-accept-all'); ?>
            </button>
            <button id="accept-necessary-cookies" class="cookie-consent-btn cookie-consent-btn-secondary">
                <?php echo t('cookie-accept-necessary'); ?>
            </button>
            <button id="cookie-settings-btn" class="cookie-consent-btn cookie-consent-btn-text">
                <i class="fas fa-cog"></i>
                <?php echo t('cookie-settings'); ?>
            </button>
            <a href="privacy.php" class="cookie-consent-link">
                <?php echo t('cookie-privacy-link'); ?>
            </a>
        </div>
    </div>
</div>

<!-- Cookie Settings Modal -->
<div id="cookie-settings-modal" class="cookie-settings-modal">
    <div class="cookie-settings-content">
        <div class="cookie-settings-header">
            <h2 class="cookie-settings-title"><?php echo t('cookie-title'); ?></h2>
            <button class="cookie-settings-close" aria-label="Close settings">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="cookie-settings-body">
            <p class="cookie-settings-message"><?php echo t('cookie-message'); ?></p>
            
            <div class="cookie-category">
                <div class="cookie-category-header">
                    <h3 class="cookie-category-title"><?php echo t('cookie-necessary'); ?></h3>
                    <div class="cookie-toggle active" data-category="necessary" style="opacity: 0.5; cursor: not-allowed;">
                        <span class="sr-only">Necessary cookies (always enabled)</span>
                    </div>
                </div>
                <p class="cookie-category-description"><?php echo t('cookie-necessary-desc'); ?></p>
            </div>
            
            <div class="cookie-category">
                <div class="cookie-category-header">
                    <h3 class="cookie-category-title"><?php echo t('cookie-analytics'); ?></h3>
                    <div class="cookie-toggle" data-category="analytics">
                        <span class="sr-only">Analytics cookies</span>
                    </div>
                </div>
                <p class="cookie-category-description"><?php echo t('cookie-analytics-desc'); ?></p>
            </div>
            
            <div class="cookie-category">
                <div class="cookie-category-header">
                    <h3 class="cookie-category-title"><?php echo t('cookie-marketing'); ?></h3>
                    <div class="cookie-toggle" data-category="marketing">
                        <span class="sr-only">Marketing cookies</span>
                    </div>
                </div>
                <p class="cookie-category-description"><?php echo t('cookie-marketing-desc'); ?></p>
            </div>
        </div>
        <div class="cookie-settings-footer">
            <button id="cancel-cookie-settings" class="cookie-consent-btn cookie-consent-btn-secondary">
                <?php echo t('cookie-cancel'); ?>
            </button>
            <button id="save-cookie-settings" class="cookie-consent-btn cookie-consent-btn-primary">
                <i class="fas fa-save"></i>
                <?php echo t('cookie-save'); ?>
            </button>
        </div>
    </div>
</div>

<!-- Screen reader only text -->
<style>
.sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border: 0;
}
</style> 