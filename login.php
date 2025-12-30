<?php
// Veritabanı bağlantısı
require_once 'includes/db.php';

// Oturum başlat (Header'da da kontrol var ama yönlendirme için başta olması iyi)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Form gönderildi mi?
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        
        if($user['role'] == 'admin') {
            header("Location: admin/index.php");
        } else {
            header("Location: index.php");
        }
        exit;
    } else {
        $error = "Hatalı e-posta veya şifre!";
    }
}

// 1. ADIM: Menüyü getirmek için Header'ı çağırıyoruz
require_once 'includes/header.php'; 
?>

<main style="padding: 60px 0; background-color: #f9fbfd; min-height: 80vh; display: flex; align-items: center; justify-content: center;">
    
    <div class="container" style="width: 100%; max-width: 400px;">
        
        <div style="background: #fff; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: 1px solid rgba(0,0,0,0.02);">
            
            <h2 style="text-align: center; margin-bottom: 30px; color: #2D3436; font-size: 24px;">Giriş Yap</h2>
            
            <?php if(isset($error)): ?>
                <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-size: 14px;">
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #555; font-size: 14px;">E-posta</label>
                    <input type="email" name="email" required 
                           style="width: 100%; padding: 12px; border: 2px solid #eee; border-radius: 12px; font-size: 14px; transition: 0.3s; outline: none;"
                           onfocus="this.style.borderColor='#4ECDC4'" onblur="this.style.borderColor='#eee'">
                </div>
                
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #555; font-size: 14px;">Şifre</label>
                    <input type="password" name="password" required 
                           style="width: 100%; padding: 12px; border: 2px solid #eee; border-radius: 12px; font-size: 14px; transition: 0.3s; outline: none;"
                           onfocus="this.style.borderColor='#4ECDC4'" onblur="this.style.borderColor='#eee'">
                </div>

                <button type="submit" class="btn" style="width: 100%; background-color: #FF6B6B; border: none; padding: 14px; border-radius: 50px; color: white; font-weight: 600; cursor: pointer; margin-top: 10px; box-shadow: 0 5px 15px rgba(255, 107, 107, 0.3);">
                    Giriş Yap
                </button>
            </form>

            <div style="text-align: center; margin-top: 20px; font-size: 14px; color: #666;">
                Hesabınız yok mu? <a href="kayit.php" style="color: #FF6B6B; font-weight: 600;">Kayıt Ol</a>
            </div>

        </div>
    </div>

</main>

<?php require_once 'includes/footer.php'; ?>