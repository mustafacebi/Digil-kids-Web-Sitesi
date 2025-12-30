<?php
// admin/urun-duzenle.php
require_once '../includes/db.php';
session_start();

// 1. Admin yetkisi kontrolü
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// 2. ID kontrolü: Hangi ürün düzenlenecek?
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// 3. Mevcut ürün bilgilerini çek (Formu doldurmak için)
$stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$urun = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$urun) {
    die("Ürün bulunamadı.");
}

// 4. Form Gönderildiğinde Güncelleme İşlemi
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $desc = $_POST['description'];
    
    // Resim Mantığı: Yeni resim seçildi mi?
    $yeniResimAdi = $urun['image']; // Varsayılan olarak eski resmi koru
    
    if (!empty($_FILES['image']['name'])) {
        // Yeni resim yükleniyor
        $targetDir = "../uploads/";
        $fileName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFilePath = $targetDir . $fileName;
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
            // Eski resmi sil (İsteğe bağlı, klasör şişmesin diye silebiliriz)
            if (file_exists($targetDir . $urun['image'])) {
                unlink($targetDir . $urun['image']);
            }
            $yeniResimAdi = $fileName;
        }
    }
    
    // Veritabanını Güncelle
    $update = $db->prepare("UPDATE products SET name=?, description=?, price=?, image=? WHERE id=?");
    $update->execute([$name, $desc, $price, $yeniResimAdi, $id]);
    
    // İşlem bitince admin paneline dön
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Ürün Düzenle - Dıgıl kids</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .form-container { max-width: 600px; margin: 40px auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .current-img { margin: 10px 0; }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <a href="index.php" class="logo">Admin Paneli</a>
            <div class="nav-wrapper">
                <nav>
                    <ul>
                        <li><a href="index.php">Geri Dön</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="form-container">
            <h2>Ürün Düzenle</h2>
            
            <form method="POST" enctype="multipart/form-data">
                
                <div class="form-group">
                    <label>Ürün Adı</label>
                    <input type="text" name="name" value="<?= $urun['name'] ?>" required>
                </div>

                <div class="form-group">
                    <label>Fiyat (TL)</label>
                    <input type="number" step="0.01" name="price" value="<?= $urun['price'] ?>" required>
                </div>

                <div class="form-group">
                    <label>Açıklama</label>
                    <textarea name="description" rows="5" required><?= $urun['description'] ?></textarea>
                </div>

                <div class="form-group">
                    <label>Ürün Resmi</label>
                    <div class="current-img">
                        <p>Mevcut Resim:</p>
                        <img src="../uploads/<?= $urun['image'] ?>" width="100" style="border-radius: 5px;">
                    </div>
                    <label style="font-weight: normal; font-size: 14px; color: #666;">Değiştirmek istiyorsanız yeni resim seçin:</label>
                    <input type="file" name="image">
                </div>

                <button type="submit" class="btn">Değişiklikleri Kaydet</button>
            </form>
        </div>
    </div>
</body>
</html>