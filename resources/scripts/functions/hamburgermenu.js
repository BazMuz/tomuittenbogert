// hamburgerMenu.js
export default function hamburgerMenu() {
  const hamburgerMenuButton = document.querySelector('.c-hamburgermenu');
  const nav = document.querySelector('.nav-primary');
  const html = document.documentElement;
  const navLinks = document.querySelectorAll('.nav-primary a');

  let focusableEls;
  let firstFocusableEl;
  let lastFocusableEl;

  // Zorg dat menu-links niet tabbable zijn als menu dicht is
  const setNavFocusState = (isActive) => {
    const focusables = nav.querySelectorAll(
      'a, button, input, textarea, select, [tabindex]'
    );
    focusables.forEach((el) => {
      if (isActive) {
        el.removeAttribute('tabindex');
      } else {
        el.setAttribute('tabindex', '-1');
      }
    });
  };

  const trapFocus = () => {
    focusableEls = nav.querySelectorAll(
      'a[href], button, textarea, input, select, [tabindex]:not([tabindex="-1"])'
    );
    firstFocusableEl = focusableEls[0];
    lastFocusableEl = focusableEls[focusableEls.length - 1];
  };

  const handleFocusTrap = (e) => {
    if (!nav.classList.contains('active')) return;

    if (e.key === 'Tab') {
      if (e.shiftKey) {
        if (document.activeElement === firstFocusableEl) {
          e.preventDefault();
          lastFocusableEl.focus();
        }
      } else {
        if (document.activeElement === lastFocusableEl) {
          e.preventDefault();
          firstFocusableEl.focus();
        }
      }
    }
  };

  if (hamburgerMenuButton && nav) {
    const toggleMenu = () => {
      const isExpanded = nav.classList.toggle('active');
      hamburgerMenuButton.setAttribute(
        'aria-expanded',
        isExpanded ? 'true' : 'false'
      );

      if (isExpanded) {
        html.classList.add('menu-open');
        trapFocus();
        setNavFocusState(true);
        document.addEventListener('keydown', handleFocusTrap);
        // focus eerste link
        firstFocusableEl?.focus();
      } else {
        html.classList.remove('menu-open');
        document.removeEventListener('keydown', handleFocusTrap);
        setNavFocusState(false);
        hamburgerMenuButton.focus();
      }
    };

    hamburgerMenuButton.addEventListener('click', toggleMenu);

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && nav.classList.contains('active')) {
        nav.classList.remove('active');
        hamburgerMenuButton.setAttribute('aria-expanded', 'false');
        html.classList.remove('menu-open');
        document.removeEventListener('keydown', handleFocusTrap);
        setNavFocusState(false); // reset tabbables
        hamburgerMenuButton.focus();
      }
    });

    navLinks.forEach((link) => {
      link.addEventListener('click', () => {
        if (nav.classList.contains('active')) {
          nav.classList.remove('active');
          hamburgerMenuButton.setAttribute('aria-expanded', 'false');
          html.classList.remove('menu-open');
          document.removeEventListener('keydown', handleFocusTrap);
          setNavFocusState(false); // reset tabbables
        }
      });
    });
    // Initialiseer: nav moet niet tabbable zijn bij paginalaad
    setNavFocusState(false);
  }
}
