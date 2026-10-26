import './bootstrap';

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

// DOM ready
document.addEventListener('DOMContentLoaded', () => {
    setupMobileMenu();     // Tombol hamburger
    setupSmoothScroll();   // Smooth anchor scroll

});
