import './bootstrap';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const prefersReducedMotion = () =>
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

let mainGsapContext = null;

function initStorefrontAnimations() {
    if (mainGsapContext) {
        mainGsapContext.revert();
        mainGsapContext = null;
    }

    if (prefersReducedMotion()) {
        gsap.set('[data-gsap-hero], [data-gsap-reveal], [data-gsap-card]', {
            opacity: 1,
            clearProps: 'transform',
        });
        return;
    }

    mainGsapContext = gsap.context(() => {
        gsap.from('[data-gsap-hero]', {
            y: 24,
            opacity: 0,
            duration: 0.75,
            stagger: 0.12,
            ease: 'power3.out',
            clearProps: 'transform',
        });

        gsap.utils.toArray('[data-gsap-reveal]').forEach((el) => {
            gsap.from(el, {
                y: 28,
                opacity: 0,
                duration: 0.65,
                ease: 'power2.out',
                clearProps: 'transform',
                scrollTrigger: {
                    trigger: el,
                    start: 'top 86%',
                    once: true,
                },
            });
        });

        animateMenuCards();
    });
}

function animateMenuCards() {
    const cards = gsap.utils.toArray('[data-gsap-card]');
    if (!cards.length) return;

    if (prefersReducedMotion()) {
        gsap.set(cards, { opacity: 1, clearProps: 'transform' });
        return;
    }

    gsap.killTweensOf(cards);
    gsap.fromTo(
        cards,
        { y: 20, opacity: 0 },
        {
            y: 0,
            opacity: 1,
            duration: 0.45,
            stagger: { amount: 0.25, from: 'start' },
            ease: 'power2.out',
            clearProps: 'transform',
        }
    );
}

window.AbuYazanMotion = {
    animateDrawerOpen(panelEl, backdropEl) {
        if (!panelEl || !backdropEl) return;
        if (prefersReducedMotion()) {
            gsap.set([panelEl, backdropEl], { opacity: 1, clearProps: 'transform' });
            return;
        }
        gsap.killTweensOf([panelEl, backdropEl]);
        gsap.fromTo(backdropEl, { opacity: 0 }, { opacity: 1, duration: 0.25, ease: 'power1.out' });
        gsap.fromTo(
            panelEl,
            { xPercent: -100, opacity: 0.85 },
            { xPercent: 0, opacity: 1, duration: 0.35, ease: 'power3.out', clearProps: 'transform' }
        );
    },
    animateDrawerClose(panelEl, backdropEl, onComplete) {
        if (!panelEl || !backdropEl) {
            if (onComplete) onComplete();
            return;
        }
        if (prefersReducedMotion()) {
            if (onComplete) onComplete();
            return;
        }
        gsap.killTweensOf([panelEl, backdropEl]);
        gsap.to(backdropEl, { opacity: 0, duration: 0.2, ease: 'power1.in' });
        gsap.to(panelEl, {
            xPercent: -100,
            opacity: 0.85,
            duration: 0.28,
            ease: 'power2.in',
            onComplete,
        });
    },
    refreshCards() {
        requestAnimationFrame(() => {
            animateMenuCards();
            ScrollTrigger.refresh();
        });
    },
};

document.addEventListener('DOMContentLoaded', () => {
    initStorefrontAnimations();
});

document.addEventListener('livewire:navigated', () => {
    initStorefrontAnimations();
});

window.addEventListener('abuyazan:menu-updated', () => {
    window.AbuYazanMotion?.refreshCards();
});