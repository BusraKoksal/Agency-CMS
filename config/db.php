<?php
$host     = 'localhost';
$dbname   = 'my_agency_db';
$username = 'root';
$password = ''; // Laragon varsayılan MySQL şifresi boştur

try {
    // PDO ile MySQL veritabanı bağlantısını başlatıyoruz
    $db = new PDO("mysql:host={$host};dbname={$dbname};charset=utf8mb4", $username, $password);
    
    // Hata modunu Exception (istisna) olarak ayarlıyoruz
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Veritabanından gelen verileri varsayılan olarak ilişkisel dizi (assoc array) formatında getiriyoruz
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // Bağlantıda bir hata olursa mesajı ekrana basıp çalışmayı durduruyoruz
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}