/* Staff gallery uploader: one names box per photo, browser-side resizing, several photos uploading at once. */
(function () {
  "use strict";

  var form = document.getElementById("gallery-upload-form");
  var input = document.getElementById("gallery-files");
  var queue = document.getElementById("gallery-queue");
  var statusText = document.getElementById("gallery-upload-status");
  var button = document.getElementById("gallery-upload-button");
  if (!form || !input || !queue || !window.FormData || !window.fetch) return;

  var MAX_EDGE = 2000; // the server keeps at most 2000px, so sending more only costs upload time
  var TARGET_BYTES = 1.8 * 1024 * 1024; // stay under the common 2 MB shared-hosting upload limit
  var RESIZE_ABOVE_BYTES = 1.5 * 1024 * 1024;
  var MAX_FILES = 30;
  var CONCURRENT_UPLOADS = 3; // enough to be quick without overloading shared hosting
  var items = [];
  var uploading = false;

  // Names are entered per photo, so the shared box is only for the no-JavaScript fallback.
  var shared = form.querySelector(".gallery-shared-names");
  if (shared) {
    shared.hidden = true;
    shared.querySelector("input").required = false;
  }

  function guessNames(fileName) {
    var base = fileName.replace(/\.[^.]+$/, "");
    // Camera names (IMG_1234, DSC0001, 20261114_…) are not people's names.
    if (/^(img|dsc|dcim|pxl|photo|image|whatsapp|screenshot)?[\s_-]*[\d_ -]+$/i.test(base) || /^(img|dsc|pxl|whatsapp)/i.test(base)) return "";
    return base.replace(/[_-]+/g, " ").replace(/\s+/g, " ").trim();
  }

  function render() {
    queue.innerHTML = "";
    queue.hidden = items.length === 0;
    items.forEach(function (item, index) {
      var row = document.createElement("div");
      row.className = "gallery-queue-item";
      row.innerHTML =
        '<img alt="" src="' + item.preview + '">' +
        '<div class="gallery-queue-fields">' +
        '<label>Name(s) in photo ' + (index + 1) + '<input maxlength="255" required placeholder="Who is in this photo?"></label>' +
        '<label>Caption <small>Optional</small><input maxlength="255" placeholder="Leave empty to use the caption above"></label>' +
        '<small class="gallery-queue-file"></small>' +
        '<div class="gallery-queue-progress" hidden><span></span></div>' +
        '<small class="gallery-queue-state" role="status"></small>' +
        "</div>" +
        '<button type="button" class="gallery-queue-remove" aria-label="Remove photo ' + (index + 1) + '">&times;</button>';
      var inputs = row.querySelectorAll("input");
      inputs[0].value = item.names;
      inputs[1].value = item.caption;
      inputs[0].addEventListener("input", function () { item.names = this.value; });
      inputs[1].addEventListener("input", function () { item.caption = this.value; });
      item.row = row;
      row.querySelector(".gallery-queue-file").textContent = item.file.name + " · " + (item.file.size / 1048576).toFixed(1) + " MB";
      row.querySelector("button").addEventListener("click", function () {
        URL.revokeObjectURL(item.preview);
        items.splice(index, 1);
        render();
      });
      queue.appendChild(row);
    });
    input.required = items.length === 0;
    button.textContent = items.length > 1 ? "Upload " + items.length + " photos" : "Upload photo";
    var hint = form.querySelector(".gallery-drop span");
    if (hint) hint.textContent = items.length > 0
      ? items.length + " photo(s) selected. Drop or click to add more (up to " + MAX_FILES + ")"
      : "Drop photos here or click to choose (JPG, PNG, WebP)";
  }

  /** Update one photo's progress bar and status line while uploads run. */
  function setState(item, state, text, percent) {
    var row = item.row;
    if (!row) return;
    row.dataset.state = state;
    row.querySelector(".gallery-queue-state").textContent = text;
    var bar = row.querySelector(".gallery-queue-progress");
    bar.hidden = percent === null;
    if (percent !== null) bar.firstChild.style.width = Math.max(0, Math.min(100, percent)) + "%";
  }

  function lockQueue(locked) {
    queue.querySelectorAll("input, .gallery-queue-remove").forEach(function (control) { control.disabled = locked; });
    input.disabled = locked;
  }

  function addFiles(fileList) {
    if (uploading) return;
    var skipped = 0;
    Array.prototype.forEach.call(fileList, function (file) {
      if (!/^image\/(jpeg|png|webp|gif)$/.test(file.type)) return;
      if (items.length >= MAX_FILES) { skipped++; return; }
      items.push({ file: file, preview: URL.createObjectURL(file), names: guessNames(file.name), caption: "" });
    });
    input.value = "";
    render();
    statusText.textContent = skipped > 0 ? skipped + " photo(s) not added: the limit is " + MAX_FILES + " per upload." : "";
  }

  input.addEventListener("change", function () { addFiles(input.files); });

  var drop = form.querySelector(".gallery-drop");
  if (drop) {
    ["dragenter", "dragover"].forEach(function (type) {
      drop.addEventListener(type, function (event) { event.preventDefault(); drop.classList.add("is-dragging"); });
    });
    ["dragleave", "drop"].forEach(function (type) {
      drop.addEventListener(type, function () { drop.classList.remove("is-dragging"); });
    });
    drop.addEventListener("drop", function (event) {
      event.preventDefault();
      addFiles(event.dataTransfer.files);
    });
  }

  /** Shrink big photos in the browser so uploads stay under shared-hosting size limits. */
  function prepare(file) {
    if (file.size <= RESIZE_ABOVE_BYTES || file.type === "image/gif" || !window.createImageBitmap) {
      return Promise.resolve(file);
    }
    return createImageBitmap(file, { imageOrientation: "from-image" }).then(function (bitmap) {
      var scale = Math.min(1, MAX_EDGE / Math.max(bitmap.width, bitmap.height));
      var canvas = document.createElement("canvas");
      canvas.width = Math.round(bitmap.width * scale);
      canvas.height = Math.round(bitmap.height * scale);
      var context = canvas.getContext("2d");
      context.fillStyle = "#fff";
      context.fillRect(0, 0, canvas.width, canvas.height);
      context.drawImage(bitmap, 0, 0, canvas.width, canvas.height);
      if (bitmap.close) bitmap.close();
      var name = file.name.replace(/\.[^.]+$/, "") + ".jpg";
      // Step the quality down until the photo fits, for unusually detailed images.
      function encode(quality) {
        return new Promise(function (resolve) {
          canvas.toBlob(resolve, "image/jpeg", quality);
        }).then(function (blob) {
          if (!blob) return file;
          if (blob.size > TARGET_BYTES && quality > 0.5) return encode(Math.round((quality - 0.15) * 100) / 100);
          return new File([blob], name, { type: "image/jpeg" });
        });
      }
      return encode(0.86);
    }).catch(function () { return file; });
  }

  function upload(item) {
    setState(item, "preparing", "Preparing…", 0);
    return prepare(item.file).then(function (file) {
      var data = new FormData();
      ["csrf_token", "album", "section", "caption"].forEach(function (name) {
        data.append(name, form.elements[name].value);
      });
      data.set("action", "upload");
      data.set("names", item.names.trim());
      if (item.caption.trim() !== "") data.set("caption", item.caption.trim());
      if (form.elements.is_published.checked) data.set("is_published", "1");
      data.append("photo", file, file.name);

      // XMLHttpRequest (not fetch) because it reports upload progress.
      return new Promise(function (resolve) {
        var request = new XMLHttpRequest();
        // The form has a field named "action", which shadows form.action; read the attribute instead.
        request.open("POST", form.getAttribute("action") || window.location.pathname);
        request.setRequestHeader("X-Requested-With", "fetch");
        request.upload.addEventListener("progress", function (event) {
          if (!event.lengthComputable) return;
          var percent = Math.round((event.loaded / event.total) * 100);
          setState(item, "uploading", percent < 100 ? "Uploading " + percent + "%" : "Processing on the server…", percent);
        });
        request.addEventListener("load", function () {
          var result;
          try { result = JSON.parse(request.responseText); } catch (error) { result = null; }
          resolve(result || { success: false, message: "The server returned an unexpected response (" + request.status + ")." });
        });
        request.addEventListener("error", function () { resolve({ success: false, message: "Network error" }); });
        request.addEventListener("timeout", function () { resolve({ success: false, message: "The upload timed out" }); });
        request.timeout = 180000;
        request.send(data);
      });
    });
  }

  form.addEventListener("submit", function (event) {
    if (items.length === 0) return; // Let the browser show its own "choose a file" message.
    event.preventDefault();
    if (uploading) return;

    var missing = items.findIndex(function (item) { return item.names.trim().length < 2; });
    if (missing !== -1) {
      statusText.textContent = "Add the name(s) for photo " + (missing + 1) + " before uploading.";
      queue.querySelectorAll(".gallery-queue-item input")[missing * 2].focus();
      return;
    }

    uploading = true;
    button.disabled = true;
    lockQueue(true);
    var total = items.length;
    var done = 0;
    var failures = [];
    var pending = items.slice();
    pending.forEach(function (item) { setState(item, "waiting", "Waiting…", null); });

    function report() {
      statusText.textContent = "Uploading " + Math.min(CONCURRENT_UPLOADS, total) + " at a time: " +
        (done + failures.length) + " of " + total + " finished" + (failures.length ? " (" + failures.length + " failed)" : "") + "…";
    }

    // Each worker takes the next waiting photo until none are left.
    function worker() {
      var item = pending.shift();
      if (!item) return Promise.resolve();
      return upload(item).then(function (result) {
        if (result && result.success) {
          done++;
          setState(item, "done", "Uploaded ✓", 100);
        } else {
          var message = (result && result.message) || "Upload failed";
          failures.push({ item: item, message: message });
          setState(item, "failed", "Failed: " + message, null);
        }
      }).catch(function () {
        failures.push({ item: item, message: "Network error" });
        setState(item, "failed", "Failed: network error", null);
      }).then(function () {
        report();
        return worker();
      });
    }

    report();
    var workers = [];
    for (var i = 0; i < Math.min(CONCURRENT_UPLOADS, total); i++) workers.push(worker());

    Promise.all(workers).then(function () {
      uploading = false;
      if (failures.length === 0) {
        statusText.textContent = done + " photo(s) uploaded. Refreshing…";
        window.location.reload();
        return;
      }
      // Keep only the photos that failed, so they can be fixed and retried.
      items = items.filter(function (item) { return failures.some(function (failure) { return failure.item === item; }); });
      render();
      failures.forEach(function (failure) { setState(failure.item, "failed", "Failed: " + failure.message, null); });
      statusText.textContent = done + " uploaded, " + failures.length + " failed. Fix or remove the failed photos and upload again." +
        (done > 0 ? " Refresh the page to see the uploaded ones." : "");
      button.disabled = false;
      lockQueue(false);
    });
  });
})();
