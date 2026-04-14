/**
 * BloodCare Shared UI Engine
 * Handles animations, numeric counters, and global dashboard utilities.
 */

/**
 * Animates a numeric counter from its current value to a new one.
 */
function animateNum(el, end, duration = 1000) {
    if (!el) return;
    const start = parseInt(el.innerText) || 0;
    if (start === end) return;
    
    let startTimestamp = null;
    const step = (timestamp) => {
        if (!startTimestamp) startTimestamp = timestamp;
        const progress = Math.min((timestamp - startTimestamp) / duration, 1);
        el.innerText = Math.floor(progress * (end - start) + start);
        if (progress < 1) {
            window.requestAnimationFrame(step);
        }
    };
    window.requestAnimationFrame(step);
}

/**
 * Mobile Menu Toggle Logic
 */
function toggleMobileMenu() {
    const menu = document.getElementById('mobile-menu');
    const overlay = document.getElementById('mobile-overlay');
    
    if (menu.classList.contains('hidden')) {
        menu.classList.remove('hidden');
        overlay.classList.remove('hidden');
        setTimeout(() => {
            menu.classList.add('translate-x-0');
            menu.classList.remove('translate-x-full');
            overlay.classList.add('opacity-100');
            overlay.classList.remove('opacity-0');
        }, 10);
    } else {
        menu.classList.remove('translate-x-0');
        menu.classList.add('translate-x-full');
        overlay.classList.remove('opacity-100');
        overlay.classList.add('opacity-0');
        setTimeout(() => {
            menu.classList.add('hidden');
            overlay.classList.add('hidden');
        }, 300);
    }
}

/**
 * Common Entrance Animations
 */
document.addEventListener('DOMContentLoaded', () => {
    // Add any global UI observers here
    console.log("BloodCare UI Engine Initialized");
});
