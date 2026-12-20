import './bootstrap';
import L from 'leaflet';

function setupMobileMenu() {
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');

    if (!mobileMenuButton || !mobileMenu) return;

    let isMenuOpen = false;

    mobileMenuButton.addEventListener('click', () => {
        if (isMenuOpen) {
            mobileMenu.classList.remove('opacity-100', 'translate-y-0');
            mobileMenu.classList.add('opacity-0', '-translate-y-2');
            setTimeout(() => {
                mobileMenu.classList.add('hidden');
            }, 200);
        } else {
            mobileMenu.classList.remove('hidden');
            void mobileMenu.offsetWidth;
            mobileMenu.classList.remove('opacity-0', '-translate-y-2');
            mobileMenu.classList.add('opacity-100', 'translate-y-0');
        }
        isMenuOpen = !isMenuOpen;
    });

    document.addEventListener('click', (e) => {
        if (!mobileMenuButton.contains(e.target) && !mobileMenu.contains(e.target) && isMenuOpen) {
            mobileMenu.classList.remove('opacity-100', 'translate-y-0');
            mobileMenu.classList.add('opacity-0', '-translate-y-2');
            setTimeout(() => {
                mobileMenu.classList.add('hidden');
                isMenuOpen = false;
            }, 300);
        }
    });
}

// Smooth scroll for anchor links
function setupSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
}

window.toggleAccordion = function (faqId) {
    const content = document.getElementById(faqId);
    const icon = document.getElementById(faqId + '-icon');

    if (content.classList.contains('hidden')) {
        content.classList.remove('hidden');
        content.classList.add('block');
        icon.classList.add('rotate-180');
    } else {
        content.classList.remove('block');
        content.classList.add('hidden');
        icon.classList.remove('rotate-180');
    }
};

// Leaflet map for the partner directory. Markers use circle markers so no
// external marker images are required; tiles load online, while the fallback
// background keeps the map readable offline.
function setupMitraMap() {
    const container = document.getElementById('mitra-map');
    const dataElement = document.getElementById('mitra-map-data');
    if (!container || !dataElement) return;

    let markers = [];
    try {
        markers = JSON.parse(dataElement.textContent || '[]');
    } catch (e) {
        markers = [];
    }

    const map = L.map(container, { scrollWheelZoom: false }).setView([-7.7956, 110.3695], 10);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer">OpenStreetMap</a>',
    }).addTo(map);

    const bounds = [];
    markers.forEach((marker) => {
        if (typeof marker.lat !== 'number' || typeof marker.lng !== 'number') return;
        const point = L.circleMarker([marker.lat, marker.lng], {
            radius: 8,
            color: '#003049',
            weight: 2,
            fillColor: '#FFB630',
            fillOpacity: 0.95,
        }).addTo(map);

        const popup = document.createElement('div');
        const title = document.createElement('strong');
        title.textContent = marker.name || 'Mitra';
        popup.appendChild(title);

        const meta = [marker.category, marker.region].filter(Boolean).join(' · ');
        if (meta) {
            const metaLine = document.createElement('div');
            metaLine.textContent = meta;
            popup.appendChild(metaLine);
        }

        if (marker.url) {
            const link = document.createElement('a');
            link.href = marker.url;
            link.textContent = 'Lihat detail mitra';
            link.style.display = 'inline-block';
            link.style.marginTop = '6px';
            popup.appendChild(link);
        }

        point.bindPopup(popup);
        bounds.push([marker.lat, marker.lng]);
    });

    if (bounds.length > 1) {
        map.fitBounds(bounds, { padding: [32, 32], maxZoom: 12 });
    } else if (bounds.length === 1) {
        map.setView(bounds[0], 13);
    }
}

// DOM ready
document.addEventListener('DOMContentLoaded', () => {
    setupMobileMenu();     // Tombol hamburger
    setupSmoothScroll();   // Smooth anchor scroll
    setupMitraMap();       // Peta sebaran mitra

});
