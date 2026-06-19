<?php
/**
 * Site meta information management.
 *
 * Provides a structured way to store and retrieve
 * basic metadata for a website using an array.
 */

/**
 * Retrieves the default site metadata array.
 *
 * @return array
 */
function get_site_meta(): array
{
    return [
        'title'       => 'MK体育',
        'description' => '提供最新体育赛事资讯与动态，关注MK体育精彩内容。',
        'keywords'    => ['mk体育', '体育新闻', '赛事直播', '运动资讯'],
        'url'         => 'https://site-cn-mk.com',
        'language'    => 'zh-CN',
        'charset'     => 'UTF-8',
    ];
}

/**
 * Generates a short descriptive text from site metadata.
 *
 * @param array $meta
 * @param int   $maxLength
 * @return string
 */
function generate_short_description(array $meta, int $maxLength = 150): string
{
    $parts = [];

    if (!empty($meta['title'])) {
        $parts[] = $meta['title'];
    }

    if (!empty($meta['description'])) {
        $parts[] = $meta['description'];
    }

    if (!empty($meta['keywords'])) {
        $kwList = implode('、', array_slice($meta['keywords'], 0, 3));
        $parts[] = '关键词：' . $kwList;
    }

    $raw = implode(' — ', $parts);

    if (mb_strlen($raw) > $maxLength) {
        $raw = mb_substr($raw, 0, $maxLength - 3) . '...';
    }

    return $raw;
}

/**
 * Returns an HTML-safe meta string for <meta> tags.
 *
 * @param array $meta
 * @return string
 */
function meta_tags_html(array $meta): string
{
    $escapedDesc = htmlspecialchars($meta['description'] ?? '', ENT_QUOTES, 'UTF-8');
    $escapedKeywords = htmlspecialchars(
        implode(', ', $meta['keywords'] ?? []),
        ENT_QUOTES,
        'UTF-8'
    );
    $escapedUrl = htmlspecialchars($meta['url'] ?? '', ENT_QUOTES, 'UTF-8');

    $output = '<meta name="description" content="' . $escapedDesc . '">' . PHP_EOL;
    $output .= '<meta name="keywords" content="' . $escapedKeywords . '">' . PHP_EOL;
    $output .= '<link rel="canonical" href="' . $escapedUrl . '">';

    return $output;
}

// --- Example usage (commented out to prevent auto-run) ---
/*
$meta = get_site_meta();
echo generate_short_description($meta) . PHP_EOL;
echo meta_tags_html($meta) . PHP_EOL;
*/