<?php declare(strict_types=1);

use Michelf\Markdown;

function get_static_content_names(): array
{
    if (!is_dir($dir = get_data_dir('pages'))) return [];
    $re = '/-[a-z]{2}\.md$/';
    $names = [];
    foreach (get_files($dir, $re) as $f) $names[preg_replace($re, '', $f->getName())] = true;
    ksort($names);
    return array_keys($names);
}

function get_static_content_path(
    string  $page,
    ?string $lang     = null,
    ?string $fallback = 'en',
): ?string
{
    if ($lang === null) $lang = get_current_app_locale()->language->code2;
    if (is_file($path = get_data_dir('pages', $page . '-' . $lang . '.md'))) return $path;
    return $fallback ? get_static_content_path($page, $fallback, null) : null;
}

function get_static_content_raw(
    string  $page,
    ?string $lang     = null,
    ?string $fallback = 'en',
): ?string
{
    if (!($path = get_static_content_path($page, $lang, $fallback))) return null;
    return file_get_contents($path) ?: null;
}

function get_static_content_html(
    string  $page,
    ?string $lang     = null,
    bool    $extra    = true,
    ?string $fallback = 'en',
): ?string
{
    if (!($raw = get_static_content_raw($page, $lang, $fallback))) return null;
    if (!$extra) return Markdown::defaultTransform($raw);

    $parser = new AmerMarkdown();
    return $parser->transform($raw);
}

function static_page_route(
    string  $url,
    string  $name,
    ?string $view = null,
): void
{
    route([
        $url,
        $url . '/<mode:raw>'
    ], function(?string $mode = null) use ($url, $name, $view): void
    {
        if ($mode === 'raw') {
            if (!($raw = get_static_content_raw($name))) throw_404("Invalid page name.");
            header('Content-Type: text/plain; charset=utf-8');
            echo $raw;
            close();
        }

        render('pages/default', [
            '_view'      => $view ?: ('/' . trim($url, '/') . '/'),
            'page_name'  => $name,
            'page_html'  => get_static_content_html($name) ?: '',
        ]);
    });
}

function set_static_content_raw(
    string $page,
    string $lang,
    string $raw,
): void
{
    $path = get_data_dir('pages', $page . '-' . $lang . '.md');
    if ($raw) file_put_contents($path, $raw);
    else if (is_file($path)) unlink($path);
}

function delete_static_content(string $page): void
{
    foreach (get_files(get_data_dir('pages'), '/^.*\/' . preg_quote($page, '/') . '-[a-z]{2}\.md$/') as $f) {
        $f->delete();
    }
}