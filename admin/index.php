<?php
require_once 'auth.php';
// Veritabanı bağlantımızı bir üst klasördeki config/db.php'den çağırıyoruz
require_once '../config/db.php';

// Tüm kartları (aktif ve pasif ayrımı yapmaksızın) çekiyoruz
$query = $db->query("SELECT * FROM cards ORDER BY id DESC");
$cards = $query->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Paneli | Hizmet Kartları</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-link text-white text-decoration-none fw-bold fs-4" href="index.php">Ajans Admin Paneli</a>
            <a href="../index.php" target="_blank" class="btn btn-outline-light btn-sm">Siteyi Görüntüle ↗</a>
            <a href="logout.php" class="btn btn-outline-danger btn-sm">Çıkış Yap</a>
        </div>
    </nav>

    <div class="container my-4">
        
        <!-- Bildirim Mesajı (Ekleme veya Silme sonrası yönlendirmede görünür) -->
        <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                İşlem başarıyla gerçekleştirildi!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
       
<!-- Sonraki kodlar... -->   
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold">Hizmet Kartları Yönetimi</h3>
            <a href="card-add.php" class="btn btn-primary">+ Yeni Kart Ekle</a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>#ID</th>
                                <th>Başlık</th>
                                <th>Açıklama</th>
                                <th>Buton Metni</th>
                                <th>Durum</th>
                                <th class="text-end">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($cards) > 0): ?>
                                <?php foreach ($cards as $card): ?>
                                    <tr>
                                        <td><strong>#<?= $card['id'] ?></strong></td>
                                        <td><?= htmlspecialchars($card['title']) ?></td>
                                        <td><?= htmlspecialchars(mb_strimwidth($card['description'], 0, 50, '...')) ?></td>
                                        <td><?= htmlspecialchars($card['button_text']) ?></td>
                                        <td>
                                            <?php if ($card['is_active'] == 1): ?>
                                                <span class="badge bg-success">Aktif</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Pasif</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <!-- Düzenle Butonu -->
                                            <a href="card-edit.php?id=<?= $card['id'] ?>" class="btn btn-sm btn-outline-primary me-1">
                                                Düzenle
                                            </a>
                                            <!-- Silme Butonu -->
                                            <a href="card-delete.php?id=<?= $card['id'] ?>" 
                                               class="btn btn-sm btn-outline-danger" 
                                               onclick="return confirm('Bu kartı silmek istediğinize emin misiniz?');">
                                                Sil
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        Henüz kaydedilmiş bir hizmet kartı bulunamadı.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- Bootstrap JS (Alert kapatma vb. etkileşimler için) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>