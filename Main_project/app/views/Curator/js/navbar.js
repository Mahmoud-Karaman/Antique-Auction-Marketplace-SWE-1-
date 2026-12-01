const menuBtn = document.getElementById('menuBtn');
const closeBtn = document.getElementById('closeBtn');
const navLinks = document.getElementById('navLinks');
const overlay = document.getElementById('overlay');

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
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeMenu();
        }
    });
}
