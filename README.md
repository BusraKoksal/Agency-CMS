# Agency CMS

PHP ve MySQL ile yazılmış, küçük bir ajans sitesi ve yönetim paneli. Admin panelinden "hizmet kartları" eklenir, düzenlenir ve silinir; aktif kartlar ana sayfada otomatik listelenir.

Bu proje, PHP ve PDO ile temel web geliştirme mantığını (oturum, form, CRUD, dosya yükleme) öğrenmek için hazırlanmış bir öğrenme projesidir. Üretim ortamı için tasarlanmamıştır.

## Şu an çalışanlar

- **Ana sayfa (`index.php`):** Aktif hizmet kartlarını veritabanından çeker ve gösterir.
- **Giriş / çıkış:** `login.php` kullanıcı adı ve şifreyi kontrol eder (`password_verify`), `logout.php` oturumu sonlandırır.
- **Admin paneli:** Kartları listeler, ekler, düzenler ve siler.
- **Görsel yükleme:** Kart görseli şu an yalnızca **düzenleme** sayfasından yüklenir (JPG, JPEG, PNG, WEBP).
- **Korumalı sayfalar:** `admin/auth.php` dosyası, oturum yoksa giriş sayfasına yönlendirir. Sayfalara `require_once` ile eklenir.
- **Güvenlik:** Sorgular PDO prepared statement ile çalışır, ekrana basılan veriler `htmlspecialchars` ile temizlenir.

## Teknolojiler

- PHP 8.x (kütüphanesiz, prosedürel)
- MySQL / MariaDB (PDO)
- HTML, Bootstrap 5.3 (CDN)
- Geliştirme ortamı: Laragon

## Klasör yapısı

```
admin/
  auth.php          Oturum kontrolü (giriş yoksa login.php'ye yönlendirir)
  login.php         Giriş formu
  logout.php        Oturumu kapatır
  index.php         Kart listesi
  card-add.php      Kart ekleme
  card-edit.php     Kart düzenleme ve görsel yükleme
  card-delete.php   Kart silme
config/
  db.php            PDO veritabanı bağlantısı
uploads/            Yüklenen görseller
index.php           Ana sayfa
```

## Kurulum

1. Projeyi indirin ve yerel sunucunun (Laragon, XAMPP) web klasörüne koyun:

   ```
   git clone https://github.com/BusraKoksal/Agency-CMS.git
   ```

2. `my_agency_db` adında bir veritabanı oluşturun ve tabloları ekleyin:

   ```sql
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
   ```

3. Kendi admin kullanıcınızı oluşturun. Önce şifrenin hash'ini üretin:

   ```
   php -r "echo password_hash('KENDI_SIFRENIZ', PASSWORD_DEFAULT);"
   ```

   Çıkan değeri veritabanına ekleyin:

   ```sql
   INSERT INTO users (username, password) VALUES ('admin', 'BURAYA_HASH');
   ```

4. `config/db.php` içindeki bağlantı bilgilerini kendi ortamınıza göre düzenleyin (Laragon'da varsayılan kullanıcı `root`, şifre boştur).

5. Tarayıcıdan `http://localhost/Agency-CMS/` (ana sayfa) ve `http://localhost/Agency-CMS/admin/login.php` (yönetim paneli) adreslerini açın.

## Bilinen eksikler ve yapılacaklar

Proje geliştirilmeye devam ediyor. Şu an bilinen eksikler:

- [ ] `card-delete.php` sayfasına oturum kontrolü eklenecek
- [ ] Kart ekleme formuna görsel yükleme alanı eklenecek
- [ ] Yüklenen dosyalar için uzantı kontrolünün yanında dosya türü (MIME) kontrolü eklenecek
- [ ] Giriş sonrası oturum kimliği yenilenecek (`session_regenerate_id`)
- [ ] Silme işlemi GET yerine POST ile yapılacak, kart silinince görsel dosyası da silinecek
- [ ] CSRF koruması
- [ ] İletişim / teklif formu ve sayfalama
- [ ] `.gitignore` ve lisans dosyası
