export default function lazyLoadImages() {
  const nodes = document.querySelectorAll('img.lazy');

  const loadImage = (img) => {
    const picture = img.closest('picture');

    // 1) Sources eerst
    if (picture) {
      const sources = picture.querySelectorAll('source');
      sources.forEach((source) => {
        const ds = source.getAttribute('data-srcset');
        if (ds) {
          source.setAttribute('srcset', ds);
          source.removeAttribute('data-srcset');
        }
      });
    }

    // 2) Daarna het img-element zelf
    const dss = img.getAttribute('data-srcset');
    if (dss) {
      img.setAttribute('srcset', dss);
      img.removeAttribute('data-srcset');
    }

    const ds = img.getAttribute('data-src');
    if (ds) {
      img.src = ds;
      img.removeAttribute('data-src');
    }

    // 3) Netjes afronden
    const onLoad = () => {
      img.classList.add('lazy-loaded');
      img.removeEventListener('load', onLoad);
    };
    img.addEventListener('load', onLoad);
  };

  // Fallback zonder IO: laad alles
  if (!('IntersectionObserver' in window)) {
    nodes.forEach(loadImage);
    return;
  }

  const observer = new IntersectionObserver(
    (entries, obs) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        loadImage(entry.target);
        obs.unobserve(entry.target);
      });
    },
    { rootMargin: '200px 0px', threshold: 0.01 }
  );

  nodes.forEach((img) => observer.observe(img));
}
