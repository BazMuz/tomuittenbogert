// slider.js
import { tns } from 'tiny-slider';

export default function slider() {
  const sliderContainer = document.querySelector('.c-feedback-slider');

  if (sliderContainer) {
    const slider = tns({
      container: '.c-feedback-slider',
      items: 1,
      slideBy: 'page',
      autoplay: true,
      autoplayTimeout: 10000,
      controls: true,
      controlsText: [
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>',
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>',
      ],
      nav: true,
      autoplayButtonOutput: false,
      touch: true,
      mouseDrag: true,
      loop: true,
    });
    setTimeout(() => {
      slider.play();
    }, 10000);
    // Pauzeer autoplay bij mouseover
    sliderContainer.addEventListener('mouseover', () => {
      slider.pause();
    });

    // Hervat autoplay bij mouseleave
    sliderContainer.addEventListener('mouseleave', () => {
      slider.play();
    });
  }
}
