<?php
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function slugify(string $title): string
{
    $title = strtolower(trim($title));
    $title = preg_replace('/[^a-z0-9\s-]/', '', $title);
    $title = preg_replace('/[\s-]+/', '-', $title);

    return trim($title, '-');
}

function excerpt(string $content, int $maxLength = 180): string
{
    if (mb_strlen($content) <= $maxLength) {
        return $content;
    }

    return mb_substr($content, 0, $maxLength) . '...';
}

function formatArticleDate(string $date): string
{
    $timestamp = strtotime($date);
    if ($timestamp === false) {
        return $date;
    }

    return date('d/m/Y', $timestamp);
}
