<?php

/*
    Create an artisan command for generating missing links.
    Usage : php artisan shortlinks:generate
*/

namespace Laluciole\ShortLinks\Commands;

use Laluciole\ShortLinks\ShortLinks;
use Illuminate\Console\Command;
use Statamic\Facades\Collection;
use Statamic\Facades\Entry;

class GenerateShortLinks extends Command {
    protected $signature = 'shortlinks:generate';

    protected $description = 'Generate missing links for existing entries.';

    public function handle(ShortLinks $links): int {
        $handles = (array) config('shortlinks.collections', []) ?: Collection::handles()->all();

        $ids = Entry::query()->whereIn('collection', $handles)->get()->map(fn ($entry) => $entry->id())->filter()->values()->all();
        $created = $links->assignMany($ids);

        $this->info("{$created} short links created for ".count($ids).' entries.');

        return self::SUCCESS;
    }
}
