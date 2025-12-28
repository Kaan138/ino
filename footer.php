<style>
    /* Footer Ana Kutusu - BEYAZ */
    footer.footer {
        background-color: #ffffff !important;
        background: #ffffff !important;
        color: #333333 !important; /* Genel yazı rengi koyu gri */
        border-top: 1px solid #e5e5e5; /* Üst kısma ince bir çizgi */
    }

    /* Footer İçindeki Başlıklar - LACİVERT */
    footer.footer .footer-title {
        color: #0A2463 !important; /* Kurumsal Lacivert Başlıklar */
        font-weight: bold;
    }

    /* Linkler ve İkonlar - KOYU GRİ */
    footer.footer a, 
    footer.footer li, 
    footer.footer span {
        color: #555555 !important;
        text-decoration: none;
    }
    
    /* İletişim İkonları (Telefon, Mail vb.) - ALTIN SARISI */
    footer.footer .footer-contact-item i {
        color: #ffb600 !important;
    }

    /* Linkin üzerine gelince - LACİVERT */
    footer.footer a:hover {
        color: #0A2463 !important; 
        padding-left: 5px; /* Hafif kayma efekti */
        font-weight: 500;
    }

    /* En alttaki telif hakkı çizgisi */
    .footer-bottom {
        border-top: 1px solid #eeeeee !important; /* Çok açık gri çizgi */
        margin-top: 20px;
        padding-top: 20px;
    }
    
    /* Sosyal Medya İkonlarının Arka Planı - LACİVERT KUTU */
    .social-links a {
        background-color: #0A2463 !important; /* Lacivert zemin */
        color: #ffffff !important; /* Beyaz ikon */
        border: none !important;
    }
    .social-links a:hover {
        background-color: #ffb600 !important; /* Üzerine gelince Sarı zemin */
        color: #000000 !important; /* Siyah ikon */
    }
</style>

<footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="footer-widget">
                        <h5 class="footer-title">
                            <?php 
                            $siteLogo = getSetting('site_logo');
                            if ($siteLogo): 
                            ?>
                                <img src="<?php echo BASE_URL; ?>/uploads/images/<?php echo $siteLogo; ?>" alt="Logo" style="height: 50px; width: auto; object-fit: contain; margin-bottom: 15px;">
                            <?php else: ?>
                                <span style="color: #0A2463; font-weight: 800; font-size: 24px;">
                                    <?php echo getSetting('site_name', SITE_NAME); ?>
                                </span>
                            <?php endif; ?>
                        </h5>
                        
                        <?php
                        // --- DİL KONTROLÜ VE ÇEVİRİ BLOĞU ---
                        // Sitenin o anki dilini anlamaya çalışıyoruz
                        $is_english = false;
                        
                        // 1. Session Kontrolü
                        if (isset($_SESSION['language']) && ($_SESSION['language'] == 'en' || $_SESSION['language'] == 'english')) {
                            $is_english = true;
                        }
                        // 2. URL Kontrolü (?lang=en)
                        elseif (isset($_GET['lang']) && $_GET['lang'] == 'en') {
                            $is_english = true;
                        }
                        // 3. Cookie Kontrolü
                        elseif (isset($_COOKIE['language']) && $_COOKIE['language'] == 'en') {
                            $is_english = true;
                        }

                        // Metinleri dile göre ayarla
                        if ($is_english) {
                            $txt_title   = 'Working Hours';
                            $txt_weekday = 'Weekdays:'; // veya "Monday - Friday:"
                            $txt_saturday= 'Saturday:';
                        } else {
                            // Türkçe ise veritabanından veya varsayılanı al
                            $txt_title   = getSetting('working_hours_section_title', 'Çalışma Saatleri');
                            $txt_weekday = getSetting('working_hours_weekday_label', 'Hafta İçi:');
                            $txt_saturday= getSetting('working_hours_saturday_label', 'Cumartesi:');
                        }
                        
                        // Saatler genellikle evrenseldir, veritabanından çekmeye devam edebiliriz
                        $time_weekday = getSetting('working_hours_weekday', '09:00 - 18:00');
                        $time_saturday = getSetting('working_hours_saturday', '09:00 - 14:00');
                        ?>

                        <p style="opacity: 0.9; line-height: 1.8; color: #555555;">
                            <strong style="color: #0A2463;"><?php echo $txt_title; ?>:</strong><br>
                            <?php echo $txt_weekday; ?> <?php echo $time_weekday; ?><br>
                            <?php echo $txt_saturday; ?> <?php echo $time_saturday; ?>
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <div class="footer-widget">
                        <h5 class="footer-title"><?php echo $is_english ? 'Quick Links' : 'Hızlı Bağlantılar'; ?></h5>
                        <ul class="footer-links">
                            <li>
                                <a href="<?php echo BASE_URL; ?>">
                                    <i class="fas fa-angle-right me-2"></i> <?php echo $is_english ? 'Home' : 'Ana Sayfa'; ?>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo BASE_URL; ?>/products.php">
                                    <i class="fas fa-angle-right me-2"></i> <?php echo $is_english ? 'Products' : 'Ürünler'; ?>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo BASE_URL; ?>/about.php">
                                    <i class="fas fa-angle-right me-2"></i> <?php echo $is_english ? 'About Us' : 'Hakkımızda'; ?>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo BASE_URL; ?>/price-lists.php">
                                    <i class="fas fa-angle-right me-2"></i> <?php echo $is_english ? 'Price Lists' : 'Fiyat Listesi'; ?>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo BASE_URL; ?>/contact.php">
                                    <i class="fas fa-angle-right me-2"></i> <?php echo $is_english ? 'Contact' : 'İletişim'; ?>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <div class="footer-widget">
                        <h5 class="footer-title"><?php _e('nav.products'); ?></h5>
                        <ul class="footer-links">
                            <?php 
                            $allActiveCats = Database::where(CATEGORIES_FILE, 'is_active', true);
                            
                            // Sadece ana kategoriler (parent_id = 0)
                            $mainCats = array_filter($allActiveCats, function($cat) {
                                return ($cat['parent_id'] ?? 0) == 0;
                            });
                            
                            usort($mainCats, function($a, $b) {
                                return ($a['order'] ?? 999) <=> ($b['order'] ?? 999);
                            });
                            
                            $displayCats = array_slice($mainCats, 0, 6);
                            
                            if (!empty($displayCats)):
                                foreach ($displayCats as $cat): 
                            ?>
                                <li>
                                    <a href="<?php echo BASE_URL; ?>/products.php?category=<?php echo $cat['id']; ?>">
                                        <i class="fas fa-angle-right me-2"></i> <?php echo htmlspecialchars(_f($cat, 'name')); ?>
                                    </a>
                                </li>
                            <?php 
                                endforeach; 
                            else:
                            ?>
                                <li>
                                    <a href="<?php echo BASE_URL; ?>/products.php">
                                        <i class="fas fa-angle-right me-2"></i> <?php echo $is_english ? 'All Products' : 'Tüm Ürünler'; ?>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
                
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
                            <h6 style="margin-bottom: 15px; font-weight: bold; color: #0A2463;"><?php _e('footer.social_media'); ?></h6>
                            <div class="social-links" style="display: flex; gap: 10px;">
                                <?php if ($fbUrl): ?>
                                    <a href="<?php echo $fbUrl; ?>" target="_blank" 
                                       style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 50%; transition: all 0.3s;">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                <?php endif; ?>
                                <?php if ($igUrl): ?>
                                    <a href="<?php echo $igUrl; ?>" target="_blank" 
                                       style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 50%; transition: all 0.3s;">
                                        <i class="fab fa-instagram"></i>
                                    </a>
                                <?php endif; ?>
                                <?php if ($liUrl): ?>
                                    <a href="<?php echo $liUrl; ?>" target="_blank" 
                                       style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 50%; transition: all 0.3s;">
                                        <i class="fab fa-linkedin-in"></i>
                                    </a>
                                <?php endif; ?>
                                <?php if ($twUrl): ?>
                                    <a href="<?php echo $twUrl; ?>" target="_blank" 
                                       style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 50%; transition: all 0.3s;">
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
                <p style="margin: 0; color: #666666;">
                    © <?php echo date('Y'); ?> <strong>ERTUNÇ</strong> Yazılım. 
                    <?php _e('footer.all_rights_reserved'); ?>.
                </p>
            </div>
        </div>
    </footer>
    
    <button id="backToTop" title="<?php _e('buttons.back_to_top'); ?>">
        <i class="fas fa-arrow-up"></i>
    </button>
    
    <script src="<?php echo BASE_URL; ?>/assets/vendors/bootstrap/bootstrap.bundle.min.js"></script>
    
    <script src="<?php echo BASE_URL; ?>/assets/vendors/jquery/jquery-3.7.1.min.js"></script>
    
    <script src="<?php echo BASE_URL; ?>/assets/vendors/aos/aos.js"></script>
    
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
    
    <script src="<?php echo BASE_URL; ?>/assets/js/ultra-premium.js"></script>
    
    <script src="<?php echo BASE_URL; ?>/assets/js/next-level-enterprise.js"></script>
    
    <script src="<?php echo BASE_URL; ?>/assets/js/corporate-theme.js"></script>
</body>
</html>