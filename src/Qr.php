<?php

namespace Laluciole\ShortLinks;

use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class Qr {
    /** Retourne un QR code en SVG (sans l'en-tête XML) */
    public static function svg(string $content, int $size = 512): string {
        $renderer = new ImageRenderer(new RendererStyle($size, 4), new SvgImageBackEnd());
        $svg = (new Writer($renderer))->writeString($content);

        return trim(preg_replace('/^<\?xml[^>]*\?>\s*/', '', $svg));
    }
}
