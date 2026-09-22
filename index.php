<?php
require_once 'config/db.php';

// Sadece aktif olan kartları en yeniden en eskiye doğru çekiyoruz
$stmt = $db->prepare("SELECT * FROM cards WHERE is_active = 1 ORDER BY id DESC");
$stmt->execute();
$cards = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dijital Ajans | Anasayfa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: white;
            padding: 80px 0;
        }
        .card-img-top {
            height: 200px;
            object-fit: cover;
        }
    </style>
</head>
<body>

    <!-- Header / Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">AgencyCMS</a>
            <div class="ms-auto">
                <a href="#services" class="btn btn-outline-light me-2">Hizmetlerimiz</a>
                <a href="#contact" class="btn btn-primary">Teklif Alın</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold">Markanızı Dijitalde Büyütüyoruz</h1>
            <p class="lead text-light mb-4">Yaratıcı stratejiler, modern tasarımlar ve güçlü yazılım çözümleri.</p>
            <a href="#services" class="btn btn-primary btn-lg">Hizmetlerimizi Keşfedin</a>
        </div>
    </section>

    <!-- Dynamic Services Cards Section -->
    <section id="services" class="py-5 bg-light">
        <div class="container py-4">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Hizmetlerimiz</h2>
                <p class="text-muted">İhtiyacınıza özel ürettiğimiz profesyonel çözümler</p>
            </div>

            <div class="row g-4">
                <?php if (empty($cards)): ?>
                    <div class="col-12 text-center text-muted">
                        <p>Henüz aktif bir hizmet bulunmuyor.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($cards as $card): ?>
                        <div class="col-md-4">
                            <div class="card h-100 shadow-sm border-0 rounded-3 overflow-hidden">
                                <?php if (!empty($card['image'])): ?>
                                    <img src="uploads/<?= htmlspecialchars($card['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($card['title']) ?>">
                                <?php else: ?>
                                    <img src="https://via.placeholder.com/400x200?text=Görsel+Yok" class="card-img-top" alt="Görsel Yok">
                                <?php endif; ?>

                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-bold"><?= htmlspecialchars($card['title']) ?></h5>
                                    <p class="card-text text-secondary flex-grow-1">
                                        <?= nl2br(htmlspecialchars($card['description'])) ?>
                                    </p>
                                    <?php if (!empty($card['button_text']) && !empty($card['button_link'])): ?>
                                        <a href="<?= htmlspecialchars($card['button_link']) ?>" class="btn btn-outline-primary w-100 mt-3">
                                            <?= htmlspecialchars($card['button_text']) ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

</body>
</html>