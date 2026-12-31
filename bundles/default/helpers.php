<?php declare(strict_types=1);

use Michelf\Markdown;
use Michelf\MarkdownExtra;

function get_public_url(string $url): string
{
    return rtrim(get_http_scheme() . cfg('@domains.landing') . '/' . ltrim($url, '/'), '/');
}

function get_nav_items(): object
{
    return (object) [
        'main' => [
            (object) [ 'url' => url('/explore'), 'label' => t("Explore Amer"),    'desc' => t("For sailors"),                     'view' => [ '/explore/' ] ],
            (object) [ 'url' => url('/custom'),  'label' => t("Custom projects"), 'desc' => t("For work, science & good causes"), 'view' => [ '/custom/' ]  ],
        ],
        'sub' => [
            (object) [
                'view'  => [ '/explore/' ],
                'items' => [
                    (object) [ 'url' => url('/explore/discover'), 'label' => t("Discover Amer"), 'view' => '/explore/discover/' ],
                    (object) [ 'url' => url('/explore/features'), 'label' => t("Features"),      'view' => '/explore/features/' ],
                    (object) [ 'url' => url('/explore/pricing'),  'label' => t("Pricing"),       'view' => '/explore/pricing/'  ],
                    (object) [ 'url' => url('/explore/help'),     'label' => t("Help & FAQ"),    'view' => '/explore/help/'     ],
                ],
            ],
            (object) [
                'view'  => [ '/custom/' ],
                'items' => [
                    (object) [ 'url' => url('/custom/what'),     'label' => t("What we do"),              'view' => '/custom/what/'     ],
                    (object) [ 'url' => url('/custom/who'),      'label' => t("Who we work with"),        'view' => '/custom/who/'      ],
                    (object) [ 'url' => url('/custom/examples'), 'label' => t("Examples & capabilities"), 'view' => '/custom/examples/' ],
                    (object) [ 'url' => url('/custom/talk'),     'label' => t("Let's talk"),              'view' => '/custom/talk/'     ],
                ],
            ],
        ],
        'footer' => [
            (object) [ 'url' => url('/privacy'), 'label' => t("Privacy"), 'view' => '/privacy/' ],
            (object) [ 'url' => url('/terms'),   'label' => t("Terms"),   'view' => '/terms/'   ],
            (object) [ 'url' => url('/contact'), 'label' => t("Contact"), 'view' => '/contact/' ],
        ],
    ];
}

function get_static_content_path(string $page, string $version = 'last'): ?string
{
    if (!is_dir($dir = get_data_dir('pages', $page))) return null;
    if ($version !== 'last') {
        return is_file($path = join_path($dir, $version . '.md')) ? $path : null;
    }
    if (!($files = get_files($dir, '/\.md$/'))) return null;
    return $files[array_key_last($files)]->getPath();
}

function get_static_content_raw(string $page, string $version = 'last'): ?string
{
    if (!($path = get_static_content_path($page, $version))) return null;
    return file_get_contents($path) ?: null;
}

function get_static_content_html(
    string $page,
    string $version = 'last',
    bool   $extra = true,
): ?string
{
    if (!($raw = get_static_content_raw($page, $version))) return null;

    return $extra ? MarkdownExtra::defaultTransform($raw) : Markdown::defaultTransform($raw);
}

function get_or_create_app_instance(string $uuid): AppInstance
{
    if ($appInstance = get_app_instance_by_uuid($uuid)) return $appInstance;

    return (new AppInstance())
        ->setPingAt(db_now())
        ->setLocalUuid($uuid)
        ->generateSecretToken()
        ->save();
}

function get_or_create_map(AppInstance $appInstance, string $uuid): Map
{
    if ($map = get_map_by_app_instance_and_uuid($appInstance, $uuid)) return $map;

    return (new Map())
        ->setIdAppInstance($appInstance->getId())
        ->setLocalUuid($uuid)
        ->generatePublicSlug()
        ->save();
}

function generate_map_public_slug(): string
{
    $slug = null;
    $iterations = 0;
    while ($slug === null || get_map_by_slug($slug)) {
        if (++$iterations < 100) {
            $slug = password(len: 9, changeCase: false, useSpecials: false);
        } else {
            $slug = uid();
        }
    }
    return $slug;
}

function sync_map_public_mode(
    AppInstance $appInstance,
    string      $uuid,
    bool        $isPublic,
): void
{
    if (!($map = get_map_by_app_instance_and_uuid($appInstance, $uuid))) return;
    if ($map->isPublic() === $isPublic) return;

    if (!$isPublic && $appInstance->getIdUser() === null) $map->delete();
    else $map->setIsPublic($isPublic)->save();
}

function sync_map_data(
    AppInstance $appInstance,
    string      $uuid,
    array       $postedData,
): ?Map
{
    if (!($postedData['isPublic'] ?? false) && $appInstance->getIdUser() === null) return null;

    ($map = get_or_create_map($appInstance, $uuid))
        ->setName(is_string($postedData['name'] ?? null) ? trim($postedData['name']) ?: null : null)
        ->setIsPublic(($postedData['isPublic'] ?? false) === true)
        ->setIsDefault(($postedData['isDefault'] ?? false) === true)
        ->save()
        ->clearElements();

    $validDateRange = [ new DateTime(), new DateTime() ];
    $validDateRange[0]->sub(new DateInterval('P90Y'));
    $validDateRange[1]->add(new DateInterval('P1D'));

    if (is_array($postedData['elements'] ?? null)) {
        foreach ($postedData['elements'] as $el) {
            if (!is_array($el)) continue;

            if (!is_uuid($el['id'] ?? null)) continue;

            if (!is_string($el['type'] ?? null)) continue;
            if (!($type = trim(preg_replace('/^(.*\.)?([^.]+)$/', '$2', $el['type'])))) continue;

            if (!is_string($name = ($el['name'] ?? null))) $name = null;
            else $name = trim($name) ?: null;

            if (!is_int_val($createTimeMillis = ($el['createdTime'] ?? null))) continue;
            $createdTime = DateTimeImmutable::createFromFormat('U.u', sprintf('%.3F', $createTimeMillis / 1000));
            if ($createdTime < $validDateRange[0] || $createdTime > $validDateRange[1]) continue;

            if (($elementData = process_map_element_data($type, $el)) === null) continue;

            $map->addElement(
                localUuid:   $el['id'],
                type:        $type,
                name:        $name,
                createdTime: $createdTime,
                data:        $elementData,
            );
        }
    }

    return $map;
}


function sanitize_map_element_point_value(mixed $v): ?float
{
    if (is_int($v)) return (float) $v;
    if (is_float($v)) return is_finite($v) ? (float) $v : null;
    return is_string($v) && preg_match('/^-?\d+(\.\d+)?\z/', $v) === 1 ? (float)  $v : null;
}

function sanitize_map_element_point(mixed $point): ?array
{
    if (!is_array($point)) return null;

    $pt = [ 'lat' => null, 'lon' => null ];

    if (isset($point['latitude'])) $pt['lat'] = $point['latitude'];
    else if (isset($point['lat'])) $pt['lat'] = $point['lat'];

    if (isset($point['longitude'])) $pt['lon'] = $point['longitude'];
    else if (isset($point['lon'])) $pt['lon'] = $point['lon'];
    else if (isset($point['lng'])) $pt['lng'] = $point['lng'];

    if ($pt['lat'] === null || $pt['lon'] === null) return null;

    if (($pt['lat'] = sanitize_map_element_point_value($pt['lat'])) === null) return null;
    if (($pt['lon'] = sanitize_map_element_point_value($pt['lon'])) === null) return null;

    return $pt;
}

function sanitize_map_element_points(mixed $points): array
{
    if (!is_array($points)) return [];
    return array_values(array_filter(array_map('sanitize_map_element_point', $points)));
}

function get_marker_icons(): array
{
    return stored('marker_icons', function(): array
    {
        $dir = join_path(get_bundle()->dir, 'assets', 'img', 'map', 'markers');
        return array_map(fn(Microbe_File $f) => $f->getName(removeExtension: true), get_files($dir, '/\.svg$/'));
    });
}

function sanitize_map_element_marker_icon(mixed $icon): ?string
{
    return is_string($icon) && in_array($icon, get_marker_icons()) ? $icon : null;
}

function sanitize_map_element_color(mixed $color): ?string
{
    return is_string($color) && preg_match('/^\#[0-f]{6}$/i', $color) ? strtoupper($color) : null;
}

function sanitize_map_element_stroke_width(mixed $strokeWidth, bool $noneAllowed = true): ?string
{
    $widths = [ 'THIN', 'MEDIUM', 'THICK' ];
    if ($noneAllowed) $widths[] = 'NONE';
    return is_string($strokeWidth) && in_array($strokeWidth, $widths) ? $strokeWidth : null;
}

function sanitize_map_element_text(mixed $text): ?string
{
    if (!is_string($text)) return null;
    return trim($text) ?: null;
}

function sanitize_map_element_single_line_text(mixed $text): ?string
{
    return trim(preg_replace('/\s{2,}/', ' ', preg_replace("/[\r\n]/", ' ', sanitize_map_element_text($text) ?: '')) ?: null);
}

function sanitize_map_element_door_type(mixed $doorType): ?string
{
    return is_string($doorType) && in_array($doorType, [
        'START_LINE',
        'FINISH_LINE',
        'GATE',
        'TRANSIT',
        'OBSTRUCTION',
    ]) ? $doorType : null;
}

function process_map_element_data(string $type, array $raw): ?array
{
    $data = [];

    switch ($type) {

        case 'Route':
            if (!($data['points'] = sanitize_map_element_points($raw['points'] ?? null))) return null;
            return $data;

        case 'Waypoint':
            if (($data['point'] = sanitize_map_element_point($raw['point'] ?? null)) === null) return null;
            if (($data['symbolIcon'] = sanitize_map_element_marker_icon($raw['symbolIcon'] ?? null)) === null) return null;
            if (($data['symbolColor'] = sanitize_map_element_color($raw['symbolColor'] ?? null)) === null) return null;
            $data['isMob'] = ($raw['isMob'] ?? false) === true;
            return $data;

        case 'MultiSegmentLine':
            if (!($data['points'] = sanitize_map_element_points($raw['points'] ?? null))) return null;
            if (($data['colorHex'] = sanitize_map_element_color($raw['colorHex'] ?? null)) === null) return null;
            if (($data['strokeWidth'] = sanitize_map_element_stroke_width($raw['strokeWidth'] ?? null, noneAllowed: false)) === null) return null;
            return $data;

        case 'Polygon':
            if (!($data['points'] = sanitize_map_element_points($raw['points'] ?? null))) return null;
            if (($data['colorHex'] = sanitize_map_element_color($raw['colorHex'] ?? null)) === null) return null;
            if (($data['strokeWidth'] = sanitize_map_element_stroke_width($raw['strokeWidth'] ?? null)) === null) return null;
            return $data;

        case 'TextLabel':
            if (($data['point'] = sanitize_map_element_point($raw['point'] ?? null)) === null) return null;
            if (($data['text'] = sanitize_map_element_single_line_text($raw['text'] ?? null)) === null) return null;
            $data['extraText'] = sanitize_map_element_text($raw['extraText'] ?? null) ?: '';
            return $data;

        case 'Door':
            if (($data['p1'] = sanitize_map_element_point($raw['p1'] ?? null)) === null) return null;
            if (($data['p2'] = sanitize_map_element_point($raw['p2'] ?? null)) === null) return null;
            if (($data['doorType'] = sanitize_map_element_door_type($raw['doorType'] ?? null)) === null) return null;
            return $data;

    }

    return null;
}

function format_map_element_point(mixed $point): ?array
{
    if (!is_array($point)) return null;

    $pt = [
        'latitude' => $point['lat'] ?? null,
        'longitude' => $point['lon'] ?? null,
    ];

    if ($pt['latitude'] === null || $pt['longitude'] === null) return null;
    return $pt;
}

function format_map_element_points(mixed $points): array
{
    if (!is_array($points)) return [];
    return array_values(array_filter(array_map('format_map_element_point', $points)));
}

function format_map_to_public(Map $map, string $target): array
{
    return match ($target) {
        'web' => [
            'name'       => $map->getName(),
            'slug'       => $map->getPublicSlug(),
            'public_url' => $map->getPublicUrl(),
        ],
        'api' => [
            'id'        => $map->getPublicSlug(),
            'name'      => $map->getName(),
            'publicUrl' => $map->getPublicUrl(),
        ],
    };
}

function format_map_element_to_public(Map $map, string $target, object $el, mixed $data): array
{
    return match ($target) {
        'web' => [
            'type'         => $el->type,
            'name'         => $el->name,
            'created_time' => $el->created_time,
            'data'         => $data,
        ],
        'api' => array_merge([
            'type'        => $el->type,
            'id'          => $map->getPublicSlug() . '-' . substr(sha1($el->local_uuid), 0, 13),
            'name'        => $el->name ?: '',
            'createdTime' => (int) (((float) (new DateTime($el->created_time))->format('U.v')) * 1000),
        ], match ($el->type) {
            'Route' => [
                'points' => format_map_element_points($data['points']),
            ],
            'Waypoint' => [
                'point'       => format_map_element_point($data['point']),
                'symbolIcon'  => $data['symbolIcon'],
                'symbolColor' => $data['symbolColor'],
                'isMob'       => $data['isMob'],
            ],
            'MultiSegmentLine' => [
                'points'      => format_map_element_points($data['points']),
                'colorHex'    => $data['colorHex'],
                'strokeWidth' => $data['strokeWidth'],
            ],
            'Polygon' => [
                'points'      => format_map_element_points($data['points']),
                'colorHex'    => $data['colorHex'],
                'strokeWidth' => $data['strokeWidth'],
            ],
            'TextLabel' => [
                'point'     => format_map_element_point($data['point']),
                'text'      => $data['text'] ?: '',
                'extraText' => $data['extraText'] ?: '',
            ],
            'Door' => [
                'p1'       => format_map_element_point($data['p1']),
                'p2'       => format_map_element_point($data['p2']),
                'doorType' => $data['doorType'],
            ],
        }),
    };
}

function get_marker_symbol(string $symbol): ?object
{
    if (preg_match('/[^a-z0-9_]/', $symbol)) return null;
    $path = get_path('bundles', 'default', 'assets', 'img', 'map', 'markers', $symbol . '.svg');
    return is_file($path) ? (object) [
        'path' => $path,
        'url'  => path_to_url($path),
    ] : null;
}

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

function get_fun_facts(): array
{
    $facts = [
        [
            'name'        => 'ernest',
            'firstname'   => t("Ernest"),
            'headline'    => t("was one hell of a sailor!"),
            'description' => t("He sailed 800 miles through the Furious Fifties, in an open lifeboat, weaving his way between icebergs. And he brought his entire crew back alive."),
            'you'         => t("You're pretty damn good too."),
            'use'         => t("But just to be safe,\nuse Amer!"),
            'opts'        => [ 'img_align' => [ 'x' => 'left', 'y' => 'center' ], 'use_highlighted' => 1 ],
            'urls'        => [
                'en' => 'https://en.wikipedia.org/wiki/Imperial_Trans-Antarctic_Expedition',
                'fr' => 'https://fr.wikipedia.org/wiki/Exp%C3%A9dition_Endurance',
                'es' => 'https://es.wikipedia.org/wiki/Expedici%C3%B3n_Imperial_Transant%C3%A1rtica',
                'de' => 'https://de.wikipedia.org/wiki/Endurance-Expedition',
                'it' => 'https://it.wikipedia.org/wiki/Spedizione_Endurance',
                'da' => 'https://da.wikipedia.org/wiki/Endurance-ekspeditionen',
                'nl' => 'https://nl.wikipedia.org/wiki/Endurance-expeditie',
                'nb' => 'https://no.wikipedia.org/wiki/%C2%ABEndurance%C2%BB-ekspedisjonen',
            ],
        ],
        [
            'name'        => 'francois-edouard',
            'firstname'   => t("Francois Édouard"),
            'headline'    => t("was one hell of a handyman!"),
            'description' => t("With his magnificent moustache, he brewed beer on a deserted island, built a makeshift boat and brought his crew safely home."),
            'you'         => t("You're pretty damn good too."),
            'use'         => t("But just to be safe,\nuse Amer!"),
            'opts'        => [ 'img_align' => [ 'x' => 'left', 'y' => 'center' ], 'use_highlighted' => 1 ],
            'urls'        => [
                'en' => 'https://en.wikipedia.org/wiki/Grafton_(ship)',
                'fr' => 'https://fr.wikipedia.org/wiki/Grafton_(b%C3%A2timent)',
                'es' => null,
                'de' => null,
                'it' => null,
                'da' => null,
                'nl' => null,
                'nb' => null,
            ],
        ],
        [
            'name'        => 'hugues',
            'firstname'   => t("Hugues"),
            'headline'    => t("wasn't the sharpest tool\nin the shed."),
            'description' => t("Everyone kept telling him there was a sandbank. But he just went: « Screw it, I'm going through! »"),
            'you'         => t("You're smarter than that."),
            'use'         => t("So use Amer\nto know what's beneath your boat!"),
            'opts'        => [ 'img_align' => [ 'x' => 'center', 'y' => 'center' ], 'use_highlighted' => 0 ],
            'urls'        => [
                'en' => 'https://en.wikipedia.org/wiki/French_frigate_M%C3%A9duse_(1810)',
                'fr' => 'https://fr.wikipedia.org/wiki/M%C3%A9duse_(navire)',
                'es' => 'https://es.wikipedia.org/wiki/M%C3%A9duse_(fragata)',
                'de' => 'https://de.wikipedia.org/wiki/M%C3%A9duse_(Schiff,_1810)',
                'it' => 'https://it.wikipedia.org/wiki/M%C3%A9duse',
                'da' => null,
                'nl' => null,
                'nb' => null,
            ],
        ],
        [
            'name'        => 'edward',
            'firstname'   => t("Edward"),
            'headline'    => t("seemed like a nice guy,\nbut he didn't have Amer."),
            'description' => t("Now, we're not here to rewrite history. But with Amer, he would've had a MOB button. Which he probably would've had to press quite a few times."),
            'you'         => t("You're not necessarily planning on getting up close and personal with any icebergs."),
            'use'         => t("But you can still\nuse Amer!"),
            'opts'        => [ 'img_align' => [ 'x' => 'center', 'y' => 'center' ], 'use_highlighted' => 1 ],
            'urls'        => [
                'en' => 'https://en.wikipedia.org/wiki/Sinking_of_the_Titanic',
                'fr' => 'https://fr.wikipedia.org/wiki/Naufrage_du_Titanic',
                'es' => 'https://es.wikipedia.org/wiki/Hundimiento_del_RMS_Titanic',
                'de' => 'https://de.wikipedia.org/wiki/Untergang_der_Titanic',
                'it' => 'https://it.wikipedia.org/wiki/Naufragio_del_RMS_Titanic',
                'da' => 'https://da.wikipedia.org/wiki/RMS_Titanic',
                'nl' => 'https://nl.wikipedia.org/wiki/Titanic_(schip,_1912)',
                'nb' => 'https://no.wikipedia.org/wiki/RMS_%C2%ABTitanic%C2%BBs_forlis',
            ],
        ],
        [
            'name'        => 'sofring',
            'firstname'   => t("Sofring"),
            'headline'    => t("didn't need Amer."),
            'description' => t("His lovely ship, covered in sculptures, paintings and absolutely loads of cannons, sank after barely a mile."),
            'you'         => t("You're planning on going a little further than that."),
            'use'         => t("So use Amer!"),
            'opts'        => [ 'img_align' => [ 'x' => 'center', 'y' => 'center' ], 'use_highlighted' => 0 ],
            'urls'        => [
                'en' => 'https://en.wikipedia.org/wiki/Vasa_(ship)',
                'fr' => 'https://fr.wikipedia.org/wiki/Vasa',
                'es' => 'https://es.wikipedia.org/wiki/Vasa',
                'de' => 'https://de.wikipedia.org/wiki/Vasa',
                'it' => 'https://it.wikipedia.org/wiki/Vasa_(galeone)',
                'da' => 'https://da.wikipedia.org/wiki/Regalskeppet_Vasa',
                'nl' => 'https://nl.wikipedia.org/wiki/Vasa_(schip,_1628)',
                'nb' => 'https://no.wikipedia.org/wiki/%C2%ABVasa%C2%BB',
            ],
        ],
        [
            'name'        => 'benjamin',
            'firstname'   => t("Benjamin"),
            'headline'    => t("was a bit absent-minded."),
            'description' => t("He had a lovely goatee, but he and his crew forgot to tell anyone where they'd gone."),
            'you'         => t("You, at least, should leave a trace of where you've been."),
            'use'         => t("Use Amer!"),
            'opts'        => [ 'img_align' => [ 'x' => 'center', 'y' => 'center' ], 'use_highlighted' => 0 ],
            'urls'        => [
                'en' => 'https://en.wikipedia.org/wiki/Mary_Celeste',
                'fr' => 'https://fr.wikipedia.org/wiki/Mary_Celeste',
                'es' => 'https://es.wikipedia.org/wiki/Mary_Celeste',
                'de' => 'https://de.wikipedia.org/wiki/Mary_Celeste',
                'it' => 'https://it.wikipedia.org/wiki/Mary_Celeste',
                'da' => null,
                'nl' => 'https://nl.wikipedia.org/wiki/Mary_Celeste_(schip,_1861)',
                'nb' => 'https://no.wikipedia.org/wiki/%C2%ABMary_Celeste%C2%BB',
            ],
        ],
    ];

    return array_map(function(array $fact): object
    {
        $fact = (object) $fact;
        $fact->opts = (object) $fact->opts;
        $fact->opts->img_align = (object) $fact->opts->img_align;
        return $fact;
    }, $facts);
}

function get_random_fun_fact(): object
{
    $facts = get_fun_facts();
    return $facts[mt_rand(0, count($facts) - 1)];
}

function get_fun_fact(string $name): ?object
{
    $facts = get_fun_facts();
    foreach ($facts as $fact) if ($fact->name === $name) return $fact;
    return null;
}
