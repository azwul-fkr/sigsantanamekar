

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

/* ================================================================
   SCROLL ANIMATION OBSERVER
   Triggers .is-visible class on elements with .animate-on-scroll
   when they enter the viewport.
   ================================================================ */

function initScrollAnimations() {
    const animatedElements = document.querySelectorAll('.animate-on-scroll');

    if (!animatedElements.length) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                // Apply custom delay if specified
                const delay = entry.target.dataset.delay;
                if (delay) {
                    entry.target.style.transitionDelay = delay + 'ms';
                }

                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target); // animate only once
            }
        });
    }, {
        threshold: 0.12,
        rootMargin: '0px 0px -40px 0px'
    });

    animatedElements.forEach((el) => observer.observe(el));
}

/* ================================================================
   COUNT-UP ANIMATION
   Animates numeric elements from 0 to their data-target value.
   Usage: <span class="count-up" data-target="5000"></span>
   ================================================================ */

function easeOutCubic(t) {
    return 1 - Math.pow(1 - t, 3);
}

function animateCountUp(element) {
    const target = parseFloat(element.dataset.target);
    const decimals = parseInt(element.dataset.decimals || '0', 10);
    const suffix = element.dataset.suffix || '';
    const prefix = element.dataset.prefix || '';
    const duration = parseInt(element.dataset.duration || '2000', 10);
    const useComma = element.dataset.comma !== 'false';

    let startTime = null;

    function formatNumber(num) {
        if (decimals > 0) {
            const fixed = num.toFixed(decimals);
            if (useComma) {
                const parts = fixed.split('.');
                parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                return parts.join('.');
            }
            return fixed;
        }
        const rounded = Math.round(num);
        if (useComma) {
            return rounded.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        }
        return rounded.toString();
    }

    function update(currentTime) {
        if (!startTime) startTime = currentTime;
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        const easedProgress = easeOutCubic(progress);

        const currentValue = easedProgress * target;
        element.textContent = prefix + formatNumber(currentValue) + suffix;

        if (progress < 1) {
            requestAnimationFrame(update);
        }
    }

    requestAnimationFrame(update);
}

function initCountUpAnimations() {
    const countElements = document.querySelectorAll('.count-up');

    if (!countElements.length) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                animateCountUp(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.3
    });

    countElements.forEach((el) => observer.observe(el));
}

/* ================================================================
   BACK-TO-TOP BUTTON
   Shows/hides the floating back-to-top button based on scroll.
   ================================================================ */

function initBackToTop() {
    const btn = document.getElementById('back-to-top');
    if (!btn) return;

    let ticking = false;

    function updateVisibility() {
        if (window.scrollY > 400) {
            btn.classList.add('is-visible');
        } else {
            btn.classList.remove('is-visible');
        }
        ticking = false;
    }

    window.addEventListener('scroll', () => {
        if (!ticking) {
            requestAnimationFrame(updateVisibility);
            ticking = true;
        }
    }, { passive: true });

    btn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

/* ================================================================
   LAZY IMAGE LOADING
   Native lazy loading + IntersectionObserver fallback for
   images with data-src attribute.
   ================================================================ */

function initLazyImages() {
    const lazyImages = document.querySelectorAll('img[data-src]');

    if (!lazyImages.length) return;

    if ('IntersectionObserver' in window) {
        const imgObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.removeAttribute('data-src');
                    imgObserver.unobserve(img);
                }
            });
        }, {
            rootMargin: '100px'
        });

        lazyImages.forEach((img) => imgObserver.observe(img));
    } else {
        // Fallback: load all immediately
        lazyImages.forEach((img) => {
            img.src = img.dataset.src;
            img.removeAttribute('data-src');
        });
    }
}

/* ================================================================
   RE-INITIALIZE LUCIDE ICONS
   Some dynamically rendered content may need icon re-init
   ================================================================ */

function reinitLucideIcons() {
    if (typeof lucide !== 'undefined' && lucide.createIcons) {
        lucide.createIcons();
    }
}

/* ================================================================
   INITIALIZATION
   Run all UI enhancements on DOMContentLoaded
   ================================================================ */

document.addEventListener('DOMContentLoaded', () => {
    initScrollAnimations();
    initCountUpAnimations();
    initBackToTop();
    initLazyImages();
    reinitLucideIcons();

    // Add page-enter animation to main content
    const main = document.querySelector('main');
    if (main) {
        main.classList.add('page-enter');
    }
});
