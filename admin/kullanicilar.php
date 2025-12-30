<?php
// admin/kullanicilar.php
require_once '../includes/db.php';
session_start();

// 1. Yetki Kontrolü: Sadece Admin girebilir
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// 2. Rol Değiştirme İşlemi (Formdan gelen istek)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['rol_guncelle'])) {
    $user_id = $_POST['user_id'];
    $yeni_rol = $_POST['yeni_rol']; // 'toptan' veya 'user' gelecek

    // Admin kendini yanlışlıkla user yapmasın diye basit bir önlem :)
    if ($user_id != $_SESSION['user_id']) {
        $guncelle = $db->prepare("UPDATE users SET role = ? WHERE id = ?");
        $guncelle->execute([$yeni_rol, $user_id]);
    }
}

// 3. Kullanıcıları Listele (Adminler hariç, sadece müşterileri görelim dersen WHERE role != 'admin' diyebilirsin)
// Ama hepsini görmek istiyorsan direkt al:
$users = $db->query("SELECT * FROM users ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kullanıcı Yönetimi - Admin Paneli</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .admin-container { padding: 40px; }
        /* Tablo Stilleri */
        .user-table { width: 100%; border-collapse: collapse; margin-top: 20px; background: #fff; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .user-table th, .user-table td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        .user-table th { background-color: #f8f9fa; font-weight: 600; color: #333; }
        
        /* Rol Etiketleri */
        .badge { padding: 5px 10px; border-radius: 4px; font-size: 12px; font-weight: bold; text-transform: uppercase; }
        .badge-admin { background-color: #333; color: #fff; }
        .badge-toptan { background-color: #4ECDC4; color: #fff; } /* Turkuaz */
        .badge-user { background-color: #eee; color: #555; }

        /* Butonlar */
        .btn-mini { padding: 5px 10px; border-radius: 4px; border: none; cursor: pointer; font-size: 12px; color: #fff; }
        .btn-make-toptan { background-color: #27ae60; } /* Yeşil */
        .btn-make-user { background-color: #f39c12; }   /* Turuncu */
    </style>
</head>
<body>
    
    <header style="background: #fff; padding: 15px 0; border-bottom: 1px solid #eee;">
        <div class="container" style="display: flex; justify-content: space-between; align-items: center;">
            <a href="index.php" style="font-weight: bold; font-size: 20px; color: #333; text-decoration: none;">Admin Paneli</a>
            <nav>
                <a href="index.php" style="margin-right: 15px; color: #666;">Ürünler</a>
                <a href="kullanicilar.php" style="margin-right: 15px; color: #FF6B6B; font-weight: bold;">Kullanıcılar</a>
                <a href="../logout.php" style="color: red;">Çıkış</a>
            </nav>
        </div>
    </header>

    <div class="container admin-container">
        <h1>Kullanıcı Listesi</h1>
        <p>Sisteme kayıtlı üyelerin rollerini buradan yönetebilirsiniz.</p>

        <table class="user-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Ad Soyad</th>
                    <th>E-posta</th>
                    <th>Mevcut Rol</th>
                    <th>İşlemler (Rol Değiştir)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($users as $uye): ?>
                <tr>
                    <td>#<?= $uye['id'] ?></td>
                    <td><?= $uye['name'] ?></td>
                    <td><?= $uye['email'] ?></td>
                    <td>
                        <?php if($uye['role'] == 'admin'): ?>
                            <span class="badge badge-admin">Yönetici</span>
                        <?php elseif($uye['role'] == 'toptan'): ?>
                            <span class="badge badge-toptan">Toptancı</span>
                        <?php else: ?>
                            <span class="badge badge-user">Perakende</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($uye['role'] != 'admin'): ?>
                            
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="user_id" value="<?= $uye['id'] ?>">
                                
                                <?php if($uye['role'] == 'user'): ?>
                                    <input type="hidden" name="yeni_rol" value="toptan">
                                    <button type="submit" name="rol_guncelle" class="btn-mini btn-make-toptan">
                                        Toptancı Yap
                                    </button>
                                <?php else: ?>
                                    <input type="hidden" name="yeni_rol" value="user">
                                    <button type="submit" name="rol_guncelle" class="btn-mini btn-make-user">
                                        Normale Çevir
                                    </button>
                                <?php endif; ?>

                            </form>

                        <?php else: ?>
                            <span style="color:#999; font-size: 12px;">İşlem Yok</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</body>
</html>