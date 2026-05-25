<?php
$dirs = [
    'public/uploads/2024/04/',
    'public/uploads/2024/05/',
    'public/uploads/2024/06/'
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) continue;
    $files = scandir($dir);
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') continue;
        $path = $dir . $file;
        if (is_file($path)) {
            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                $size = getimagesize($path);
                if ($size) {
                    echo "Path: /$path\n";
                    echo "Dimensions: {$size[0]}x{$size[1]} ({$size['mime']})\n";
                    echo "Size: " . filesize($path) . " bytes\n";
                    echo "---------------------------\n";
                }
            }
        }
    }
}
