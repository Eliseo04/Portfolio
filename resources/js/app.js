/* =====================================================================
   PORTO ELL — Enhanced Interactive JavaScript
   Bootstrap Bundle, AOS, Typed.js, Counter, Skill Bar, Navbar, Ripple
   Added: Parallax, Cursor Effects, Enhanced Animations
   ===================================================================== */

import * as bootstrap from 'bootstrap';
import AOS from 'aos';
import Typed from 'typed.js';

window.bootstrap = bootstrap;

document.addEventListener('DOMContentLoaded', () => {
    initAOS();
    initTypedRoles();
    initNavbarScroll();
    initCounterAnimation();
    initSkillProgressBars();
    initBackToTop();
    initRippleEffect();
    initSmoothAnchorScroll();
    initNavbarAutoClose();
    initParallaxEffect();
    initCursorFollower();
    initActiveNavLink();
});

/* ---------------------- AOS (Scroll Reveal) ---------------------- */
function initAOS() {
    AOS.init({
        duration: 900,
        easing: 'ease-out-cubic',
        once: true,
        offset: 100,
        delay: 0,
    });
}

/* ---------------------- Typed.js (Hero Roles) ---------------------- */
function initTypedRoles() {
    const el = document.getElementById('typedRoles');
    if (!el) return;

    let roles = ['Web Developer', 'Laravel Developer', 'Backend Developer', 'Full Stack Enthusiast'];
    try {
        if (el.dataset.roles) roles = JSON.parse(el.dataset.roles);
    } catch (e) { /* fallback to default roles */ }

    new Typed(el, {
        strings: roles,
        typeSpeed: 50,
        backSpeed: 30,
        backDelay: 2000,
        loop: true,
        showCursor: false,
    });
}

/* ---------------------- Navbar Glassmorphism on Scroll ---------------------- */
function initNavbarScroll() {
    const navbar = document.getElementById('mainNavbar');
    if (!navbar) return;

    const toggle = () => {
        if (window.scrollY > 40) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    };

    toggle();
    window.addEventListener('scroll', toggle, { passive: true });
}

/* ---------------------- Active Nav Link on Scroll ---------------------- */
function initActiveNavLink() {
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-link');

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href') === `#${entry.target.id}`) {
                        link.classList.add('active');
                    }
                });
            }
        });
    }, { threshold: 0.5 });

    sections.forEach(section => observer.observe(section));
}

/* ---------------------- Counter Animation (About Stats) ---------------------- */
function initCounterAnimation() {
    const counters = document.querySelectorAll('.stat-number');
    if (!counters.length) return;

    const animate = (el) => {
        const target = parseInt(el.dataset.count, 10) || 0;
        const duration = 2000;
        const start = performance.now();

        const step = (now) => {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 4);
            el.textContent = Math.floor(eased * target);
            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                el.textContent = target;
            }
        };
        requestAnimationFrame(step);
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting && !entry.target.dataset.animated) {
                entry.target.dataset.animated = 'true';
                animate(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    counters.forEach((c) => observer.observe(c));
}

/* ---------------------- Skill Progress Bar Animation ---------------------- */
function initSkillProgressBars() {
    const bars = document.querySelectorAll('.skill-progress-bar');
    if (!bars.length) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting && !entry.target.dataset.animated) {
                entry.target.dataset.animated = 'true';
                const level = entry.target.dataset.level || 0;
                requestAnimationFrame(() => {
                    entry.target.style.width = `${level}%`;
                });
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.3 });

    bars.forEach((bar) => observer.observe(bar));
}

/* ---------------------- Back To Top Button ---------------------- */
function initBackToTop() {
    const btn = document.getElementById('backToTop');
    if (!btn) return;

    window.addEventListener('scroll', () => {
        btn.classList.toggle('visible', window.scrollY > 400);
    }, { passive: true });

    btn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

/* ---------------------- Ripple Effect (Buttons) ---------------------- */
function initRippleEffect() {
    document.querySelectorAll('.btn-ripple, .btn-hero-primary, .btn-hero-outline').forEach((btn) => {
        btn.addEventListener('click', function (e) {
            const rect = this.getBoundingClientRect();
            const ripple = document.createElement('span');
            const size = Math.max(rect.width, rect.height);

            ripple.className = 'ripple-effect';
            ripple.style.width = ripple.style.height = `${size}px`;
            ripple.style.left = `${e.clientX - rect.left - size / 2}px`;
            ripple.style.top = `${e.clientY - rect.top - size / 2}px`;

            this.appendChild(ripple);
            setTimeout(() => ripple.remove(), 700);
        });
    });
}

/* ---------------------- Smooth Anchor Scroll (Navbar Offset) ---------------------- */
function initSmoothAnchorScroll() {
    const navbarHeight = 90;

    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href');
            if (targetId.length <= 1) return;

            const target = document.querySelector(targetId);
            if (!target) return;

            e.preventDefault();
            const top = target.getBoundingClientRect().top + window.scrollY - navbarHeight;
            window.scrollTo({ top, behavior: 'smooth' });
        });
    });
}

/* ---------------------- Auto Close Mobile Navbar After Click ---------------------- */
function initNavbarAutoClose() {
    const navMenu = document.getElementById('navMenu');
    if (!navMenu) return;

    navMenu.querySelectorAll('.nav-link').forEach((link) => {
        link.addEventListener('click', () => {
            if (navMenu.classList.contains('show')) {
                const collapse = bootstrap.Collapse.getOrCreateInstance(navMenu);
                collapse.hide();
            }
        });
    });
}

/* ---------------------- Parallax Scroll Effect ---------------------- */
function initParallaxEffect() {
    // Disable parallax on mobile and tablet
    if (window.innerWidth < 992) return;
    
    const parallaxElements = document.querySelectorAll('.hero-bg-glow');
    
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        
        parallaxElements.forEach((el, index) => {
            const speed = (index + 1) * 0.3;
            el.style.transform = `translateY(${scrolled * speed}px)`;
        });
    }, { passive: true });
    
    // Re-check on window resize
    window.addEventListener('resize', () => {
        if (window.innerWidth < 992) {
            parallaxElements.forEach(el => {
                el.style.transform = '';
            });
        }
    });
}

/* ---------------------- Custom Cursor Follower ---------------------- */
function initCursorFollower() {
    if (window.innerWidth < 768) return;

    const cursor = document.createElement('div');
    cursor.className = 'custom-cursor';
    document.body.appendChild(cursor);

    const cursorDot = document.createElement('div');
    cursorDot.className = 'custom-cursor-dot';
    document.body.appendChild(cursorDot);

    let mouseX = 0, mouseY = 0;
    let cursorX = 0, cursorY = 0;
    let dotX = 0, dotY = 0;

    document.addEventListener('mousemove', (e) => {
        mouseX = e.clientX;
        mouseY = e.clientY;
        dotX = e.clientX;
        dotY = e.clientY;
    });

    function animate() {
        const delay = 0.1;
        cursorX += (mouseX - cursorX) * delay;
        cursorY += (mouseY - cursorY) * delay;

        cursor.style.left = cursorX + 'px';
        cursor.style.top = cursorY + 'px';
        cursorDot.style.left = dotX + 'px';
        cursorDot.style.top = dotY + 'px';

        requestAnimationFrame(animate);
    }
    animate();

    // Add hover effects
    const interactiveElements = document.querySelectorAll('a, button, .btn, .glass-card');
    interactiveElements.forEach(el => {
        el.addEventListener('mouseenter', () => {
            cursor.classList.add('cursor-hover');
            cursorDot.classList.add('cursor-hover');
        });
        el.addEventListener('mouseleave', () => {
            cursor.classList.remove('cursor-hover');
            cursorDot.classList.remove('cursor-hover');
        });
    });
}
