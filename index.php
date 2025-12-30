<?php 
require_once 'includes/db.php';
require_once 'includes/header.php';
require_once 'includes/functions.php';

// Son 3 ürünü çek
$stmt = $db->query("SELECT * FROM products ORDER BY id DESC LIMIT 3");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main>
    <section class="hero">
        <div class="hero-content">
            <h1>Yeni Sezon Çocuk Giyim</h1>
            <p>En trend ve en rahat kıyafetler Dıgıl kids'te!</p>
            <a href="urunler.php" class="btn">Hemen İncele</a>
        </div>
    </section>

    <section class="featured-products">
        <div class="container">
            <h2>Öne Çıkan Ürünler</h2>
            <div class="product-grid">
                <?php foreach($products as $product): ?>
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
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?>