<?php declare(strict_types=1);

use Michelf\MarkdownExtra;

class AmerMarkdown extends MarkdownExtra
{

    public function __construct()
    {
        $this->span_gamut['doIcon'] = 35;
        $this->span_gamut['doCallToAction'] = 36;
        $this->span_gamut['doSpanClass'] = 37;

        parent::__construct();
    }

    protected function doIcon($str)
    {
        return preg_replace_callback(
            '/%([^~]+)%/',
            fn(array $m): string => $this->hashPart('<span class="material-symbols-outlined">' . $m[1] . '</span>'),
            $str
        );
    }

    protected function doCallToAction($str)
    {
        return preg_replace_callback(
            '/\((?<icon>[^)]+)\)\[(?<label>[^\]]+)\]\{(?<url>[^}]+)\}/',
            fn(array $m): string => $this->hashPart('<div class="cta"><a href="' . $m['url'] . '"> '
                . '<span class="material-symbols-outlined">' . $m['icon'] . '</span> '
                . '<strong>' . $m['label'] . '</strong> '
                . '</a></div>'),
            $str
        );
    }

    protected function doSpanClass($str)
    {
        $str = preg_replace_callback(
            '/~:([a-z0-9_-]+)~/i',
            fn(array $m): string => $this->hashPart('<span class="' . $m[1] . '"><span class="material-symbols-outlined">' . $m[1] . '</span></span>'),
            $str
        );
        $str = preg_replace_callback(
            '/~([a-z0-9_-]+)~/i',
            fn(array $m): string => $this->hashPart('<span class="' . $m[1] . '"></span>'),
            $str
        );
        return $str;
    }

}
