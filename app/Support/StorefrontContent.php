<?php

namespace App\Support;

class StorefrontContent
{
    public static function load(?string $locale = null): array
    {
        $locale = $locale ?? app()->getLocale();
        $content = require app_path('content.php');

        if ($locale === 'ml') {
            $mlContent = require app_path('content_ml.php');
            $content = array_replace_recursive($content, $mlContent);
        }

        return $content;
    }
}
