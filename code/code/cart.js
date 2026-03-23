function updateQty(button, change) {
    const qtyInput = button.parentElement.querySelector('.qty-input');
    let qty = parseInt(qtyInput.value);
    qty += change;
    if (qty < 1) qty = 1;
    qtyInput.value = qty;

    updateSubtotal(button);
    updateTotals();
}

function updateSubtotal(button) {
    const item = button.closest('.cart-item');
    const price = parseFloat(item.querySelector('.cart-item-info p').textContent.replace('₹', '').replace(',', ''));
    const qty = parseInt(item.querySelector('.qty-input').value);
    const subtotal = price * qty;
    item.querySelector('.cart-item-subtotal').textContent = `₹${subtotal.toFixed(2)}`;
}

function removeItem(button) {
    const item = button.closest('.cart-item');
    item.remove();
    updateTotals();
}

function updateTotals() {
    const subtotals = document.querySelectorAll('.cart-item-subtotal');
    let subtotal = 0;

    subtotals.forEach(sub => {
        subtotal += parseFloat(sub.textContent.replace('₹', '').replace(',', ''));
    });

    const discountRate = 0.2; // 20%
    const discount = subtotal * discountRate;
    const total = subtotal - discount;

    document.getElementById('subtotal').textContent = `₹${subtotal.toFixed(2)}`;
    document.getElementById('total').textContent = `₹${total.toFixed(2)}`;
}

function applyCoupon() {
    alert('Coupon applied (not really, this is a demo 😄)');
}
