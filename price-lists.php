<?php
require_once 'config.php';

// --- DİL KONTROLÜ ---
$is_english = false;
if (isset($_SESSION['language']) && ($_SESSION['language'] == 'en' || $_SESSION['language'] == 'english')) {
    $is_english = true;
} elseif (isset($_GET['lang']) && $_GET['lang'] == 'en') {
    $is_english = true;
} elseif (isset($_COOKIE['language']) && $_COOKIE['language'] == 'en') {
    $is_english = true;
}

// Metin Tanımlamaları
if ($is_english) {
    $txt_page_title   = "Price Lists";
    $txt_btn_preview  = "Preview";
    $txt_btn_download = "Download";
    $txt_no_lists     = "No price lists found.";
} else {
    $txt_page_title   = "Fiyat Listeleri";
    $txt_btn_preview  = "İncele";
    $txt_btn_download = "İndir";
    $txt_no_lists     = "Henüz fiyat listesi eklenmemiş.";
}

$pageTitle = pageTitle($txt_page_title);

// Aktif fiyat listelerini getir
$priceLists = Database::where(PRICE_LISTS_FILE, 'is_active', true);
usort($priceLists, function($a, $b) {
    return ($a['order'] ?? 999) <=> ($b['order'] ?? 999);
});

include 'includes/header.php';
?>

<section style="padding: 0 0 60px 0; margin-top: -50px; position: relative; z-index: 1;">
    <div class="container">
        
        <?php if (empty($priceLists)): ?>
            <div class="text-center py-5">
                <i class="fas fa-file-pdf fa-4x text-muted mb-3"></i>
                <h5 style="color: #64748b;"><?php echo $txt_no_lists; ?></h5>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($priceLists as $item): ?>
                    <div class="col-md-6 col-lg-4">
                        <div style="background: white; border-radius: 20px; padding: 25px; box-shadow: 0 5px 20px rgba(10, 36, 99, 0.05); border: 1px solid #e2e8f0; height: 100%; display: flex; flex-direction: column; transition: all 0.3s;">
                            
                            <div style="text-align: center; margin-bottom: 15px;">
                                <h5 style="font-weight: 600; color: #0A2463; margin: 0; font-size: 1.2rem;">
                                    <?php echo htmlspecialchars(_f($item, 'title')); ?>
                                </h5>
                            </div>
                            
                            <?php if (!empty($item['image'])): ?>
                                <div class="price-list-image-wrapper" style="margin-bottom: 15px; border-radius: 8px; overflow: hidden; text-align: center;">
                                    <img src="<?php echo BASE_URL; ?>/uploads/price-lists/<?php echo $item['image']; ?>" 
                                         alt="<?php echo htmlspecialchars(_f($item, 'title')); ?>"
                                         style="width: 100%; height: 250px; object-fit: contain;">
                                </div>
                            <?php endif; ?>
                            
                            <?php $itemDesc = _f($item, 'description'); ?>
                            <?php if (!empty($itemDesc)): ?>
                                <p style="color: #64748b; font-size: 14px; line-height: 1.5; flex-grow: 1; margin-bottom: 15px; text-align: center;">
                                    <?php echo htmlspecialchars($itemDesc); ?>
                                </p>
                            <?php else: ?>
                                <div style="flex-grow: 1;"></div>
                            <?php endif; ?>
                            
                            <div style="display: flex; gap: 10px;">
                                <a href="<?php echo BASE_URL; ?>/uploads/price-lists/<?php echo $item['pdf_file']; ?>" 
                                   target="_blank"
                                   style="display: inline-flex; align-items: center; justify-content: center; gap: 6px; background: linear-gradient(135deg, #059669, #10B981); color: white; padding: 10px 15px; border-radius: 10px; text-decoration: none; font-weight: 500; font-size: 0.9rem; transition: all 0.3s; flex: 1;">
                                    <i class="fas fa-eye"></i> <?php echo $txt_btn_preview; ?>
                                </a>
                                <a href="<?php echo BASE_URL; ?>/uploads/price-lists/<?php echo $item['pdf_file']; ?>" 
                                   download
                                   style="display: inline-flex; align-items: center; justify-content: center; gap: 6px; background: linear-gradient(135deg, #0A2463, #3E92CC); color: white; padding: 10px 15px; border-radius: 10px; text-decoration: none; font-weight: 500; font-size: 0.9rem; transition: all 0.3s; flex: 1;">
                                    <i class="fas fa-download"></i> <?php echo $txt_btn_download; ?>
                                </a>
                            </div>

                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
.col-md-6.col-lg-4 > div:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(10, 36, 99, 0.1);
    border-color: #3E92CC;
}
</style>

<?php include 'includes/footer.php'; ?>