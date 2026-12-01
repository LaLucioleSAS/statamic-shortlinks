<?php

/*
    Tags pour le frontend
*/

namespace Laluciole\ShortLinks\Tags;

use Laluciole\ShortLinks\Qr;
use Laluciole\ShortLinks\ShortLinks;
use Statamic\Tags\Tags;

class ShortLinkTags extends Tags {
    protected static $handle = 'short_link';

    /** {{ short_link }} - absolutee link */
    public function index() {
        $code = $this->code();
        return $code ? app(ShortLinks::class)->url($code) : null;
    }

    /** {{ short_link:code - code }} */
    public function code() {
        $id = $this->params->get('id') ?? $this->context->raw('id');
        return $id ? app(ShortLinks::class)->codeFor((string) $id) : null;
    }

    /** {{ short_link:qr size="" }} - inline SVG code with specific size (default 256px) */
    public function qr() {
        $url = $this->index();

        return $url ? Qr::svg($url, (int) $this->params->get('size', 256)) : null;
    }
}
