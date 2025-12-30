<?php
// --- sepet-bosalt.php ---
session_start();

// 1. Tek bir ürünü silme işlemi
if (isset($_GET['key'])) {
    $silinecek_id = $_GET['key'];
    
    // O sıradaki ürünü sepetten çıkar
    if (isset($_SESSION['sepet'][$silinecek_id])) {
        unset($_SESSION['sepet'][$silinecek_id]);
    }
}

// 2. Sepeti tamamen boşaltma işlemi
if (isset($_GET['hepsi'])) {
    unset($_SESSION['sepet']);
}

// İşlem bitince tekrar sepete dön
header("Location: sepet.php");
exit;
?>