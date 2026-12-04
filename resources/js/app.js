import Alpine from 'alpinejs';
import * as bootstrap from 'bootstrap';
import Chart from 'chart.js/auto';

window.bootstrap = bootstrap;
window.Chart = Chart;
window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    // Auto-dismiss flash alerts after 6 seconds
    document.querySelectorAll('[data-auto-dismiss]').forEach((el) => {
        setTimeout(() => {
            const alert = bootstrap.Alert.getOrCreateInstance(el);
            alert.close();
        }, 6000);
    });

    // Enable bootstrap tooltips
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => {
        new bootstrap.Tooltip(el);
    });

    // Simple sidebar toggle for mobile
    const sidebarToggles = document.querySelectorAll('[data-sidebar-toggle]');
    const body = document.body;
    sidebarToggles.forEach((toggle) => {
        toggle.addEventListener('click', () => body.classList.toggle('sidebar-open'));
    });
    document.querySelectorAll('.sidebar-backdrop').forEach((backdrop) => {
        backdrop.addEventListener('click', () => body.classList.remove('sidebar-open'));
    });
});
