<?php
require_once 'config.php';
$pageTitle = pageTitle(__('nav.products'));

// Tüm aktif kategorileri getir
$allCategories = Database::where(CATEGORIES_FILE, 'is_active', true);
usort($allCategories, function($a, $b) {
    return ($a['order'] ?? 999) <=> ($b['order'] ?? 999);
});

// Sadece ana kategorileri al (parent_id = 0)
$mainCategories = array_filter($allCategories, function($cat) {
    return ($cat['parent_id'] ?? 0) == 0;
});

include 'includes/header.php';
?>

<section style="padding: 40px 0 80px 0; margin-top: -60px; background: #f8f9fa; position: relative; z-index: 1;">
    <div class="container">
        
        <div class="text-center mb-5">
            <h2 style="font-weight: 700; color: #0A2463; margin-bottom: 10px;">Ürün Kategorileri</h2>
            <p style="color: #64748b; max-width: 600px; margin: 0 auto;">İhtiyacınız olan ürün grubunu seçerek detaylı inceleme yapabilirsiniz.</p>
        </div>

        <div class="row g-4">
            <?php foreach ($mainCategories as $index => $category): ?>
                <?php
                // Alt kategorileri kontrol et
                $childCategories = array_filter($allCategories, function($cat) use ($category) {
                    return (int)($cat['parent_id'] ?? 0) === (int)$category['id'];
                });
                $hasChildren = !empty($childCategories);
                
                // Ürün sayısını hesapla
                $totalProductCount = Database::count(PRODUCTS_FILE, 'category_id', $category['id']);
                $childIds = getAllChildCategoryIds($category['id']);
                foreach ($childIds as $cid) {
                    $totalProductCount += Database::count(PRODUCTS_FILE, 'category_id', $cid);
                }
                ?>
                <div class="col-md-6 col-lg-4">
                    <div class="modern-cat-card">
                        
                        <a href="<?php echo BASE_URL; ?>/products.php?category=<?php echo $category['id']; ?>" class="cat-img-link">
                            <div class="cat-img-wrapper">
                                <?php if (!empty($category['image'])): ?>
                                    <img src="<?php echo BASE_URL; ?>/uploads/categories/<?php echo $category['image']; ?>" 
                                         alt="<?php echo htmlspecialchars(_f($category, 'name')); ?>">
                                <?php else: ?>
                                    <div class="no-cat-img">
                                        <i class="fas fa-boxes"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="cat-overlay"></div>
                                <div class="cat-title-wrap">
                                    <h3 class="cat-title"><?php echo htmlspecialchars(_f($category, 'name')); ?></h3>
                                </div>
                            </div>
                        </a>
                        
                        <div class="cat-body">
                            <?php if ($hasChildren): ?>
                                <div class="sub-cat-list">
                                    <?php foreach ($childCategories as $subCat): ?>
                                        <a href="<?php echo BASE_URL; ?>/products.php?category=<?php echo $subCat['id']; ?>" class="sub-cat-item">
                                            <span class="sub-name"><?php echo htmlspecialchars(_f($subCat, 'name')); ?></span>
                                            <i class="fas fa-chevron-right arrow-icon"></i>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="p-4 text-center">
                                    <p class="text-muted mb-0" style="font-size: 0.9rem;">Bu kategoriye ait alt kategori bulunmamaktadır.</p>
                                </div>
                            <?php endif; ?>
                            
                            <div class="cat-footer">
                                <a href="<?php echo BASE_URL; ?>/products.php?category=<?php echo $category['id']; ?>" class="view-all-btn">
                                    Tüm Ürünleri Gör <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <?php if (empty($mainCategories)): ?>
            <div class="text-center py-5">
                <i class="fas fa-folder-open fa-4x text-muted mb-3"></i>
                <h3 class="text-muted"><?php _e('categories.no_categories_found'); ?></h3>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
/* MODERN KATEGORİ KARTI CSS */

.modern-cat-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
    border: 1px solid #f0f0f0;
}

.modern-cat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(10, 36, 99, 0.12);
    border-color: #e2e8f0;
}

/* Görsel Alanı */
.cat-img-wrapper {
    position: relative;
    height: 220px; /* Görsel yüksekliği */
    overflow: hidden;
    background: #0A2463;
}

.cat-img-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0.8;
    transition: transform 0.5s ease;
}

.modern-cat-card:hover .cat-img-wrapper img {
    transform: scale(1.05); /* Hover'da zoom efekti */
    opacity: 0.6;
}

.no-cat-img {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: rgba(255,255,255,0.3);
    font-size: 60px;
}

/* Overlay Gradient */
.cat-overlay {
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: linear-gradient(to top, rgba(10, 36, 99, 0.9) 0%, transparent 100%);
    pointer-events: none;
}

/* Başlık */
.cat-title-wrap {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    padding: 20px;
    z-index: 2;
}

.cat-title {
    color: white;
    font-size: 1.4rem;
    font-weight: 600;
    margin: 0;
    text-shadow: 0 2px 4px rgba(0,0,0,0.3);
}

/* Alt Kategori Listesi */
.cat-body {
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.sub-cat-list {
    padding: 10px 0;
}

.sub-cat-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 20px;
    color: #475569;
    text-decoration: none;
    transition: all 0.2s ease;
    border-bottom: 1px solid #f1f5f9;
}

.sub-cat-item:last-child {
    border-bottom: none;
}

.sub-cat-item:hover {
    background-color: #f8fafc;
    color: #0A2463;
    padding-left: 25px; /* Sağa kayma efekti */
}

.sub-name {
    font-size: 0.95rem;
    font-weight: 500;
}

.arrow-icon {
    font-size: 0.8rem;
    color: #cbd5e1;
    transition: color 0.2s;
}

.sub-cat-item:hover .arrow-icon {
    color: #3E92CC;
}

/* Footer (Tümünü Gör) */
.cat-footer {
    padding: 15px 20px;
    border-top: 1px solid #f1f5f9;
    margin-top: auto;
    text-align: center;
    background: #fff;
}

.view-all-btn {
    color: #3E92CC;
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: 600;
    transition: all 0.2s;
}

.view-all-btn:hover {
    color: #0A2463;
    text-decoration: underline;
}

</style>

<?php include 'includes/footer.php'; ?>