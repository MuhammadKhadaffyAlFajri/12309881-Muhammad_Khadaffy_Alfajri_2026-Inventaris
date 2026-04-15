/**
 * ============================================
 * Landing Page JavaScript
 * Inventory Management - SMK Wikrama Bogor
 * ============================================
 */

document.addEventListener('DOMContentLoaded', function () {

    // ----------------------------
    // 1. Page Preloader
    // ----------------------------
    const loader = document.getElementById('pageLoader');
    if (loader) {
        window.addEventListener('load', function () {
            setTimeout(() => loader.classList.add('loaded'), 400);
        });
        // Fallback - hide after 2s max
        setTimeout(() => loader.classList.add('loaded'), 2000);
    }

    // ----------------------------
    // 2. Navbar Scroll Effect
    // ----------------------------
    const navbar = document.getElementById('mainNavbar');
    function handleNavbarScroll() {
        if (!navbar) return;
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    }
    window.addEventListener('scroll', handleNavbarScroll);
    handleNavbarScroll();

    // ----------------------------
    // 3. Scroll Animations (Intersection Observer)
    // ----------------------------
    const observerOptions = {
        threshold: 0.15,
        rootMargin: '0px 0px -50px 0px'
    };

    const animationObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-active');
                // Trigger counter animation if element has data-count
                if (entry.target.hasAttribute('data-count')) {
                    animateCounter(entry.target);
                }
                animationObserver.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Observe all elements with scroll-animate class
    document.querySelectorAll('.scroll-animate').forEach(function (el) {
        animationObserver.observe(el);
    });

    // ----------------------------
    // 4. Counter Animation
    // ----------------------------
    function animateCounter(element) {
        const target = parseInt(element.getAttribute('data-count'));
        const suffix = element.getAttribute('data-suffix') || '';
        const duration = 2000;
        const step = Math.max(1, Math.floor(target / (duration / 16)));
        let current = 0;

        function updateCounter() {
            current += step;
            if (current >= target) {
                current = target;
                element.textContent = current + suffix;
                return;
            }
            element.textContent = current + suffix;
            requestAnimationFrame(updateCounter);
        }

        requestAnimationFrame(updateCounter);
    }

    // ----------------------------
    // 5. Back to Top Button
    // ----------------------------
    const backTopBtn = document.getElementById('backToTop');
    function handleBackToTop() {
        if (!backTopBtn) return;
        if (window.scrollY > 400) {
            backTopBtn.classList.add('visible');
        } else {
            backTopBtn.classList.remove('visible');
        }
    }

    window.addEventListener('scroll', handleBackToTop);

    if (backTopBtn) {
        backTopBtn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // ----------------------------
    // 6. Smooth Scroll for Nav Links
    // ----------------------------
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;

            const targetEl = document.querySelector(targetId);
            if (targetEl) {
                e.preventDefault();
                const navHeight = navbar ? navbar.offsetHeight : 0;
                const targetPos = targetEl.getBoundingClientRect().top + window.pageYOffset - navHeight - 20;

                window.scrollTo({ top: targetPos, behavior: 'smooth' });

                // Close mobile menu if open
                const navCollapse = document.getElementById('navbarContent');
                if (navCollapse && navCollapse.classList.contains('show')) {
                    const bsCollapse = bootstrap.Collapse.getInstance(navCollapse);
                    if (bsCollapse) bsCollapse.hide();
                }
            }
        });
    });

    // ----------------------------
    // 7. Active Nav Link on Scroll
    // ----------------------------
    const sections = document.querySelectorAll('section[id]');
    function highlightNavLink() {
        const scrollPos = window.scrollY + 100;
        sections.forEach(function (section) {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.offsetHeight;
            const sectionId = section.getAttribute('id');
            const navLink = document.querySelector('.nav-link[href="#' + sectionId + '"]');

            if (navLink) {
                if (scrollPos >= sectionTop && scrollPos < sectionTop + sectionHeight) {
                    document.querySelectorAll('.nav-link').forEach(function (nl) {
                        nl.classList.remove('active');
                    });
                    navLink.classList.add('active');
                }
            }
        });
    }

    window.addEventListener('scroll', highlightNavLink);

    // ----------------------------
    // 8. Parallax-like effect on hero image
    // ----------------------------
    const heroImg = document.querySelector('.hero-image img');
    if (heroImg) {
        window.addEventListener('scroll', function () {
            const scrolled = window.scrollY;
            if (scrolled < 800) {
                heroImg.style.transform = 'translateY(' + (scrolled * 0.08) + 'px)';
            }
        });
    }

    // ----------------------------
    // 9. Typed Text Effect for Hero Title
    // ----------------------------
    const typedElement = document.getElementById('typedText');
    if (typedElement) {
        const phrases = ['SMK Wikrama', 'Sekolah Anda', 'Masa Depan'];
        let phraseIndex = 0;
        let charIndex = 0;
        let isDeleting = false;
        let typeSpeed = 100;

        function typeWriter() {
            const currentPhrase = phrases[phraseIndex];

            if (isDeleting) {
                typedElement.textContent = currentPhrase.substring(0, charIndex - 1);
                charIndex--;
                typeSpeed = 50;
            } else {
                typedElement.textContent = currentPhrase.substring(0, charIndex + 1);
                charIndex++;
                typeSpeed = 120;
            }

            if (!isDeleting && charIndex === currentPhrase.length) {
                isDeleting = true;
                typeSpeed = 2000; // Pause before deleting
            } else if (isDeleting && charIndex === 0) {
                isDeleting = false;
                phraseIndex = (phraseIndex + 1) % phrases.length;
                typeSpeed = 300; // Pause before next word
            }

            setTimeout(typeWriter, typeSpeed);
        }

        setTimeout(typeWriter, 800);
    }

    // ----------------------------
    // 10. Tilt Effect on Flow Cards
    // ----------------------------
    document.querySelectorAll('.flow-card').forEach(function (card) {
        card.addEventListener('mousemove', function (e) {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            const rotateX = ((y - centerY) / centerY) * -5;
            const rotateY = ((x - centerX) / centerX) * 5;

            card.style.transform = 'translateY(-8px) perspective(1000px) rotateX(' + rotateX + 'deg) rotateY(' + rotateY + 'deg)';
        });

        card.addEventListener('mouseleave', function () {
            card.style.transform = '';
        });
    });

});
