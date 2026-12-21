let aktifSlayt = 0;

function slaytDegistir(yon) {
    const slaytlar = document.querySelectorAll(".hero-slide-item");
    if (slaytlar.length === 0) return;

    slaytlar[aktifSlayt].classList.add("d-none");

    aktifSlayt = aktifSlayt + yon;
    if (aktifSlayt >= slaytlar.length) {
        aktifSlayt = 0;
    }
    if (aktifSlayt < 0) {
        aktifSlayt = slaytlar.length - 1;
    }

    slaytlar[aktifSlayt].classList.remove("d-none");
}

function urunDetayGoster(baslik, fiyat, aciklama) {
    const detayPaneli = document.getElementById("detayPaneli");
    if (!detayPaneli) return;

    detayPaneli.innerHTML = `
        <div class="alert alert-light border shadow-sm rounded-4 d-flex justify-content-between align-items-center mb-0">
            <div>
                <h6 class="fw-bold mb-1">${baslik} (${fiyat})</h6>
                <p class="mb-0 small text-secondary">${aciklama}</p>
            </div>
            <button type="button" class="btn-close" aria-label="Kapat" onclick="this.parentElement.remove()"></button>
        </div>
    `;
}

function urunGoster(sira) {
    const urunListesi = document.getElementById("urunListesi");
    const noktalar = document.querySelectorAll(".dot-btn");
    if (!urunListesi) return;

    urunListesi.scrollLeft = sira * urunListesi.clientWidth;

    noktalar.forEach(function (nokta, index) {
        if (index === sira) {
            nokta.classList.add("active");
        } else {
            nokta.classList.remove("active");
        }
    });
}

function kategoriFiltrele(kategori, tiklananButon) {
    const kartlar = document.querySelectorAll(".menu-kart");
    const butonlar = document.querySelectorAll(".filter-tab");

    butonlar.forEach(function (btn) {
        btn.classList.remove("active");
    });
    tiklananButon.classList.add("active");

    kartlar.forEach(function (kart) {
        const kartKategorisi = kart.getAttribute("data-kategori");
        if (kategori === "all" || kartKategorisi === kategori) {
            kart.classList.remove("d-none");
        } else {
            kart.classList.add("d-none");
        }
    });
}

function durumGoster(eleman, gecerliMi) {
    if (gecerliMi) {
        eleman.classList.remove("is-invalid");
        eleman.classList.add("is-valid");
    } else {
        eleman.classList.remove("is-valid");
        eleman.classList.add("is-invalid");
    }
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

        let formGecerli = true;

        if (adSoyadDegeri.length < 3 || adSoyadDegeri.length > 50) {
            durumGoster(adSoyadInput, false);
            formGecerli = false;
        } else {
            durumGoster(adSoyadInput, true);
        }

        if (telefonDegeri.length < 10 || telefonDegeri.length > 11) {
            durumGoster(telefonInput, false);
            formGecerli = false;
        } else {
            durumGoster(telefonInput, true);
        }

        if (epostaDegeri === "" || epostaDegeri.length > 80 || !epostaDegeri.includes("@") || !epostaDegeri.includes(".")) {
            durumGoster(epostaInput, false);
            formGecerli = false;
        } else {
            durumGoster(epostaInput, true);
        }

        if (tarihDegeri === "") {
            durumGoster(tarihInput, false);
            formGecerli = false;
        } else {
            durumGoster(tarihInput, true);
        }

        if (!formGecerli) {
            olay.preventDefault();
        }
    });
}
