
// DENIM STORE - CUSTOM JAVASCRIPT

document.addEventListener("DOMContentLoaded", function () {

    console.log("DENIM STORE berhasil dimuat.");

    // Konfirmasi sebelum menghapus data
    const tombolHapus = document.querySelectorAll(".btn-hapus");

    tombolHapus.forEach(function (tombol) {

        tombol.addEventListener("click", function (event) {

            const konfirmasi = confirm(
                "Apakah kamu yakin ingin menghapus data ini?"
            );

            if (!konfirmasi) {
                event.preventDefault();
            }

        });

    });

});
