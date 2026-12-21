<?php
session_start();

$dosya = "rezervasyonlar.txt";
$hata = "";
$bilgi = "";

if (isset($_GET["cikis"])) {
    session_destroy();
    header("Location: yonetim.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["giris"])) {
    if (isset($_POST["kullanici"])) {
        $kullanici = trim($_POST["kullanici"]);
    } else {
        $kullanici = "";
    }

    if (isset($_POST["sifre"])) {
        $sifre = trim($_POST["sifre"]);
    } else {
        $sifre = "";
    }

    if ($kullanici === "admin" && $sifre === "1234") {
        $_SESSION["yonetici"] = true;
        header("Location: yonetim.php");
        exit;
    } else {
        $hata = "Kullanıcı adı veya şifre hatalı!";
    }
}

if (isset($_SESSION["yonetici"]) && $_SESSION["yonetici"] === true) {
    $girisYapildi = true;
} else {
    $girisYapildi = false;
}

if ($girisYapildi && $_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["ekle"])) {
        if (isset($_POST["adSoyad"])) {
            $adSoyad = htmlspecialchars(trim($_POST["adSoyad"]));
        } else {
            $adSoyad = "";
        }

        if (isset($_POST["telefon"])) {
            $telefon = htmlspecialchars(trim($_POST["telefon"]));
        } else {
            $telefon = "";
        }

        if (isset($_POST["eposta"])) {
            $eposta = htmlspecialchars(trim($_POST["eposta"]));
        } else {
            $eposta = "";
        }

        if (isset($_POST["kisiSayisi"])) {
            $kisiSayisi = htmlspecialchars(trim($_POST["kisiSayisi"]));
        } else {
            $kisiSayisi = "2";
        }

        if (isset($_POST["tarih"])) {
            $tarih = htmlspecialchars(trim($_POST["tarih"]));
        } else {
            $tarih = "";
        }

        if (isset($_POST["saat"])) {
            $saat = htmlspecialchars(trim($_POST["saat"]));
        } else {
            $saat = "19:00";
        }

        if (isset($_POST["notlar"])) {
            $notlar = htmlspecialchars(trim($_POST["notlar"]));
        } else {
            $notlar = "";
        }

        if ($adSoyad !== "" && $telefon !== "" && $eposta !== "" && $tarih !== "") {
            $yeniSatir = date("Y-m-d H:i") . " | " . $adSoyad . " | " . $telefon . " | " . $eposta . " | " . $kisiSayisi . " | " . $tarih . " | " . $saat . " | " . $notlar . PHP_EOL;
            file_put_contents($dosya, $yeniSatir, FILE_APPEND);
            $bilgi = "Yeni rezervasyon başarıyla eklendi.";
        } else {
            $hata = "Lütfen zorunlu alanları doldurunuz.";
        }
    }

    if (isset($_POST["sil_indeks"])) {
        $indeks = (int) $_POST["sil_indeks"];
        if (file_exists($dosya)) {
            $satirlar = file($dosya, FILE_IGNORE_NEW_LINES);
            if (isset($satirlar[$indeks])) {
                unset($satirlar[$indeks]);
                if (count($satirlar) > 0) {
                    $yeniIcerik = implode(PHP_EOL, $satirlar) . PHP_EOL;
                } else {
                    $yeniIcerik = "";
                }
                file_put_contents($dosya, $yeniIcerik);
                $bilgi = "Rezervasyon kaydı silindi.";
            }
        }
    }
}

$kayitlar = [];
if ($girisYapildi && file_exists($dosya)) {
    $tumSatirlar = file($dosya, FILE_IGNORE_NEW_LINES);
    foreach ($tumSatirlar as $satir) {
        if (trim($satir) !== "") {
            $kayitlar[] = $satir;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mavi Bahçe | Yönetim Paneli</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="container page-shell py-4 d-flex flex-column gap-4">
    <?php if (!$girisYapildi): ?>
      <main class="mx-auto w-100 my-auto" style="max-width: 440px;">
        <section class="section-card glass-panel p-4 p-md-5 d-flex flex-column gap-3">
          <div class="text-center">
            <h1 class="section-heading mb-1">Yönetim Paneli</h1>
            <p class="hero-desc mb-0">Devam etmek için yönetici girişi yapın.</p>
          </div>

          <?php if ($hata !== ""): ?>
            <div class="alert alert-danger rounded-4 mb-0"><?= $hata ?></div>
          <?php endif; ?>

          <form method="POST" class="d-flex flex-column gap-3">
            <div>
              <label for="kullanici" class="form-label fw-semibold small mb-1">Kullanıcı Adı</label>
              <input type="text" id="kullanici" name="kullanici" class="form-control glass-input" placeholder="admin" required>
            </div>

            <div>
              <label for="sifre" class="form-label fw-semibold small mb-1">Şifre</label>
              <input type="password" id="sifre" name="sifre" class="form-control glass-input" placeholder="****" required>
            </div>

            <button type="submit" name="giris" class="btn btn-teal py-2">Giriş Yap</button>
            <a href="index.html" class="btn btn-glass py-2 text-center">Ana Sayfaya Dön</a>
          </form>
        </section>
      </main>
    <?php else: ?>
      <header class="site-header glass-panel px-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span class="fw-bold fs-5">Mavi Bahçe — Yönetim Paneli</span>
        <div class="d-flex gap-2">
          <a href="index.html" class="btn btn-glass btn-sm px-3 py-2">Siteye Dön</a>
          <a href="yonetim.php?cikis=1" class="btn btn-danger btn-sm rounded-pill px-3 py-2">Çıkış Yap</a>
        </div>
      </header>

      <main class="d-flex flex-column gap-4">
        <?php if ($bilgi !== ""): ?>
          <div class="alert alert-success rounded-4 mb-0"><?= $bilgi ?></div>
        <?php endif; ?>
        <?php if ($hata !== ""): ?>
          <div class="alert alert-danger rounded-4 mb-0"><?= $hata ?></div>
        <?php endif; ?>

        <section class="section-card glass-panel p-4 d-flex flex-column gap-3">
          <h2 class="h4 fw-bold mb-0">Yeni Rezervasyon Ekle</h2>
          <form method="POST" class="row g-3">
            <div class="col-12 col-md-4">
              <label class="form-label small fw-semibold mb-1">Ad Soyad *</label>
              <input type="text" name="adSoyad" maxlength="50" class="form-control glass-input" required>
            </div>
            <div class="col-12 col-md-4">
              <label class="form-label small fw-semibold mb-1">Telefon *</label>
              <input type="tel" name="telefon" maxlength="11" inputmode="numeric" class="form-control glass-input" required>
            </div>
            <div class="col-12 col-md-4">
              <label class="form-label small fw-semibold mb-1">E-posta *</label>
              <input type="email" name="eposta" maxlength="80" class="form-control glass-input" required>
            </div>
            <div class="col-12 col-md-3">
              <label class="form-label small fw-semibold mb-1">Kişi Sayısı</label>
              <select name="kisiSayisi" class="form-select glass-input">
                <option value="1">1 Kişi</option>
                <option value="2" selected>2 Kişi</option>
                <option value="3">3 Kişi</option>
                <option value="4">4 Kişi</option>
                <option value="5">5 Kişi</option>
                <option value="6+">6+ Kişi</option>
              </select>
            </div>
            <div class="col-12 col-md-3">
              <label class="form-label small fw-semibold mb-1">Tarih *</label>
              <input type="date" name="tarih" class="form-control glass-input" required>
            </div>
            <div class="col-12 col-md-3">
              <label class="form-label small fw-semibold mb-1">Saat</label>
              <select name="saat" class="form-select glass-input">
                <option value="12:00">12:00</option>
                <option value="13:30">13:30</option>
                <option value="15:00">15:00</option>
                <option value="17:30">17:30</option>
                <option value="19:00" selected>19:00</option>
                <option value="20:30">20:30</option>
                <option value="21:30">21:30</option>
              </select>
            </div>
            <div class="col-12 col-md-3">
              <label class="form-label small fw-semibold mb-1">Not</label>
              <input type="text" name="notlar" maxlength="200" class="form-control glass-input" placeholder="İsteğe bağlı">
            </div>
            <div class="col-12 d-flex justify-content-end">
              <button type="submit" name="ekle" class="btn btn-teal px-4 py-2">Rezervasyon Ekle</button>
            </div>
          </form>
        </section>

        <section class="section-card glass-panel p-4 d-flex flex-column gap-3">
          <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 fw-bold mb-0">Kayıtlı Rezervasyonlar</h2>
            <span class="badge text-bg-dark rounded-pill px-3 py-2"><?= count($kayitlar) ?> Kayıt</span>
          </div>

          <?php if (count($kayitlar) === 0): ?>
            <div class="alert alert-light border rounded-4 text-center mb-0">Henüz kayıtlı rezervasyon bulunmuyor.</div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                <thead>
                  <tr>
                    <th>Ad Soyad</th>
                    <th>Telefon</th>
                    <th>E-posta</th>
                    <th>Kişi</th>
                    <th>Tarih / Saat</th>
                    <th>Not</th>
                    <th class="text-end">İşlem</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($kayitlar as $indeks => $satir): ?>
                    <?php $parca = explode(" | ", $satir); ?>
                    <?php
                        $date = date("d-m-y",strtotime($parca[6]));
                        $now = date("d-m-y");

                    ?>
                    <?php if ($date <= $now): ?>
                    <tr>
                      <td class="fw-semibold"><?php if (isset($parca[1])) { echo $parca[1]; } ?></td>
                      <td><?php if (isset($parca[2])) { echo $parca[2]; } ?></td>
                      <td><?php if (isset($parca[3])) { echo $parca[3]; } ?></td>
                      <td><?php if (isset($parca[4])) { echo $parca[4]; } ?></td>
                      <td><?php if (isset($parca[5])) { echo $parca[5]; } ?> <?php if (isset($parca[6])) { echo $parca[6]; } ?></td>
                      <td><?php if (isset($parca[7])) { echo $parca[7]; } else { echo "-"; } ?></td>

                      <td class="text-end">
                        <form method="POST" class="d-inline">
                          <input type="hidden" name="sil_indeks" value="<?= $indeks ?>">
                          <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3">Sil</button>
                        </form>
                      </td>
                    </tr>
                  <?php endif; ?>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </section>
      </main>
    <?php endif; ?>
  </div>
</body>
</html>
