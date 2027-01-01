<?php declare(strict_types=1);

function create_short_url(
    string              $url,
    ?string             $slug     = null,
    int | string | null $length   = 'default',
    int                 $maxTries = 100,
): ShortUrl
{
    return ShortUrl::generate(
        url:      $url,
        slug:     $slug,
        length:   $length,
        maxTries: $maxTries,
    );
}
