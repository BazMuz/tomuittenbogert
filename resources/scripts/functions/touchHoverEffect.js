// touchHoverEffect.js
export default function enableTouchHoverEffect() {
  Array.from(document.styleSheets).forEach((styleSheet) => {
    if (
      !styleSheet.href ||
      styleSheet.href.startsWith(window.location.origin)
    ) {
      try {
        Array.from(styleSheet.cssRules).forEach((rule) => {
          if (rule.selectorText && rule.selectorText.includes(':hover')) {
            const hoverSelector = rule.selectorText.replace(':hover', '');
            document.querySelectorAll(hoverSelector).forEach((element) => {
              element.addEventListener('touchstart', () =>
                element.setAttribute('data-hover', '')
              );
              element.addEventListener('touchend', () =>
                element.removeAttribute('data-hover')
              );
            });
          }
        });
      } catch (e) {
        console.warn('Kan stylesheet niet lezen:', styleSheet.href, e);
      }
    }
  });
}
