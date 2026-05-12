/**
 * VGallery — Fancybox Init
 * Requires: Fancybox v5+
 * @version 1.0.0
 */

document.addEventListener("DOMContentLoaded", function () {
  Fancybox.bind("[data-fancybox]", {
    Thumbs: false,
    Toolbar: {
      display: ["close"],
    },
  });
});
