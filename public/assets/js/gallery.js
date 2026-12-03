/* Public gallery: section filters and a keyboard-friendly lightbox. */
(function () {
  "use strict";

  // Section filters, one set per album.
  document.querySelectorAll(".gallery-album").forEach(function (album) {
    var buttons = album.querySelectorAll(".gallery-filter");
    buttons.forEach(function (button) {
      button.addEventListener("click", function () {
        var filter = button.dataset.filter;
        buttons.forEach(function (other) {
          var active = other === button;
          other.classList.toggle("is-active", active);
          other.setAttribute("aria-pressed", active ? "true" : "false");
        });
        album.classList.toggle("is-filtered", filter !== "all");
        album.querySelectorAll(".gallery-section").forEach(function (section) {
          section.hidden = filter !== "all" && section.dataset.section !== filter;
        });
      });
    });
  });

  var dialog = document.getElementById("gallery-lightbox");
  if (!dialog || typeof dialog.showModal !== "function") return; // Without <dialog>, thumbnails still show names.

  var image = document.getElementById("lightbox-image");
  var namesText = document.getElementById("lightbox-names");
  var captionText = document.getElementById("lightbox-caption");
  var countText = document.getElementById("lightbox-count");
  var prev = dialog.querySelector("[data-lightbox-prev]");
  var next = dialog.querySelector("[data-lightbox-next]");
  var visible = [];
  var current = 0;
  var opener = null;

  function visibleButtons() {
    return Array.prototype.filter.call(document.querySelectorAll(".gallery-open"), function (button) {
      return !button.closest(".gallery-section[hidden]");
    });
  }

  function show(index) {
    current = (index + visible.length) % visible.length;
    var button = visible[current];
    image.src = button.dataset.full;
    image.width = Number(button.dataset.width) || 0;
    image.height = Number(button.dataset.height) || 0;
    image.alt = button.dataset.names + (button.dataset.caption ? ", " + button.dataset.caption : "");
    namesText.textContent = button.dataset.names;
    captionText.textContent = button.dataset.caption || "";
    captionText.hidden = !button.dataset.caption;
    countText.textContent = (current + 1) + " / " + visible.length;
    prev.hidden = next.hidden = visible.length < 2;

    // Warm the cache for the neighbours so arrowing through feels instant.
    [current + 1, current - 1].forEach(function (neighbour) {
      var target = visible[(neighbour + visible.length) % visible.length];
      if (target) new Image().src = target.dataset.full;
    });
  }

  document.addEventListener("click", function (event) {
    var button = event.target.closest(".gallery-open");
    if (!button) return;
    visible = visibleButtons();
    opener = button;
    show(visible.indexOf(button));
    dialog.showModal();
  });

  prev.addEventListener("click", function () { show(current - 1); });
  next.addEventListener("click", function () { show(current + 1); });
  dialog.querySelector("[data-lightbox-close]").addEventListener("click", function () { dialog.close(); });

  // Clicking the dark area around the photo closes the viewer.
  dialog.addEventListener("click", function (event) {
    if (event.target === dialog || event.target.classList.contains("lightbox-figure")) dialog.close();
  });

  dialog.addEventListener("keydown", function (event) {
    if (event.key === "ArrowLeft") { event.preventDefault(); show(current - 1); }
    if (event.key === "ArrowRight") { event.preventDefault(); show(current + 1); }
  });

  // Swipe left/right on touch screens.
  var touchStartX = null;
  dialog.addEventListener("touchstart", function (event) { touchStartX = event.touches[0].clientX; }, { passive: true });
  dialog.addEventListener("touchend", function (event) {
    if (touchStartX === null) return;
    var distance = event.changedTouches[0].clientX - touchStartX;
    touchStartX = null;
    if (Math.abs(distance) > 50) show(current + (distance < 0 ? 1 : -1));
  });

  dialog.addEventListener("close", function () {
    image.removeAttribute("src");
    if (opener) opener.focus();
  });
})();
