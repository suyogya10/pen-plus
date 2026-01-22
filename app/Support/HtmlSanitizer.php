<?php

namespace App\Support;

class HtmlSanitizer
{
    public static function clean(?string $html): string
    {
        if (!$html) {
            return '';
        }

        $allowed = '<p><a><strong><em><ul><ol><li><br><h2><h3><blockquote><img><span>';

        return strip_tags($html, $allowed);
    }
}
