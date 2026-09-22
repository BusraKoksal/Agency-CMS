<?php
require_once 'auth.php';
require_once '../config/db.php';

$error = '';
$card_id = $_GET['id'] ?? null;

if (!$card_id || !is_numeric($card_id)) {
    header('Location: index.php');
    exit;
}

// 1. Mevcut kart verilerini veritabanından çekiyoruz
$stmt = $db->prepare("SELECT * FROM cards WHERE id = :id");
$stmt->execute([':id' => $card_id]);
$card = $stmt->fetch();

if (!$card) {
    header('Location: index.php');
    exit;
}

// 2. Form POST edildiyse güncelleme işlemini başlatıyoruz
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $button_text = trim($_POST['button_text'] ?? 'Detaylı İncele');
    $button_link = trim($_POST['button_link'] ?? '#');
    $is_active   = isset($_POST['is_active']) ? 1 : 0;
    $image_name  = $card['image']; // Varsayılan olarak mevcut resmi koru

    if (empty($title) || empty($description)) {
        $error = 'Lütfen başlık ve açıklama alanlarını doldurun!';
    } else {
        // Dosya yükleme kontrolü
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['image']['tmp_name'];
            $fileName    = $_FILES['image']['name'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

            if (in_array($fileExtension, $allowedExtensions)) {
                // Benzersiz bir dosya adı üretiyoruz (çakışmaları önlemek için)
                $newFileName = uniqid('img_', true) . '.' . $fileExtension;
                $uploadFileDir = '../uploads/';
                $dest_path = $uploadFileDir . $newFileName;

                if (move_uploaded_file($fileTmpPath, $dest_path)) {
                    // Eski fiziksel resmi klasörden sil (varsa)
                    if (!empty($card['image']) && file_exists($uploadFileDir . $card['image'])) {
                        unlink($uploadFileDir . $card['image']);
                    }
                    $image_name = $newFileName;
                } else {
                    $error = 'Resim yüklenirken bir hata oluştu.';
                }
            } else {
                $error = 'Sadece JPG, JPEG, PNG veya WEBP formatında görseller yükleyebilirsiniz.';
            }
        }

        if (empty($error)) {
            // Veritabanını güncelliyoruz
            $sql = "UPDATE cards 
                    SET title = :title, 
                        description = :description, 
                        image = :image, 
                        button_text = :button_text, 
                        button_link = :button_link, 
                        is_active = :is_active 
                    WHERE id = :id";
            
            $stmt = $db->prepare($sql);
            $result = $stmt->execute([
                ':title'       => $title,
                ':description' => $description,
                ':image'       => $image_name,
                ':button_text' => $button_text,
                ':button_link' => $button_link,
                ':is_active'   => $is_active,
                ':id'           => $card_id
            ]);

            if ($result) {
                header('Location: index.php?status=success');
                exit;
            } else {
                $error = 'Veri güncellenirken bir hata oluştu.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartı Düzenle | Admin Paneli</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container my-5" style="max-width: 600px;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold">Hizmet Kartını Düzenle</h3>
            <a href="index.php" class="btn btn-outline-secondary btn-sm">← Geri Dön</a>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="card shadow-sm border-0 p-4">
            <!-- Dosya yükleme için enctype="multipart/form-data" ZORUNLUDUR -->
            <form action="card-edit.php?id=<?= $card['id'] ?>" method="POST" enctype="multipart/form-data">
                
                <div class="mb-3">
                    <label for="title" class="form-label fw-bold">Hizmet Başlığı *</label>
                    <input type="text" name="title" id="title" class="form-control" value="<?= htmlspecialchars($card['title']) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label fw-bold">Açıklama *</label>
                    <textarea name="description" id="description" class="form-control" rows="4" required><?= htmlspecialchars($card['description']) ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label fw-bold">Kart Görseli</label>
                    <?php if (!empty($card['image']) && file_exists('../uploads/' . $card['image'])): ?>
                        <div class="mb-2">
                            <img src="../uploads/<?= $card['image'] ?>" class="img-thumbnail" style="max-height: 120px;" alt="Mevcut Görsel">
                        </div>
                    <?php endif; ?>
                    <input type="file" name="image" id="image" class="form-control">
                    <small class="text-muted">Yeni resim seçmezseniz mevcut resim korunur.</small>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="button_text" class="form-label fw-bold">Buton Yazısı</label>
                        <input type="text" name="button_text" id="button_text" class="form-control" value="<?= htmlspecialchars($card['button_text']) ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="button_link" class="form-label fw-bold">Buton Linki</label>
                        <input type="text" name="button_link" id="button_link" class="form-control" value="<?= htmlspecialchars($card['button_link']) ?>">
                    </div>
                </div>

                <div class="mb-4 form-check">
                    <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1" <?= $card['is_active'] == 1 ? 'checked' : '' ?>>
                    <label for="is_active" class="form-check-label">Kart Sitede Yayında Olsun (Aktif)</label>
                </div>

                <button type="submit" class="btn btn-warning w-100 fw-bold">Değişiklikleri Kaydet</button>
            </form>
        </div>
    </div>

</body>
</html>