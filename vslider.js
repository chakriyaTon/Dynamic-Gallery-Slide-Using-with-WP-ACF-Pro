/**
 * VSlider — Swiper Init
 * Requires: Swiper JS
 * @version 1.0.0
 */

document.addEventListener("DOMContentLoaded", function () {
  const sliders = document.querySelectorAll(".js-vs-slider");

  sliders.forEach((slider) => {
    const delay          = parseInt(slider.dataset.delay || 4500);
    const progressCircle = slider.querySelector(".vs-progress svg");
    const progressText   = slider.querySelector(".vs-progress span");

    new Swiper(slider, {
      speed: 900,
      loop: true,
      centeredSlides: true,

      autoplay: {
        delay: delay,
        disableOnInteraction: false,
        pauseOnMouseEnter: true,
      },

      pagination: {
        el: slider.querySelector(".swiper-pagination"),
        clickable: true,
      },

      navigation: {
        nextEl: slider.querySelector(".vs-next"),
        prevEl: slider.querySelector(".vs-prev"),
      },

      on: {
        autoplayTimeLeft(swiper, time, progress) {
          if (progressCircle) {
            progressCircle.style.setProperty("--progress", 1 - progress);
          }
          if (progressText) {
            progressText.textContent = Math.ceil(time / 1000) + "s";
          }
        },
      },
    });
  });
});
