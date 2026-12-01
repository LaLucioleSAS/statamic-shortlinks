<?php

/*
    Déclaration d'un type de champ que l'on peut ajouter aux blueprints qui affiche le lien et le QR Code dans l'administration
*/

namespace Laluciole\ShortLinks\Fieldtypes;

use Laluciole\ShortLinks\Qr;
use Laluciole\ShortLinks\ShortLinks;
use Statamic\Contracts\Entries\Entry;
use Statamic\Facades\Entry as EntryFacade;
use Statamic\Fields\Fieldtype;

class ShortLinkFieldtype extends Fieldtype {
    protected static $handle = 'short_link';
    protected $categories = ['special'];

    public static function title() {
        return __('short-links::messages.fieldtype_title');
    }

    /** Fournit au composant Vue l'URL courte et le QR code */
    public function preload() {
        $meta = [
            'url' => null,
            'code' => null,
            'qr' => null,
            'labels' => $this->labels(),
        ];

        $entry = $this->field()?->parent();

        // Si l'entrée n'est pas encore enreegistrée
        if (!$entry instanceof Entry || !$entry->id() || !EntryFacade::find($entry->id())) {
            return $meta;
        }

        $links = app(ShortLinks::class);

        if (!$links->enabledFor($entry)) {
            return $meta;
        }

        $code = $links->assign($entry->id());
        $url = $links->url($code);

        return array_merge($meta, [
            'url' => $url,
            'code' => $code,
            'qr' => Qr::svg($url),
        ]);
    }

    public function preProcess($data) {
        return null;
    }

    public function process($data) {
        return null;
    }

    protected function labels(): array {
        return [
            'pending' => __('short-links::messages.pending'),
            'copy' => __('short-links::messages.copy'),
            'copied' => __('short-links::messages.copied'),
            'download_svg' => __('short-links::messages.download_svg'),
            'download_png' => __('short-links::messages.download_png'),
        ];
    }
}
