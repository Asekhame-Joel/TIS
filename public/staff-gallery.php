<?php
declare(strict_types=1);
require __DIR__ . '/_bootstrap.php';

use TIS\Gallery\GalleryService;

$staff = tis_require_staff('admin');
$gallery = new GalleryService(tis_db(), GalleryService::defaultStorageDirectory());
$wantsJson = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch';

$respond = static function (bool $success, string $message, int $status = 200) use ($wantsJson): never {
    if ($wantsJson) {
        tis_json_response(['success' => $success, 'message' => $message], $status);
    }
    tis_staff_flash($success ? 'success' : 'error', $message);
    tis_staff_redirect('/staff-gallery');
};

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    // A request bigger than post_max_size arrives with an empty body; explain it instead of "form expired".
    if ($_POST === [] && $_FILES === [] && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        $respond(false, 'That upload was larger than the server accepts (' . ini_get('post_max_size') . '). Upload fewer or smaller photos at a time.', 413);
    }
    tis_staff_verify_csrf();
    $action = (string) ($_POST['action'] ?? '');

    try {
        if ($action === 'upload') {
            if ($wantsJson) {
                // Release the session lock so the browser's parallel uploads are processed side by side
                // (PHP otherwise runs one request per session at a time). JSON replies need no session.
                session_write_close();
            }
            $shared = [
                'album' => $_POST['album'] ?? '',
                'section' => $_POST['section'] ?? 'highlights',
                'names' => $_POST['names'] ?? '',
                'caption' => $_POST['caption'] ?? '',
                'sort_order' => $_POST['sort_order'] ?? 0,
                'is_featured' => !empty($_POST['is_featured']),
                'is_published' => !empty($_POST['is_published']),
            ];

            // The page script sends one photo per request; without JavaScript the form sends photos[].
            $files = [];
            if (isset($_FILES['photo']) && is_array($_FILES['photo'])) {
                $files[] = $_FILES['photo'];
            } elseif (isset($_FILES['photos']['name']) && is_array($_FILES['photos']['name'])) {
                foreach (array_keys($_FILES['photos']['name']) as $index) {
                    $files[] = array_map(static fn (array $values): mixed => $values[$index], $_FILES['photos']);
                }
            }
            $files = array_values(array_filter($files, static fn (array $file): bool => (int) ($file['error'] ?? 4) !== UPLOAD_ERR_NO_FILE));
            if ($files === []) {
                throw new RuntimeException('Choose at least one photo to upload.');
            }
            if (count($files) > 30) {
                throw new RuntimeException('Upload at most 30 photos at a time.');
            }

            foreach ($files as $file) {
                $gallery->store($file, $shared, (int) $staff['id']);
            }
            $respond(true, count($files) === 1 ? 'Photo added to the gallery.' : count($files) . ' photos added to the gallery.');
        } elseif ($action === 'update') {
            $gallery->update((int) ($_POST['id'] ?? 0), [
                'album' => $_POST['album'] ?? '',
                'section' => $_POST['section'] ?? '',
                'names' => $_POST['names'] ?? '',
                'caption' => $_POST['caption'] ?? '',
                'sort_order' => $_POST['sort_order'] ?? 0,
                'is_featured' => !empty($_POST['is_featured']),
                'is_published' => !empty($_POST['is_published']),
            ]);
            $respond(true, 'Photo details saved.');
        } elseif ($action === 'delete') {
            $gallery->delete((int) ($_POST['id'] ?? 0));
            $respond(true, 'Photo deleted from the gallery.');
        }
        throw new RuntimeException('Unknown gallery action.');
    } catch (PDOException $error) {
        tis_log('Gallery database error: ' . $error->getMessage());
        $respond(false, 'The gallery could not be updated. Check the server error log and try again.', 500);
    } catch (RuntimeException $error) {
        $respond(false, $error->getMessage(), 422);
    } catch (Throwable $error) {
        tis_log('Gallery action failed: ' . $error->getMessage());
        $respond(false, 'The gallery could not be updated. Check the server error log and try again.', 500);
    }
}

$albums = $gallery->albums();
$albumFilter = trim((string) ($_GET['album'] ?? ''));
if ($albumFilter !== '' && !in_array($albumFilter, $albums, true)) {
    $albumFilter = '';
}
$photos = $gallery->all($albumFilter);
$publishedCount = count(array_filter($photos, static fn (array $photo): bool => (int) $photo['is_published'] === 1));
$flash = tis_staff_take_flash();
$csrf = tis_staff_csrf_token();
$sectionOptions = static function (string $selected): string {
    $html = '';
    foreach (GalleryService::SECTIONS as $key => $label) {
        $html .= '<option value="' . tis_staff_escape($key) . '"' . ($key === $selected ? ' selected' : '') . '>' . tis_staff_escape($label) . '</option>';
    }
    return $html;
};
$albumSuggestions = array_values(array_unique(array_merge(['Summit 2026'], $albums)));
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Gallery | TIS Staff</title><link rel="stylesheet" href="<?= tis_asset('/assets/css/staff.css') ?>"></head>
<body><header class="staff-header"><a class="staff-brand" href="/staff-tickets"><span class="staff-mark" aria-hidden="true"><i></i><i></i><i></i></span><span>TIS Staff</span></a>
<nav><a href="/staff-tickets">Physical</a><a href="/staff-online-tickets">Online sales</a><a aria-current="page" href="/staff-gallery">Gallery</a><a href="/staff-verify">Verify</a><form method="post" action="/staff-logout"><input type="hidden" name="csrf_token" value="<?= tis_staff_escape($csrf) ?>"><button type="submit">Sign out</button></form></nav></header>
<main class="staff-container">
  <div class="staff-title"><div><p class="staff-eyebrow">Website gallery</p><h1>Photo gallery</h1><p class="staff-muted">Upload photos from past Summits and name the people in them. Published photos appear on the public <a href="/gallery" target="_blank">gallery page</a>.</p></div>
  <div class="staff-actions"><a class="staff-button secondary" href="/gallery" target="_blank">View public gallery</a></div></div>
  <?php if ($flash): ?><div class="staff-alert <?= $flash['type'] === 'success' ? 'success' : 'error' ?>" role="alert"><?= tis_staff_escape($flash['message']) ?></div><?php endif; ?>

  <section class="stat-grid gallery-stat-grid" aria-label="Gallery totals">
    <article><span>Photos<?= $albumFilter !== '' ? ' in ' . tis_staff_escape($albumFilter) : '' ?></span><strong><?= count($photos) ?></strong></article>
    <article><span>Published</span><strong><?= $publishedCount ?></strong></article>
    <article><span>Hidden</span><strong><?= count($photos) - $publishedCount ?></strong></article>
  </section>

  <section class="staff-panel">
    <div class="panel-heading"><div><p class="staff-eyebrow">Upload</p><h2>Add photos</h2><p class="staff-muted">Choose up to 30 photos. Each one gets its own names box. Large phone photos are resized automatically before upload, and location data is removed.</p></div></div>
    <form method="post" enctype="multipart/form-data" class="gallery-upload-form" id="gallery-upload-form">
      <input type="hidden" name="csrf_token" value="<?= tis_staff_escape($csrf) ?>"><input type="hidden" name="action" value="upload">
      <label class="gallery-drop">Photos<input type="file" name="photos[]" id="gallery-files" accept="image/jpeg,image/png,image/webp,image/gif" multiple required><span>Drop photos here or click to choose (JPG, PNG, WebP)</span></label>
      <label>Album<input name="album" list="gallery-albums" maxlength="100" value="<?= tis_staff_escape($albumFilter !== '' ? $albumFilter : 'Summit 2026') ?>" required></label>
      <label>Section<select name="section"><?= $sectionOptions('highlights') ?></select></label>
      <label class="gallery-shared-names">Name(s) in the photo<input name="names" maxlength="255" placeholder="e.g. Dr Jochebed Emuveyan and Victory Ashaka" required><small>Used for every photo when JavaScript is off. Otherwise, fill in the names per photo below.</small></label>
      <label>Caption <small>Optional</small><input name="caption" maxlength="255" placeholder="e.g. Opening keynote"></label>
      <label class="staff-check"><input type="checkbox" name="is_published" value="1" checked> Publish straight away</label>
      <div class="gallery-queue" id="gallery-queue" hidden></div>
      <div class="gallery-upload-submit"><p class="staff-muted" id="gallery-upload-status" role="status" aria-live="polite"></p><button class="staff-button primary" type="submit" id="gallery-upload-button">Upload photos</button></div>
    </form>
    <datalist id="gallery-albums"><?php foreach ($albumSuggestions as $album): ?><option value="<?= tis_staff_escape($album) ?>"><?php endforeach; ?></datalist>
  </section>

  <section class="staff-panel">
    <div class="panel-heading"><div><p class="staff-eyebrow">Manage</p><h2>Photos</h2><p class="staff-muted">Lower order numbers appear first within each section. Featured photos are shown larger at the top.</p></div>
      <?php if (count($albums) > 1): ?><form method="get" class="filter-form"><select name="album" onchange="this.form.submit()"><option value="">All albums</option><?php foreach ($albums as $album): ?><option value="<?= tis_staff_escape($album) ?>"<?= $album === $albumFilter ? ' selected' : '' ?>><?= tis_staff_escape($album) ?></option><?php endforeach; ?></select><noscript><button class="staff-button secondary" type="submit">Show</button></noscript></form><?php endif; ?>
    </div>
    <?php if ($photos === []): ?><p class="empty-state">No photos yet. Upload the first ones above.</p><?php endif; ?>
    <div class="gallery-admin-grid">
      <?php foreach ($photos as $photo): $id = (int) $photo['id']; ?>
      <article class="gallery-admin-card<?= (int) $photo['is_published'] === 1 ? '' : ' is-hidden' ?>">
        <a class="gallery-admin-thumb" href="<?= tis_staff_escape(GalleryService::publicUrl((string) $photo['file_name'])) ?>" target="_blank"><img src="<?= tis_staff_escape(GalleryService::publicUrl((string) $photo['thumb_name'])) ?>" alt="<?= tis_staff_escape($photo['names']) ?>" width="<?= (int) $photo['thumb_width'] ?>" height="<?= (int) $photo['thumb_height'] ?>" loading="lazy"><span class="status-badge <?= (int) $photo['is_published'] === 1 ? 'checked_in' : 'unsold' ?>"><?= (int) $photo['is_published'] === 1 ? 'Published' : 'Hidden' ?></span><?php if ((int) $photo['is_featured'] === 1): ?><span class="status-badge sold gallery-featured-badge">Featured</span><?php endif; ?></a>
        <form method="post" class="gallery-edit-form"><input type="hidden" name="csrf_token" value="<?= tis_staff_escape($csrf) ?>"><input type="hidden" name="action" value="update"><input type="hidden" name="id" value="<?= $id ?>">
          <label>Name(s)<input name="names" maxlength="255" value="<?= tis_staff_escape($photo['names']) ?>" required></label>
          <label>Caption<input name="caption" maxlength="255" value="<?= tis_staff_escape($photo['caption'] ?? '') ?>"></label>
          <div class="gallery-edit-row"><label>Section<select name="section"><?= $sectionOptions((string) $photo['section']) ?></select></label><label>Album<input name="album" list="gallery-albums" maxlength="100" value="<?= tis_staff_escape($photo['album']) ?>" required></label></div>
          <div class="gallery-edit-row"><label>Order<input name="sort_order" type="number" min="-9999" max="9999" value="<?= (int) $photo['sort_order'] ?>"></label><div class="gallery-edit-checks"><label class="staff-check"><input type="checkbox" name="is_featured" value="1"<?= (int) $photo['is_featured'] === 1 ? ' checked' : '' ?>> Featured</label><label class="staff-check"><input type="checkbox" name="is_published" value="1"<?= (int) $photo['is_published'] === 1 ? ' checked' : '' ?>> Published</label></div></div>
          <button class="staff-button secondary" type="submit">Save changes</button>
        </form>
        <form method="post" class="gallery-delete-form" onsubmit="return confirm('Delete this photo from the gallery? This cannot be undone.');"><input type="hidden" name="csrf_token" value="<?= tis_staff_escape($csrf) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $id ?>"><button class="gallery-delete" type="submit">Delete photo</button></form>
      </article>
      <?php endforeach; ?>
    </div>
  </section>
</main>
<script src="<?= tis_asset('/assets/js/staff-gallery.js') ?>"></script>
</body></html>
