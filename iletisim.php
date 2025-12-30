<?php 
require_once 'includes/db.php';
require_once 'includes/header.php'; 

// Form gönderildi mi (Şimdilik sadece görsel, işlem yapmıyor)
$mesajGonderildi = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $mesajGonderildi = true;
}
?>

<div class="contact-page-bg">

    <section class="contact-header-dark">
        <div class="container">
            <h1>İletişim</h1>
            <div class="contact-breadcrumb">
                Anasayfa / <span style="color:#fff;">İletişim</span>
            </div>
        </div>
    </section>

    <div class="container">
        
        <?php if($mesajGonderildi): ?>
            <div style="background-color: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
                Mesajınız başarıyla gönderildi! (Demo)
            </div>
        <?php endif; ?>

        <div class="contact-modern-grid">

            <div class="contact-card contact-info-box">
                <h3 style="font-size: 22px; margin-bottom: 30px; border-bottom: 1px solid #eee; padding-bottom: 15px;">Bize Ulaşın</h3>
                
                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="info-content">
                        <h4>Adresimiz:</h4>
                        <p>Burhaniye Mah. Hattat Hamit Aytaç Sok. No:23 Üsküdar/İstanbul</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon"><i class="far fa-envelope"></i></div>
                    <div class="info-content">
                        <h4>Email:</h4>
                        <p>info@digilkids.com</p>
                        <p>destek@digilkids.com</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-mobile-alt"></i></div>
                    <div class="info-content">
                        <h4>Telefon:</h4>
                        <p>0 (505) 987 66 61</p>
                        <p>0 (212) 123 45 67</p>
                    </div>
                </div>
            </div>

            <div class="contact-card contact-form-box">
                <form method="POST">
                    
                    <div class="form-row">
                        <div class="modern-form-group">
                            <input type="text" name="name" class="modern-input" placeholder="Adınız" required>
                        </div>
                        <div class="modern-form-group">
                            <input type="email" name="email" class="modern-input" placeholder="Email Adresiniz" required>
                        </div>
                    </div>

                    <div class="modern-form-group">
                        <input type="text" name="phone" class="modern-input" placeholder="Telefon Numaranız">
                    </div>

                    <div class="modern-form-group">
                        <input type="text" name="subject" class="modern-input" placeholder="Konu">
                    </div>

                    <div class="modern-form-group">
                        <textarea name="message" class="modern-input" rows="6" placeholder="Mesajınız" required></textarea>
                    </div>

                    <div style="overflow: hidden;"> <button type="submit" class="btn-green-submit">Mesaj Gönder</button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>