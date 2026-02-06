function hitungKembalian() {
    let total = document.getElementById("total").value || 0;
    let bayar = document.getElementById("bayar").value || 0;

    let kembalian = bayar - total;
    document.getElementById("kembalian").value = kembalian;
}
