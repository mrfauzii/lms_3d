import './bootstrap';
import Alpine from 'alpinejs';
import ApexCharts from 'apexcharts';

// flatpickr
import flatpickr from 'flatpickr';
import 'flatpickr/dist/flatpickr.min.css';
window.Alpine = Alpine;
window.ApexCharts = ApexCharts;
window.flatpickr = flatpickr;

Alpine.start();

// Auto-initialize 24-hour Flatpickr for all datetime inputs
const initFlatpickr24h = () => {
    document.querySelectorAll('.flatpickr-datetime, input[type="datetime-local"]').forEach(el => {
        if (el._flatpickr) return;
        flatpickr(el, {
            enableTime: true,
            time_24hr: true,
            dateFormat: "Y-m-d H:i",
            altInput: true,
            altFormat: "d M Y, H:i",
            allowInput: true,
        });
    });
};

// Initialize components on DOM ready
document.addEventListener('DOMContentLoaded', () => {
    initFlatpickr24h();

    // Re-check for dynamic inputs (Alpine modals / accordions)
    const observer = new MutationObserver(() => initFlatpickr24h());
    observer.observe(document.body, { childList: true, subtree: true, attributes: true, attributeFilter: ['style', 'class'] });

});
