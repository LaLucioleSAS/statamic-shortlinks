<?php

namespace Laluciole\ShortLinks;

use RuntimeException;
use Statamic\Contracts\Entries\Entry;
use Statamic\Facades\YAML;

/**
 * Gère le fichier code => id d'entrée.
 * L'id d'une entrée ne change jamais : le slug peut évoluer, le lien court reste stable.
 */
class ShortLinks {
    protected ?array $map = null;

    public function path(): string {
        return base_path(config('shortlinks.file', 'content/short-links.yaml'));
    }

    public function enabledFor(Entry $entry): bool {
        $collections = (array) config('shortlinks.collections', []);

        return empty($collections) || in_array($entry->collectionHandle(), $collections, true);
    }

    /** @return array<string,string> code => entry id */
    public function all(): array {
        return $this->map ??= $this->read();
    }

    public function find(string $code): ?string {
        return $this->all()[$code] ?? null;
    }

    public function codeFor(string $id): ?string {
        $code = array_search($id, $this->all(), true);

        return $code === false ? null : (string) $code;
    }

    public function url(string $code): string {
        return config('shortlinks.scheme', 'https').'://'.config('shortlinks.domain').'/'.$code;
    }

    /** Retourne le code de l'entrée, en le créant si nécessaire. */
    public function assign(string $id): string {
        if ($code = $this->codeFor($id)) {
            return $code;
        }

        return $this->locked(function (array &$map) use ($id) {
            $existing = array_search($id, $map, true);

            if ($existing !== false) {
                return (string) $existing;
            }

            $code = $this->generate($map);
            $map[$code] = $id;

            return $code;
        });
    }

    /** @param  string[]  $ids */
    public function assignMany(array $ids): int {
        return $this->locked(function (array &$map) use ($ids) {
            $flipped = array_flip($map);
            $created = 0;

            foreach ($ids as $id) {
                if (isset($flipped[$id])) {
                    continue;
                }

                $code = $this->generate($map);
                $map[$code] = $id;
                $flipped[$id] = $code;
                $created++;
            }

            return $created;
        });
    }

    public function release(string $id): void {
        if ($this->codeFor($id) === null) {
            return;
        }

        $this->locked(function (array &$map) use ($id) {
            $code = array_search($id, $map, true);

            if ($code !== false) {
                unset($map[$code]);
            }
        });
    }

    protected function generate(array $map): string {
        $alphabet = (string) config('shortlinks.alphabet');
        $length = max(1, (int) config('shortlinks.length', 7));

        if ($alphabet === '') {
            throw new RuntimeException('Alphabet ne peut pas être vide.');
        }

        $max = strlen($alphabet) - 1;

        for ($try = 0; $try < 100; $try++) {
            $code = '';
            for ($i = 0; $i < $length; $i++) {
                $code .= $alphabet[random_int(0, $max)];
            }

            if (isset($map[$code]) || ctype_digit($code)) {
                continue;
            }

            return $code;
        }

        throw new RuntimeException('Impossible de générer un code unique.');
    }

    protected function read(): array {
        $path = $this->path();

        return is_file($path) ? $this->parse((string) file_get_contents($path)) : [];
    }

    protected function parse(string $raw): array {
        if (trim($raw) === '') {
            return [];
        }

        $data = YAML::parse($raw);

        if (! is_array($data)) {
            return [];
        }

        $map = [];
        foreach ($data as $code => $id) {
            $map[(string) $code] = (string) $id;
        }

        return $map;
    }

    protected function dump(array $map): string {
        return $map === [] ? '' : YAML::dump($map);
    }

    /** Lecture-modification-écriture sous verrou exclusif. */
    protected function locked(callable $callback): mixed {
        $path = $this->path();
        app('files')->ensureDirectoryExists(dirname($path));

        $handle = fopen($path, 'c+');

        if (!$handle) {
            throw new RuntimeException("Impossible d'ouvrir {$path}");
        }

        try {
            flock($handle, LOCK_EX);

            $map = $this->parse((string) stream_get_contents($handle));
            $before = $map;

            $result = $callback($map);

            if ($map !== $before) {
                ftruncate($handle, 0);
                rewind($handle);
                fwrite($handle, $this->dump($map));
                fflush($handle);
            }

            $this->map = $map;

            return $result;

        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }
}
