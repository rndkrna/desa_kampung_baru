/**
 * resources/js/app.js
 * Website Desa Kampung Baru — JavaScript Entry Point
 */

import './bootstrap';
import Alpine from 'alpinejs';
import Swiper from 'swiper/bundle';
import GLightbox from 'glightbox';
import L from 'leaflet';

// ============================================================
// Alpine.js — Reactive UI
// ============================================================
window.Alpine = Alpine;
Alpine.start();

// ============================================================
// Scroll Reveal — IntersectionObserver (tanpa library tambahan)
// ============================================================
function initScrollReveal() {
    const revealItems = document.querySelectorAll('[data-reveal]');
    if (!('IntersectionObserver' in window)) {
        revealItems.forEach(item => item.classList.add('is-visible'));
        return;
    }
    const observer = new IntersectionObserver(
        (entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    // Stagger delay berdasarkan posisi elemen dalam parent
                    const index = Array.from(entry.target.parentElement?.children ?? [])
                        .indexOf(entry.target);
                    entry.target.style.transitionDelay = `${Math.min(index * 80, 400)}ms`;
                    entry.target.classList.add('is-visible');
                    obs.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.1, rootMargin: '0px 0px -50px 0px' }
    );
    revealItems.forEach(item => observer.observe(item));
}

// ============================================================
// Count-Up Animation — Statistik Penduduk
// ============================================================
function countUp(el, target, duration = 1800) {
    const start = 0;
    const startTime = performance.now();
    const isDecimal = target % 1 !== 0;

    function step(currentTime) {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        // Easing: easeOutQuart
        const eased = 1 - Math.pow(1 - progress, 4);
        const current = Math.floor(start + (target - start) * eased);
        el.textContent = current.toLocaleString('id-ID');
        if (progress < 1) requestAnimationFrame(step);
        else el.textContent = target.toLocaleString('id-ID');
    }
    requestAnimationFrame(step);
}

function initCountUp() {
    const counters = document.querySelectorAll('[data-count]');
    if (!counters.length) return;

    const observer = new IntersectionObserver(
        (entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const target = parseInt(entry.target.dataset.count, 10);
                    countUp(entry.target, target);
                    obs.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.5 }
    );
    counters.forEach(el => observer.observe(el));
}

// ============================================================
// Swiper.js — Hero Carousel
// ============================================================
function initHeroSwiper() {
    const heroEl = document.querySelector('.hero-swiper');
    if (!heroEl) return;

    new Swiper('.hero-swiper', {
        loop: true,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
        },
        effect: 'fade',
        fadeEffect: { crossFade: true },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        a11y: {
            prevSlideMessage: 'Slide sebelumnya',
            nextSlideMessage: 'Slide berikutnya',
        },
        keyboard: { enabled: true },
    });
}

// ============================================================
// Swiper.js — Berita Terkini Carousel (mobile)
// ============================================================
function initNewsSwiper() {
    const newsEl = document.querySelector('.news-swiper');
    if (!newsEl) return;

    new Swiper('.news-swiper', {
        slidesPerView: 1,
        spaceBetween: 16,
        breakpoints: {
            640: { slidesPerView: 2 },
            1024: { slidesPerView: 3 },
        },
        pagination: { el: '.news-swiper-pagination', clickable: true },
        a11y: { prevSlideMessage: 'Berita sebelumnya', nextSlideMessage: 'Berita berikutnya' },
    });
}

// ============================================================
// GLightbox — Galeri Foto Lightbox
// ============================================================
function initGalleryLightbox() {
    const hasGallery = document.querySelectorAll('.glightbox').length;
    if (!hasGallery) return;

    GLightbox({
        touchNavigation: true,
        loop: true,
        autoplayVideos: false,
        openEffect: 'fade',
        closeEffect: 'fade',
    });
}

// ============================================================
// Leaflet.js — Peta Desa
// ============================================================
function initVillageMap() {
    const mapEl = document.getElementById('village-map');
    if (!mapEl) return;

    const lat  = parseFloat(mapEl.dataset.lat  || '-6.2');
    const lng  = parseFloat(mapEl.dataset.lng  || '106.8');
    const zoom = parseInt(mapEl.dataset.zoom || '15', 10);
    const label = mapEl.dataset.label || 'Kantor Desa Kampung Baru';

    // Fix Leaflet default icon path saat bundle via Vite
    delete L.Icon.Default.prototype._getIconUrl;
    L.Icon.Default.mergeOptions({
        iconRetinaUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon-2x.png',
        iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
        shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
    });

    const map = L.map('village-map', {
        center: [lat, lng],
        zoom,
        scrollWheelZoom: false,
    });

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
        maxZoom: 19,
    }).addTo(map);

    L.marker([lat, lng])
        .addTo(map)
        .bindPopup(`<strong>${label}</strong><br><small class="text-xs text-gray-500">Kantor Pemerintah Desa</small>`)
        .openPopup();

    // Render penanda fasilitas umum jika tersedia
    if (mapEl.dataset.facilities) {
        try {
            const facilities = JSON.parse(mapEl.dataset.facilities);
            facilities.forEach(fac => {
                if (fac.latitude && fac.longitude) {
                    L.marker([fac.latitude, fac.longitude])
                        .addTo(map)
                        .bindPopup(`<strong>${fac.nama}</strong><br><span class="inline-block px-1.5 py-0.5 rounded text-[11px] bg-emerald-100 text-emerald-800 font-medium">${fac.kategori}</span>${fac.alamat ? '<br><small class="text-xs text-gray-600 mt-1 block">' + fac.alamat + '</small>' : ''}`);
                }
            });
        } catch (e) {
            console.warn('Gagal membaca data fasilitas:', e);
        }
    }

    // Aktifkan scroll wheel hanya setelah klik peta
    map.once('click', () => map.scrollWheelZoom.enable());
}

// ============================================================
// Navbar Sticky Shadow (Alpine.js digunakan di Blade,
// fallback JS jika Alpine tidak tersedia)
// ============================================================
function initNavbarScroll() {
    const navbar = document.getElementById('main-navbar');
    if (!navbar) return;
    window.addEventListener('scroll', () => {
        navbar.classList.toggle('shadow-nav', window.scrollY > 10);
    }, { passive: true });
}

// ============================================================
// Copy Link to Clipboard — Tombol Share
// ============================================================
window.copyToClipboard = function(text) {
    navigator.clipboard?.writeText(text).then(() => {
        const btn = document.getElementById('copy-link-btn');
        if (btn) {
            btn.textContent = 'Tersalin!';
            setTimeout(() => { btn.textContent = 'Salin Tautan'; }, 2000);
        }
    });
};

// ============================================================
// DOMContentLoaded — Bootstrap semua fitur
// ============================================================
document.addEventListener('DOMContentLoaded', () => {
    initScrollReveal();
    initCountUp();
    initHeroSwiper();
    initNewsSwiper();
    initGalleryLightbox();
    initVillageMap();
    initNavbarScroll();
});
