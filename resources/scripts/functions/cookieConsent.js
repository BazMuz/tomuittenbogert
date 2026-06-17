export default function cookieConsent() {
  const banner = document.getElementById('cookie-banner');
  const acceptBtn = document.getElementById('cookie-accept');
  const consent = localStorage.getItem('cookieConsent');

  if (!consent) {
    banner.classList.remove('hidden');
  }

  acceptBtn.addEventListener('click', () => {
    localStorage.setItem('cookieConsent', 'accepted');
    banner.remove();

    // Alleen uitvoeren als gtag beschikbaar is
    if (typeof gtag === 'function') {
      gtag('consent', 'update', {
        ad_storage: 'granted',
        analytics_storage: 'granted',
      });

      // opnieuw page_view sturen
      gtag('config', 'G-BHBSB0GSS8', {
        anonymize_ip: true,
      });
    }
  });
}
