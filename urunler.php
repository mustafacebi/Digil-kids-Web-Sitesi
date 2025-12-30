<?php 
require_once 'includes/db.php';
require_once 'includes/header.php';
require_once 'includes/functions.php';

// Veritabanından ürünleri çek
$stmt = $db->query("SELECT * FROM products ORDER BY id DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main>
    <section class="page-header">
        <div class="container">
            <h1>Tüm Ürünler</h1>
            <p>En yeni koleksiyonları keşfedin.</p>
        </div>
    </section>

    <section class="product-list-section">
        <div class="container">
            <div class="product-grid">
                
                <?php 
                // 1. Ürün var mı kontrol et
                if(count($products) > 0) { 
                    
                    // 2. Ürün varsa döngü başlat
                    foreach($products as $product) { 
                ?>
                    <div class="product-card">
                        <img src="uploads/<?= $product['image'] ?>" alt="<?= $product['name'] ?>">
                        <h3><?= $product['name'] ?></h3>
                        <?php 
                            // En üstte header.php'den sonra require_once 'includes/functions.php'; eklemeyi unutmayın
                            $gosterilecekFiyat = urunFiyatiHesapla($product['price']); 
                            ?>

                            <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'toptan'): ?>
                                <p class="price">
                                    <span style="text-decoration: line-through; font-size: 14px; color: #999;"><?= $product['price'] ?> TL</span>
                                    <br>
                                    <span style="color: var(--primary-color);"><?= number_format($gosterilecekFiyat, 2) ?> TL (Toptan)</span>
                                </p>
                            <?php else: ?>
                                <p class="price"><?= $product['price'] ?> TL</p>
                            <?php endif; ?>
                        <a href="urun-detay.php?id=<?= $product['id'] ?>" class="btn btn-secondary">İncele</a>
                    </div>
                <?php 
                    } // Foreach döngüsü burada bitiyor
                    
                } else { 
                    // 3. Eğer hiç ürün yoksa burası çalışır
                ?>
                    <div style="text-align:center; width:100%; padding: 40px; color: #666;">
                        <p>Henüz sisteme ürün eklenmemiş.</p>
                        <?php 
                        // Admin ise ekle linkini göster
                        if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin') { 
                        ?>
                            <p><a href="admin/index.php" style="color:red; font-weight:bold;">Yönetim Paneline Git ve Ürün Ekle</a></p>
                        <?php 
                        } 
                        ?>
                    </div>
                <?php 
                } // İlk if bloğu burada bitiyor
                ?>

            </div>
        </div>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?>