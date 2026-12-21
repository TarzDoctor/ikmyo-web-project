let aktifSlayt = 0;

function slaytDegistir(yon) {
    const slaytlar = document.querySelectorAll(".hero-slide-item");
    if (slaytlar.length === 0) {
        return;
    }

    slaytlar[aktifSlayt].classList.add("d-none");

    aktifSlayt += yon;
    if (aktifSlayt >= slaytlar.length) {
        aktifSlayt = 0;
    }
    if (aktifSlayt < 0) {
        aktifSlayt = slaytlar.length - 1;
    }

    slaytlar[aktifSlayt].classList.remove("d-none");
}

function urunGoster(sira) {
    const urunListesi = document.getElementById("urunListesi");
    const noktalar = document.querySelectorAll(".dot-btn");
    if (!urunListesi) {
        return;
    }

    urunListesi.scrollLeft = sira * urunListesi.clientWidth;

    noktalar.forEach(function (nokta, indeks) {
        nokta.classList.toggle("active", indeks === sira);
    });
}

function kategoriFiltrele(kategori, tiklananButon) {
    const kartlar = document.querySelectorAll(".menu-kart");
    const butonlar = document.querySelectorAll(".filter-tab");

    butonlar.forEach(function (buton) {
        buton.classList.remove("active");
    });
    tiklananButon.classList.add("active");

    kartlar.forEach(function (kart) {
        const kartKategorisi = kart.getAttribute("data-kategori");
        const gosterilecek = kategori === "all" || kartKategorisi === kategori;
        kart.classList.toggle("d-none", !gosterilecek);
    });
}

function durumGoster(eleman, gecerliMi) {
    eleman.classList.toggle("is-valid", gecerliMi);
    eleman.classList.toggle("is-invalid", !gecerliMi);
}

const rezervasyonFormu = document.getElementById("rezervasyonFormu");

if (rezervasyonFormu) {
    const adSoyadInput = document.getElementById("res-name");
    const telefonInput = document.getElementById("res-phone");
    const epostaInput = document.getElementById("res-email");
    const tarihInput = document.getElementById("res-date");

    adSoyadInput.addEventListener("input", function () {
        adSoyadInput.value = adSoyadInput.value.replace(/[^a-zA-ZçğıöşüÇĞİÖŞÜ\s]/g, "");
    });

    telefonInput.addEventListener("input", function () {
        telefonInput.value = telefonInput.value.replace(/[^0-9]/g, "");
    });

    rezervasyonFormu.addEventListener("submit", function (olay) {
        const adSoyadDegeri = adSoyadInput.value.trim();
        const telefonDegeri = telefonInput.value.trim();
        const epostaDegeri = epostaInput.value.trim();
        const tarihDegeri = tarihInput.value;

        const adSoyadGecerli = adSoyadDegeri.length >= 3 && adSoyadDegeri.length <= 50;
        const telefonGecerli = telefonDegeri.length >= 10 && telefonDegeri.length <= 11;
        const epostaGecerli = epostaDegeri !== ""
            && epostaDegeri.length <= 80
            && epostaDegeri.includes("@")
            && epostaDegeri.includes(".");
        const tarihGecerli = tarihDegeri !== "";

        durumGoster(adSoyadInput, adSoyadGecerli);
        durumGoster(telefonInput, telefonGecerli);
        durumGoster(epostaInput, epostaGecerli);
        durumGoster(tarihInput, tarihGecerli);

        const formGecerli = adSoyadGecerli && telefonGecerli && epostaGecerli && tarihGecerli;

        if (!formGecerli) {
            olay.preventDefault();
        }
    });
}
