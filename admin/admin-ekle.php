<?php
// --- admin/admin-ekle.php ---

// Veritabanı bağlantısını bir üst klasörden çağırıyoruz
require_once '../includes/db.php';
session_start();

// 1. GÜVENLİK KONTROLÜ
// Eğer giriş yapılmamışsa veya yetkisi admin değilse login sayfasına at.
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$mesaj = "";
$mesajTuru = ""; // success veya error

// 2. FORM GÖNDERİLDİ Mİ?
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['yeni_admin_ekle'])) {
    
    // Formdan verileri al ve temizle
    $ad = trim($_POST['name']);
    $email = trim($_POST['email']);
    $sifre = $_POST['password'];

    // Boş alan kontrolü
    if (empty($ad) || empty($email) || empty($sifre)) {
        $mesaj = "Lütfen tüm alanları doldurun.";
        $mesajTuru = "error";
    } else {
        // E-posta daha önce kayıtlı mı kontrol et
        $kontrol = $db->prepare("SELECT id FROM users WHERE email = ?");
        $kontrol->execute([$email]);

        if ($kontrol->rowCount() > 0) {
            $mesaj = "Bu e-posta adresi zaten kullanılıyor!";
            $mesajTuru = "error";
        } else {
            // Şifreyi Hash'le (Güvenli hale getir)
            $sifre_hash = password_hash($sifre, PASSWORD_DEFAULT);
            $rol = 'admin';

            try {
                // Veritabanına Ekle
                $ekle = $db->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
                $ekle->execute([$ad, $email, $sifre_hash, $rol]);

                $mesaj = "Yeni yönetici ($ad) başarıyla oluşturuldu!";
                $mesajTuru = "success";
            } catch (PDOException $e) {
                $mesaj = "Veritabanı hatası: " . $e->getMessage();
                $mesajTuru = "error";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Yeni Admin Ekle - Yönetim Paneli</title>
    <link rel="stylesheet" href="../css/style.css"> 
    <style>
        /* Bu sayfaya özel ufak stiller */
        .admin-form-container {
            max-width: 500px;
            margin: 50px auto;
            padding: 30px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #333; }
        .form-group input { 
            width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; 
        }
        .alert { padding: 15px; border-radius: 5px; margin-bottom: 20px; text-align: center; }
        .alert.success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert.error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body style="background-color: #f4f4f4;">

    <header>
        <div class="container">
            <a href="index.php" class="logo">Admin Paneli</a>
            <div style="float: right;">
                <a href="index.php" class="btn btn-secondary">← Panele Dön</a>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="admin-form-container">
            <h2 style="text-align: center; margin-bottom: 30px; color: #333;">Yeni Yönetici Oluştur</h2>

            <?php if (!empty($mesaj)): ?>
                <div class="alert <?= $mesajTuru ?>">
                    <?= $mesaj ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label>Yönetici Adı Soyadı</label>
                    <input type="text" name="name" placeholder="Örn: Mehmet Yılmaz" required>
                </div>

                <div class="form-group">
                    <label>E-Posta Adresi</label>
                    <input type="email" name="email" placeholder="admin2@site.com" required>
                </div>

                <div class="form-group">
                    <label>Şifre Belirle</label>
                    <input type="password" name="password" placeholder="********" required>
                </div>

                <button type="submit" name="yeni_admin_ekle" class="btn" style="width: 100%; background-color: #27ae60;">
                    Yöneticiyi Kaydet
                </button>
            </form>
        </div>
    </div>

</body>
</html>