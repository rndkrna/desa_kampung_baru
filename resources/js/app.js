/**
 * resources/js/app.js
 * Website Desa Kampung Baru — JavaScript Entry Point
 */

import './bootstrap';
import Alpine from 'alpinejs';
import Swiper from 'swiper/bundle';
import 'swiper/css/bundle';
import GLightbox from 'glightbox';
import 'glightbox/dist/css/glightbox.min.css';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import Chart from 'chart.js/auto';

// Ekspos ke global agar inline script Blade dapat menggunakannya tanpa CDN terpisah
window.Alpine = Alpine;
window.Swiper = Swiper;
window.GLightbox = GLightbox;
window.L = L;
window.Chart = Chart;

// Fix default Leaflet marker icon paths untuk Vite bundle (berlaku untuk peta publik & admin)
delete L.Icon.Default.prototype._getIconUrl;
L.Icon.Default.mergeOptions({
    iconRetinaUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon-2x.png',
    iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
    shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
});

Alpine.start();

function escapeHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

// ============================================================
// Scroll Reveal — IntersectionObserver
// ============================================================
function initScrollReveal() {
    const revealItems = document.querySelectorAll('[data-reveal]');
    if (!revealItems.length) return;
    if (!('IntersectionObserver' in window)) {
        revealItems.forEach(item => item.classList.add('is-visible'));
        return;
    }
    const observer = new IntersectionObserver(
        (entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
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

    function step(currentTime) {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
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
                    const target = parseInt(entry.target.dataset.count, 10) || 0;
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

    new Swiper(heroEl, {
        loop: true,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
        },
        effect: 'fade',
        fadeEffect: { crossFade: true },
        pagination: {
            el: heroEl.querySelector('.swiper-pagination'),
            clickable: true,
        },
        navigation: {
            nextEl: heroEl.querySelector('.swiper-button-next'),
            prevEl: heroEl.querySelector('.swiper-button-prev'),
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

    new Swiper(newsEl, {
        slidesPerView: 1,
        spaceBetween: 16,
        breakpoints: {
            640: { slidesPerView: 2 },
            1024: { slidesPerView: 3 },
        },
        pagination: { el: newsEl.querySelector('.news-swiper-pagination'), clickable: true },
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
        selector: '.glightbox',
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

    const lat  = parseFloat(mapEl.dataset.lat  || '2.28051');
    const lng  = parseFloat(mapEl.dataset.lng  || '97.963135');
    const zoom = parseInt(mapEl.dataset.zoom || '15', 10);
    const label = escapeHtml(mapEl.dataset.label || 'Kantor Desa Kampung Baru');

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

    if (mapEl.dataset.facilities) {
        try {
            const facilities = JSON.parse(mapEl.dataset.facilities);
            facilities.forEach(fac => {
                if (fac.latitude && fac.longitude) {
                    const nama = escapeHtml(fac.nama);
                    const kategori = escapeHtml(fac.kategori);
                    const alamat = fac.alamat ? `<br><small class="text-xs text-gray-600 mt-1 block">${escapeHtml(fac.alamat)}</small>` : '';
                    L.marker([fac.latitude, fac.longitude])
                        .addTo(map)
                        .bindPopup(`<strong>${nama}</strong><br><span class="inline-block px-1.5 py-0.5 rounded text-[11px] bg-emerald-100 text-emerald-800 font-medium">${kategori}</span>${alamat}`);
                }
            });
        } catch (e) {
            console.warn('Gagal membaca data fasilitas:', e);
        }
    }

    map.once('click', () => map.scrollWheelZoom.enable());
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
});
