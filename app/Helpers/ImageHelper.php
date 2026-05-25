<?php

namespace App\Helpers;

class ImageHelper
{
    /**
     * Ekstrak path gambar dari URL WordPress
     * Contoh: http://localhost/wp-content/uploads/2024/04/image.jpg
     * Menjadi: /uploads/2024/04/image.jpg
     */
    public static function getImagePath($wordpressUrl)
    {
        if (!$wordpressUrl) {
            return '/uploads/placeholder.jpg';
        }

        // Ekstrak path setelah 'uploads/'
        if (preg_match('/uploads\/(.+)$/', $wordpressUrl, $matches)) {
            return '/uploads/' . $matches[1];
        }

        return '/uploads/placeholder.jpg';
    }

    /**
     * Cari gambar pertama dalam konten HTML
     */
    public static function extractFirstImage($htmlContent)
    {
        if (preg_match('/<img[^>]+src=["\']([^"\']+)["\'][^>]*>/i', $htmlContent, $matches)) {
            return self::getImagePath($matches[1]);
        }

        return null;
    }
}
