# Özel Ajans İçerik Yönetim Sistemi (CMS)

Dijital ajanslar, ajans projeleri ve freelancerlar için sıfırdan saf **PHP**, **MySQL (PDO)** ve **Bootstrap 5** kullanılarak geliştirilmiş, hafif, güvenli ve özel bir İçerik Yönetim Sistemi (CMS). Bu proje; temel web geliştirme prensiplerini, backend güvenliğini ve veritabanı yönetimini en iyi pratiklerle öğrenmek ve sergilemek amacıyla inşa edilmiştir.

##  Özellikler

*  **Güvenli Kimlik Doğrulama & Oturum Yönetimi:**

  * PHP'nin yerel `password_hash()` (Bcrypt) algoritması ile güvenli şifreleme.

  * Oturum tabanlı yetkilendirme katmanı (`auth.php` middleware) ile korumalı admin sayfaları.

  * Güvenli oturum sonlandırma (Logout) akışı.

*  **Dinamik İçerik Yönetimi (Full CRUD):**

  * Hizmet kartları oluşturma, listeleme, güncelleme ve silme işlemleri.

  * Sunucu tabanlı dinamik görsel yükleme ve yönetim sistemi.

*  **Güvenlik Odaklı Mimari:**

  * SQL Injection açıklarını önlemek için **PDO Prepared Statements** kullanımı.

  * XSS (Cross-Site Scripting) saldırılarına karşı `htmlspecialchars()` ile veri süzme.

  * Yönetim paneli ve genel ziyaretçi alanının net bir şekilde ayrılması.

##  Kullanılan Teknolojiler

* **Backend:** PHP 8.x (Native / Fonksiyonel & Nesne Yönelimli hibrit yapı)

* **Veritabanı:** MySQL (PDO Sürücüsü)

* **Frontend:** HTML5, CSS3, Bootstrap 5.3

* **Geliştirme Ortamı:** Laragon / XAMPP, HeidiSQL

* **Sürüm Kontrolü:** Git & GitHub

##  Proje Yapısı

```
my-agency-cms/
├── admin/                  # Admin Kontrol Paneli
│   ├── auth.php            # Sayfa koruması için oturum ara katmanı
│   ├── card-add.php        # Hizmet kartı ekleme formu
│   ├── card-delete.php     # Hizmet kartı silme betiği
│   ├── card-edit.php       # Hizmet kartı düzenleme formu
│   ├── index.php           # Admin paneli (Kart listeleme ve yönetimi)
│   ├── login.php           # Güvenli giriş arayüzü
│   └── logout.php          # Oturum kapatma betiği
├── config/
│   └── db.php              # PDO Veritabanı Bağlantı Dosyası
├── uploads/                # Yüklenen görsellerin depolandığı klasör
├── index.php               # Ana sayfa (Ön yüz)
├── .gitignore              # Git takip dışı bırakılacak dosyalar
└── README.md               # Proje Dokümantasyonu

```

##  Kurulum ve Yerel Çalıştırma

### 1. Gereksinimler

* PHP 8.0 veya üzeri

* MySQL / MariaDB Sunucusu

* Yerel Sunucu (Laragon, XAMPP vb.)

### 2. Projeyi Klonlayın

```
git clone https://github.com/BusraKoksal/Agency-CMS.git
cd my-agency-cms

```

### 3. Veritabanı Yapılandırması

1. HeidiSQL veya phpMyAdmin üzerinden `my_agency_db` adında bir veritabanı oluşturun.

2. Aşağıdaki SQL sorgularını çalıştırarak gerekli tabloları ve varsayılan admin hesabını oluşturun:

```
CREATE TABLE IF NOT EXISTS `cards` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `button_text` VARCHAR(100) DEFAULT 'Detayları İncele',
  `button_link` VARCHAR(255) DEFAULT '#',
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Varsayılan Admin Hesabı (Kullanıcı Adı: admin | Şifre: admin123)
INSERT INTO `users` (`username`, `password`) VALUES
('admin', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1g.A.82S8x2.iR.aW9vNqD0XbL4f.eq');

```

3. `config/db.php` dosyasını oluşturarak veritabanı bilgilerinizi girin:

```
<?php
$host = 'localhost';
$dbname = 'my_agency_db';
$username = 'root';
$password = ''; // Kendi veritabanı şifreniz

try {
    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}

```

##  Geliştirme Yol Haritası (Roadmap)

* \[x\] Hizmet Kartları için Tam CRUD İşlemleri ve Görsel Yükleme

* \[x\] Bcrypt Kimlik Doğrulama ve Oturum Middleware Yapısı

* \[ \] 1. Ön Yüzü (Front-End) Dinamik Hale Getirmek (`index.php` kart entegrasyonu)

* \[ \] 2. İletişim / Teklif Alma Formu ve Veritabanı Kaydı (`messages` tablosu & admin paneli)

* \[ \] 3. Ek Güvenlik Katmanı: CSRF Token Koruması

* \[ \] 4. Veri Tabloları için Sayfalama (Pagination) Desteği

##  Lisans

Bu proje açık kaynaklıdır ve [MIT Lisansı](LICENSE) ile lisanslanmıştır.