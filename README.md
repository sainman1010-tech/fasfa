# Hepsiburada PHP E-Ticaret Sistemi

Tamamen PHP ve MySQL tabanlı, XAMPP ile çalışan Hepsiburada klonu e-ticaret sistemi.

## Özellikler

### Müşteri Özellikleri
- ✅ Ürün arama ve filtreleme
- ✅ Kategori bazlı ürün listeleme
- ✅ Ürün detay sayfaları
- ✅ Sepet yönetimi (ekleme, çıkarma, miktar güncelleme)
- ✅ Favoriler listesi
- ✅ Kullanıcı kayıt ve giriş sistemi
- ✅ Sipariş oluşturma ve ödeme
- ✅ Adres yönetimi
- ✅ Sipariş geçmişi ve takibi
- ✅ Kupon sistemi
- ✅ Ürün değerlendirme ve yorumlar
- ✅ Bildirim sistemi
- ✅ Responsive tasarım

### Satıcı Paneli Özellikleri
- ✅ Ürün ekleme/düzenleme/silme
- ✅ Sipariş yönetimi
- ✅ Satış raporları
- ✅ Stok yönetimi

## Kurulum

### 1. XAMPP Kurulumu
1. [XAMPP](https://www.apachefriends.org/) indirin ve kurun
2. XAMPP Control Panel'den Apache ve MySQL servislerini başlatın

### 2. Proje Kurulumu
1. Bu klasörü `C:\xampp\htdocs\hepsiburada_php` dizinine kopyalayın

### 3. Veritabanı Kurulumu
1. Tarayıcınızda `http://localhost/phpmyadmin` adresine gidin
2. Yeni bir veritabanı oluşturun: `hepsiburada`
3. `database.sql` dosyasını import edin:
   - phpMyAdmin'de `hepsiburada` veritabanını seçin
   - "Import" sekmesine tıklayın
   - `database.sql` dosyasını seçin ve "Go" butonuna tıklayın

### 4. Yapılandırma
`config.php` dosyasındaki veritabanı ayarlarını kontrol edin:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');      // XAMPP varsayılan kullanıcısı
define('DB_PASS', '');          // XAMPP varsayılan şifresi (boş)
define('DB_NAME', 'hepsiburada');
```

### 5. Kullanım
Tarayıcınızda şu adresi açın:
```
http://localhost/hepsiburada_php/
```

## Demo Hesapları

### Müşteri Hesabı
- E-posta: `demo@hepsiburada.com`
- Şifre: `password`

### Satıcı Hesabı
- E-posta: `seller@hepsiburada.com`
- Şifre: `password`

## Dosya Yapısı

```
hepsiburada_php/
├── admin/                  # Satıcı paneli
│   └── index.php
├── ajax/                   # AJAX işlemleri
│   ├── sepet-ekle.php
│   ├── sepet-guncelle.php
│   ├── sepet-sil.php
│   └── favori-toggle.php
├── assets/                 # CSS, JS, resimler
├── includes/               # Ortak dosyalar
│   ├── header.php
│   ├── footer.php
│   └── sidebar.php
├── uploads/                # Yüklenen dosyalar
├── config.php             # Ana yapılandırma
├── database.sql           # Veritabanı şeması
├── index.php              # Ana sayfa
├── urun.php               # Ürün detay
├── kategori.php           # Kategori sayfası
├── arama.php              # Arama sonuçları
├── sepetim.php            # Sepet
├── odeme.php              # Ödeme
├── giris.php              # Giriş/Kayıt
├── hesabim.php            # Kullanıcı profili
├── siparislerim.php       # Sipariş geçmişi
├── favorilerim.php        # Favoriler
├── adreslerim.php         # Adres yönetimi
└── cikis.php              # Çıkış
```

## Teknolojiler

- **Backend:** PHP 7.4+
- **Database:** MySQL 5.7+
- **Frontend:** HTML5, Tailwind CSS, JavaScript
- **Icons:** Google Material Symbols
- **Font:** Inter

## Güvenlik Özellikleri

- ✅ CSRF koruması
- ✅ SQL Injection koruması (PDO prepared statements)
- ✅ XSS koruması (htmlspecialchars)
- ✅ Şifre hashleme (password_hash)
- ✅ Session yönetimi

## Geliştirme

### Yeni Sayfa Ekleme
1. Yeni PHP dosyası oluşturun
2. `config.php` dosyasını dahil edin
3. Gerekirse `requireLogin()` fonksiyonunu kullanın
4. Header ve footer'ı dahil edin:
```php
<?php
$page_title = 'Sayfa Başlığı';
require_once 'config.php';
require_once 'includes/header.php';
// Sayfa içeriği
require_once 'includes/footer.php';
?>
```

### Yeni AJAX İşlemi Ekleme
1. `ajax/` klasörüne yeni PHP dosyası oluşturun
2. JSON yanıtı döndürün:
```php
<?php
require_once '../config.php';
header('Content-Type: application/json');
// İşlem kodu
echo json_encode(['success' => true, 'message' => 'Başarılı']);
?>
```

## Lisans

Bu proje eğitim amaçlıdır. Ticari kullanım için lisans alınması gerekir.

## İletişim

Sorularınız için: destek@hepsiburada.com
