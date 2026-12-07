// TIKETIN Client-Side Helper (Countdown Timer & Checkout Calculator)
document.addEventListener('DOMContentLoaded', () => {
  // Payment Expiry Countdown (15 Menit per PRD Section 17)
  document.querySelectorAll('[data-expired-at]').forEach((el) => {
    const expTime = new Date(el.getAttribute('data-expired-at')).getTime();
    if (!expTime) return;

    const timer = setInterval(() => {
      const diff = expTime - Date.now();
      if (diff <= 0) {
        el.textContent = '00:00 (Expired)';
        clearInterval(timer);
        return;
      }
      const mins = Math.floor(diff / 60000);
      const secs = Math.floor((diff % 60000) / 1000);
      el.textContent = `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
    }, 1000);
  });

  // Auto-calculate Checkout Total (FR-029)
  const qtyInput = document.getElementById('ticket-qty');
  const unitPriceEl = document.getElementById('unit-price');
  const totalDisplayEl = document.getElementById('checkout-total');
  if (qtyInput && unitPriceEl && totalDisplayEl) {
    const adminFee = 5000;
    const recalc = () => {
      const qty = Math.max(1, parseInt(qtyInput.value || '1', 10));
      const price = parseInt(unitPriceEl.value || '0', 10);
      const total = (qty * price) + adminFee;
      totalDisplayEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
    };
    qtyInput.addEventListener('input', recalc);
    recalc();
  }
});
