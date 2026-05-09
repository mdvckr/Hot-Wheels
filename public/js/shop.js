/* ======================================
   HOT WHEELS - SHOP PAGE JS
   ====================================== */

document.addEventListener('DOMContentLoaded', function () {
    // Price range slider
    const priceRange = document.getElementById('priceRange');
    const priceValue = document.getElementById('priceValue');

    if (priceRange && priceValue) {
        priceRange.addEventListener('input', function () {
            priceValue.textContent = 'Rp ' + parseInt(this.value).toLocaleString('id-ID');
        });
    }
});
