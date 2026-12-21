# Mavi Bahçe — Restoran Tanıtım ve Rezervasyon Web Sitesi

**İzmir Konak Meslek Yüksekokulu — Bilgisayar Programcılığı 2. Sınıf**  
**Ders:** Web Tasarımı Dersi Projesi

Bu proje, Figma üzerinde hazırlanan masaüstü ve mobil taslakların semantik HTML5, Bootstrap 5, özel CSS3, JavaScript (DOM) ve PHP teknolojileri kullanılarak canlı bir web uygulamasına dönüştürülmesi amacıyla geliştirilmiştir.

---

## Projenin Amacı
- Kullanıcı deneyimi (UI/UX) ve tel kafes (wireframe) planlamasını gerçeğe dönüştürmek
- Semantik HTML5 etiketleri (`<header>`, `<nav>`, `<main>`, `<section>`, `<article>`, `<figure>`, `<address>`, `<footer>`) ile erişilebilir ve SEO uyumlu sayfa iskeleti kurmak
- Bootstrap 5 ızgara sistemi ve 340+ satırlık özel cam efekti (glassmorphism) CSS3 ile masaüstü, tablet ve mobil cihazlarda taşmasız duyarlı (responsive) tasarım sunmak
- JavaScript DOM manipülasyonu ve istemci tarafı form doğrulama ile etkileşimli kullanıcı deneyimi sağlamak
- PHP (`islem.php` ve `yonetim.php`) ile form verilerini güvenli şekilde işleyip `rezervasyonlar.txt` dosyasına kaydetmek ve yönetmek

---

## Görsel Kimlik
- **Ana Renk (Koyu Arduvaz / Teal):** `#13394d` / `#103247`
- **İkincil Renk (Alt Bilgi & Vurgu):** `#223a4b`
- **Metin Rengi (İkincil):** `#4a5e6d`
- **Arka Plan (Pastel İris Gradyan):** `#e4ecfb`
- **Yazı Tipi (Google Fonts):** `Plus Jakarta Sans`

---

## Kullanılan Teknolojiler
- **UI/UX Tasarım:** Figma
- **İşaretleme:** Semantik HTML5
- **Stil:** Bootstrap 5.3.3 & Özel CSS3 (`styles.css`)
- **Etkileşim:** JavaScript (`script.js` — DOM Manipülasyonu & Form Doğrulama)
- **Backend:** PHP (`islem.php`, `yonetim.php` & `rezervasyonlar.txt`)

---

## Öne Çıkan Özellikler
- **Ana Sayfa (`index.html`):** İleri/geri oklarıyla çalışan Hero Slaytı, 4'lü Popüler Lezzetler kartları, dinamik *İncele* detay paneli, karakter türü/uzunluk kısıtlamalı Masa Rezervasyonu formu.
- **Menü Sayfası (`menu.html`):** *Tümü, Başlangıçlar, Ana Yemekler, Tatlılar, İçecekler* sekmeleriyle canlı kategori filtreleme ve ürün detay paneli.
- **Hakkımızda & SSS (`hakkimizda.html`):** Restoran hikayesi, değer kartları ve Bootstrap Akordeon ile Sıkça Sorulan Sorular bölümü.
- **PHP Rezervasyon İşleme (`islem.php`):** `POST` ile gelen verileri `htmlspecialchars()` ve `trim()` ile temizleyip `rezervasyonlar.txt` dosyasına kaydeder ve onay özeti sunar.
- **Yönetim Paneli (`yonetim.php`):** Oturum (`session`) korumalı panel üzerinden kayıtlı rezervasyonları listeleme, yeni rezervasyon ekleme ve silme.

---

## Dosya Yapısı
```text
├── index.html            # Ana sayfa (Hero, Popüler Lezzetler, Rezervasyon formu)
├── menu.html             # Kategori filtrelemeli menü sayfası
├── hakkimizda.html       # Hikayemiz, değerler ve SSS (Akordeon) sayfası
├── styles.css            # Özel cam efekti, gradyan ve responsive CSS3 kuralları
├── script.js             # Slayt, ürün detay paneli, filtreleme ve form doğrulama
├── islem.php             # POST form işleme, güvenlik temizliği ve onay sayfası
├── yonetim.php           # Şifreli yönetim paneli (ekleme / listeleme / silme)
├── rezervasyonlar.txt    # Kayıtlı rezervasyonların tutulduğu metin dosyası
├── img/                  # Restoran ve yemek fotoğrafları
└── README.md             # Proje dokümantasyonu
```

---

## Kurulum ve Çalıştırma
1. Proje dosyalarını yerel bir PHP sunucusunun (`XAMPP`) kök dizinine yerleştirin.
2. Tarayıcıdan `http://localhost:<port>/index.html` adresini açın.
3. Yönetim paneline `yonetim.php` üzerinden giriş yapabilirsiniz (**Kullanıcı Adı:** `admin` | **Şifre:** `1234`).
4. *Not:* GitHub Pages üzerinde yalnızca statik ön yüz (`.html`, `.css`, `.js`) çalışır; PHP özellikleri için PHP destekli bir sunucu (ör. InfinityFree) kullanılmalıdır.
