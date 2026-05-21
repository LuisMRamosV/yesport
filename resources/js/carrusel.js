// ================= HERO SWIPER =================
function initHeroSwiper() {
    new Swiper(".heroSwiper", {
        loop: true, // vuelve al primero
        autoplay: {
            delay: 5000, // 5s
            disableOnInteraction: false,
        },
        speed: 900, // transición suave
        grabCursor: true,
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
    });
}

// ================= INIT GLOBAL =================
document.addEventListener("DOMContentLoaded", function () {
    initHeroSwiper();
});
// Colócalo dentro de tu sección <script> actual
document.addEventListener("DOMContentLoaded", function () {
    // 1. Obtener el hash de la URL (ej: #settings)
    const hash = window.location.hash;

    if (hash) {
        // 2. Buscar el enlace del tab que coincida con ese href
        const targetTab = document.querySelector(`.nav-link[href="${hash}"]`);

        if (targetTab) {
            // 3. Usar el constructor de Bootstrap para activar la pestaña
            const tabTrigger = new bootstrap.Tab(targetTab);
            tabTrigger.show();
        }
    }
});
