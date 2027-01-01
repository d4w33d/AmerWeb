<?php declare(strict_types=1);

use Michelf\Markdown;

function get_static_content_path(
    string  $page,
    string  $version  = 'last',
    ?string $lang     = null,
    ?string $fallback = 'en',
): ?string
{
    if ($lang === null) $lang = get_current_app_locale()->language->code2;
    if (!is_dir($dir = get_data_dir('pages', $page))) return null;
    if ($version !== 'last') {
        if ($path = (is_file($path = join_path($dir, $version . '.md')) ? $path : null)) return $path;
    } else if ($files = get_files($dir, '/-' . preg_quote($lang, '/') . '\.md$/')) {
        return $files[array_key_last($files)]->getPath();
    }
    return $fallback ? get_static_content_path($page, $version, $fallback, null) : null;
}

function get_static_content_raw(string $page, string $version = 'last', ?string $lang = null): ?string
{
    if (!($path = get_static_content_path($page, $version, $lang))) return null;
    return file_get_contents($path) ?: null;
}

function get_static_content_html(
    string  $page,
    string  $version = 'last',
    ?string $lang    = null,
    bool    $extra   = true,
): ?string
{
    if (!($raw = get_static_content_raw($page, $version, $lan))) return null;
    if (!$extra) return Markdown::defaultTransform($raw);

    $parser = new AmerMarkdown();
    return $parser->transform($raw);
}
