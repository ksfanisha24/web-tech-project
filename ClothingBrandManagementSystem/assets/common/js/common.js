/**
 * File: assets/common/js/common.js
 * Purpose: Minimal shared JavaScript for frontend interactions.
 */

// Allow users to click an alert message to dismiss it
document.addEventListener('DOMContentLoaded'function () {
    var alerts = document.querySelectorAll('.alert');

    alerts.forEach(function (alertBox) {
        alertBox.style.cursor = 'pointer';
        alertBox.addEventListener('click'function () {
            alertBox.remove();
        });
    });
});
