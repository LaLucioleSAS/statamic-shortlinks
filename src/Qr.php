<?php

namespace Laluciole\ShortLinks;

use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class Qr {
    protected static array $logos = [];

    /** Retourne un QR code en SVG sans l'en-tête XML. */
    public static function svg(string $content, int $size = 512): string {
        $logo = self::logoDataUri();

        $renderer = new ImageRenderer(new RendererStyle($size, 4), new SvgImageBackEnd());
        $writer = new Writer($renderer);

        $svg = $writer->writeString($content, 'UTF-8', ErrorCorrectionLevel::H());

        $svg = trim(preg_replace('/^<\?xml[^>]*\?>\s*/', '', $svg));

        return $logo ? self::addLogo($svg, $logo, $size) : $svg;
    }

    /** Place le logo au centre, sur un fond blanc arrondi. */
    protected static function addLogo(string $svg, string $dataUri, int $size): string {
        $ratio = min(0.3, max(0.05, (float) config('shortlinks.logo_size', 0.22)));

        $box = $size * $ratio;
        $x = ($size - $box) / 2;
        $pad = $box * 0.08;

        $markup = sprintf(
            '<rect x="%1$.2f" y="%1$.2f" width="%2$.2f" height="%2$.2f" rx="%3$.2f" fill="#fff"/>'
            .'<image x="%4$.2f" y="%4$.2f" width="%5$.2f" height="%5$.2f" preserveAspectRatio="xMidYMid meet" href="%6$s"/>',
            $x, $box, $box * 0.12, $x + $pad, $box - 2 * $pad, $dataUri
        );

        $pos = strrpos($svg, '</svg>');

        return $pos === false ? $svg : substr_replace($svg, $markup, $pos, 0);
    }

    /**
     * Charge le logo configuré (chemin local ou URL) et le retourne en data URI,
     * pour qu'il soit embarqué dans le SVG (nécessaire à l'export PNG).
     */
    protected static function logoDataUri(): ?string {
        $logo = config('shortlinks.logo');

        if (! is_string($logo) || trim($logo) === '') {
            return null;
        }

        return self::$logos[$logo] ??= self::loadLogo(trim($logo));
    }

    protected static function loadLogo(string $logo): ?string {
        try {
            if (preg_match('#^https?://#i', $logo)) {
                $data = Cache::remember('shortlinks.logo.'.md5($logo), 86400, function () use ($logo) {
                    $response = Http::timeout(5)->get($logo);

                    return $response->successful() ? $response->body() : null;
                });
            } else {
                $path = collect([$logo, base_path($logo), public_path($logo)])
                    ->first(fn ($candidate) => is_file($candidate));

                $data = $path ? file_get_contents($path) : null;
            }

            if (! $data) {
                return null;
            }

            $mime = (new \finfo(FILEINFO_MIME_TYPE))->buffer($data) ?: '';

            if (str_contains($data, '<svg')) {
                $mime = 'image/svg+xml';
            }

            if (! in_array($mime, ['image/png', 'image/jpeg', 'image/gif', 'image/webp', 'image/svg+xml'], true)) {
                return null;
            }

            return 'data:'.$mime.';base64,'.base64_encode($data);
        } catch (Throwable $e) {
            report($e);

            return null; // Un logo invalide ne doit jamais casser le QR code.
        }
    }
}
