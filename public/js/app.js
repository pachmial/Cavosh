// Cavosh Coffee - Main JS
document.addEventListener('DOMContentLoaded', () => {
    // CSRF for AJAX
    window.csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
});
