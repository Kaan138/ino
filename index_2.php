<?php
require_once 'config.php';

$pageTitle = pageTitle(__('nav.home'));

// Tüm section ayarlarını al (order'a göre sırala)
$sections = Database::all(SECTIONS_FILE, 'order', 'ASC');
$sectionSettings = [];
$orderFallback = 1;
foreach ($sections as $section) {
    if (!isset($section['order']) || $section['order'] === '' || $section['order'] === null) {
        $section['order'] = $orderFallback;
    }
    if (isset($section['key'])) {
        $sectionSettings[$section['key']] = $section;
    }
    $orderFallback++;
}

// Bölüm sırasını oku (tanımsızsa alta atar)
function getSectionOrder($key, $default = 999) {
    global $sectionSettings;
    if (isset($sectionSettings[$key]['order']) && $sectionSettings[$key]['order'] !== '' && $sectionSettings[$key]['order'] !== null) {
        return (int)$sectionSettings[$key]['order'];
    }
    return $default;
}

// Helper function - section aktif mi kontrol et
function isSectionActive($key) {
    global $sectionSettings;
    return isset($sectionSettings[$key]) && ($sectionSettings[$key]['is_active'] ?? false);
}

// Helper function - section verisi al (çoklu dil destekli)
function getSectionData($key, $field, $default = '') {
    global $sectionSettings;
    if (!isset($sectionSettings[$key])) {
        return $default;
    }
    $data = $sectionSettings[$key];
    $value = _f($data, $field);
    return !empty($value) ? $value : $default;
}

// Blog tarihi Türkçe ay adlarını destekleyecek şekilde biçimlendir
function formatBlogDate($dateStr) {
    if (empty($dateStr)) {
        return '';
    }
    $months = [
        'Ocak' => '01', 'Şubat' => '02', 'Subat' => '02', 'Mart' => '03', 'Nisan' => '04',
        'Mayıs' => '05', 'Mayis' => '05', 'Haziran' => '06', 'Temmuz' => '07', 'Ağustos' => '08', 'Agustos' => '08',
        'Eylül' => '09', 'Eylul' => '09', 'Ekim' => '10', 'Kasım' => '11', 'Kasim' => '11', 'Aralık' => '12', 'Aralik' => '12'
    ];

    $normalized = trim($dateStr);
    foreach ($months as $tr => $num) {
        $normalized = str_ireplace($tr, $num, $normalized);
    }

    // "15 11 2024" veya "15 11 2024" formatını strtotime için uygun hale getir
    $normalized = str_replace(['.', ','], ' ', $normalized);
    $normalized = preg_replace('/\s+/', ' ', $normalized);

    $ts = strtotime($normalized);
    if ($ts !== false && $ts > 0) {
        return date('d.m.Y', $ts);
    }

    return $dateStr; // parse edilemezse orijinalini göster
}

// Slider verilerini al
$sliders = Database::where(SLIDERS_FILE, 'is_active', true);
usort($sliders, function($a, $b) {
    return ($a['order'] ?? 999) <=> ($b['order'] ?? 999);
});

// Trust Badges
$trustBadges = Database::where(TRUST_BADGES_FILE, 'is_active', true);
usort($trustBadges, function($a, $b) {
    return ($a['order'] ?? 999) <=> ($b['order'] ?? 999);
});

// Statistics
$statistics = Database::where(STATISTICS_FILE, 'is_active', true);
usort($statistics, function($a, $b) {
    return ($a['order'] ?? 999) <=> ($b['order'] ?? 999);
});

// Kategorileri al (sadece ana kategoriler - parent_id = 0)
$allCategories = Database::where(CATEGORIES_FILE, 'is_active', true);
$categories = array_filter($allCategories, function($cat) {
    return ($cat['parent_id'] ?? 0) == 0;
});
usort($categories, function($a, $b) {
    return ($a['order'] ?? 999) <=> ($b['order'] ?? 999);
});
$categories = array_slice($categories, 0, 8);

// Öne çıkan ürünler (is_featured = true, max 7)
$allActiveProducts = Database::where(PRODUCTS_FILE, 'is_active', true);
$products = array_filter($allActiveProducts, fn($p) => $p['is_featured'] ?? false);
$products = array_slice(array_values($products), 0, 7);

// Features
$features = Database::where(FEATURES_FILE, 'is_active', true);
usort($features, function($a, $b) {
    return ($a['order'] ?? 999) <=> ($b['order'] ?? 999);
});

// Certifications
$certifications = Database::where(CERTIFICATIONS_FILE, 'is_active', true);
usort($certifications, function($a, $b) {
    return ($a['order'] ?? 999) <=> ($b['order'] ?? 999);
});

// Testimonials
$testimonials = Database::where(TESTIMONIALS_FILE, 'is_active', true);
usort($testimonials, function($a, $b) {
    return ($a['order'] ?? 999) <=> ($b['order'] ?? 999);
});

// Partners
$partners = Database::where(PARTNERS_FILE, 'is_active', true);
usort($partners, function($a, $b) {
    return ($a['order'] ?? 999) <=> ($b['order'] ?? 999);
});

// Slogan Banners
$sloganBanners = Database::where(SLOGAN_BANNERS_FILE, 'is_active', true);
usort($sloganBanners, function($a, $b) {
    return ($a['order'] ?? 999) <=> ($b['order'] ?? 999);
});

// Helper function - belirli pozisyondaki slogan bannerları render et
function renderSloganBanners($position) {
    global $sloganBanners;
    foreach ($sloganBanners as $banner) {
        if (($banner['position'] ?? '') === $position) {
            $bgStyle = '';
            // Resim varsa resim kullan, yoksa renk
            if (!empty($banner['background_image'])) {
                $bgStyle = 'background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url(' . BASE_URL . '/uploads/slogan-banners/' . $banner['background_image'] . '); background-size: cover; background-position: center;';
            } else {
                $bgStyle = 'background-color: ' . ($banner['background_color'] ?? '#1C1C1C') . ';';
            }
            
            $height = ($banner['section_height'] ?? 180) . 'px';
            $textColor = $banner['text_color'] ?? '#D4AF37';
            $letterSpacing = ($banner['letter_spacing'] ?? 15) . 'px';
            $fontSize = ($banner['font_size'] ?? 28) . 'px';
            $text = _f($banner, 'text');
            ?>
            <section class="slogan-banner-section">
                <div style="<?php echo $bgStyle; ?> height: <?php echo $height; ?>; display: flex; align-items: center; justify-content: center;">
                    <div class="container">
                        <h3 class="slogan-banner-text" style="
                            color: <?php echo $textColor; ?>; 
                            font-size: <?php echo $fontSize; ?>; 
                            letter-spacing: <?php echo $letterSpacing; ?>;
                            font-weight: normal;
                            text-align: center;
                            text-transform: uppercase;
                            margin: 0;
                            line-height: 1.4;
                        ">
                            <?php echo htmlspecialchars($text); ?>
                        </h3>
                    </div>
                </div>
            </section>
            <?php
        }
    }
}

// Blog/Timeline
$blogPosts = Database::where(BLOG_FILE, 'is_active', true);
usort($blogPosts, function($a, $b) {
    return ($a['order'] ?? 999) <=> ($b['order'] ?? 999);
});

// Total counts
$totalCategories = count(Database::where(CATEGORIES_FILE, 'is_active', true));
$totalProducts = count(Database::where(PRODUCTS_FILE, 'is_active', true));

include 'includes/header.php';
?>

<section id="hero" class="modern-hero-section" style="margin-top: -1px;">
    <?php if (!empty($sliders)): ?>
        <div id="heroCarousel" class="carousel slide hero-slider carousel-fade" data-bs-ride="carousel" data-bs-interval="6000">
            <div class="carousel-indicators">
                <?php foreach ($sliders as $index => $slider): ?>
                    <button type="button" data-bs-target="#heroCarousel" 
                            data-bs-slide-to="<?php echo $index; ?>" 
                            class="<?php echo $index === 0 ? 'active' : ''; ?>">
                    </button>
                <?php endforeach; ?>
            </div>
            
            <div class="carousel-inner">
                <?php foreach ($sliders as $index => $slider): ?>
                    <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                        <div class="hero-image-wrapper">
                            <img src="<?php echo BASE_URL; ?>/uploads/sliders/<?php echo $slider['image']; ?>" 
                                 class="d-block w-100 ken-burns-img" 
                                 alt="<?php echo htmlspecialchars(_f($slider, 'title')); ?>">
                        </div>
                        <div class="hero-overlay-gradient"></div>
                        
                        <?php $slideNumber = str_pad($index + 1, 2, '0', STR_PAD_LEFT); ?>
                        <div class="carousel-caption hero-caption-modern">
                            <div class="container">
                                <div class="row align-items-center" style="height: 100%;">
                                    <div class="col-lg-8 col-md-10 col-12">
                                        <div class="slide-content-wrapper">
                                            <div class="slide-number-wrap mb-3">
                                                <span class="slide-number"><?php echo $slideNumber; ?></span>
                                                <span class="slide-number-line"></span>
                                            </div>
                                            
                                            <?php if (!empty(_f($slider, 'subtitle'))): ?>
                                                <div class="slide-kicker animate-element" style="transition-delay: 0.2s;"><?php echo htmlspecialchars(_f($slider, 'subtitle')); ?></div>
                                            <?php endif; ?>
                                            
                                            <h2 class="slide-title animate-element" style="transition-delay: 0.4s;"><?php echo htmlspecialchars(_f($slider, 'title')); ?></h2>
                                            
                                            <?php if (!empty(_f($slider, 'description'))): ?>
                                                <p class="slide-description animate-element" style="transition-delay: 0.6s;"><?php echo htmlspecialchars(_f($slider, 'description')); ?></p>
                                            <?php endif; ?>
                                            
                                            <?php if (!empty($slider['button_link']) && !empty(_f($slider, 'button_text'))): ?>
                                                <div class="slide-btn-wrap animate-element" style="transition-delay: 0.8s;">
                                                    <a href="<?php echo BASE_URL . $slider['button_link']; ?>" class="slide-ghost-btn">
                                                        <?php echo htmlspecialchars(_f($slider, 'button_text')); ?> 
                                                        <i class="fas fa-arrow-right ms-2"></i>
                                                    </a>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="scroll-down-wrap animate-element" style="transition-delay: 1.2s;">
                <a href="#after-hero-content" class="scroll-down-btn">
                    <span class="mouse">
                        <span class="wheel"></span>
                    </span>
                    <span class="text">Aşağı Kaydır</span>
                </a>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    <?php else: ?>
        <div style="background: linear-gradient(135deg, #0A2463 0%, #3E92CC 100%); min-height: 90vh; display: flex; align-items: center; justify-content: center; color: white; text-align: center; position: relative; overflow: hidden;">
            <div class="container" style="position: relative; z-index: 2;">
                <h1 style="font-size: 4rem; font-weight: 800; margin-bottom: 25px; letter-spacing: -1px;">
                    <?php echo getSetting('site_name', SITE_NAME); ?>
                </h1>
                <p style="font-size: 1.5rem; opacity: 0.9; max-width: 800px; margin: 0 auto 40px; line-height: 1.7; font-weight: 300;">
                    <?php echo getSetting('site_description', SITE_DESCRIPTION); ?>
                </p>
                <div>
                    <a href="products.php" class="btn btn-light btn-lg" style="padding: 18px 50px; font-weight: 600; border-radius: 50px; box-shadow: 0 15px 50px rgba(0,0,0,0.2); color: #0A2463;">
                        <?php _e('categories.view_products'); ?> <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</section>
<div id="after-hero-content"></div>

<?php renderSloganBanners('after_slider'); ?>

    <?php $orderedSectionsContent = []; ?>

<?php if (isSectionActive('trust_badges') && !empty($trustBadges)) {
        ob_start(); ?>
    <section class="trust-badges">
        <div class="container">
            <div class="row g-4">
                <?php foreach ($trustBadges as $index => $badge): ?>
                    <div class="col-lg-3 col-md-6">
                        <div class="trust-badge-card">
                            <div class="trust-badge-icon">
                                <i class="fas <?php echo htmlspecialchars($badge['icon']); ?>"></i>
                            </div>
                            <span class="trust-badge-number"><?php echo htmlspecialchars(_f($badge, 'number')); ?></span>
                            <h5 class="trust-badge-title"><?php echo htmlspecialchars(_f($badge, 'title')); ?></h5>
                            <p class="trust-badge-text"><?php echo htmlspecialchars(_f($badge, 'description')); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php
        $orderedSectionsContent[] = [
            'key' => 'trust_badges',
            'order' => getSectionOrder('trust_badges'),
            'content' => ob_get_clean()
        ];
    } ?>

<?php if (isSectionActive('statistics') && !empty($statistics)) {
    ob_start(); ?>
<section class="premium-stats-section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 style="font-size: 48px; font-weight: normal; color: white; margin-bottom: 20px; letter-spacing: -1px;">
                <?php echo getSectionData('statistics', 'title', 'Rakamlarla Başarımız'); ?>
            </h2>
            <p style="font-size: 20px; color: rgba(255,255,255,0.9); max-width: 700px; margin: 0 auto; font-weight: normal;">
                <?php echo getSectionData('statistics', 'description', 'Müşteri memnuniyeti ve kalite odaklı yaklaşımımızın somut göstergeleri'); ?>
            </p>
        </div>
        
        <div class="row">
            <?php foreach ($statistics as $index => $stat): ?>
                <div class="col-lg-3 col-md-6">
                    <div class="premium-stat-box">
                        <div class="premium-stat-icon">
                            <i class="fas <?php echo htmlspecialchars($stat['icon']); ?>"></i>
                        </div>
                        <div class="premium-stat-number"><?php echo htmlspecialchars(_f($stat, 'number')); ?></div>
                        <div class="premium-stat-label"><?php echo htmlspecialchars(_f($stat, 'title')); ?></div>
                        <div class="premium-stat-sublabel"><?php echo htmlspecialchars(_f($stat, 'subtitle')); ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php
    $orderedSectionsContent[] = [
        'key' => 'statistics',
        'order' => getSectionOrder('statistics'),
        'content' => ob_get_clean()
    ];
} ?>

<?php if (isSectionActive('categories') && !empty($categories)) {
    ob_start(); ?>
<section style="padding: 40px 0 80px 0; background: white;">
    <div class="container">
        <div class="text-center mb-5">
            <span style="display: inline-block; background: linear-gradient(135deg, #0A2463 0%, #3E92CC 100%); color: white; padding: 8px 20px; border-radius: 30px; font-size: 14px; font-weight: normal; letter-spacing: 0.5px; margin-bottom: 20px;">
                <?php echo getSectionData('categories', 'subtitle', 'ÜRÜN KATEGORİLERİ'); ?>
            </span>
            <h2 style="font-size: 48px; font-weight: normal; color: #0f172a; margin-bottom: 20px; letter-spacing: -1px;">
                <?php echo getSectionData('categories', 'title', 'Kapsamlı Ürün Çözümlerimiz'); ?>
            </h2>
            <p style="font-size: 18px; color: #64748b; max-width: 800px; margin: 0 auto; line-height: 1.8; font-weight: normal;">
                <?php echo getSectionData('categories', 'description', 'Her sektöre özel elektrik ve kablo çözümleri ile projelerinize değer katıyoruz'); ?>
            </p>
        </div>
        
        <div class="row g-4">
            <?php foreach ($categories as $index => $category): ?>
                <div class="col-md-6 col-lg-3">
                    <a href="products.php?category=<?php echo $category['id']; ?>" class="modern-home-cat-card">
                        <div class="home-cat-img-wrapper">
                            <?php if (!empty($category['image'])): ?>
                                <img src="<?php echo BASE_URL; ?>/uploads/categories/<?php echo $category['image']; ?>" 
                                     alt="<?php echo htmlspecialchars(_f($category, 'name')); ?>">
                            <?php else: ?>
                                <div class="no-cat-img-home">
                                    <i class="fas fa-boxes"></i>
                                </div>
                            <?php endif; ?>
                            <div class="home-cat-overlay"></div>
                            
                            <div class="home-cat-content">
                                <h3 class="home-cat-title"><?php echo htmlspecialchars(_f($category, 'name')); ?></h3>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
        
        <?php if ($totalCategories > 8): ?>
        <div class="text-center mt-5">
            <a href="<?php echo getSectionData('categories', 'button_link', 'products.php'); ?>" class="cta-btn-primary" style="text-decoration: none;">
                <?php echo getSectionData('categories', 'button_text', 'Tüm Kategorileri Görüntüle'); ?> <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
        <?php endif; ?>
    </div>
</section>
<?php
    $orderedSectionsContent[] = [
        'key' => 'categories',
        'order' => getSectionOrder('categories'),
        'content' => ob_get_clean()
    ];
} ?>

<?php if (isSectionActive('products') && !empty($products)) {
    ob_start(); ?>
<section style="padding: 120px 0; background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);">
    <div class="container">
        <div class="text-center mb-5">
            <span style="display: inline-block; background: linear-gradient(135deg, #FFB627 0%, #F59E0B 100%); color: white; padding: 8px 20px; border-radius: 30px; font-size: 14px; font-weight: normal; letter-spacing: 0.5px; margin-bottom: 20px;">
                <?php echo getSectionData('products', 'subtitle', 'ÖNE ÇIKAN ÜRÜNLER'); ?>
            </span>
            <h2 style="font-size: 48px; font-weight: normal; color: #0f172a; margin-bottom: 20px; letter-spacing: -1px;">
                <?php echo getSectionData('products', 'title', 'Premium Ürün Portföyümüz'); ?>
            </h2>
            <p style="font-size: 18px; color: #64748b; max-width: 800px; margin: 0 auto; line-height: 1.8; font-weight: normal;">
                <?php echo getSectionData('products', 'description', 'En yüksek kalite standartlarında üretilmiş, sektör lideri ürünlerimizi keşfedin'); ?>
            </p>
        </div>
        
        <div class="row g-4">
            <?php foreach ($products as $index => $product): ?>
                <div class="col-lg-3 col-md-6">
                    <div class="ultra-product-card">
                        <div class="ultra-product-image-wrapper">
                            <?php 
                            $images = !empty($product['images']) ? json_decode($product['images'], true) : [];
                            if (!empty($images)): 
                            ?>
                                <img src="<?php echo BASE_URL; ?>/uploads/products/<?php echo $images[0]; ?>" 
                                     class="ultra-product-image" 
                                     alt="<?php echo htmlspecialchars(_f($product, 'name')); ?>">
                            <?php else: ?>
                                <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%); display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-image fa-4x" style="color: #cbd5e1;"></i>
                                </div>
                            <?php endif; ?>
                            
                            <span class="product-status-badge">YENİ</span>
                            <div class="product-overlay-gradient"></div>
                            
                            <div class="product-quick-view">
                                <a href="<?php echo BASE_URL; ?>/product-detail.php?slug=<?php echo $product['slug']; ?>" class="quick-view-btn">
                                    <i class="fas fa-eye me-2"></i> <?php _e('buttons.view_details'); ?>
                                </a>
                            </div>
                        </div>
                        
                        <div class="ultra-product-body">
                            <?php if (!empty($product['code'])): ?>
                                <span class="product-code-badge">
                                    <?php echo $product['code']; ?>
                                </span>
                            <?php endif; ?>
                            
                            <h5 class="ultra-product-title">
                                <a href="<?php echo BASE_URL; ?>/product-detail.php?slug=<?php echo $product['slug']; ?>" style="text-decoration: none; color: inherit;">
                                    <?php echo htmlspecialchars(_f($product, 'name')); ?>
                                </a>
                            </h5>
                            
                            <p class="ultra-product-description">
                                <?php echo truncate(_f($product, 'description'), 100); ?>
                            </p>
                            
                            <div class="product-meta">
                                <span class="product-category-tag">
                                    <i class="fas fa-tag"></i>
                                    <?php 
                                    $cat = Database::find(CATEGORIES_FILE, $product['category_id']);
                                    echo $cat ? htmlspecialchars(_f($cat, 'name')) : 'Genel';
                                    ?>
                                </span>
                                <?php if (!empty($product['pdf_catalog'])): ?>
                                    <a href="<?php echo BASE_URL; ?>/uploads/products/<?php echo $product['pdf_catalog']; ?>" target="_blank" style="color: #F59E0B; font-size: 20px; text-decoration: none;">
                                        <i class="fas fa-file-pdf"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-5">
            <a href="<?php echo getSectionData('products', 'button_link', 'products.php'); ?>" class="cta-btn-primary" style="text-decoration: none;">
                <?php echo getSectionData('products', 'button_text', 'Tüm Ürünleri İncele'); ?> <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>
<?php
    $orderedSectionsContent[] = [
        'key' => 'products',
        'order' => getSectionOrder('products'),
        'content' => ob_get_clean()
    ];
} ?>

<?php if (isSectionActive('features') && !empty($features)) {
    ob_start(); ?>
<section style="padding: 60px 0 !important; background: linear-gradient(135deg, #0A2463 0%, #3E92CC 100%); position: relative; overflow: hidden;">
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0.05; background-image: url('data:image/svg+xml,<svg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;><g fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;><g fill=&quot;%23ffffff&quot; fill-opacity=&quot;1&quot;><path d=&quot;M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v6h4v4h2V6h4V4H6z&quot;/></g></g></svg>');"></div>
    
    <div class="container" style="position: relative; z-index: 2;">
        <div class="text-center mb-5">
            <?php if (getSectionData('features', 'subtitle')): ?>
                <span style="display: inline-block; background: rgba(255,255,255,0.2); color: white; padding: 8px 20px; border-radius: 30px; font-size: 14px; font-weight: normal; letter-spacing: 0.5px; margin-bottom: 20px; backdrop-filter: blur(10px);">
                    <?php echo getSectionData('features', 'subtitle'); ?>
                </span>
            <?php endif; ?>
            <h2 style="font-size: 48px; font-weight: normal; color: white; margin-bottom: 20px; letter-spacing: -1px;">
                <?php echo getSectionData('features', 'title', 'Neden Bizi Seçmelisiniz?'); ?>
            </h2>
            <?php if (getSectionData('features', 'description')): ?>
                <p style="font-size: 18px; color: rgba(255,255,255,0.9); max-width: 800px; margin: 0 auto; line-height: 1.8; font-weight: normal;">
                    <?php echo getSectionData('features', 'description'); ?>
                </p>
            <?php endif; ?>
        </div>
        
        <div class="row g-4">
            <?php foreach ($features as $index => $feature): ?>
                <div class="col-lg-3 col-md-6">
                    <div class="feature-premium-card">
                        <div class="feature-premium-icon">
                            <i class="fas <?php echo htmlspecialchars($feature['icon']); ?>"></i>
                        </div>
                        <h4 class="feature-premium-title">
                            <?php echo htmlspecialchars(_f($feature, 'title')); ?>
                        </h4>
                        <p class="feature-premium-text">
                            <?php echo htmlspecialchars(_f($feature, 'description')); ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php
    $orderedSectionsContent[] = [
        'key' => 'features',
        'order' => getSectionOrder('features'),
        'content' => ob_get_clean()
    ];
} ?>

<?php if (isSectionActive('showcase_3d') && !empty($products)) {
    ob_start(); ?>
<section class="product-showcase-3d">
    <div class="container">
        <div class="text-center mb-5">
            <h2 style="font-size: 48px; font-weight: normal; color: #0A2463; margin-bottom: 20px; letter-spacing: -1px;">
                <i class="fas fa-cube"></i> <?php echo getSectionData('showcase_3d', 'title', '360° Ürün Vitrini'); ?>
            </h2>
            <p style="font-size: 20px; color: #64748b; max-width: 700px; margin: 0 auto; font-weight: normal;">
                <?php echo getSectionData('showcase_3d', 'description', 'Ürünlerimizi 3D ortamda keşfedin, sürükleyerek döndürün'); ?>
            </p>
        </div>
        
        <div class="showcase-3d-viewer">
            <div class="showcase-3d-stage">
                <?php
                $showcase_products = array_slice($products, 0, 6);
                foreach ($showcase_products as $index => $product):
                    $images = !empty($product['images']) ? json_decode($product['images'], true) : [];
                    $firstImage = !empty($images) ? $images[0] : 'placeholder.jpg';
                ?>
                <div class="showcase-3d-item">
                    <img src="<?php echo BASE_URL; ?>/uploads/products/<?php echo $firstImage; ?>" 
                         alt="<?php echo htmlspecialchars(_f($product, 'name')); ?>"
                         onerror="this.src='<?php echo BASE_URL; ?>/assets/images/placeholder.jpg'">
                    <h3><?php echo htmlspecialchars(_f($product, 'name')); ?></h3>
                    <p><?php echo htmlspecialchars(mb_substr(strip_tags(_f($product, 'description') ?? ''), 0, 60)); ?>...</p>
                    <a href="<?php echo BASE_URL; ?>/contact.php" 
                       class="btn btn-primary btn-sm">
                        <i class="fas fa-info-circle me-1"></i> <?php _e('buttons.get_info'); ?>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="showcase-3d-controls">
                <button data-showcase-prev aria-label="<?php echo __('pagination.previous'); ?>">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button data-showcase-next aria-label="<?php echo __('pagination.next'); ?>">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>
</section>
<?php
    $orderedSectionsContent[] = [
        'key' => 'showcase_3d',
        'order' => getSectionOrder('showcase_3d'),
        'content' => ob_get_clean()
    ];
} ?>

<?php if (isSectionActive('certifications') && !empty($certifications)) {
    ob_start(); ?>
<section class="certifications-section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 style="font-size: 48px; font-weight: normal; color: #0f172a; margin-bottom: 20px; letter-spacing: -1px;">
                <?php echo getSectionData('certifications', 'title', 'Sertifikalarımız & Belgelerimiz'); ?>
            </h2>
            <p style="font-size: 18px; color: #64748b; max-width: 800px; margin: 0 auto; font-weight: normal;">
                <?php echo getSectionData('certifications', 'description', 'Uluslararası standartlara uygun kalite belgelendirmeleri'); ?>
            </p>
        </div>
        
        <div class="row g-4">
            <?php foreach ($certifications as $index => $cert): ?>
                <div class="col-lg-3 col-md-6">
                    <div class="certification-badge">
                        <div class="certification-icon">
                            <i class="fas <?php echo htmlspecialchars($cert['icon'] ?? 'fas fa-certificate'); ?>"></i>
                        </div>
                        <h5 class="certification-title"><?php echo htmlspecialchars(_f($cert, 'title')); ?></h5>
                        <p class="certification-text"><?php echo htmlspecialchars(_f($cert, 'description')); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php
    $orderedSectionsContent[] = [
        'key' => 'certifications',
        'order' => getSectionOrder('certifications'),
        'content' => ob_get_clean()
    ];
} ?>

<?php if (isSectionActive('testimonials') && !empty($testimonials)) {
    ob_start(); ?>
<section class="testimonials-premium">
    <div class="container">
        <div class="text-center mb-5">
            <h2 style="font-size: 48px; font-weight: normal; color: white; margin-bottom: 20px; letter-spacing: -1px;">
                <i class="fas fa-star"></i> <?php echo getSectionData('testimonials', 'title', 'Müşteri Yorumları'); ?>
            </h2>
            <p style="font-size: 20px; color: rgba(255,255,255,0.9); max-width: 700px; margin: 0 auto; font-weight: normal;">
                <?php echo getSectionData('testimonials', 'description', 'Binlerce kurumsal müşterimizin deneyimleri'); ?>
            </p>
        </div>
        
        <div class="row g-4">
            <?php foreach (array_slice($testimonials, 0, 3) as $index => $testimonial): ?>
                <div class="col-lg-4">
                    <div class="testimonial-card-premium">
                        <div class="testimonial-avatar">
                            <img src="<?php echo BASE_URL; ?>/assets/images/user.png" alt="<?php echo htmlspecialchars(_f($testimonial, 'name')); ?>">
                        </div>
                        <p class="testimonial-text">
                            "<?php echo htmlspecialchars(_f($testimonial, 'text')); ?>"
                        </p>
                        <h5 class="testimonial-author"><?php echo htmlspecialchars(_f($testimonial, 'name')); ?></h5>
                        <p class="testimonial-position">
                            <?php echo htmlspecialchars(_f($testimonial, 'position')); ?>
                            <?php if (!empty(_f($testimonial, 'company'))): ?>
                                , <?php echo htmlspecialchars(_f($testimonial, 'company')); ?>
                            <?php endif; ?>
                        </p>
                        <div class="testimonial-rating">
                            <?php 
                            $rating = $testimonial['rating'] ?? 5;
                            for ($i = 1; $i <= 5; $i++): 
                            ?>
                                <i class="fas fa-star<?php echo $i > $rating ? '-o' : ''; ?>"></i>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php
    $orderedSectionsContent[] = [
        'key' => 'testimonials',
        'order' => getSectionOrder('testimonials'),
        'content' => ob_get_clean()
    ];
} ?>

<?php if (isSectionActive('partners') && !empty($partners)) {
    ob_start(); ?>
<section class="partners-section py-0">
    <div class="container">
        <div class="text-center mb-3">
            <h2 style="font-size: 48px; font-weight: normal; color: #0A2463; margin-bottom: 10px; letter-spacing: -1px;">
                <i class="fas fa-handshake"></i> <?php echo getSectionData('partners', 'title', 'İş Ortaklarımız'); ?>
            </h2>
            <p style="font-size: 18px; color: #64748b; font-weight: normal; margin-bottom: 0;">
                <?php echo getSectionData('partners', 'description', "Türkiye'nin önde gelen markaları ile çalışıyoruz"); ?>
            </p>
        </div>
    </div>
    
    <div class="partners-carousel-track">
        <?php foreach ($partners as $partner): 
            $logoSrc = '';
            if (!empty($partner['logo'])) {
                if (filter_var($partner['logo'], FILTER_VALIDATE_URL)) {
                    $logoSrc = $partner['logo'];
                } else {
                    $logoSrc = BASE_URL . '/uploads/partners/' . $partner['logo'];
                }
            }
        ?>
            <div class="partner-logo-wrapper">
                <?php if (!empty($partner['url'])): ?>
                    <a href="<?php echo htmlspecialchars($partner['url']); ?>" target="_blank" rel="noopener noreferrer">
                <?php endif; ?>
                    <img src="<?php echo $logoSrc; ?>" 
                         alt="<?php echo htmlspecialchars($partner['name']); ?>" 
                         class="partner-logo"
                         onerror="this.src='<?php echo BASE_URL; ?>/assets/images/placeholder.jpg'">
                <?php if (!empty($partner['url'])): ?>
                    </a>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php
    $orderedSectionsContent[] = [
        'key' => 'partners',
        'order' => getSectionOrder('partners'),
        'content' => ob_get_clean()
    ];
} ?>

<?php if (isSectionActive('blog') && !empty($blogPosts)) {
    ob_start(); ?>
<section class="blog-timeline">
    <div class="timeline-line"></div>
    <div class="container">
        <div class="text-center mb-5">
            <h2 style="font-size: 48px; font-weight: normal; color: #0A2463; margin-bottom: 20px; letter-spacing: -1px;">
                <i class="fas fa-newspaper"></i> <?php echo getSectionData('blog', 'title', 'Haberler & Duyurular'); ?>
            </h2>
            <p style="font-size: 18px; color: #64748b; max-width: 800px; margin: 0 auto; font-weight: normal;">
                <?php echo getSectionData('blog', 'description', 'Sektördeki gelişmeler ve şirket haberlerimiz'); ?>
            </p>
        </div>
        
        <?php foreach (array_slice($blogPosts, 0, 4) as $post): ?>
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <span class="timeline-date"><?php echo htmlspecialchars(formatBlogDate($post['date'])); ?></span>
                <div class="timeline-content">
                    <h3><?php echo htmlspecialchars(_f($post, 'title')); ?></h3>
                    <p><?php echo htmlspecialchars(_f($post, 'description')); ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php
    $orderedSectionsContent[] = [
        'key' => 'blog',
        'order' => getSectionOrder('blog'),
        'content' => ob_get_clean()
    ];
} ?>

<?php if (isSectionActive('cta')) {
    ob_start(); ?>
<section class="premium-cta-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 mb-4 mb-lg-0">
                <div class="cta-content">
                    <h2 class="cta-title">
                        <?php echo getSectionData('cta', 'title', 'Projeleriniz İçin Özel Çözümler mi Arıyorsunuz?'); ?>
                    </h2>
                    <p class="cta-subtitle">
                        <?php echo getSectionData('cta', 'description', 'Uzman ekibimiz size en uygun ürün ve hizmetleri sunmak için hazır. Hemen iletişime geçin, projenize özel fiyat teklifi alalım.'); ?>
                    </p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="cta-buttons">
                    <a href="tel:<?php echo getSetting('contact_phone'); ?>" class="cta-btn-primary" style="text-decoration: none;">
                        <i class="fas fa-phone me-2"></i> <?php echo getSectionData('cta', 'button_text', 'Bizi Arayın'); ?>
                    </a>
                    <a href="mailto:<?php echo getSetting('contact_email'); ?>" class="cta-btn-secondary" style="text-decoration: none;">
                        <i class="fas fa-envelope me-2"></i> <?php echo getSectionData('cta', 'button_text_2', 'Email Gönderin'); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
    $orderedSectionsContent[] = [
        'key' => 'cta',
        'order' => getSectionOrder('cta'),
        'content' => ob_get_clean()
    ];
} ?>

<?php
usort($orderedSectionsContent, function($a, $b) {
    return ($a['order'] ?? 999) <=> ($b['order'] ?? 999);
});

foreach ($orderedSectionsContent as $section) {
    echo $section['content'];
    renderSloganBanners('after_' . $section['key']);
}

renderSloganBanners('before_footer');
?>

<style>
.modern-home-cat-card {
    display: block;
    text-decoration: none;
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
    height: 100%;
}

.modern-home-cat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(10, 36, 99, 0.12);
}

.home-cat-img-wrapper {
    position: relative;
    height: 250px;
    overflow: hidden;
    background: #0A2463;
}

.home-cat-img-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0.9;
    transition: transform 0.5s ease;
}

.modern-home-cat-card:hover .home-cat-img-wrapper img {
    transform: scale(1.05);
    opacity: 0.7;
}

.no-cat-img-home {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: rgba(255,255,255,0.3);
    font-size: 60px;
}

.home-cat-overlay {
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: linear-gradient(to top, rgba(10, 36, 99, 0.9) 0%, transparent 100%);
    pointer-events: none;
}

/* GÜNCELLENEN İÇERİK STİLİ */
.home-cat-content {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    padding: 20px;
    z-index: 2;
    text-align: center; /* ORTALANDI */
}

.home-cat-title {
    color: white;
    font-size: 1.2rem;
    font-weight: 600;
    margin: 0; /* Boşluklar sıfırlandı */
    text-shadow: 0 2px 4px rgba(0,0,0,0.3);
}

/* SLIDER GÜNCELLEMELERİ İÇİN CSS */
.modern-hero-section {
    height: 90vh;
    min-height: 600px;
    background: #0A2463;
    overflow: hidden;
    position: relative;
}

.hero-slider, .carousel-inner, .carousel-item, .hero-image-wrapper {
    height: 100%;
}

/* Ken Burns Efekti */
.ken-burns-img {
    height: 100%;
    object-fit: cover;
    animation: kenBurns 25s ease-in-out infinite alternate;
}

@keyframes kenBurns {
    0% { transform: scale(1); }
    100% { transform: scale(1.15); }
}

/* Lacivert Gradient Overlay */
.hero-overlay-gradient {
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: linear-gradient(to right, rgba(10, 36, 99, 0.95) 0%, rgba(10, 36, 99, 0.8) 40%, rgba(10, 36, 99, 0.4) 100%);
    z-index: 1;
}

.hero-caption-modern {
    z-index: 2;
    bottom: 0;
    top: 0;
    left: 0;
    right: 0;
    padding: 0;
    text-align: left;
}

/* İçerik Stilleri ve Animasyonlar */
.slide-content-wrapper {
    padding: 20px;
}

.slide-number-wrap {
    display: flex;
    align-items: center;
    gap: 15px;
    opacity: 0; /* Başlangıçta gizli */
    transform: translateY(30px);
    transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.carousel-item.active .slide-number-wrap {
    opacity: 1;
    transform: translateY(0);
    transition-delay: 0.1s;
}

.slide-number {
    font-size: 1.2rem;
    font-weight: 700;
    color: #FFB627; /* Altın rengi */
}

.slide-number-line {
    height: 2px;
    width: 60px;
    background: #FFB627;
}

/* Animasyonlu Elemanlar */
.animate-element {
    opacity: 0;
    transform: translateY(40px);
    transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.carousel-item.active .animate-element {
    opacity: 1;
    transform: translateY(0);
}

.slide-kicker {
    font-size: 1.1rem;
    font-weight: 600;
    color: #FFB627; /* Altın rengi */
    margin-bottom: 10px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.slide-title {
    font-size: 4rem;
    font-weight: 800;
    color: white;
    margin-bottom: 20px;
    line-height: 1.1;
    text-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.slide-description {
    font-size: 1.25rem;
    color: rgba(255,255,255,0.9);
    max-width: 600px;
    margin-bottom: 35px;
    font-weight: 300;
    line-height: 1.6;
}

.slide-ghost-btn {
    display: inline-flex;
    align-items: center;
    padding: 15px 40px;
    background: transparent;
    border: 2px solid rgba(255,255,255,0.3);
    color: white;
    font-size: 1rem;
    font-weight: 600;
    border-radius: 50px;
    text-decoration: none;
    transition: all 0.3s ease;
    backdrop-filter: blur(5px);
}

.slide-ghost-btn:hover {
    background: #FFB627; /* Altın rengi hover */
    border-color: #FFB627;
    color: #0A2463; /* Lacivert yazı */
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}

/* Slider Kontrolleri */
.carousel-indicators {
    bottom: 40px;
}

.carousel-indicators button {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    margin: 0 6px;
    background-color: rgba(255,255,255,0.3);
    border: none;
    transition: all 0.3s;
}

.carousel-indicators button.active {
    background-color: #FFB627;
    transform: scale(1.2);
}

/* Scroll Down İkonu */
.scroll-down-wrap {
    position: absolute;
    bottom: 30px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 10;
    text-align: center;
}
.carousel-item.active .scroll-down-wrap { /* Aktif slaytta görünür */
     opacity: 1;
     transform: translateX(-50%) translateY(0);
}

.scroll-down-btn {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-decoration: none;
    color: rgba(255,255,255,0.7);
    transition: color 0.3s;
}

.scroll-down-btn:hover {
    color: #FFB627;
}

.scroll-down-btn .mouse {
    width: 26px;
    height: 42px;
    border: 2px solid currentColor;
    border-radius: 15px;
    position: relative;
    margin-bottom: 8px;
}

.scroll-down-btn .wheel {
    width: 4px;
    height: 8px;
    background: currentColor;
    border-radius: 2px;
    position: absolute;
    top: 8px;
    left: 50%;
    transform: translateX(-50%);
    animation: scrollWheel 1.5s infinite;
}

.scroll-down-btn .text {
    font-size: 0.85rem;
    font-weight: 500;
    letter-spacing: 1px;
    text-transform: uppercase;
}

@keyframes scrollWheel {
    0% { opacity: 1; top: 8px; }
    100% { opacity: 0; top: 24px; }
}

/* Mobil Uyumluluk */
@media (max-width: 991px) {
    .slide-title { font-size: 3rem; }
    .slide-description { font-size: 1.1rem; }
}

@media (max-width: 768px) {
    .modern-hero-section { height: 80vh; min-height: 500px; }
    .slide-title { font-size: 2.5rem; }
    .hero-overlay-gradient {
        background: linear-gradient(to bottom, rgba(10, 36, 99, 0.8) 0%, rgba(10, 36, 99, 0.95) 100%);
    }
    .hero-caption-modern { text-align: center; }
    .slide-number-wrap { justify-content: center; }
    .slide-description { margin: 0 auto 30px; }
    .scroll-down-wrap { display: none; } /* Mobilde gizle */
}
</style>

<?php include 'includes/footer.php'; ?>