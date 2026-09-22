<?php
require_once '../config/db.php';

// URL'den id parametresi gelmiş mi ve sayısal bir değer mi kontrol ediyoruz
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    
    $id = (int)$_GET['id'];

    // SQL Injection'a karşı güvenli DELETE sorgusu
    $sql = "DELETE FROM cards WHERE id = :id";
    $stmt = $db->prepare($sql);
    
    $result = $stmt->execute([':id' => $id]);

    if ($result) {
        // Silme başarılıysa bildirim parametresiyle liste sayfasına dön
        header('Location: index.php?status=success');
        exit;
    } else {
        // Hata durumunda direkt yönlendir
        header('Location: index.php?status=error');
        exit;
    }

} else {
    // Geçersiz veya eksik ID isteğinde direkt ana panele yönlendir
    header('Location: index.php');
    exit;
}