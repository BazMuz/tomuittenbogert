export default function phone() {
  const socials = document.querySelector('span.c-socials_phone');
  const contact = document.getElementById('contact');

  if (!socials || !contact) return;

  if (window.matchMedia('(max-width: 639px)').matches) {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            socials.style.opacity = '0';

            setTimeout(() => {
              socials.style.visibility = 'hidden';
              socials.style.pointerEvents = 'none';
            }, 500);
          } else {
            socials.style.visibility = 'visible';
            socials.style.pointerEvents = 'auto';
            socials.style.opacity = '1';
          }
        });
      },
      { threshold: 0.1 }
    );

    observer.observe(contact);
  }
}
