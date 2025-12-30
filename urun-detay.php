<?php 
require_once 'includes/db.php';
require_once 'includes/header.php';
require_once 'includes/functions.php';

// URL'den ID'yi al (örn: urun-detay.php?id=5)
$id = isset($_GET['id']) ? $_GET['id'] : null;

// Veritabanından ürünü çek
if($id) {
    $stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Eğer ürün yoksa hata mesajı göster
if (!$product) {
    echo "<div class='container' style='padding:50px; text-align:center;'>";
    echo "<h2>Ürün bulunamadı.</h2>";
    echo "<a href='urunler.php' class='btn'>Ürünlere Dön</a>";
    echo "</div>";
    require_once 'includes/footer.php';
    exit;
}
?>

<main>
    <section class="product-detail-section">
        <div class="container">
            <div class="product-detail-layout">
                
                <div class="product-image-gallery">
                    <img src="uploads/<?= $product['image'] ?>" alt="<?= $product['name'] ?>" class="main-product-image">
                </div>
                
                <div class="product-info">
                    <h1><?= $product['name'] ?></h1>
                    
                    <?php 
                        // Fiyatı hesapla (Toptancıysa indirimli, değilse normal gelir)
                        $gosterilecekFiyat = urunFiyatiHesapla($product['price']); 
                    ?>

                    <div class="detail-price" style="margin: 10px 0;">
                        <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'toptan'): ?>
                            <span style="text-decoration: line-through; color: #999; font-size: 18px;">
                                <?= number_format($product['price'], 2) ?> TL
                            </span>
                            <span style="color: var(--secondary-color); font-size: 1.5em; font-weight: bold; margin-left: 10px;">
                                <?= number_format($gosterilecekFiyat, 2) ?> TL (Toptan)
                            </span>
                        <?php else: ?>
                            <span style="font-size: 1.5em; color: #333; font-weight: bold;">
                                <?= number_format($product['price'], 2) ?> TL
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <p class="description" style="line-height: 1.6; color: #666; margin-bottom: 20px;">
                        <?= $product['description'] ?>
                    </p>
                    
                    <a href="sepet-ekle.php?id=<?= $product['id'] ?>" 
                       class="btn" 
                       style="background-color: #ff9900; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block;">
                       Sepete Ekle
                    </a>
                    
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?>