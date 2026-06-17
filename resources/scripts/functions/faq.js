export default function faq() {
  document.addEventListener('click', (e) => {
    const summary = e.target.closest('summary');
    if (!summary) return;

    const details = summary.parentNode;
    const content = details.querySelector('.c-faq_a');
    if (!content) return;

    const isOpening = !details.open;

    // Sluit andere openstaande FAQ’s met animatie
    document.querySelectorAll('details[open]').forEach((d) => {
      if (d !== details) {
        const other = d.querySelector('.c-faq_a');
        if (other) {
          other.style.overflow = 'hidden';
          const anim = other.animate(
            [
              { height: other.scrollHeight + 'px', opacity: 1 },
              { height: '0px', opacity: 0 },
            ],
            { duration: 300, easing: 'ease-in-out' }
          );
          anim.onfinish = () => {
            d.removeAttribute('open');
            other.style.overflow = '';
          };
        } else {
          d.removeAttribute('open');
        }
      }
    });

    // Open/dicht huidige item
    content.style.overflow = 'hidden';

    if (isOpening) {
      details.setAttribute('open', true);
      content.animate(
        [
          { height: '0px', opacity: 0 },
          { height: content.scrollHeight + 'px', opacity: 1 },
        ],
        { duration: 300, easing: 'ease-in-out' }
      ).onfinish = () => (content.style.overflow = '');
    } else {
      const anim = content.animate(
        [
          { height: content.scrollHeight + 'px', opacity: 1 },
          { height: '0px', opacity: 0 },
        ],
        { duration: 300, easing: 'ease-in-out' }
      );
      anim.onfinish = () => {
        details.removeAttribute('open');
        content.style.overflow = '';
      };
    }

    e.preventDefault();
  });
}
