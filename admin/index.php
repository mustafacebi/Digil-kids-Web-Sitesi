<?php
require_once '../includes/db.php';
session_start();

// 1. Admin kontrolü
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// 2. Ürün Ekleme
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $desc = $_POST['description'];
    
    $targetDir = "../uploads/";
    $fileName = time() . "_" . basename($_FILES["image"]["name"]);
    $targetFilePath = $targetDir . $fileName;
    move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath);

    $stmt = $db->prepare("INSERT INTO products (name, description, price, image) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $desc, $price, $fileName]);
}

// 3. Ürün Silme
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $db->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $resim = $stmt->fetch(PDO::FETCH_ASSOC);
    if($resim && file_exists("../uploads/" . $resim['image'])){
        unlink("../uploads/" . $resim['image']);
    }
    $sil = $db->prepare("DELETE FROM products WHERE id = ?");
    $sil->execute([$id]);
    header("Location: index.php"); 
}

// 4. Verileri Çek
$products = $db->query("SELECT * FROM products ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$toplamUrun = count($products); // İstatistik için sayı
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Dıgıl Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { background-color: #F0F4F8; font-family: 'Poppins', sans-serif; }
        .admin-container { padding: 40px; max-width: 1200px; margin: 0 auto; }
        
        /* HEADER BUTONLARI */
        .admin-nav-group { display: flex; gap: 15px; }
        .admin-btn {
            display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px;
            border-radius: 50px; font-size: 13px; font-weight: 600; text-decoration: none;
            transition: all 0.3s ease;
        }
        .admin-btn-blue { background: #E3F2FD; color: #1565C0; }
        .admin-btn-blue:hover { background: #1565C0; color: #fff; transform: translateY(-2px); }
        .admin-btn-green { background: #E8F5E9; color: #2E7D32; }
        .admin-btn-green:hover { background: #2E7D32; color: #fff; transform: translateY(-2px); }
        .admin-btn-red { background: #FFEBEE; color: #C62828; }
        .admin-btn-red:hover { background: #C62828; color: #fff; transform: translateY(-2px); }

        /* KART TASARIMLARI */
        .dashboard-grid { display: grid; grid-template-columns: 1fr 2fr; gap: 30px; }
        
        /* Sol: Ürün Ekleme Kartı */
        .add-product-card {
            background: #fff; padding: 30px; border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03); position: sticky; top: 100px;
        }
        .add-product-card h3 { color: #2D3436; margin-bottom: 20px; font-size: 18px; display: flex; align-items: center; gap: 10px; }
        
        .modern-input {
            width: 100%; padding: 15px; margin-bottom: 15px;
            background: #F8F9FA; border: 2px solid transparent; border-radius: 12px;
            font-size: 14px; transition: 0.3s;
        }
        .modern-input:focus { background: #fff; border-color: #4ECDC4; outline: none; box-shadow: 0 0 0 4px rgba(78, 205, 196, 0.1); }
        
        .file-upload-wrapper {
            background: #F8F9FA; border: 2px dashed #ddd; border-radius: 12px;
            padding: 20px; text-align: center; margin-bottom: 20px; cursor: pointer; transition: 0.3s;
        }
        .file-upload-wrapper:hover { border-color: #FF6B6B; background: #FFF5F5; }
        
        /* Sağ: Ürün Listesi */
        .product-list-card {
            background: transparent; /* Kart değil, liste akışı */
        }
        .list-header {
            display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;
        }
        .stat-badge {
            background: #FF6B6B; color: #fff; padding: 5px 15px; border-radius: 20px; font-size: 12px; font-weight: bold;
        }

        /* Modern Tablo Satırları (Kart Görünümlü) */
        .product-row {
            display: flex; align-items: center; justify-content: space-between;
            background: #fff; padding: 15px; border-radius: 15px;
            margin-bottom: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.02);
            transition: 0.3s; border: 1px solid transparent;
        }
        .product-row:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.05); border-color: #4ECDC4; }
        
        .p-img img { width: 60px; height: 60px; border-radius: 12px; object-fit: cover; }
        .p-info { flex: 1; margin-left: 20px; }
        .p-name { font-weight: 600; color: #333; font-size: 16px; display: block; }
        .p-desc { color: #888; font-size: 12px; margin-top: 3px; }
        .p-price { font-weight: 700; color: #2D3436; font-size: 16px; margin-right: 20px; }
        
        .action-btn {
            width: 35px; height: 35px; border-radius: 10px; display: flex; align-items: center; justify-content: center;
            text-decoration: none; transition: 0.2s;
        }
        .btn-edit { background: #E3F2FD; color: #1565C0; margin-right: 5px; }
        .btn-edit:hover { background: #1565C0; color: #fff; }
        .btn-del { background: #FFEBEE; color: #C62828; }
        .btn-del:hover { background: #C62828; color: #fff; }

        @media (max-width: 900px) { .dashboard-grid { grid-template-columns: 1fr; } .add-product-card { position: static; } }
    </style>
</head>
<body>
    
    <header style="background: #fff; padding: 15px 0; border-bottom: 1px solid #eee; position:sticky; top:0; z-index:99;">
        <div class="container" style="display: flex; justify-content: space-between; align-items: center; max-width: 1200px;">
            <a href="index.php" style="display: flex; align-items: center; gap: 10px; text-decoration: none;">
                <div style="width: 40px; height: 40px; background: #FF6B6B; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #fff;">
                    <i class="fas fa-crown"></i>
                </div>
                <span style="font-weight: 700; font-size: 18px; color: #2D3436;">Yönetim Paneli</span>
            </a>

            <div class="admin-nav-group">
                <a href="kullanicilar.php" class="admin-btn admin-btn-blue"><i class="fas fa-users"></i> Üyeler</a>
                <a href="admin-ekle.php" class="admin-btn admin-btn-green"><i class="fas fa-user-plus"></i> Admin Ekle</a>
                <a href="../logout.php" class="admin-btn admin-btn-red"><i class="fas fa-sign-out-alt"></i> Çıkış</a>
            </div>
        </div>
    </header>

    <div class="admin-container">
        
        <div class="dashboard-grid">
            
            <div class="add-product-card">
                <h3><i class="fas fa-magic" style="color: #4ECDC4;"></i> Hızlı Ürün Ekle</h3>
                <form method="POST" enctype="multipart/form-data">
                    <input type="text" name="name" placeholder="Ürün Adı" required class="modern-input">
                    <input type="number" step="0.01" name="price" placeholder="Fiyat (TL)" required class="modern-input">
                    <textarea name="description" placeholder="Kısa Açıklama" rows="4" class="modern-input"></textarea>
                    
                    <div class="file-upload-wrapper" onclick="document.getElementById('fileInput').click()">
                        <i class="fas fa-cloud-upload-alt" style="font-size: 24px; color: #ccc;"></i>
                        <p style="font-size: 12px; color: #999; margin-top: 5px;">Ürün Resmini Seçin</p>
                        <input type="file" id="fileInput" name="image" required style="display: none;">
                    </div>

                    <button type="submit" name="add_product" class="btn" style="width: 100%; background: #FF6B6B; border: none; padding: 15px; border-radius: 12px; font-weight: 600; box-shadow: 0 5px 15px rgba(255,107,107,0.3);">
                        <i class="fas fa-plus"></i> Ürünü Yayınla
                    </button>
                </form>
            </div>

            <div class="product-list-card">
                <div class="list-header">
                    <h2 style="font-size: 20px; color: #333;">Ürünler</h2>
                    <span class="stat-badge"><?= $toplamUrun ?> Adet Ürün</span>
                </div>

                <?php if(count($products) > 0): ?>
                    <?php foreach($products as $product): ?>
                    <div class="product-row">
                        <div class="p-img">
                            <img src="../uploads/<?= $product['image'] ?>" alt="Ürün">
                        </div>
                        
                        <div class="p-info">
                            <span class="p-name"><?= $product['name'] ?></span>
                            <div class="p-desc"><?= substr($product['description'], 0, 60) ?>...</div>
                        </div>

                        <div class="p-price">
                            <?= number_format($product['price'], 2) ?> ₺
                        </div>

                        <div style="display: flex;">
                            <a href="urun-duzenle.php?id=<?= $product['id'] ?>" class="action-btn btn-edit" title="Düzenle">
                                <i class="fas fa-pen"></i>
                            </a>
                            <a href="index.php?delete=<?= $product['id'] ?>" onclick="return confirm('Silmek istediğine emin misin?')" class="action-btn btn-del" title="Sil">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="text-align: center; padding: 50px; color: #999;">
                        <i class="fas fa-box-open" style="font-size: 40px; margin-bottom: 10px; display: block;"></i>
                        Henüz hiç ürün yok.
                    </div>
                <?php endif; ?>

            </div>

        </div>
    </div>

</body>
</html>