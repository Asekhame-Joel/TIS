<?php
declare(strict_types=1);

namespace TIS\Gallery;

use PDO;
use RuntimeException;
use Throwable;

/**
 * Stores, lists and removes gallery photos.
 *
 * Every upload is decoded and re-encoded with GD, which strips camera metadata
 * (including GPS location) and guarantees the saved file is a plain image,
 * whatever the browser claimed it was.
 */
final class GalleryService
{
    /** Display order of sections on the public gallery. */
    public const SECTIONS = [
        'highlights' => 'Highlights',
        'speakers' => 'Speakers & panelists',
        'attendees' => 'Attendees',
        'vvip' => 'VVIP Special Session',
        'team' => 'Team & behind the scenes',
    ];

    private const MAX_UPLOAD_BYTES = 15 * 1024 * 1024;
    private const MAX_SOURCE_PIXELS = 40_000_000;
    private const FULL_LONG_EDGE = 2000;
    private const THUMB_WIDTH = 800;

    public function __construct(private readonly PDO $db, private readonly string $storageDirectory)
    {
    }

    /** Absolute directory that holds the photos, inside the public web root. */
    public static function defaultStorageDirectory(): string
    {
        $local = TIS_PROJECT_ROOT . '/public';
        $publicRoot = is_dir($local)
            ? $local
            : rtrim((string) ($_SERVER['DOCUMENT_ROOT'] ?? TIS_PROJECT_ROOT), '/');
        return $publicRoot . '/uploads/gallery';
    }

    public static function publicUrl(string $fileName): string
    {
        return '/uploads/gallery/' . rawurlencode($fileName);
    }

    public static function sectionLabel(string $section): string
    {
        return self::SECTIONS[$section] ?? self::SECTIONS['highlights'];
    }

    /** @return list<array<string,mixed>> */
    public function published(): array
    {
        return $this->db->query(
            'SELECT * FROM tis_gallery_photos WHERE is_published = 1 ' .
            'ORDER BY album DESC, is_featured DESC, sort_order ASC, id ASC'
        )->fetchAll();
    }

    /** @return list<array<string,mixed>> */
    public function all(?string $album = null): array
    {
        if ($album !== null && $album !== '') {
            $query = $this->db->prepare(
                'SELECT * FROM tis_gallery_photos WHERE album = ? ORDER BY album DESC, section ASC, sort_order ASC, id ASC'
            );
            $query->execute([$album]);
            return $query->fetchAll();
        }
        return $this->db->query(
            'SELECT * FROM tis_gallery_photos ORDER BY album DESC, section ASC, sort_order ASC, id ASC'
        )->fetchAll();
    }

    /** @return list<string> */
    public function albums(): array
    {
        return $this->db->query('SELECT DISTINCT album FROM tis_gallery_photos ORDER BY album DESC')
            ->fetchAll(PDO::FETCH_COLUMN);
    }

    /**
     * Save one uploaded file (an entry of $_FILES) with its details.
     *
     * @param array<string,mixed> $file
     * @param array<string,mixed> $details
     */
    public function store(array $file, array $details, int $staffId): int
    {
        $meta = $this->validateDetails($details);
        $this->assertUpload($file);

        $source = $this->decode((string) $file['tmp_name']);
        $fullName = $thumbName = null;
        try {
            $this->ensureStorageDirectory();
            $extension = function_exists('imagewebp') ? 'webp' : 'jpg';
            $baseName = bin2hex(random_bytes(12));
            $fullName = $baseName . '.' . $extension;
            $thumbName = $baseName . '-thumb.' . $extension;

            [$width, $height] = $this->writeResized($source, $fullName, self::FULL_LONG_EDGE, true, 82);
            [$thumbWidth, $thumbHeight] = $this->writeResized($source, $thumbName, self::THUMB_WIDTH, false, 78);

            $insert = $this->db->prepare(
                'INSERT INTO tis_gallery_photos (album, section, names, caption, file_name, thumb_name, width, height, ' .
                'thumb_width, thumb_height, sort_order, is_featured, is_published, uploaded_by) ' .
                'VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $insert->execute([
                $meta['album'], $meta['section'], $meta['names'], $meta['caption'], $fullName, $thumbName,
                $width, $height, $thumbWidth, $thumbHeight, $meta['sort_order'], $meta['is_featured'],
                $meta['is_published'], $staffId,
            ]);
            return (int) $this->db->lastInsertId();
        } catch (Throwable $error) {
            foreach ([$fullName, $thumbName] as $written) {
                if ($written !== null) {
                    @unlink($this->storageDirectory . '/' . $written);
                }
            }
            throw $error;
        } finally {
            imagedestroy($source);
        }
    }

    /** @param array<string,mixed> $details */
    public function update(int $id, array $details): void
    {
        $meta = $this->validateDetails($details);
        $update = $this->db->prepare(
            'UPDATE tis_gallery_photos SET album = ?, section = ?, names = ?, caption = ?, sort_order = ?, ' .
            'is_featured = ?, is_published = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?'
        );
        $update->execute([
            $meta['album'], $meta['section'], $meta['names'], $meta['caption'], $meta['sort_order'],
            $meta['is_featured'], $meta['is_published'], $id,
        ]);
    }

    public function delete(int $id): void
    {
        $query = $this->db->prepare('SELECT file_name, thumb_name FROM tis_gallery_photos WHERE id = ?');
        $query->execute([$id]);
        $photo = $query->fetch();
        if (!is_array($photo)) {
            throw new RuntimeException('That photo no longer exists.');
        }

        $this->db->prepare('DELETE FROM tis_gallery_photos WHERE id = ?')->execute([$id]);
        foreach ([(string) $photo['file_name'], (string) $photo['thumb_name']] as $fileName) {
            // Names are generated by store(); basename() is a second guard against traversal.
            $path = $this->storageDirectory . '/' . basename($fileName);
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }

    /**
     * @param array<string,mixed> $details
     * @return array{album:string,section:string,names:string,caption:?string,sort_order:int,is_featured:int,is_published:int}
     */
    private function validateDetails(array $details): array
    {
        $length = static fn (string $value): int => function_exists('mb_strlen') ? mb_strlen($value) : strlen($value);
        $album = trim((string) ($details['album'] ?? ''));
        $names = trim((string) ($details['names'] ?? ''));
        $caption = trim((string) ($details['caption'] ?? ''));
        $section = (string) ($details['section'] ?? 'highlights');

        if ($album === '') {
            $album = 'Summit 2026';
        }
        if ($length($album) > 100) {
            throw new RuntimeException('The album name must not exceed 100 characters.');
        }
        if ($length($names) < 2 || $length($names) > 255) {
            throw new RuntimeException('Enter the name(s) shown with the photo, between 2 and 255 characters.');
        }
        if ($length($caption) > 255) {
            throw new RuntimeException('The caption must not exceed 255 characters.');
        }
        if (!isset(self::SECTIONS[$section])) {
            throw new RuntimeException('Choose a valid gallery section.');
        }

        return [
            'album' => $album,
            'section' => $section,
            'names' => $names,
            'caption' => $caption !== '' ? $caption : null,
            'sort_order' => max(-9999, min(9999, (int) ($details['sort_order'] ?? 0))),
            'is_featured' => !empty($details['is_featured']) ? 1 : 0,
            'is_published' => !empty($details['is_published']) ? 1 : 0,
        ];
    }

    /** @param array<string,mixed> $file */
    private function assertUpload(array $file): void
    {
        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE) {
            throw new RuntimeException('The photo is larger than the server allows. Try a smaller photo.');
        }
        if ($error === UPLOAD_ERR_NO_FILE) {
            throw new RuntimeException('Choose at least one photo to upload.');
        }
        if ($error !== UPLOAD_ERR_OK || !is_uploaded_file((string) ($file['tmp_name'] ?? ''))) {
            throw new RuntimeException('The photo did not upload completely. Please try again.');
        }
        if ((int) ($file['size'] ?? 0) > self::MAX_UPLOAD_BYTES) {
            throw new RuntimeException('Each photo must be 15 MB or smaller.');
        }
    }

    private function decode(string $path): \GdImage
    {
        if (!function_exists('imagecreatefromstring')) {
            throw new RuntimeException('The server cannot process images (the PHP GD extension is missing).');
        }

        $info = @getimagesize($path);
        $allowed = [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP, IMAGETYPE_GIF];
        if (!is_array($info) || !in_array($info[2], $allowed, true)) {
            throw new RuntimeException('Upload JPG, PNG, WebP or GIF photos only.');
        }
        if ($info[0] < 1 || $info[1] < 1 || $info[0] * $info[1] > self::MAX_SOURCE_PIXELS) {
            throw new RuntimeException('The photo dimensions are too large to process.');
        }

        @ini_set('memory_limit', '512M');
        $image = @imagecreatefromstring((string) file_get_contents($path));
        if (!$image instanceof \GdImage) {
            throw new RuntimeException('The photo could not be read. It may be damaged.');
        }

        if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $image = $this->applyExifOrientation($image, $path);
        }
        return $image;
    }

    /** Phones store rotation as metadata; bake it into the pixels before metadata is discarded. */
    private function applyExifOrientation(\GdImage $image, string $path): \GdImage
    {
        $exif = @exif_read_data($path);
        $orientation = is_array($exif) ? (int) ($exif['Orientation'] ?? 1) : 1;
        $rotated = match ($orientation) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => $image,
        };
        if ($rotated instanceof \GdImage && $rotated !== $image) {
            imagedestroy($image);
            return $rotated;
        }
        return $image;
    }

    /** @return array{0:int,1:int} */
    private function writeResized(\GdImage $source, string $fileName, int $limit, bool $longEdge, int $quality): array
    {
        $sourceWidth = imagesx($source);
        $sourceHeight = imagesy($source);
        $edge = $longEdge ? max($sourceWidth, $sourceHeight) : $sourceWidth;
        $scale = min(1, $limit / $edge);
        $width = max(1, (int) round($sourceWidth * $scale));
        $height = max(1, (int) round($sourceHeight * $scale));

        $canvas = imagecreatetruecolor($width, $height);
        // Flatten transparency onto white so PNG logos and cut-outs look right.
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $width, $height, $sourceWidth, $sourceHeight);

        $path = $this->storageDirectory . '/' . $fileName;
        $saved = str_ends_with($fileName, '.webp')
            ? imagewebp($canvas, $path, $quality)
            : imagejpeg($canvas, $path, $quality);
        imagedestroy($canvas);
        if (!$saved) {
            throw new RuntimeException('The photo could not be saved on the server.');
        }
        @chmod($path, 0644);

        return [$width, $height];
    }

    private function ensureStorageDirectory(): void
    {
        if (!is_dir($this->storageDirectory) && !@mkdir($this->storageDirectory, 0755, true) && !is_dir($this->storageDirectory)) {
            throw new RuntimeException('The gallery folder could not be created on the server.');
        }
        if (!is_writable($this->storageDirectory)) {
            throw new RuntimeException('The gallery folder is not writable on the server.');
        }
    }
}
