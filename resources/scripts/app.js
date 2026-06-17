// globale JS fouten tonen, afbeeldingen stilhouden
window.addEventListener('error', (e) => {
  if (!e.message) return; // resource error zoals afbeelding
  console.error('⚠️ Global JS Error:', e.message);
});

// preload definieren
const preload = import.meta.glob(['../images/**/*'], {
  eager: true,
  query: '?url',
  import: 'default',
});

// afbeeldingen preloaden, fout negeren
Object.values(preload).forEach((src) => {
  const img = new Image();
  img.onerror = () => {}; // fout onderdrukken
  img.src = src;
});

// import files
import '../styles/app.scss';

// modules
import hamburgerMenu from './functions/hamburgermenu.js';
import headerScrollEffect from './functions/headerScrollEffect.js';
import lazyLoadImages from './functions/lazy.js';
import enableTouchHoverEffect from './functions/touchHoverEffect.js';
import phone from './functions/phone.js';
import pageUrl from './functions/pageUrl.js';
import faq from './functions/faq.js';
import smoothScroll from './functions/smoothScroll';
import cookieConsent from './functions/cookieConsent';

document.addEventListener('DOMContentLoaded', () => {
  console.log(__BUILD_TIMESTAMP__);

  // marker animatie
  document.querySelectorAll('[data-animate="marks"]').forEach((container) => {
    const marks = [...container.querySelectorAll('mark')];
    if (!marks.length) return;

    const run = () => {
      marks
        .sort((a, b) => a.dataset.order - b.dataset.order)
        .forEach((el, i) => {
          setTimeout(() => {
            el.classList.add('active');
          }, i * 700);
        });
    };

    if (container.tagName === 'H1') {
      run();
      return;
    }

    const observer = new IntersectionObserver(
      ([entry]) => {
        if (!entry.isIntersecting) return;
        run();
        observer.unobserve(container);
      },
      { threshold: 0, rootMargin: '0px 0px -30% 0px' },
    );

    observer.observe(container);
  });

  hamburgerMenu();
  headerScrollEffect();
  lazyLoadImages();
  enableTouchHoverEffect();
  phone();
  pageUrl();
  faq();
  smoothScroll();
  cookieConsent();
});
