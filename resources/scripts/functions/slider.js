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
      controls: false,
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
