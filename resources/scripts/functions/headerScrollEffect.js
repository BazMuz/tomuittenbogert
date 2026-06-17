export default function headerScrollEffect() {
  const header = document.querySelector('.c-header');

  if (!header) return;

  window.addEventListener(
    'scroll',
    () => {
      const scrollY = window.scrollY;
      if (scrollY < 50) {
        header.classList.remove('scrollpoint');
      } else if (scrollY > 90) {
        header.classList.add('scrollpoint');
      }
    },
    { passive: true }
  );
}
