document.addEventListener("DOMContentLoaded", function () {
    const deleteButtons = document.querySelectorAll(".btn-hapus");

    deleteButtons.forEach(function (btn) {
        btn.addEventListener("click", function (event) {
            const yakin = confirm("Apakah Anda yakin ingin menghapus data peminjaman ini?");
            if (!yakin) {
                event.preventDefault();
            }
        });
    });
});