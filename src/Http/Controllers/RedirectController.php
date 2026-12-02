<?php

namespace Laluciole\ShortLinks\Http\Controllers;

use Laluciole\ShortLinks\ShortLinks;
use Statamic\Facades\Entry;

class RedirectController {

    /* On recupère la vraie URL à partir du code */
    public function __invoke(string $code, ShortLinks $links) {
        $id = $links->find($code); // recherche de l'UUID correspondante au code
        $entry = $id ? Entry::find($id) : null; // recherche de l'entrée correspondante à l'UUID

        abort_if(! $entry || ! $entry->published(), 404);

        $url = $entry->absoluteUrl();

        abort_if(! $url, 404);

        if (parse_url($url, PHP_URL_HOST) === config('shortlinks.domain')) {
            $url = rtrim(config('app.url'), '/').$entry->url();
        }

        return redirect()->away($url, 302)->header('X-Robots-Tag', 'noindex');
    }

    public function root() {
        return redirect()->away(config('app.url'));
    }
}
