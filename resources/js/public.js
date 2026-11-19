// ═══════════════════════════════════════════════════════════
// AsterX Solution — Lightweight Public JS (Zero Forced Reflow)
// ═══════════════════════════════════════════════════════════

document.addEventListener('DOMContentLoaded', () => {
    // 1. Mobile Navigation Toggle
    const menuBtn = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const iconOpen = document.getElementById('menu-icon-open');
    const iconClose = document.getElementById('menu-icon-close');

    if (menuBtn && mobileMenu) {
        const toggleMenu = (forceClose = false) => {
            const isOpen = forceClose ? true : !mobileMenu.classList.contains('hidden');
            mobileMenu.classList.toggle('hidden', isOpen);
            menuBtn.setAttribute('aria-expanded', String(!isOpen));
            if (iconOpen && iconClose) {
                iconOpen.classList.toggle('hidden', !isOpen);
                iconClose.classList.toggle('hidden', isOpen);
            }
        };

        menuBtn.addEventListener('click', () => toggleMenu(false));
        mobileMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => toggleMenu(true));
        });
    }

    // 2. Sticky Header State via IntersectionObserver (No scroll listener / no forced reflow)
    const header = document.getElementById('site-header');
    const sentinel = document.getElementById('scroll-sentinel');
    if (header && sentinel && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
            (entries) => {
                const isTop = entries[0]?.isIntersecting ?? true;
                header.classList.toggle('bg-navy-900/95', !isTop);
                header.classList.toggle('backdrop-blur-md', !isTop);
                header.classList.toggle('shadow-lg', !isTop);
                header.classList.toggle('bg-transparent', isTop);
            },
            { threshold: 0 }
        );
        observer.observe(sentinel);
    }

    // 3. Accessible FAQ Accordion
    const faqButtons = document.querySelectorAll('[data-faq-toggle]');
    faqButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('aria-controls');
            const panel = targetId ? document.getElementById(targetId) : null;
            const icon = btn.querySelector('[data-faq-icon]');
            const card = btn.closest('[data-faq-item]');
            const isExpanded = btn.getAttribute('aria-expanded') === 'true';

            // Close other panels
            faqButtons.forEach((otherBtn) => {
                if (otherBtn !== btn) {
                    otherBtn.setAttribute('aria-expanded', 'false');
                    const otherId = otherBtn.getAttribute('aria-controls');
                    const otherPanel = otherId ? document.getElementById(otherId) : null;
                    if (otherPanel) otherPanel.classList.add('hidden');
                    const otherIcon = otherBtn.querySelector('[data-faq-icon]');
                    if (otherIcon) otherIcon.classList.remove('rotate-180');
                    const otherCard = otherBtn.closest('[data-faq-item]');
                    if (otherCard) otherCard.classList.remove('border-blue-500/40', 'bg-slate-900/90');
                }
            });

            btn.setAttribute('aria-expanded', String(!isExpanded));
            if (panel) panel.classList.toggle('hidden', isExpanded);
            if (icon) icon.classList.toggle('rotate-180', !isExpanded);
            if (card) {
                card.classList.toggle('border-blue-500/40', !isExpanded);
                card.classList.toggle('bg-slate-900/90', !isExpanded);
            }
        });
    });
});
