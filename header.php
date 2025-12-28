<?php
$themeVariables = include __DIR__ . '/theme-variables.php';
$themeVarValues = [];
$lockedThemeVars = ['transition-premium', 'transition-smooth'];
foreach ($themeVariables as $cssVar => $meta) {
    $settingKey = $meta['setting_key'] ?? ('theme_var_' . str_replace('-', '_', $cssVar));
    if (in_array($cssVar, $lockedThemeVars, true)) {
        $themeVarValues[$cssVar] = $meta['default'];
        continue;
    }
    $value = getSetting($settingKey, $meta['default']);
    $themeVarValues[$cssVar] = $value !== '' ? $value : $meta['default'];
}
?>
<!DOCTYPE html>
<html lang="<?php echo currentLang(); ?>" dir="<?php echo langDirection(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo getSetting('site_description', SITE_DESCRIPTION); ?>">
    <meta name="keywords" content="<?php echo getSetting('site_keywords', ''); ?>">
    <title><?php echo $pageTitle ?? getSetting('site_name', SITE_NAME); ?></title>
    
    <?php 
        $faviconSetting = getSetting('favicon');
        $faviconUrl = $faviconSetting 
            ? (BASE_URL . '/uploads/images/' . $faviconSetting)
            : (BASE_URL . '/assets/images/placeholder.jpg');
    ?>
    <link rel="icon" href="<?php echo $faviconUrl; ?>">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;500;600;700;800;900&display=swap&subset=latin-ext" rel="stylesheet">
    
    <link href="<?php echo BASE_URL; ?>/assets/vendors/bootstrap/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/vendors/fontawesome/all.min.css">
    
    <link href="<?php echo BASE_URL; ?>/assets/vendors/aos/aos.css" rel="stylesheet">

    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/theme-variables.css">
    
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/ultra-premium-theme.css">
    
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/next-level-enterprise.css">
    
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/corporate-theme.css">
    
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">

    <style>
    :root {
        <?php foreach ($themeVarValues as $cssVar => $value): ?>
        --<?php echo $cssVar; ?>: <?php echo htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); ?>;
        <?php endforeach; ?>
    }

    /* --- DİL SEÇİCİ SWAP EFEKTİ (Yazı Gider Bayrak Gelir) --- */

    .language-switcher .lang-item {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        padding: 5px;
        width: 35px; /* Sabit genişlik: Zıplamayı önler */
        height: 30px;
        vertical-align: middle;
        cursor: pointer;
    }

    /* 1. Metin Stili (TR/EN) */
    .language-switcher .lang-text {
        font-weight: 700;
        font-size: 14px;
        color: #64748b;
        transition: opacity 0.3s ease, transform 0.3s ease;
        position: relative;
        z-index: 2;
        display: inline-block;
    }

    /* 2. Bayrak Stili (Gizli Katman) */
    .language-switcher .lang-flag-swap {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%) scale(0.5); /* Küçük başla */
        opacity: 0; /* Başlangıçta görünmez */
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); /* Yaylanma efekti */
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Bayrak Görseli Ayarları */
    .language-switcher .lang-flag-swap img {
        width: 24px !important;
        height: 24px !important;
        object-fit: cover;
        border-radius: 50%; /* Yuvarlak bayrak */
        box-shadow: 0 3px 6px rgba(0,0,0,0.15); /* Hafif gölge */
        display: block;
    }

    /* --- HOVER DURUMLARI --- */
    
    /* Mouse üzerine gelince: Metin kaybolur */
    .language-switcher .lang-item:hover .lang-text,
    .language-switcher .lang-item.active:hover .lang-text {
        opacity: 0;
        transform: scale(0.8);
    }

    /* Mouse üzerine gelince: Bayrak belirir */
    .language-switcher .lang-item:hover .lang-flag-swap,
    .language-switcher .lang-item.active:hover .lang-flag-swap {
        opacity: 1;
        transform: translate(-50%, -50%) scale(1);
    }

    /* Aktif dil rengi */
    .language-switcher .lang-item.active .lang-text {
        color: #0A2463;
    }

    /* Ayırıcı Çizgi */
    .lang-separator {
        color: #e2e8f0;
        font-size: 12px;
        margin: 0 2px;
    }

    /* --- ARAMA STİLLERİ --- */
    .navbar-search { position: relative; z-index: 1060; }
    .search-wrapper { position: relative; background: white; border-radius: 20px; z-index: 1061; }
    .search-results-dropdown {
        position: absolute; top: 100%; right: 0; width: 350px; background: white;
        border-radius: 12px; box-shadow: 0 10px 40px rgba(0,0,0,0.15); display: none;
        padding: 15px; margin-top: 10px; z-index: 1062; border: 1px solid #eee;
    }
    .search-results-dropdown.show { display: block; }
    .search-overlay {
        position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;
        background: rgba(0, 0, 0, 0.5); z-index: 1050; display: none; backdrop-filter: blur(2px);
    }
    .search-overlay.show { display: block; }
    .search-result-item { display: flex; align-items: center; padding: 10px; border-bottom: 1px solid #f5f5f5; text-decoration: none; color: #333; transition: background 0.2s; }
    .search-result-item:hover { background: #f8f9fa; color: #0A2463; }
    .search-result-item:last-child { border-bottom: none; }
    .result-image img { width: 40px; height: 40px; object-fit: cover; border-radius: 6px; margin-right: 10px; }
    .result-info { display: flex; flex-direction: column; }
    .result-name { font-weight: 600; font-size: 14px; }
    .result-meta { font-size: 12px; color: #888; }
    .search-section-title { font-size: 12px; text-transform: uppercase; color: #888; margin-bottom: 5px; padding-left: 10px; font-weight: 700; }
    .search-view-all { text-align: center; margin-top: 10px; padding-top: 10px; border-top: 1px solid #eee; }
    .search-view-all a { font-size: 13px; font-weight: 600; color: #0A2463; text-decoration: none; }
    </style>

</head>
<?php
    $isHomePage = basename($_SERVER['PHP_SELF']) === 'index.php';
    $bodyClasses = [];
    if ($isHomePage) { $bodyClasses[] = 'home-page'; }
?>
<body class="<?php echo implode(' ', $bodyClasses); ?>">
    
    <nav class="navbar navbar-expand-lg navbar-light bg-light" style="position: relative; z-index: 1055;">
        <div class="container">
            <a class="navbar-brand" href="<?php echo BASE_URL; ?>">
                <?php 
                $siteLogo = getSetting('site_logo');
                if ($siteLogo): 
                ?>
                <img src="<?php echo BASE_URL; ?>/uploads/images/<?php echo $siteLogo; ?>" alt="<?php echo getSetting('site_name', SITE_NAME); ?>" class="navbar-logo">
                <?php else: ?>
                <span class="navbar-brand-text"><?php echo getSetting('site_name', SITE_NAME); ?></span>
                <?php endif; ?>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActive('index.php'); ?>" href="<?php echo BASE_URL; ?>">
                            <?php _e('nav.home'); ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'categories.php' || basename($_SERVER['PHP_SELF']) == 'products.php') ? 'active' : ''; ?>"  href="<?php echo BASE_URL; ?>/categories.php">
                            <?php _e('nav.products'); ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActive('about.php'); ?>" href="<?php echo BASE_URL; ?>/about.php">
                            <?php _e('nav.about'); ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActive('price-lists.php'); ?>" href="<?php echo BASE_URL; ?>/price-lists.php">
                            <?php echo (currentLang() == 'en') ? 'Price Lists' : 'Fiyat Listeleri'; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActive('contact.php'); ?>" href="<?php echo BASE_URL; ?>/contact.php">
                            <?php _e('nav.contact'); ?>
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center ms-lg-auto gap-3">
                    <div class="navbar-search me-2 me-lg-3">
                        <div class="search-wrapper" id="navbarSearchWrapper" aria-expanded="false">
                            <input type="text" id="navbarSearchInput" class="form-control" placeholder="<?php _e('buttons.search'); ?>..." autocomplete="off">
                            <button type="button" id="navbarSearchBtn" class="search-btn" aria-label="<?php _e('buttons.search'); ?>">
                                <i class="fas fa-search"></i>
                            </button>
                            <div id="searchResultsDropdown" class="search-results-dropdown">
                                <div class="search-loading">
                                    <i class="fas fa-spinner fa-spin"></i> <?php _e('messages.loading'); ?>
                                </div>
                                <div class="search-results-content"></div>
                            </div>
                        </div>
                    </div>

                    <?php 
                    $activeLanguages = activeLanguages();
                    if (count($activeLanguages) > 1): 
                    ?>
                    <div class="language-switcher">
                        <?php 
                        $langLinks = [];
                        foreach ($activeLanguages as $langCode => $langData): 
                            $isCurrentLang = ($langCode === currentLang());
                            
                            // Bayrak görselini hazırla
                            $flagImgHtml = '';
                            if (!empty($langData['flag_image'])) {
                                $flagImgHtml = '<img src="' . BASE_URL . '/uploads/flags/' . $langData['flag_image'] . '" alt="' . $langData['name'] . '">';
                            } elseif (!empty($langData['flag'])) {
                                $flagImgHtml = '<span class="lang-flag-emoji" style="font-size:20px;">' . $langData['flag'] . '</span>';
                            }
                            
                            // Swap yapısı: Hem metin hem bayrak aynı kutuda
                            // Metin (default görünür)
                            $textPart = '<span class="lang-text">' . strtoupper($langCode) . '</span>';
                            // Bayrak (default gizli, hoverda görünür)
                            $flagPart = '<span class="lang-flag-swap">' . $flagImgHtml . '</span>';
                            
                            // İçerik birleşimi
                            $innerContent = $textPart . $flagPart;

                            if ($isCurrentLang) {
                                // Aktif dil (Tıklanamaz span)
                                $langLinks[] = '<span class="lang-item active">' . $innerContent . '</span>';
                            } else {
                                // Diğer diller (Link)
                                $langLinks[] = '<a href="' . langSwitchUrl($langCode) . '" class="lang-item">' . $innerContent . '</a>';
                            }
                        endforeach;
                        echo implode('<span class="lang-separator">|</span>', $langLinks);
                        ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
    
    <div id="searchOverlay" class="search-overlay"></div>
    
    <script>
    // Navbar Search Functionality
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('navbarSearchInput');
        const searchBtn = document.getElementById('navbarSearchBtn');
        const searchWrapper = document.getElementById('navbarSearchWrapper');
        const resultsDropdown = document.getElementById('searchResultsDropdown');
        const searchOverlay = document.getElementById('searchOverlay');
        let searchTimeout;
        const ACTIVE_CLASS = 'search-active';
        
        if (!searchInput || !searchBtn || !searchWrapper || !resultsDropdown || !searchOverlay) return;
        searchInput.setAttribute('tabindex', '-1');

        function expandSearch() {
            if (!searchWrapper.classList.contains(ACTIVE_CLASS)) {
                searchWrapper.classList.add(ACTIVE_CLASS);
                searchWrapper.setAttribute('aria-expanded', 'true');
                searchInput.removeAttribute('tabindex');
                searchOverlay.classList.add('show');
            }
        }

        function collapseSearch(force = false) {
            if (!searchWrapper.classList.contains(ACTIVE_CLASS)) return;
            const hasValue = searchInput.value.trim().length > 0;
            if (!force && hasValue) return;
            searchWrapper.classList.remove(ACTIVE_CLASS);
            searchWrapper.setAttribute('aria-expanded', 'false');
            searchInput.setAttribute('tabindex', '-1');
            resultsDropdown.classList.remove('show');
            searchOverlay.classList.remove('show');
        }
        
        function performSearch(query) {
            if (query.length < 3) {
                resultsDropdown.classList.remove('show');
                return;
            }
            resultsDropdown.classList.add('show');
            resultsDropdown.querySelector('.search-loading').style.display = 'block';
            resultsDropdown.querySelector('.search-results-content').innerHTML = '';
            
            fetch('<?php echo BASE_URL; ?>/api/search.php?q=' + encodeURIComponent(query))
                .then(response => response.json())
                .then(data => {
                    resultsDropdown.querySelector('.search-loading').style.display = 'none';
                    let html = '';
                    if (data.products && data.products.length > 0) {
                        html += '<div class="search-section"><h6 class="search-section-title"><i class="fas fa-box"></i> <?php _e('nav.products'); ?></h6>';
                        data.products.forEach(prod => {
                            const imgHtml = prod.image ? '<img src="' + prod.image + '" alt="' + prod.name + '">' : '<div class="no-image"><i class="fas fa-box"></i></div>';
                            html += '<a href="<?php echo BASE_URL; ?>/product-detail.php?slug=' + prod.slug + '" class="search-result-item">' +
                                '<div class="result-image">' + imgHtml + '</div>' +
                                '<div class="result-info"><span class="result-name">' + prod.name + '</span><span class="result-meta">' + (prod.category || '') + (prod.code ? ' • ' + prod.code : '') + '</span></div></a>';
                        });
                        html += '</div>';
                    }
                    if (!data.products?.length && !data.categories?.length) {
                        html = '<div class="search-no-results"><i class="fas fa-search"></i><p><?php _e('messages.not_found'); ?></p></div>';
                    }
                    if (data.products?.length > 0 || data.categories?.length > 0) {
                        html += '<div class="search-view-all"><a href="<?php echo BASE_URL; ?>/products.php?search=' + encodeURIComponent(query) + '"><?php _e('buttons.view_all'); ?> <i class="fas fa-arrow-right"></i></a></div>';
                    }
                    resultsDropdown.querySelector('.search-results-content').innerHTML = html;
                })
                .catch(error => {
                    resultsDropdown.querySelector('.search-loading').style.display = 'none';
                    resultsDropdown.querySelector('.search-results-content').innerHTML = '<div class="search-error"><?php _e('messages.error'); ?></div>';
                });
        }
        
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const query = this.value.trim();
            if (query.length >= 3) {
                searchTimeout = setTimeout(() => { performSearch(query); }, 300);
            } else {
                resultsDropdown.classList.remove('show');
            }
        });
        searchInput.addEventListener('focus', function() { expandSearch(); });
        searchBtn.addEventListener('click', function() {
            if (!searchWrapper.classList.contains(ACTIVE_CLASS)) { expandSearch(); searchInput.focus(); return; }
            const query = searchInput.value.trim();
            if (query.length >= 3) { performSearch(query); }
        });
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') { e.preventDefault(); const query = this.value.trim(); if (query.length >= 3) { performSearch(query); } }
        });
        searchInput.addEventListener('keydown', function(e) { if (e.key === 'Escape') { collapseSearch(true); } });
        searchOverlay.addEventListener('click', function() { collapseSearch(true); });
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.navbar-search') && !e.target.closest('#searchOverlay')) { resultsDropdown.classList.remove('show'); }
        });
    });
    </script>
</body>
</html>