// View/Admin/js/navbar.js
// Shared mobile hamburger drawer (full-height, slides in from the left).
// From the md breakpoint up, the Tailwind md: classes show the normal navbar row,
// so this script only matters on phones and tablets.

const menuBtn  = document.getElementById('menuBtn');
const closeBtn = document.getElementById('closeBtn');
const navLinks = document.getElementById('navLinks');
const overlay  = document.getElementById('overlay');

function openMenu() {
    navLinks.classList.remove('-translate-x-full');
    overlay.classList.remove('hidden');
    menuBtn.setAttribute('aria-expanded', 'true');
}

function closeMenu() {
    navLinks.classList.add('-translate-x-full');
    overlay.classList.add('hidden');
    menuBtn.setAttribute('aria-expanded', 'false');
}

if (menuBtn && closeBtn && navLinks && overlay) {
    menuBtn.addEventListener('click', openMenu);
    closeBtn.addEventListener('click', closeMenu);
    overlay.addEventListener('click', closeMenu);
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeMenu();
    });
}
