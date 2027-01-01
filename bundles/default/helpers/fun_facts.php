<?php declare(strict_types=1);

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
