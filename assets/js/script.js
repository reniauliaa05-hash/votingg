
/* =====================================================
   APLIKASI VOTING KAKANG SENDUK PONOROGO
   Main JavaScript
===================================================== */

// =====================================================
// 1. KONFIRMASI VOTING
// =====================================================

document.addEventListener("DOMContentLoaded", function () {

    const formVoting = document.getElementById("formVoting");

    if (formVoting) {
        formVoting.addEventListener("submit", function (event) {

            const konfirmasi = confirm(
                "Apakah kamu yakin ingin mengirim pilihan voting?"
            );

            if (!konfirmasi) {
                event.preventDefault();
            }

        });
    }

});


// =====================================================
// 2. PREVIEW FOTO SEBELUM UPLOAD
// =====================================================

function previewFoto(input, targetId = "previewFoto") {

    const preview = document.getElementById(targetId);

    if (!preview || !input.files || !input.files[0]) {
        return;
    }

    const file = input.files[0];

    const formatDiizinkan = [
        "image/jpeg",
        "image/png",
        "image/webp"
    ];

    if (!formatDiizinkan.includes(file.type)) {
        alert("Format foto harus JPG, PNG, atau WEBP.");
        input.value = "";
        preview.removeAttribute("src");
        return;
    }

    if (file.size > 2 * 1024 * 1024) {
        alert("Ukuran foto maksimal 2 MB.");
        input.value = "";
        preview.removeAttribute("src");
        return;
    }

    const reader = new FileReader();

    reader.onload = function (event) {
        preview.src = event.target.result;
        preview.style.display = "block";
    };

    reader.readAsDataURL(file);
}


// =====================================================
// 3. KONFIRMASI HAPUS DATA
// =====================================================

document.addEventListener("DOMContentLoaded", function () {

    const tombolHapus = document.querySelectorAll(".btn-hapus");

    tombolHapus.forEach(function (tombol) {

        tombol.addEventListener("click", function (event) {

            const yakin = confirm(
                "Apakah kamu yakin ingin menghapus data ini?"
            );

            if (!yakin) {
                event.preventDefault();
            }

        });

    });

});


// =====================================================
// 4. AUTO HILANGKAN ALERT
// =====================================================

document.addEventListener("DOMContentLoaded", function () {

    const alerts = document.querySelectorAll(".alert-auto-close");

    alerts.forEach(function (alertElement) {

        setTimeout(function () {

            alertElement.style.transition = "opacity 0.5s ease";
            alertElement.style.opacity = "0";

            setTimeout(function () {
                alertElement.remove();
            }, 500);

        }, 4000);

    });

});


// =====================================================
// 5. PENCARIAN TABEL
// =====================================================

function cariData(inputId, tableId) {

    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);

    if (!input || !table) {
        return;
    }

    input.addEventListener("keyup", function () {

        const keyword = input.value.toLowerCase();
        const rows = table.querySelectorAll("tbody tr");

        rows.forEach(function (row) {

            const isiBaris = row.textContent.toLowerCase();

            row.style.display = isiBaris.includes(keyword)
                ? ""
                : "none";

        });

    });

}


// =====================================================
// 6. TOMBOL KEMBALI KE ATAS
// =====================================================

document.addEventListener("DOMContentLoaded", function () {

    const tombolAtas = document.getElementById("btnBackToTop");

    if (!tombolAtas) {
        return;
    }

    window.addEventListener("scroll", function () {

        tombolAtas.style.display = window.scrollY > 300
            ? "block"
            : "none";

    });

    tombolAtas.addEventListener("click", function () {

        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });

    });

});
