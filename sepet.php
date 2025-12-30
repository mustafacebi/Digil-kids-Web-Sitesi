<?php 
require_once 'includes/header.php'; 

$sepetUrunleri = isset($_SESSION['sepet']) ? $_SESSION['sepet'] : [];
$toplamTutar = 0;
?>

<style>
    /* 1. RESMİ ZORLA KÜÇÜLTME (50px) */
    .sepet-resim {
        width: 60px !important;       /* Genişlik KİLİTLİ */
        height: 70px !important;      /* Yükseklik KİLİTLİ */
        object-fit: cover !important; /* Resmi kutuya sığdır */
        border-radius: 5px;
        border: 1px solid #ddd;
    }

    /* 2. TABLO DÜZENİ */
    .sepet-tablo {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    
    .sepet-tablo th {
        text-align: left;
        color: #888;
        font-size: 12px;
        border-bottom: 2px solid #eee;
        padding-bottom: 10px;
    }

    .sepet-tablo td {
        padding: 15px 0;
        border-bottom: 1px solid #f9f9f9;
        vertical-align: middle;
    }

    /* 3. ÜRÜN İSİM VE SİLME BUTONU */
    .urun-bilgi {
        display: flex;
        align-items: center;
        gap: 20px;
    }
    
    .urun-isim {
        font-size: 14px;
        font-weight: 600;
        color: #333;
        margin: 0;
    }

    .sil-btn {
        font-size: 12px;
        color: #aaa;
        text-decoration: none;
    }
    .sil-btn:hover { color: red; text-decoration: underline; }

    /* 4. SAĞ TARAFTAKİ KUTU */
    .ozet-kutu {
        background: #fafafa;
        padding: 25px;
        border-radius: 10px;
        border: 1px solid #eee;
    }

    /* 5. GENEL DÜZEN (YAN YANA GETİRME) */
    .sepet-kapsayici {
        display: flex;
        gap: 40px;
        align-items: flex-start;
    }
    .sol-taraf { flex: 2; }
    .sag-taraf { flex: 1; min-width: 250px; }

    /* 6. BOŞ SEPET ORTALAMA */
    .bos-sepet {
        text-align: center;
        padding: 100px 0;
    }
</style>

<main>
    <div class="container" style="padding-top: 40px; padding-bottom: 100px;">
        
        <h1 style="text-align: center; font-size: 24px; margin-bottom: 40px; font-weight: 300;">Sepetim</h1>

        <?php if (count($sepetUrunleri) > 0): ?>
            
            <div class="sepet-kapsayici">
                
                <div class="sol-taraf">
                    <table class="sepet-tablo">
                        <thead>
                            <tr>
                                <th style="width: 60%;">ÜRÜN</th>
                                <th>FİYAT</th>
                                <th style="text-align: right;">İŞLEM</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($sepetUrunleri as $key => $urun): ?>
                                <?php $toplamTutar += $urun['price']; ?>
                                <tr>
                                    <td>
                                        <div class="urun-bilgi">
                                            <img src="uploads/<?= $urun['image'] ?>" alt="Ürün" class="sepet-resim">
                                            <h4 class="urun-isim"><?= $urun['name'] ?></h4>
                                        </div>
                                    </td>
                                    <td style="font-weight: bold; font-size: 14px;">
                                        <?= number_format($urun['price'], 2) ?> TL
                                    </td>
                                    <td style="text-align: right;">
                                        <a href="sepet-bosalt.php?key=<?= $key ?>" class="sil-btn">Kaldır</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="sag-taraf">
                    <div class="ozet-kutu">
                        <h3 style="font-size: 16px; margin-bottom: 20px;">Sipariş Özeti</h3>
                        
                        <div style="display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 14px; color: #666;">
                            <span>Ara Toplam</span>
                            <span><?= number_format($toplamTutar, 2) ?> TL</span>
                        </div>
                        
                        <div style="display: flex; justify-content: space-between; margin-top: 15px; padding-top: 15px; border-top: 1px solid #ddd; font-weight: bold; color: #000;">
                            <span>TOPLAM</span>
                            <span><?= number_format($toplamTutar, 2) ?> TL</span>
                        </div>

                        <a href="odeme.php" class="btn" style="display: block; width: 100%; text-align: center; margin-top: 20px; background: #222; color: #fff; padding: 12px; border-radius: 5px; text-decoration: none;">ÖDEMEYE GEÇ</a>
                        
                        <div style="text-align: center; margin-top: 10px;">
                            <a href="sepet-bosalt.php?hepsi=1" style="font-size: 12px; color: #999;">Sepeti Temizle</a>
                        </div>
                    </div>
                </div>

            </div>

        <?php else: ?>
            
            <div class="bos-sepet">
                <img src="https://cdn-icons-png.flaticon.com/512/2038/2038854.png" style="width: 60px; opacity: 0.2; margin-bottom: 20px;">
                <h2 style="font-size: 20px; color: #333;">Sepetiniz Boş</h2>
                <p style="color: #999; margin-bottom: 20px;">Henüz alışverişe başlamadınız.</p>
                <a href="urunler.php" style="border: 1px solid #333; padding: 10px 30px; border-radius: 5px; text-decoration: none; color: #333;">Alışverişe Başla</a>
            </div>

        <?php endif; ?>

    </div>
</main>

<?php require_once 'includes/footer.php'; ?>