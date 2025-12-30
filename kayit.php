<?php
// Veritabanı bağlantısı
require_once 'includes/db.php';

// Oturum açıksa zaten kayıt sayfasına girmesin, ana sayfaya atalım
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$mesaj = "";
$mesajTuru = ""; // success veya error

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ad = trim($_POST['name']);
    $email = trim($_POST['email']);
    $sifre = $_POST['password'];

    // Basit Validasyon
    if (empty($ad) || empty($email) || empty($sifre)) {
        $mesaj = "Lütfen tüm alanları doldurun.";
        $mesajTuru = "error";
    } else {
        // E-posta kontrolü
        $kontrol = $db->prepare("SELECT id FROM users WHERE email = ?");
        $kontrol->execute([$email]);

        if ($kontrol->rowCount() > 0) {
            $mesaj = "Bu e-posta adresi zaten kayıtlı.";
            $mesajTuru = "error";
        } else {
            $sifre_hash = password_hash($sifre, PASSWORD_DEFAULT);
            // Varsayılan rol: 'user' (Perakende). 
            // Sen admin panelinden sonra 'toptan' yapabilirsin.
            $rol = 'user'; 

            try {
                $ekle = $db->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
                $sonuc = $ekle->execute([$ad, $email, $sifre_hash, $rol]);
                
                if ($sonuc) {
                    // Başarılıysa kullanıcıyı Login'e yönlendirelim veya mesaj gösterelim
                    echo "<script>alert('Kayıt başarılı! Şimdi giriş yapabilirsiniz.'); window.location.href='login.php';</script>";
                    exit;
                }
            } catch (PDOException $e) {
                $mesaj = "Bir hata oluştu: " . $e->getMessage();
                $mesajTuru = "error";
            }
        }
    }
}

// 1. Menüyü Getir
require_once 'includes/header.php'; 
?>

<main style="padding: 60px 0; background-color: #f9fbfd; min-height: 80vh; display: flex; align-items: center; justify-content: center;">
    
    <div class="container" style="width: 100%; max-width: 450px;">
        
        <div style="background: #fff; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: 1px solid rgba(0,0,0,0.02);">
            
            <h2 style="text-align: center; margin-bottom: 10px; color: #2D3436; font-size: 24px;">Aramıza Katıl</h2>
            <p style="text-align: center; color: #888; margin-bottom: 30px; font-size: 14px;">
                Dıgıl Kids dünyasına hoş geldiniz!
            </p>
            
            <?php if(!empty($mesaj)): ?>
                <div style="padding: 12px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-size: 14px;
                    background-color: <?= $mesajTuru == 'error' ? '#f8d7da' : '#d4edda' ?>;
                    color: <?= $mesajTuru == 'error' ? '#721c24' : '#155724' ?>;">
                    <?= $mesaj ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #555; font-size: 14px;">Ad Soyad</label>
                    <input type="text" name="name" required placeholder="Örn: Ayşe Yılmaz"
                           style="width: 100%; padding: 12px; border: 2px solid #eee; border-radius: 12px; font-size: 14px; transition: 0.3s; outline: none;"
                           onfocus="this.style.borderColor='#4ECDC4'" onblur="this.style.borderColor='#eee'">
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #555; font-size: 14px;">E-posta</label>
                    <input type="email" name="email" required placeholder="ornek@email.com"
                           style="width: 100%; padding: 12px; border: 2px solid #eee; border-radius: 12px; font-size: 14px; transition: 0.3s; outline: none;"
                           onfocus="this.style.borderColor='#4ECDC4'" onblur="this.style.borderColor='#eee'">
                </div>
                
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #555; font-size: 14px;">Şifre</label>
                    <input type="password" name="password" required placeholder="********"
                           style="width: 100%; padding: 12px; border: 2px solid #eee; border-radius: 12px; font-size: 14px; transition: 0.3s; outline: none;"
                           onfocus="this.style.borderColor='#4ECDC4'" onblur="this.style.borderColor='#eee'">
                </div>

                <button type="submit" class="btn" style="width: 100%; background-color: #FF6B6B; border: none; padding: 14px; border-radius: 50px; color: white; font-weight: 600; cursor: pointer; margin-top: 10px; box-shadow: 0 5px 15px rgba(255, 107, 107, 0.3);">
                    Kayıt Ol
                </button>
            </form>

            <div style="text-align: center; margin-top: 25px; padding-top: 20px; border-top: 1px solid #f0f0f0; font-size: 14px; color: #666;">
                Zaten hesabınız var mı? <a href="login.php" style="color: #4ECDC4; font-weight: 600;">Giriş Yap</a>
            </div>

        </div>
    </div>

</main>

<?php require_once 'includes/footer.php'; ?>