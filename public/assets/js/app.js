// ================= HERO SWIPER =================
function initHeroSwiper() {
    new Swiper(".heroSwiper", {
        loop: true, // vuelve al primero
        autoplay: {
            delay: 5000, // 5s
            disableOnInteraction: false
        },
        speed: 900, // transición suave
        grabCursor: true,
        pagination: {
            el: ".swiper-pagination",
            clickable: true
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev"
        }
    });
}

// ================= INIT GLOBAL =================
document.addEventListener("DOMContentLoaded", function () {
    initHeroSwiper();
});