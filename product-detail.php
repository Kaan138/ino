<?php
require_once 'config.php';

// Slug kontrolü
if (!isset($_GET['slug']) || empty($_GET['slug'])) {
    header('Location: products.php');
    exit;
}

$slug = $_GET['slug'];

// Ürünü bul
$allProducts = Database::where(PRODUCTS_FILE, 'is_active', true);
$product = null;
foreach ($allProducts as $p) {
    if (($p['slug'] ?? '') === $slug) {
        $product = $p;
        break;
    }
}

// Ürün yoksa yönlendir
if (!$product) {
    header('Location: products.php');
    exit;
}

// Kategori bilgisini al
$category = Database::find(CATEGORIES_FILE, $product['category_id']);

// Sayfa başlığı
$pageTitle = pageTitle(_f($product, 'name'));

// Görselleri hazırla
$images = json_decode($product['images'] ?? '[]', true);
$mainImage = !empty($images) ? $images[0] : '';

// Benzer ürünleri bul (Aynı kategoriden, kendisi hariç)
$relatedProducts = [];
if ($category) {
    $relatedProducts = array_filter($allProducts, function($p) use ($product) {
        return $p['category_id'] == $product['category_id'] && $p['id'] != $product['id'];
    });
    $relatedProducts = array_slice($relatedProducts, 0, 4); // En fazla 4 tane
}

// --- DİL ÇEVİRİLERİ (MANUEL TANIMLAMA) ---
// Dil dosyasına erişimimiz olmadığı için buraya pratik bir çözüm ekliyoruz.
$is_en = (currentLang() == 'en');

$txt_home           = $is_en ? 'Home' : 'Ana Sayfa';
$txt_products       = $is_en ? 'Products' : 'Ürünler';
$txt_code_label     = $is_en ? 'Code:' : 'Kod:';
$txt_btn_offer      = $is_en ? 'Request Offer' : 'Teklif İste';
$txt_btn_whatsapp   = 'WhatsApp';
$txt_btn_catalog    = $is_en ? 'Download Catalog' : 'Katalog İndir';
$txt_share_label    = $is_en ? 'Share:' : 'Paylaş:';
$txt_similar_header = $is_en ? 'Similar Products' : 'Benzer Ürünler';
$txt_whatsapp_msg   = $is_en ? 'Hello, I would like to get information about' : 'Merhaba, bu ürün hakkında bilgi almak istiyorum:';

include 'includes/header.php';
?>

<div style="background: #f8fafc; padding-top: 10px; padding-bottom: 10px; margin-top: -100px; position: relative; z-index: 1;">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb" style="margin-bottom: 0;">
                <li class="breadcrumb-item"><a href="index.php" style="text-decoration: none; color: #64748b; font-size: 0.9rem;"><?php echo $txt_home; ?></a></li>
                <li class="breadcrumb-item"><a href="products.php" style="text-decoration: none; color: #64748b; font-size: 0.9rem;"><?php echo $txt_products; ?></a></li>
                <?php if ($category): ?>
                    <li class="breadcrumb-item"><a href="products.php?category=<?php echo $category['id']; ?>" style="text-decoration: none; color: #64748b; font-size: 0.9rem;"><?php echo htmlspecialchars(_f($category, 'name')); ?></a></li>
                <?php endif; ?>
                <li class="breadcrumb-item active" aria-current="page" style="color: #0A2463; font-weight: 600; font-size: 0.9rem;"><?php echo htmlspecialchars(_f($product, 'name')); ?></li>
            </ol>
        </nav>
    </div>
</div>

<section style="background: #f8fafc; padding-top: 20px; padding-bottom: 80px;">
    <div class="container">
        <div class="product-detail-card">
            <div class="row g-0">
                <div class="col-lg-5">
                    <div class="product-gallery-wrapper">
                        <?php if ($mainImage): ?>
                            <div class="main-image-box">
                                <img src="<?php echo BASE_URL; ?>/uploads/products/<?php echo $mainImage; ?>" 
                                     alt="<?php echo htmlspecialchars(_f($product, 'name')); ?>"
                                     id="mainProductImage">
                            </div>
                            <?php if (count($images) > 1): ?>
                                <div class="thumb-gallery">
                                    <?php foreach ($images as $img): ?>
                                        <div class="thumb-item" onclick="document.getElementById('mainProductImage').src='<?php echo BASE_URL; ?>/uploads/products/<?php echo $img; ?>'">
                                            <img src="<?php echo BASE_URL; ?>/uploads/products/<?php echo $img; ?>" alt="Thumb">
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <div class="no-image-box">
                                <i class="fas fa-image"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="product-info-wrapper">
                        
                        <div class="d-flex align-items-center mb-3">
                            <?php if ($category): ?>
                                <span class="badge-category">
                                    <i class="fas fa-tag me-1"></i> <?php echo htmlspecialchars(_f($category, 'name')); ?>
                                </span>
                            <?php endif; ?>
                            <?php if (!empty($product['code'])): ?>
                                <span class="badge-code ms-2"><?php echo $txt_code_label; ?> <?php echo htmlspecialchars($product['code']); ?></span>
                            <?php endif; ?>
                        </div>

                        <h1 class="product-title"><?php echo htmlspecialchars(_f($product, 'name')); ?></h1>
                        
                        <div class="product-description">
                            <?php echo _f($product, 'description'); ?>
                        </div>

                        <div class="action-buttons-area">
                            <a href="contact.php?subject=<?php echo urlencode($product['code'] . ' - ' . _f($product, 'name')); ?>" class="btn-offer">
                                <i class="fas fa-paper-plane me-2"></i> <?php echo $txt_btn_offer; ?>
                            </a>
                            
                            <?php 
                                $waPhone = str_replace(['+', ' ', '(', ')', '-'], '', getSetting('contact_phone', '905555555555')); 
                            ?>
                            <a href="https://wa.me/<?php echo $waPhone; ?>?text=<?php echo $txt_whatsapp_msg; ?> <?php echo urlencode(_f($product, 'name')); ?>" target="_blank" class="btn-whatsapp">
                                <i class="fab fa-whatsapp me-2"></i> <?php echo $txt_btn_whatsapp; ?>
                            </a>

                            <?php if (!empty($product['pdf_catalog'])): ?>
                                <a href="<?php echo BASE_URL; ?>/uploads/products/<?php echo $product['pdf_catalog']; ?>" target="_blank" class="btn-pdf">
                                    <i class="fas fa-file-pdf me-2"></i> <?php echo $txt_btn_catalog; ?>
                                </a>
                            <?php endif; ?>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <?php if (!empty($relatedProducts)): ?>
            <div class="related-products-section mt-5">
                <h3 class="section-title mb-4"><?php echo $txt_similar_header; ?></h3>
                <div class="row g-4">
                    <?php foreach ($relatedProducts as $relProd): ?>
                        <?php 
                        $rImg = json_decode($relProd['images'] ?? '[]', true);
                        $rMainImg = !empty($rImg) ? $rImg[0] : '';
                        ?>
                        <div class="col-6 col-md-3">
                            <div class="related-card">
                                <a href="product-detail.php?slug=<?php echo $relProd['slug']; ?>" class="img-link">
                                    <?php if ($rMainImg): ?>
                                        <img src="<?php echo BASE_URL; ?>/uploads/products/<?php echo $rMainImg; ?>" alt="<?php echo htmlspecialchars(_f($relProd, 'name')); ?>">
                                    <?php else: ?>
                                        <div class="no-img-sm"><i class="fas fa-image"></i></div>
                                    <?php endif; ?>
                                </a>
                                <div class="related-body">
                                    <h5><a href="product-detail.php?slug=<?php echo $relProd['slug']; ?>"><?php echo htmlspecialchars(_f($relProd, 'name')); ?></a></h5>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

    </div>
</section>

<style>
/* Ürün Detay Kartı */
.product-detail-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(10, 36, 99, 0.05);
    overflow: hidden;
    border: 1px solid #e2e8f0;
}

/* Sol Taraf: Galeri */
.product-gallery-wrapper {
    padding: 30px;
    height: 100%;
    background: #fff;
    border-right: 1px solid #f1f5f9;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.main-image-box {
    position: relative;
    width: 100%;
    height: 400px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 20px;
    border-radius: 15px;
    overflow: hidden;
}

.main-image-box img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
    transition: transform 0.3s;
}

.main-image-box:hover img {
    transform: scale(1.05);
}

.no-image-box {
    height: 300px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 4rem;
    color: #e2e8f0;
}

.thumb-gallery {
    display: flex;
    gap: 10px;
    justify-content: center;
}

.thumb-item {
    width: 60px;
    height: 60px;
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    cursor: pointer;
    padding: 2px;
    transition: all 0.2s;
}

.thumb-item:hover {
    border-color: #0A2463;
}

.thumb-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 8px;
}

/* Sağ Taraf: Bilgi */
.product-info-wrapper {
    padding: 40px;
}

.badge-category {
    background: rgba(10, 36, 99, 0.1);
    color: #0A2463;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 0.85rem;
    font-weight: 600;
}

.badge-code {
    background: #f1f5f9;
    color: #64748b;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 0.85rem;
    font-family: monospace;
}

.product-title {
    font-size: 2rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 20px;
    line-height: 1.3;
}

.product-description {
    color: #475569;
    font-size: 1rem;
    line-height: 1.7;
    margin-bottom: 30px;
}

/* Butonlar */
.action-buttons-area {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
}

.btn-offer {
    background: linear-gradient(135deg, #0A2463, #3E92CC);
    color: white;
    padding: 12px 30px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s;
    box-shadow: 0 5px 15px rgba(10, 36, 99, 0.2);
    border: none;
}

.btn-offer:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(10, 36, 99, 0.3);
    color: white;
}

.btn-whatsapp {
    background: #25D366;
    color: white;
    padding: 12px 25px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s;
}

.btn-whatsapp:hover {
    background: #128C7E;
    color: white;
    transform: translateY(-2px);
}

.btn-pdf {
    background: #fff;
    color: #ef4444;
    border: 2px solid #ef4444;
    padding: 10px 25px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s;
}

.btn-pdf:hover {
    background: #ef4444;
    color: white;
}

/* Benzer Ürünler */
.section-title {
    font-size: 1.5rem;
    color: #0A2463;
    font-weight: 600;
    padding-left: 15px;
    border-left: 4px solid #F59E0B;
}

.related-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid #e2e8f0;
    transition: all 0.3s;
}

.related-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    border-color: #3E92CC;
}

.related-card .img-link {
    display: block;
    height: 180px;
    padding: 20px;
    background: white;
    display: flex;
    align-items: center;
    justify-content: center;
}

.related-card img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}

.related-body {
    padding: 15px;
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
    text-align: center;
}

.related-body h5 {
    font-size: 0.95rem;
    margin: 0;
}

.related-body h5 a {
    text-decoration: none;
    color: #334155;
    font-weight: 600;
}

/* Mobil Uyum */
@media (max-width: 768px) {
    .product-gallery-wrapper {
        border-right: none;
        border-bottom: 1px solid #f1f5f9;
    }
    .action-buttons-area {
        flex-direction: column;
    }
    .btn-offer, .btn-whatsapp, .btn-pdf {
        width: 100%;
        text-align: center;
    }
}
</style>

<?php include 'includes/footer.php'; ?>