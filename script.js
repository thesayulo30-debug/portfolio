/* =============================================
   THESA SHANE YULO — PORTFOLIO JAVASCRIPT
   script.js
   ============================================= */

/* ---- Dynamic year in footer ---- */
const yearEl = document.getElementById('year');
if (yearEl) yearEl.textContent = new Date().getFullYear();

/* ---- Navbar shrink on scroll ---- */
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
    if (navbar) navbar.classList.toggle('scrolled', window.scrollY > 60);
});

/* ---- Mobile hamburger menu ---- */
function toggleMenu() {
    const menu   = document.getElementById('mobileNav');
    const burger = document.getElementById('hamburger');
    if (menu && burger) {
        menu.classList.toggle('open');
        burger.classList.toggle('open');
    }
}

function closeMenu() {
    const menu   = document.getElementById('mobileNav');
    const burger = document.getElementById('hamburger');
    if (menu && burger) {
        menu.classList.remove('open');
        burger.classList.remove('open');
    }
}

/* ---- Typing animation ---- */
const phrases = [
    'Frontend Developer',
    'IT Student',
    'UI/UX Enthusiast',
    'Network Explorer',
    'Problem Solver'
];

let pIndex = 0, cIndex = 0, deleting = false;
const typingEl = document.getElementById('typingText');

function type() {
    if (!typingEl) return;
    const current = phrases[pIndex];

    if (!deleting) {
        typingEl.textContent = current.slice(0, ++cIndex);
        if (cIndex === current.length) {
            deleting = true;
            setTimeout(type, 1800);
            return;
        }
    } else {
        typingEl.textContent = current.slice(0, --cIndex);
        if (cIndex === 0) {
            deleting = false;
            pIndex = (pIndex + 1) % phrases.length;
        }
    }

    setTimeout(type, deleting ? 60 : 100);
}

type();

/* ---- Scroll reveal (Intersection Observer) ---- */
const revealEls = document.querySelectorAll('.reveal');

const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry, i) => {
        if (entry.isIntersecting) {
            setTimeout(() => entry.target.classList.add('visible'), i * 80);
            revealObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.12 });

revealEls.forEach(el => revealObserver.observe(el));

/* ---- Skill bar animation ---- */
const skillBars = document.querySelectorAll('.skill-bar');

const barObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const targetWidth = entry.target.getAttribute('data-width');
            setTimeout(() => {
                entry.target.style.width = targetWidth + '%';
            }, 300);
            barObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.3 });

skillBars.forEach(bar => barObserver.observe(bar));

/* ---- Contact form submit feedback ---- */
function handleSubmit(btn) {
    if (!btn) return;
    const original = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-check"></i> Message Sent!';
    btn.style.background = '#2ecc71';
    btn.disabled = true;

    setTimeout(() => {
        btn.innerHTML = original;
        btn.style.background = '';
        btn.disabled = false;
    }, 3000);
}

/* ---- Download CV placeholder ---- */
function downloadCV(e) {
    e.preventDefault();
    alert('CV download will be available soon! Please contact me directly for now.');
}
