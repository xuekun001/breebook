<?php

namespace Haxibiao\Breeze\Services;

use Illuminate\Foundation\Vite;

class ViteService extends Vite
{
    /**
     * Generate a script tag for the given URL.
     *
     * @param  string  $url
     * @return string
     */
    protected function makeScriptTag($url)
    {
        // return sprintf('<script rel="preload" as="script" crossOrigin="anonymous" src="%s" type="module" defer></script>', $url);
        return sprintf('<script crossOrigin="anonymous" src="%s" type="module"></script>', $url);
    }
}
