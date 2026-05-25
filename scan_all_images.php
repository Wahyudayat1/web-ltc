<?php
function scanImages($dir, &$results = []) {
    if (!is_dir($dir)) return $results;
    $files = scandir($dir);
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') continue;
        $path = $dir . '/' . $file;
        if (is_dir($path)) {
            scanImages($path, $results);
        } else {
            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                $size = getimagesize($path);
                if ($size) {
                    $results[] = [
                        'path' => str_replace('public/', '', $path),
                        'width' => $size[0],
                        'height' => $size[1],
                        'size' => filesize($path)
                    ];
                }
            }
        }
    }
    return $results;
}

$allImages = scanImages('public');
echo "Total images found: " . count($allImages) . "\n\n";
foreach ($allImages as $img) {
    if ($img['width'] > 200) { // filter out small icons
        echo "Path: {$img['path']} ({$img['width']}x{$img['height']}) - {$img['size']} bytes\n";
    }
}
