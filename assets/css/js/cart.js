document.addEventListener('DOMContentLoaded', function () {
    const inputs = document.querySelectorAll('input[name^="quantity"]');
    inputs.forEach(input => {
        input.addEventListener('change', function () {
            let val = parseInt(this.value);
            if (isNaN(val) || val < 1) this.value = 1;
        });
    });

    const removeLinks = document.querySelectorAll('.remove-item');
    removeLinks.forEach(link => {
        link.addEventListener('click', function (e) {
            if (!confirm('Xóa sản phẩm này khỏi giỏ hàng?')) e.preventDefault();
        });
    });
});