/* ======================================
   HOT WHEELS - PRODUCT DETAIL JS
   ====================================== */

document.addEventListener('DOMContentLoaded', function () {
    // Image gallery - thumbnail switching
    window.changeImage = function (src, btn) {
        document.getElementById('mainImage').src = src;
        document.querySelectorAll('.thumbnail-btn').forEach(function (b) {
            b.className = b.className.replace('pixel-border-yellow', 'pixel-border');
        });
        btn.className = btn.className.replace('pixel-border', 'pixel-border-yellow');
    };

    // Quantity controls
    window.increaseQty = function () {
        var input = document.getElementById('quantity');
        input.value = parseInt(input.value) + 1;
    };

    window.decreaseQty = function () {
        var input = document.getElementById('quantity');
        if (parseInt(input.value) > 1) {
            input.value = parseInt(input.value) - 1;
        }
    };
});
