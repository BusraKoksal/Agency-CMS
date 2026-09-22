<?php
require_once 'auth.php';
require_once '../config/db.php';

$error = '';

// Form submit edildi mi (POST isteği atıldı mı) kontrol ediyoruz
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Formdan gelen verileri yakalıyoruz
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $button_text = trim($_POST['button_text'] ?? 'Detaylı İncele');
    $button_link = trim($_POST['button_link'] ?? '#');
    $is_active   = isset($_POST['is_active']) ? 1 : 0;

    // Basit veri doğrulama (Validation)
    if (empty($title) || empty($description)) {
        $error = 'Lütfen başlık ve açıklama alanlarını doldurun!';
    } else {
        // SQL Injection'a karşı güvenli INSERT sorgusu hazırlıyoruz (Prepared Statement)
        $sql = "INSERT INTO cards (title, description, button_text, button_link, is_active) 
                VALUES (:title, :description, :button_text, :button_link, :is_active)";
        
        $stmt = $db->prepare($sql);
        
        // Parametreleri veritabanı sorgusuna bağlıyoruz
        $result = $stmt->execute([
            ':title'       => $title,
            ':description' => $description,
            ':button_text' => $button_text,
            ':button_link' => $button_link,
            ':is_active'   => $is_active
        ]);

        if ($result) {
            // Başarıyla eklendiyse admin liste sayfasına yönlendir
            header('Location: index.php?status=success');
            exit;
        } else {
            $error = 'Veri kaydedilirken bir hata oluştu.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yeni Kart Ekle | Admin Paneli</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container my-5" style="max-width: 600px;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold">Yeni Hizmet Kartı Ekle</h3>
            <a href="index.php" class="btn btn-outline-secondary btn-sm">← Geri Dön</a>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="card shadow-sm border-0 p-4">
            <form action="card-add.php" method="POST" enctype="multipart/form-data">
                
                <div class="mb-3">
                    <label for="title" class="form-label fw-bold">Hizmet Başlığı *</label>
                    <input type="text" name="title" id="title" class="form-control" placeholder="Örn: Mobil Uygulama Geliştirme" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label fw-bold">Açıklama *</label>
                    <textarea name="description" id="description" class="form-control" rows="4" placeholder="Hizmet detaylarını yazın..." required></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="button_text" class="form-label fw-bold">Buton Yazısı</label>
                        <input type="text" name="button_text" id="button_text" class="form-control" value="Detaylı İncele">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="button_link" class="form-label fw-bold">Buton Linki</label>
                        <input type="text" name="button_link" id="button_link" class="form-control" value="#">
                    </div>
                </div>

                <div class="mb-4 form-check">
                    <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1" checked>
                    <label for="is_active" class="form-check-label">Kart Sitede Yayında Olsun (Aktif)</label>
                </div>

                <button type="submit" class="btn btn-primary w-100 fw-bold">Kartı Kaydet</button>
            </form>
        </div>
    </div>

</body>
</html>