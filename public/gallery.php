<?php
declare(strict_types=1);
require __DIR__ . '/_bootstrap.php';

use TIS\Gallery\GalleryService;

$albums = [];
try {
    $photos = (new GalleryService(tis_db(), GalleryService::defaultStorageDirectory()))->published();
    // Album → section (in the fixed section order) → photos, featured first within each section.
    foreach ($photos as $photo) {
        $albums[(string) $photo['album']][(string) $photo['section']][] = $photo;
    }
    foreach ($albums as &$sections) {
        uksort($sections, static fn (string $a, string $b): int =>
            array_search($a, array_keys(GalleryService::SECTIONS), true) <=> array_search($b, array_keys(GalleryService::SECTIONS), true));
    }
    unset($sections);
} catch (Throwable $error) {
    // A missing table or database outage should not take the page down; show the empty state instead.
    tis_log('Gallery page could not load photos: ' . $error->getMessage());
    $albums = [];
}
$escape = static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gallery | The Intellectual Summit</title>
  <meta name="description" content="Photos from past Intellectual Summits: the speakers, panelists, attendees and moments that filled the room.">
  <meta name="theme-color" content="#1b2a4a">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="The Intellectual Summit">
  <meta property="og:title" content="Gallery | The Intellectual Summit">
  <meta property="og:description" content="Photos from past Intellectual Summits: the speakers, panelists, attendees and moments that filled the room.">
  <link rel="canonical" href="/gallery">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400..700;1,9..144,400..700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= tis_asset('/assets/css/style.css') ?>">
  <link rel="stylesheet" href="<?= tis_asset('/assets/css/responsive.css') ?>">
  <link rel="stylesheet" href="<?= tis_asset('/assets/css/gallery.css') ?>">
</head>
<body>
  <a class="skip-link" href="#main">Skip to content</a>
  <?php tis_render_header('gallery'); ?>
  <main id="main">
    <section class="hero hero-page">
      <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb"><a href="/">Home</a> <span aria-hidden="true">/</span> <span>Gallery</span></nav>
        <span class="eyebrow">Gallery</span>
        <h1>The room, remembered.</h1>
        <p class="lead">Faces, voices and moments from past Summits. Select any photo to see it full size with the names of everyone in it.</p>
      </div>
    </section>

<?php if ($albums === []): ?>
    <section class="section section-white">
      <div class="container container-narrow gallery-empty reveal">
        <span class="eyebrow">Coming soon</span>
        <h2>Photos from Summit 2026 are on their way.</h2>
        <p class="lead">We are sorting through the day's photos now. Check back soon to find yourself in the room.</p>
        <div class="btn-row" style="justify-content:center;margin-top:1.75rem">
          <a class="btn btn-primary" href="/summit">About the next Summit <span class="arrow" aria-hidden="true">&rarr;</span></a>
          <a class="btn btn-outline" href="/speakers">Meet past speakers</a>
        </div>
      </div>
    </section>
<?php else: ?>
<?php $albumIndex = 0; foreach ($albums as $albumName => $sections): $albumIndex++; $albumCount = array_sum(array_map('count', $sections)); ?>
    <section class="section <?= $albumIndex % 2 === 1 ? 'section-white' : 'section-cream' ?> gallery-album" aria-labelledby="album-<?= $albumIndex ?>">
      <div class="container">
        <header class="gallery-album-head reveal">
          <div>
            <span class="eyebrow"><?= $albumCount ?> photo<?= $albumCount === 1 ? '' : 's' ?></span>
            <h2 id="album-<?= $albumIndex ?>"><?= $escape($albumName) ?></h2>
          </div>
<?php if (count($sections) > 1): ?>
          <div class="gallery-filters" role="group" aria-label="Filter <?= $escape($albumName) ?> photos">
            <button type="button" class="gallery-filter is-active" data-filter="all" aria-pressed="true">All</button>
<?php foreach ($sections as $sectionKey => $sectionPhotos): ?>
            <button type="button" class="gallery-filter" data-filter="<?= $escape($sectionKey) ?>" aria-pressed="false"><?= $escape(GalleryService::sectionLabel($sectionKey)) ?> <span><?= count($sectionPhotos) ?></span></button>
<?php endforeach; ?>
          </div>
<?php endif; ?>
        </header>

<?php foreach ($sections as $sectionKey => $sectionPhotos): ?>
        <div class="gallery-section" data-section="<?= $escape($sectionKey) ?>">
          <h3 class="gallery-section-title"><?= $escape(GalleryService::sectionLabel($sectionKey)) ?></h3>
          <div class="gallery-grid">
<?php foreach ($sectionPhotos as $photo):
    $ratio = round(max(0.3, min(3.5, (int) $photo['thumb_width'] / max(1, (int) $photo['thumb_height']))), 4);
    $names = (string) $photo['names'];
    $caption = (string) ($photo['caption'] ?? '');
?>
            <figure class="gallery-item<?= (int) $photo['is_featured'] === 1 ? ' is-featured' : '' ?>" style="--ratio: <?= $ratio ?>">
              <button type="button" class="gallery-open"
                data-full="<?= $escape(GalleryService::publicUrl((string) $photo['file_name'])) ?>"
                data-width="<?= (int) $photo['width'] ?>" data-height="<?= (int) $photo['height'] ?>"
                data-names="<?= $escape($names) ?>" data-caption="<?= $escape($caption) ?>"
                aria-label="View photo of <?= $escape($names) ?>">
                <img src="<?= $escape(GalleryService::publicUrl((string) $photo['thumb_name'])) ?>" alt="<?= $escape($names . ($caption !== '' ? ', ' . $caption : '')) ?>" width="<?= (int) $photo['thumb_width'] ?>" height="<?= (int) $photo['thumb_height'] ?>" loading="lazy" decoding="async">
              </button>
              <figcaption><strong><?= $escape($names) ?></strong><?php if ($caption !== ''): ?><span><?= $escape($caption) ?></span><?php endif; ?></figcaption>
            </figure>
<?php endforeach; ?>
          </div>
        </div>
<?php endforeach; ?>
      </div>
    </section>
<?php endforeach; ?>
<?php endif; ?>

    <section class="section">
      <div class="container">
        <div class="cta-banner reveal">
          <div class="cta-inner">
            <div>
              <span class="eyebrow">Next step</span>
              <h2>Be in the next set of photos.</h2>
              <p class="lead">The next Summit is being planned now. Date and venue to be announced.</p>
            </div>
            <div class="btn-row" style="flex-direction:column;align-items:stretch">
              <a class="btn btn-primary btn-block" href="<?= tis_cta_href() ?>"><?= tis_cta_label('Reserve a seat') ?> <span class="arrow" aria-hidden="true">&rarr;</span></a>
              <a class="btn btn-outline btn-block" href="/summit">About the next Summit</a>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <dialog class="gallery-lightbox" id="gallery-lightbox" aria-label="Photo viewer">
    <button type="button" class="lightbox-close" data-lightbox-close aria-label="Close photo viewer">&times;</button>
    <button type="button" class="lightbox-nav lightbox-prev" data-lightbox-prev aria-label="Previous photo">&larr;</button>
    <figure class="lightbox-figure">
      <img alt="" id="lightbox-image">
      <figcaption>
        <span class="lightbox-count" id="lightbox-count"></span>
        <strong id="lightbox-names"></strong>
        <span id="lightbox-caption"></span>
      </figcaption>
    </figure>
    <button type="button" class="lightbox-nav lightbox-next" data-lightbox-next aria-label="Next photo">&rarr;</button>
  </dialog>

  <?php tis_render_footer(); ?>
  <script src="<?= tis_asset('/assets/js/main.js') ?>"></script>
  <script src="<?= tis_asset('/assets/js/gallery.js') ?>"></script>
</body>
</html>
