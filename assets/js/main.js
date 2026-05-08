// assets/js/main.js

// Auto-calculate total days and amount on rental form
document.addEventListener('DOMContentLoaded', function () {

    var startDate = document.getElementById('rental_start_date');
    var endDate   = document.getElementById('rental_end_date');
    var totalDays = document.getElementById('total_days');
    var totalAmt  = document.getElementById('total_amount');
    var priceDay  = document.getElementById('price_per_day');

    function calculateTotal() {
        if (startDate && endDate && startDate.value && endDate.value) {
            var start = new Date(startDate.value);
            var end   = new Date(endDate.value);
            var diff  = Math.ceil((end - start) / (1000 * 60 * 60 * 24));

            if (diff > 0) {
                if (totalDays)  totalDays.value = diff;
                if (totalAmt && priceDay) {
                    var price = parseFloat(priceDay.value);
                    totalAmt.value = (price * diff).toFixed(2);
                }
            } else {
                if (totalDays) totalDays.value = '';
                if (totalAmt)  totalAmt.value  = '';
                if (diff <= 0 && endDate.value) {
                    alert('End date must be after start date!');
                    endDate.value = '';
                }
            }
        }
    }

    if (startDate) startDate.addEventListener('change', calculateTotal);
    if (endDate)   endDate.addEventListener('change', calculateTotal);

    // Set minimum date to today for rental form
    if (startDate) {
        var today = new Date().toISOString().split('T')[0];
        startDate.setAttribute('min', today);
    }
});
