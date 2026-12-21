<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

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
    $kisiSayisi = "";
}

if (isset($_POST["tarih"])) {
    $tarih = htmlspecialchars(trim($_POST["tarih"]));
} else {
    $tarih = "";
}

if (isset($_POST["saat"])) {
    $saat = htmlspecialchars(trim($_POST["saat"]));
} else {
    $saat = "";
}

if (isset($_POST["notlar"])) {
    $notlar = htmlspecialchars(trim($_POST["notlar"]));
} else {
    $notlar = "";
}

if ($adSoyad === "" || $telefon === "" || $eposta === "" || $tarih === "") {
    header("Location: index.html#rezervasyon");
    exit;
}

$kayitSatiri = date("Y-m-d H:i") . " | " . $adSoyad . " | " . $telefon . " | " . $eposta . " | " . $kisiSayisi . " | " . $tarih . " | " . $saat . " | " . $notlar . PHP_EOL;
file_put_contents("rezervasyonlar.txt", $kayitSatiri, FILE_APPEND);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mavi Bahçe | Rezervasyon Onayı</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="container page-shell py-5 d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <main class="w-100" style="max-width: 640px;">
      <section class="section-card glass-panel p-4 p-md-5 d-flex flex-column gap-4">
        <div class="text-center d-flex flex-column gap-2">
          <span class="badge text-bg-success align-self-center px-3 py-2 rounded-pill">Rezervasyon Alındı</span>
          <h1 class="section-heading mb-0">Teşekkürler, <?= $adSoyad ?>!</h1>
          <p class="hero-desc mb-0">Rezervasyon talebiniz başarıyla kaydedildi. Bilgilerinizin özeti aşağıdadır:</p>
        </div>

        <ul class="list-group rounded-4 overflow-hidden">
          <li class="list-group-item d-flex justify-content-between"><strong>Ad Soyad:</strong><span><?= $adSoyad ?></span></li>
          <li class="list-group-item d-flex justify-content-between"><strong>Telefon:</strong><span><?= $telefon ?></span></li>
          <li class="list-group-item d-flex justify-content-between"><strong>E-posta:</strong><span><?= $eposta ?></span></li>
          <li class="list-group-item d-flex justify-content-between"><strong>Kişi Sayısı:</strong><span><?= $kisiSayisi ?> Kişi</span></li>
          <li class="list-group-item d-flex justify-content-between"><strong>Tarih ve Saat:</strong><span><?= $tarih ?> - <?= $saat ?></span></li>
          <?php if ($notlar !== ""): ?>
          <li class="list-group-item d-flex justify-content-between"><strong>Özel Not:</strong><span><?= $notlar ?></span></li>
          <?php endif; ?>
        </ul>

        <div class="d-flex justify-content-center gap-2">
          <a href="index.html" class="btn btn-teal px-4 py-2">Ana Sayfaya Dön</a>
          <a href="menu.html" class="btn btn-glass px-4 py-2">Menüyü İncele</a>
        </div>
      </section>
    </main>
  </div>
</body>
</html>
