    <!-- Footer (Corporate) -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <!-- Kurumsal Bilgi -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="footer-widget">
                        <h5 class="footer-title">
                            <?php 
                            $siteLogo = getSetting('site_logo');
                            if ($siteLogo): 
                            ?>
                                <img src="<?php echo BASE_URL; ?>/uploads/images/<?php echo $siteLogo; ?>" alt="Logo" style="height: 40px; width: auto; object-fit: contain; margin-right: 10px;">
                            <?php else: ?>
                                <?php echo getSetting('site_name', SITE_NAME); ?>
                            <?php endif; ?>
                        </h5>
                        <p style="opacity: 0.8; line-height: 1.8;">
                            <strong><?php echo getSetting('working_hours_section_title', 'Çalışma Saatleri'); ?>:</strong><br>
                            <?php echo getSetting('working_hours_weekday_label', 'Pazartesi - Cuma:'); ?> <?php echo getSetting('working_hours_weekday', '09:00 - 18:00'); ?><br>
                            <?php echo getSetting('working_hours_saturday_label', 'Cumartesi:'); ?> <?php echo getSetting('working_hours_saturday', '09:00 - 14:00'); ?>
                        </p>
                    </div>
                </div>
                
                <!-- Hızlı Linkler -->
                <div class="col-lg-2 col-md-6 mb-4">
                    <div class="footer-widget">
                        <h5 class="footer-title"><?php _e('footer.quick_links'); ?></h5>
                        <ul class="footer-links">
                            <li>
                                <a href="<?php echo BASE_URL; ?>">
                                    <i class="fas fa-angle-right me-2"></i> <?php _e('nav.home'); ?>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo BASE_URL; ?>/about.php">
                                    <i class="fas fa-angle-right me-2"></i> <?php _e('nav.about'); ?>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo BASE_URL; ?>/products.php">
                                    <i class="fas fa-angle-right me-2"></i> <?php _e('nav.products'); ?>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo BASE_URL; ?>/about.php#certificates">
                                    <i class="fas fa-angle-right me-2"></i> <?php _e('about.certifications'); ?>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <!-- Kategoriler -->
                <?php 
                $footerCats = array_slice(Database::where(CATEGORIES_FILE, 'is_active', true), 0, 5);
                if (!empty($footerCats)): 
                ?>
                <div class="col-lg-2 col-md-6 mb-4">
                    <div class="footer-widget">
                        <h5 class="footer-title"><?php _e('nav.products'); ?></h5>
                        <ul class="footer-links">
                            <?php foreach ($footerCats as $cat): ?>
                            <li>
                                <a href="<?php echo BASE_URL; ?>/products.php?category=<?php echo $cat['id']; ?>">
                                    <i class="fas fa-angle-right me-2"></i> <?php echo htmlspecialchars(_f($cat, 'name')); ?>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- İletişim Bilgileri -->
                <?php 
                $address = getSetting('contact_address');
                $phone = getSetting('contact_phone');
                $email = getSetting('contact_email');
                $fbUrl = getSetting('facebook_url');
                $igUrl = getSetting('instagram_url');
                $liUrl = getSetting('linkedin_url');
                $twUrl = getSetting('twitter_url');
                $hasSocial = $fbUrl || $igUrl || $liUrl || $twUrl;
                $hasContact = $address || $phone || $email || $hasSocial;
                ?>
                <?php if ($hasContact): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="footer-widget">
                        <h5 class="footer-title"><?php _e('footer.contact_info'); ?></h5>
                        <?php if ($address): ?>
                        <div class="footer-contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span><?php echo nl2br(htmlspecialchars($address)); ?></span>
                        </div>
                        <?php endif; ?>
                        <?php if ($phone): ?>
                        <div class="footer-contact-item">
                            <i class="fas fa-phone"></i>
                            <span><?php echo $phone; ?></span>
                        </div>
                        <?php endif; ?>
                        <?php if ($email): ?>
                        <div class="footer-contact-item">
                            <i class="fas fa-envelope"></i>
                            <span><?php echo $email; ?></span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($hasSocial): ?>
                        <div class="mt-4">
                            <h6 style="margin-bottom: 15px; font-weight: normal;"><?php _e('footer.social_media'); ?></h6>
                            <div class="social-links" style="display: flex; gap: 10px;">
                                <?php if ($fbUrl): ?>
                                    <a href="<?php echo $fbUrl; ?>" target="_blank" 
                                       style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; background: #0A2463; border-radius: 50%; color: white; text-decoration: none; transition: all 0.3s;">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                <?php endif; ?>
                                <?php if ($igUrl): ?>
                                    <a href="<?php echo $igUrl; ?>" target="_blank" 
                                       style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; background: #0A2463; border-radius: 50%; color: white; text-decoration: none; transition: all 0.3s;">
                                        <i class="fab fa-instagram"></i>
                                    </a>
                                <?php endif; ?>
                                <?php if ($liUrl): ?>
                                    <a href="<?php echo $liUrl; ?>" target="_blank" 
                                       style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; background: #0A2463; border-radius: 50%; color: white; text-decoration: none; transition: all 0.3s;">
                                        <i class="fab fa-linkedin-in"></i>
                                    </a>
                                <?php endif; ?>
                                <?php if ($twUrl): ?>
                                    <a href="<?php echo $twUrl; ?>" target="_blank" 
                                       style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; background: #0A2463; border-radius: 50%; color: white; text-decoration: none; transition: all 0.3s;">
                                        <i class="fab fa-twitter"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="footer-bottom">
                <p style="margin: 0;">
                    © <?php echo date('Y'); ?> <strong>ERTUNÇ</strong> Yazılım. 
                    <?php _e('footer.all_rights_reserved'); ?>.
                </p>
            </div>
        </div>
    </footer>
    
    <!-- Back to Top Button -->
    <button id="backToTop" title="<?php _e('buttons.back_to_top'); ?>">
        <i class="fas fa-arrow-up"></i>
    </button>
    
    <!-- Bootstrap JS -->
    <script src="<?php echo BASE_URL; ?>/assets/vendors/bootstrap/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery -->
    <script src="<?php echo BASE_URL; ?>/assets/vendors/jquery/jquery-3.7.1.min.js"></script>
    
    <!-- AOS Animation -->
    <script src="<?php echo BASE_URL; ?>/assets/vendors/aos/aos.js"></script>
    
    <!-- JavaScript Translations -->
    <script>
    window.translations = {
        quick_view: '<?php echo __('home.quick_view'); ?>',
        loading: '<?php echo __('messages.loading'); ?>',
        error: '<?php echo __('messages.error'); ?>',
        close: '<?php echo __('buttons.close'); ?>',
        previous: '<?php echo __('pagination.previous'); ?>',
        next: '<?php echo __('pagination.next'); ?>'
    };
    </script>
    
    <!-- Ultra Premium Theme JS -->
    <script src="<?php echo BASE_URL; ?>/assets/js/ultra-premium.js"></script>
    
    <!-- Next Level Enterprise JS -->
    <script src="<?php echo BASE_URL; ?>/assets/js/next-level-enterprise.js"></script>
    
    <!-- Corporate Theme JS -->
    <script src="<?php echo BASE_URL; ?>/assets/js/corporate-theme.js"></script>
</body>
</html>
