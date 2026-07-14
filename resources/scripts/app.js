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
import slider from './functions/slider.js';
import cookieConsent from './functions/cookieConsent';

document.addEventListener('DOMContentLoaded', () => {
  console.log(__BUILD_TIMESTAMP__);

  hamburgerMenu();
  headerScrollEffect();
  lazyLoadImages();
  enableTouchHoverEffect();
  phone();
  pageUrl();
  faq();
  smoothScroll();
  slider();
  cookieConsent();
});

// mollie cf7
document.addEventListener('change', function (e) {
  if (e.target.name !== 'bedrag-keuze') return;

  const custom = document.querySelector('.js-custom');
  const amount = document.querySelector('input[name="bedrag"]');

  if (!custom || !amount) return;

  const radios = document.querySelectorAll('input[name="bedrag-keuze"]');
  const lastRadio = radios[radios.length - 1];
  const isCustom = e.target === lastRadio;

  custom.style.display = isCustom ? 'block' : 'none';

  setTimeout(function () {
    if (isCustom) {
      const customAmount = document.querySelector(
        'input[name="custom-bedrag"]',
      );
      amount.value = customAmount.value || '';
    } else {
      amount.value = e.target.value;
    }
  }, 100);
});

document.addEventListener('input', function (e) {
  if (e.target.name !== 'custom-bedrag') return;

  setTimeout(function () {
    const amount = document.querySelector('input[name="bedrag"]');
    if (amount) {
      amount.value = e.target.value;
    }
  }, 100);
});
