<?php
declare(strict_types=1);

// The Summit page moved to /summit once the 2026 edition ended. Keep old links,
// flyers and shared posts working, including ?tier= and #tiers anchors.
$query = (string) ($_SERVER['QUERY_STRING'] ?? '');
header('Location: /summit' . ($query !== '' ? '?' . $query : ''), true, 301);
exit;
