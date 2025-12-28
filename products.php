<?php
require_once 'config.php';

$pageTitle = pageTitle(__('nav.products'));

// Filtreleme
$categoryId = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$search = $_GET['search'] ?? '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

// Kategorileri getir (hiyerarşik)
$allCategories = Database::where(CATEGORIES_FILE, 'is_active', true);
usort($allCategories, function($a, $b) {
    return ($a['order'] ?? 999) <=> ($b['order'] ?? 999);
});

// Hiyerarşik kategori ağacı oluştur
function buildCategoryTree($categories, $parentId = 0) {
    $tree = [];
    foreach ($categories as $category) {
        if ((int)($category['parent_id'] ?? 0) === $parentId) {
            $children = buildCategoryTree($categories, (int)$category['id']);
            $category['children'] = $children;
            $tree[] = $category;
        }
    }
    return $tree;
}

$categoryTree = buildCategoryTree($allCategories);

// Ürünleri getir
$allProducts = Database::where(PRODUCTS_FILE, 'is_active', true);

// Kategori filtresi
if ($categoryId > 0) {
    $childCategoryIds = getAllChildCategoryIds($categoryId);
    $childCategoryIds[] = $categoryId; 
    
    $allProducts = array_filter($allProducts, function($product) use ($childCategoryIds) {
        return in_array((int)$product['category_id'], $childCategoryIds);
    });
}

// Arama
if (!empty($search)) {
    $allProducts = Database::search(PRODUCTS_FILE, $search, ['name', 'code', 'description']);
    $allProducts = array_filter($allProducts, function($product) {
        return $product['is_active'] == true;
    });
}

// Sıralama
usort($allProducts, function($a, $b) {
    return ($a['order'] ?? 999) <=> ($b['order'] ?? 999);
});

// Sayfalama
$total = count($allProducts);
$totalPages = ceil($total / PRODUCTS_PER_PAGE);
$offset = ($page - 1) * PRODUCTS_PER_PAGE;
$products = array_slice($allProducts, $offset, PRODUCTS_PER_PAGE);

// Seçili kategori bilgisi
$selectedCategory = null;
if ($categoryId > 0) {
    $selectedCategory = Database::find(CATEGORIES_FILE, $categoryId);
}

include 'includes/header.php';
?>

<section style="padding: 30px 0 80px 0; margin-top: -70px; background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%); position: relative; z-index: 1;">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 mb-4">
                <div class="premium-sidebar-card" style="background: white; border-radius: 20px; padding: 30px; box-shadow: 0 20px 60px rgba(10, 36, 99, 0.08); margin-bottom: 25px; border: 2px solid #e2e8f0; transition: all 0.3s;">
                    <h5 style="font-weight: normal; margin-bottom: 20px; color: #0A2463; font-size: 18px;">
                        <i class="fas fa-search" style="background: linear-gradient(135deg, #3E92CC, #00D4FF); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i> <?php _e('buttons.search'); ?>
                    </h5>
                    <form method="GET" action="products.php">
                        <div class="input-group" style="border-radius: 12px; overflow: hidden; box-shadow: 0 5px 20px rgba(62, 146, 204, 0.15);">
                            <input type="text" name="search" class="form-control" 
                                   placeholder="Ürün, kod veya açıklama..."
                                   value="<?php echo htmlspecialchars($search); ?>"
                                   style="border: 2px solid #e2e8f0; border-right: none; padding: 12px 20px; font-size: 14px;">
                            <button type="submit" class="btn" style="background: linear-gradient(135deg, #0A2463 0%, #3E92CC 100%); border: none; padding: 0 25px; color: white;">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
                
                <div class="premium-sidebar-card" style="background: white; border-radius: 20px; padding: 30px; box-shadow: 0 20px 60px rgba(10, 36, 99, 0.08); border: 2px solid #e2e8f0; transition: all 0.3s;">
                    <h5 style="font-weight: normal; margin-bottom: 20px; color: #0A2463; font-size: 18px;">
                        <i class="fas fa-th-large" style="background: linear-gradient(135deg, #FFB627, #F59E0B); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i> <?php _e('nav.categories'); ?>
                    </h5>
                    
                    <div class="input-group mb-3" style="border-radius: 10px; overflow: hidden;">
                        <input type="text" id="categorySearch" class="form-control" 
                               placeholder="<?php _e('search.placeholder'); ?>"
                               style="border: 2px solid #e2e8f0; border-right: none; padding: 10px 15px; font-size: 13px;">
                        <span class="input-group-text" style="background: #f8fafc; border: 2px solid #e2e8f0; border-left: none;">
                            <i class="fas fa-search" style="color: #94a3b8;"></i>
                        </span>
                    </div>
                    
                    <div class="premium-category-list" style="max-height: 500px; overflow-y: auto; padding-right: 5px;">
                        <a href="products.php" 
                           class="premium-category-link <?php echo $categoryId === 0 ? 'active' : ''; ?>"
                           data-category-name="tum urunler"
                           style="display: flex; align-items: center; justify-content: space-between; padding: 12px 18px; background: <?php echo $categoryId === 0 ? 'linear-gradient(135deg, #0A2463 0%, #3E92CC 100%)' : '#f8fafc'; ?>; color: <?php echo $categoryId === 0 ? 'white' : '#334155'; ?>; border-radius: 10px; margin-bottom: 10px; text-decoration: none; font-weight: normal; font-size: 14px; transition: all 0.3s; border: 2px solid <?php echo $categoryId === 0 ? 'transparent' : '#e2e8f0'; ?>;">
                            <span><i class="fas fa-th me-2"></i> <?php _e('nav.all_products'); ?></span>
                        </a>
                        
                        <?php 
                        foreach ($categoryTree as $category) {
                            if (($category['parent_id'] ?? 0) != 0) continue; 
                            $isActive = ($categoryId === (int)$category['id']);
                            ?>
                            <a href="products.php?category=<?php echo $category['id']; ?>" 
                               class="premium-category-link <?php echo $isActive ? 'active' : ''; ?>"
                               data-category-name="<?php echo htmlspecialchars(mb_strtolower(_f($category, 'name'), 'UTF-8')); ?>"
                               style="display: flex; align-items: center; justify-content: space-between; padding: 12px 18px; background: <?php echo $isActive ? 'linear-gradient(135deg, #0A2463 0%, #3E92CC 100%)' : '#f8fafc'; ?>; color: <?php echo $isActive ? 'white' : '#334155'; ?>; border-radius: 10px; margin-bottom: 10px; text-decoration: none; font-weight: normal; font-size: 14px; transition: all 0.3s; border: 2px solid <?php echo $isActive ? 'transparent' : '#e2e8f0'; ?>;">
                                <span><i class="fas fa-boxes me-2" style="color: <?php echo $isActive ? 'white' : '#FFB627'; ?>;"></i> <?php echo htmlspecialchars(_f($category, 'name')); ?></span>
                            </a>
                            <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-9">
                <?php if (!empty($search)): ?>
                    <div class="premium-search-info" style="background: linear-gradient(135deg, rgba(62, 146, 204, 0.1), rgba(0, 212, 255, 0.05)); border-left: 4px solid #3E92CC; padding: 20px 25px; border-radius: 15px; margin-bottom: 30px; display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <i class="fas fa-search" style="color: #3E92CC; font-size: 20px; margin-right: 12px;"></i>
                            <strong style="color: #0A2463; font-size: 16px;">"<?php echo htmlspecialchars($search); ?>"</strong> 
                            <span style="color: #64748b;"><?php _e('search.results_for'); ?></span>
                            <strong style="color: #FFB627; font-size: 18px;"><?php echo $total; ?></strong> 
                            <span style="color: #64748b;"><?php _e('pagination.results'); ?></span>
                        </div>
                        <a href="products.php" class="btn btn-sm" style="background: white; color: #3E92CC; border: 2px solid #3E92CC; padding: 8px 20px; border-radius: 8px; font-weight: normal; transition: all 0.3s;">
                            <i class="fas fa-times me-1"></i> <?php _e('buttons.reset'); ?>
                        </a>
                    </div>
                <?php endif; ?>
                
                <?php 
                $directProductCount = 0;
                if ($categoryId > 0) {
                    $directProductCount = Database::count(PRODUCTS_FILE, 'category_id', $categoryId);
                }
                
                $childCategories = [];
                $showChildCategories = false;
                if ($categoryId > 0 && $directProductCount === 0 && empty($search)) {
                    $childCategories = array_filter($allCategories, function($cat) use ($categoryId) {
                        return (int)($cat['parent_id'] ?? 0) === $categoryId && ($cat['is_active'] ?? true);
                    });
                    usort($childCategories, function($a, $b) {
                        return ($a['order'] ?? 999) <=> ($b['order'] ?? 999);
                    });
                    $showChildCategories = !empty($childCategories);
                }
                ?>
                
                <?php if ($showChildCategories): ?>
                    <div class="mb-4">
                        <h4 style="font-weight: 600; color: #0A2463; margin-bottom: 10px;">
                            <i class="fas fa-folder-open text-warning me-2"></i> <?php _e('categories.subcategories'); ?>
                        </h4>
                        <p style="color: #64748b; font-size: 14px; max-width: 600px; line-height: 1.6;"><?php _e('messages.no_direct_products'); ?></p>
                    </div>
                    <div class="row g-4">
                        <?php foreach ($childCategories as $index => $childCat): ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="modern-cat-card">
                                    <a href="products.php?category=<?php echo $childCat['id']; ?>" class="cat-img-link">
                                        <div class="cat-img-wrapper">
                                            <?php if (!empty($childCat['image'])): ?>
                                                <img src="<?php echo BASE_URL; ?>/uploads/categories/<?php echo $childCat['image']; ?>" 
                                                     alt="<?php echo htmlspecialchars(_f($childCat, 'name')); ?>">
                                            <?php else: ?>
                                                <div class="no-cat-img">
                                                    <i class="fas fa-boxes"></i>
                                                </div>
                                            <?php endif; ?>
                                            <div class="cat-overlay"></div>
                                            <div class="cat-title-wrap">
                                                <h3 class="cat-title"><?php echo htmlspecialchars(_f($childCat, 'name')); ?></h3>
                                            </div>
                                        </div>
                                    </a>
                                    
                                    <div class="cat-body">
                                        <?php if (!empty($childCat['description']) || !empty($childCat['description_' . currentLang()])): ?>
                                            <div class="p-3">
                                                <p class="text-muted mb-0" style="font-size: 0.9rem; line-height: 1.5;">
                                                    <?php echo truncate(_f($childCat, 'description'), 80); ?>
                                                </p>
                                            </div>
                                        <?php endif; ?>
                                        <div class="cat-footer">
                                            <a href="products.php?category=<?php echo $childCat['id']; ?>" class="view-all-btn">
                                                <?php _e('categories.view_products'); ?> <i class="fas fa-arrow-right ms-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php elseif (empty($products) && !$showChildCategories): ?>
                    <div class="premium-empty-state" style="background: white; border-radius: 20px; padding: 80px 40px; text-align: center; box-shadow: 0 20px 60px rgba(10, 36, 99, 0.08);">
                        <div style="width: 120px; height: 120px; background: linear-gradient(135deg, #f1f5f9, #e2e8f0); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 30px;">
                            <i class="fas fa-box-open" style="font-size: 50px; color: #94a3b8;"></i>
                        </div>
                        <h3 style="font-weight: normal; color: #0A2463; margin-bottom: 15px; font-size: 28px;"><?php _e('messages.no_products'); ?></h3>
                        <p style="color: #64748b; font-size: 16px; margin-bottom: 30px; max-width: 500px; margin-left: auto; margin-right: auto;">
                            <?php if (!empty($search)): ?>
                                <?php _e('search.no_results'); ?>
                            <?php else: ?>
                                <?php _e('messages.no_categories'); ?>
                            <?php endif; ?>
                        </p>
                        <a href="products.php" class="btn btn-lg" style="background: linear-gradient(135deg, #0A2463 0%, #3E92CC 100%); color: white; padding: 15px 40px; border-radius: 12px; font-weight: normal; border: none; box-shadow: 0 10px 30px rgba(62, 146, 204, 0.3);">
                            <i class="fas fa-th me-2"></i> <?php _e('buttons.view_all'); ?>
                        </a>
                    </div>
                <?php elseif (!$showChildCategories): ?>
                    <div class="row g-4">
                        <?php foreach ($products as $index => $product): ?>
                            <?php
                            $images = json_decode($product['images'] ?? '[]', true);
                            $category = Database::find(CATEGORIES_FILE, $product['category_id']);
                            ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="ultra-product-card">
                                    <a href="<?php echo BASE_URL; ?>/product-detail.php?slug=<?php echo $product['slug']; ?>" class="main-card-link"></a>
                                    
                                    <div style="text-decoration: none; color: inherit; display: block; height: 100%;">
                                        <?php if (!empty($images)): ?>
                                            <div class="ultra-product-image-wrapper" style="position: relative; overflow: hidden; height: 280px;">
                                                <img src="<?php echo BASE_URL; ?>/uploads/products/<?php echo $images[0]; ?>" 
                                                     class="ultra-product-image" 
                                                     alt="<?php echo htmlspecialchars(_f($product, 'name')); ?>"
                                                     style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;">
                                                
                                                <?php if (!empty($product['code'])): ?>
                                                    <span class="product-code-badge" style="position: absolute; top: 15px; right: 15px; background: linear-gradient(135deg, #0A2463, #3E92CC); color: white; padding: 8px 16px; border-radius: 10px; font-weight: normal; font-size: 12px; box-shadow: 0 5px 20px rgba(10, 36, 99, 0.3);">
                                                        <?php echo htmlspecialchars($product['code']); ?>
                                                    </span>
                                                <?php endif; ?>

                                                <div class="product-overlay-gradient" style="position: absolute; bottom: 0; left: 0; right: 0; height: 100px; background: linear-gradient(to top, rgba(0,0,0,0.5), transparent); opacity: 0; transition: opacity 0.3s;"></div>
                                                <div class="product-quick-view" style="position: absolute; bottom: 20px; left: 20px; right: 20px; opacity: 0; transform: translateY(20px); transition: all 0.3s;">
                                                    <div class="quick-view-btn" style="display: block; background: white; color: #0A2463; padding: 12px; border-radius: 10px; text-align: center; font-weight: normal; font-size: 14px; box-shadow: 0 10px 30px rgba(0,0,0,0.3);">
                                                        <i class="fas fa-info-circle me-2"></i> <?php _e('buttons.details'); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                            <div class="ultra-product-image-wrapper" style="height: 280px; background: linear-gradient(135deg, #f1f5f9, #e2e8f0); display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-image" style="font-size: 60px; color: #cbd5e1;"></i>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <div class="ultra-product-body" style="padding: 25px; background: white; position: relative; z-index: 2;">
                                            <?php if ($category): ?>
                                                <span class="product-category-tag" style="display: inline-block; background: linear-gradient(135deg, rgba(62, 146, 204, 0.1), rgba(0, 212, 255, 0.05)); color: #3E92CC; padding: 6px 14px; border-radius: 8px; font-size: 12px; font-weight: normal; margin-bottom: 12px;">
                                                    <i class="fas fa-tag me-1"></i> <?php echo htmlspecialchars(_f($category, 'name')); ?>
                                                </span>
                                            <?php endif; ?>
                                            
                                            <h5 class="ultra-product-title" style="font-weight: normal; color: #0A2463; margin-bottom: 12px; font-size: 18px; line-height: 1.4;">
                                                <?php echo htmlspecialchars(_f($product, 'name')); ?>
                                            </h5>
                                            
                                            <?php if (!empty($product['description']) || !empty($product['description_' . currentLang()])): ?>
                                                <p class="ultra-product-description" style="color: #64748b; font-size: 14px; line-height: 1.6; margin-bottom: 20px;">
                                                    <?php echo truncate(strip_tags(_f($product, 'description')), 100); ?>
                                                </p>
                                            <?php endif; ?>
                                            
                                            <div class="product-meta" style="display: flex; align-items: center; justify-content: space-between; padding-top: 15px; border-top: 2px solid #f1f5f9;">
                                                <div class="product-action-btn" style="background: linear-gradient(135deg, #0A2463, #3E92CC); color: white; padding: 10px 20px; border-radius: 10px; font-weight: normal; font-size: 13px; transition: all 0.3s; display: inline-flex; align-items: center; gap: 6px; position: relative; z-index: 1;">
                                                    <?php _e('buttons.details'); ?> <i class="fas fa-arrow-right ms-1"></i>
                                                </div>
                                                
                                                <?php if (!empty($product['pdf_catalog'])): ?>
                                                    <a href="<?php echo BASE_URL; ?>/uploads/products/<?php echo $product['pdf_catalog']; ?>" 
                                                       target="_blank" 
                                                       title="<?php echo __('buttons.download_pdf_catalog'); ?>"
                                                       style="color: #F59E0B; font-size: 24px; text-decoration: none; position: relative; z-index: 10; transition: all 0.3s;">
                                                        <i class="fas fa-file-pdf"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <?php if ($totalPages > 1): ?>
                        <nav class="mt-5">
                            <ul class="pagination justify-content-center" style="gap: 8px;">
                                <?php if ($page > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link premium-page-link" href="?page=<?php echo $page - 1; ?>&category=<?php echo $categoryId; ?>&search=<?php echo urlencode($search); ?>" style="border: 2px solid #e2e8f0; border-radius: 12px; padding: 12px 18px; color: #3E92CC; font-weight: normal; transition: all 0.3s; background: white;">
                                            <i class="fas fa-chevron-left"></i>
                                        </a>
                                    </li>
                                <?php endif; ?>
                                
                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <?php if ($i === 1 || $i === $totalPages || abs($i - $page) <= 2): ?>
                                        <li class="page-item">
                                            <a class="page-link premium-page-link <?php echo $i === $page ? 'active' : ''; ?>" href="?page=<?php echo $i; ?>&category=<?php echo $categoryId; ?>&search=<?php echo urlencode($search); ?>" style="border: 2px solid <?php echo $i === $page ? 'transparent' : '#e2e8f0'; ?>; border-radius: 12px; padding: 12px 18px; color: <?php echo $i === $page ? 'white' : '#3E92CC'; ?>; font-weight: normal; transition: all 0.3s; background: <?php echo $i === $page ? 'linear-gradient(135deg, #0A2463, #3E92CC)' : 'white'; ?>; min-width: 48px; text-align: center;">
                                                <?php echo $i; ?>
                                            </a>
                                        </li>
                                    <?php elseif (abs($i - $page) === 3): ?>
                                        <li class="page-item disabled">
                                            <span class="page-link" style="border: none; background: transparent; color: #94a3b8; padding: 12px 10px;">...</span>
                                        </li>
                                    <?php endif; ?>
                                <?php endfor; ?>
                                
                                <?php if ($page < $totalPages): ?>
                                    <li class="page-item">
                                        <a class="page-link premium-page-link" href="?page=<?php echo $page + 1; ?>&category=<?php echo $categoryId; ?>&search=<?php echo urlencode($search); ?>" style="border: 2px solid #e2e8f0; border-radius: 12px; padding: 12px 18px; color: #3E92CC; font-weight: normal; transition: all 0.3s; background: white;">
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                        
                        <div class="text-center mt-4" style="color: #64748b; font-size: 14px;">
                            <i class="fas fa-info-circle me-1"></i>
                            Toplam <strong style="color: #0A2463;"><?php echo $total; ?></strong> ürün. 
                            Sayfa <strong style="color: #3E92CC;"><?php echo $page; ?></strong> / <strong style="color: #3E92CC;"><?php echo $totalPages; ?></strong>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<style>
/* --- DÜZELTİLMİŞ CSS (Kesin Çözüm: Pseudo-element Border) --- */

/* 1. Kartın temel yapısı */
.ultra-product-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.3s ease;
    height: 100%;
    position: relative; /* Pseudo-element için gerekli */
    z-index: 1;
    transform: translateZ(0); 
}

/* GÜNCELLEME: Tüm Kart Tıklanabilir */
.main-card-link {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 5; /* İçerikten yüksekte */
}

/* 2. SAHTE ÇERÇEVE KATMANI (Hile burada) */
.ultra-product-card::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    border-radius: 20px; 
    border: 2px solid #e2e8f0; 
    pointer-events: none; 
    z-index: 4; /* Linkin altında kalsın */
    transition: border-color 0.3s ease; 
}

/* 3. Hover Efekti */
.ultra-product-card:hover {
    box-shadow: 0 20px 60px rgba(10, 36, 99, 0.15);
}

.ultra-product-card:hover::after {
    border-color: #3E92CC;
}

.ultra-product-card:hover .ultra-product-image {
    transform: scale(1.02);
}

.ultra-product-card:hover .product-overlay-gradient {
    opacity: 1;
}

.ultra-product-card:hover .product-quick-view {
    opacity: 1;
    transform: translateY(0);
}

/* --- MODERN KATEGORİ KARTI CSS (Products.php için) --- */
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

.cat-img-wrapper {
    position: relative;
    height: 220px;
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
    transform: scale(1.05);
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

.cat-overlay {
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: linear-gradient(to top, rgba(10, 36, 99, 0.9) 0%, transparent 100%);
    pointer-events: none;
}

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

.cat-body {
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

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

/* Diğer stiller */
.premium-category-link:not(.active):hover {
    background: linear-gradient(135deg, rgba(62, 146, 204, 0.1), rgba(0, 212, 255, 0.05)) !important;
    border-color: #3E92CC !important;
    transform: translateX(5px);
}

.premium-sidebar-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 70px rgba(10, 36, 99, 0.12) !important;
    border-color: #3E92CC !important;
}

.premium-page-link:not(.active):hover {
    background: linear-gradient(135deg, #0A2463, #3E92CC) !important;
    color: white !important;
    border-color: transparent !important;
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(62, 146, 204, 0.3);
}

.premium-category-list::-webkit-scrollbar {
    width: 6px;
}
.premium-category-list::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 10px;
}
.premium-category-list::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #0A2463, #3E92CC);
    border-radius: 10px;
}
.premium-category-list::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #3E92CC, #0A2463);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('categorySearch');
    const categoryLinks = document.querySelectorAll('.premium-category-link');
    
    function normalizeTurkish(str) {
        return str.toLowerCase()
            .replace(/ı/g, 'i').replace(/İ/g, 'i')
            .replace(/ş/g, 's').replace(/Ş/g, 's')
            .replace(/ğ/g, 'g').replace(/Ğ/g, 'g')
            .replace(/ü/g, 'u').replace(/Ü/g, 'u')
            .replace(/ö/g, 'o').replace(/Ö/g, 'o')
            .replace(/ç/g, 'c').replace(/Ç/g, 'c');
    }
    
    if(searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = normalizeTurkish(this.value.trim());
            categoryLinks.forEach(function(link) {
                const categoryName = normalizeTurkish(link.getAttribute('data-category-name') || '');
                if (categoryName.includes(searchTerm)) {
                    link.style.display = 'flex';
                } else {
                    link.style.display = 'none';
                }
            });
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>