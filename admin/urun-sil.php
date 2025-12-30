<?php
// admin/urun-sil.php
require_once '../includes/db.php';
session_start();

// 1. Admin yetkisi kontrolü (Güvenlik)
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    // Admin değilse giriş sayfasına at
    header("Location: ../login.php");
    exit;
}

// 2. URL'den silinecek ürünün ID'sini al
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // 3. Önce ürünün resim ismini bulalım ki klasörden de silelim
    $stmt = $db->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $urun = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($urun) {
        // Resmi "uploads" klasöründen sil
        $resimYolu = "../uploads/" . $urun['image'];
        if (file_exists($resimYolu)) {
            unlink($resimYolu);
        }

        // 4. Ürünü veritabanından sil
        $sil = $db->prepare("DELETE FROM products WHERE id = ?");
        $sil->execute([$id]);
    }
}

// 5. İşlem bitince Admin Paneli ana sayfasına geri dön
header("Location: index.php");
exit;
?>