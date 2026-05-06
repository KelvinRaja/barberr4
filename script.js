// ==========================
// BARBERSHOPR4 MENU (MOBILE)
// ==========================
const barbershopr4 = document.querySelector(".barbershopr4");
const navLinks = document.querySelector(".nav-links");

barbershopr4.addEventListener("click", () => {
    navLinks.classList.toggle("active");
});


// ==========================
// ELEMENT FORM
// ==========================
const layananSelect = document.getElementById("layanan");
const bayarBtn = document.getElementById("bayarBtn");
const qrisContainer = document.getElementById("qrisContainer");
const totalHargaText = document.getElementById("totalHarga");
const confirmPayment = document.getElementById("confirmPayment");

// ==========================
// AMBIL HARGA DARI LAYANAN
// ==========================
let selectedPrice = 0;

layananSelect.addEventListener("change", function () {
    const selectedOption = this.options[this.selectedIndex];
    selectedPrice = selectedOption.getAttribute("data-price");

    if (selectedPrice) {
        totalHargaText.textContent = "Total: Rp " + parseInt(selectedPrice).toLocaleString("id-ID");
    } else {
        totalHargaText.textContent = "Total: Rp 0";
    }
});


// ==========================
// TOMBOL BAYAR QRIS
// ==========================
bayarBtn.addEventListener("click", () => {
    const nama = document.getElementById("nama").value;
    const phone = document.getElementById("phone").value;
    const layanan = layananSelect.value;

    if (!nama || !phone || !layanan) {
        alert("⚠️ Harap lengkapi data terlebih dahulu!");
        return;
    }

    if (!selectedPrice) {
        alert("⚠️ Pilih layanan terlebih dahulu!");
        return;
    }

    qrisContainer.style.display = "block";
    bayarBtn.style.display = "none";
});

// ==========================
// SMOOTH SCROLL NAVBAR (FIX)
// ==========================
document.querySelectorAll('.nav-links a').forEach(anchor => {
    anchor.addEventListener('click', function (e) {

        const targetId = this.getAttribute('href');

        // ✅ HANYA UNTUK LINK DALAM HALAMAN (#)
        if (targetId.startsWith("#")) {
            e.preventDefault();

            const target = document.querySelector(targetId);
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth'
                });
            }

            // Tutup menu mobile
            navLinks.classList.remove("active");
        }

        // ❌ selain itu (logout.php) → biarkan normal
    });
});
