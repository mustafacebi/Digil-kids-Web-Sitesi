<?php
// Oturum başlatma (Eğer başlatılmadıysa)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Sepetteki ürün sayısını hesapla
$sepetSayisi = 0;
if (isset($_SESSION['sepet'])) {
    $sepetSayisi = count($_SESSION['sepet']);
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dıgıl kids</title>
    <link rel="stylesheet" href="css/style.css?v=2">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header>
        <div class="container">
            <a href="index.php" class="logo">
                <img src="uploads/digil-logo.png" alt="Dıgıl Kids Logo">
            </a>
            <div class="nav-wrapper">
                <nav>
                    <ul>
                        <li><a href="index.php">Ana Sayfa</a></li> 
                        <li><a href="urunler.php">Ürünler</a></li>
                        <li><a href="iletisim.php">İletişim</a></li>
                        <li>
                            <a href="sepet.php">
                                Sepet (<span><?= isset($sepetSayisi) ? $sepetSayisi : 0 ?></span>)
                            </a>
                        </li>
                        
                        <?php if(isset($_SESSION['user_id'])): ?>
                            
                            <?php if($_SESSION['role'] == 'toptan'): ?>
                                <li>
                                    <span style="background-color: #e6f7ff; color: #007bff; border: 1px solid #1890ff; padding: 2px 8px; border-radius: 4px; font-size: 12px;">
                                        Toptan
                                    </span>
                                </li>
                            <?php endif; ?>

                            <?php if($_SESSION['role'] == 'admin'): ?>
                                <li><a href="admin/index.php" style="color:red; font-weight: bold;">Yönetim</a></li>
                            <?php endif; ?>

                            <li><a href="logout.php">Çıkış (<?= htmlspecialchars($_SESSION['name']) ?>)</a></li>

                        <?php else: ?>
                            
                            <li>
                                <a href="login.php" style="font-weight: 600; color: var(--text-dark);">
                                    <i class="fas fa-user" style="margin-right: 5px;"></i> Giriş Yap
                                </a>
                            </li>

                        <?php endif; ?>
                    </ul>
                </nav>
            </div> 
        </div>
    </header>