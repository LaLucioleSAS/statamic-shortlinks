<?php

namespace Laluciole\ShortLinks\Listeners;

use Laluciole\ShortLinks\ShortLinks;
use Statamic\Events\EntrySaved;

class AssignShortLink {
    public function __construct(protected ShortLinks $links) {}

    public function handle(EntrySaved $event): void {
        $entry = $event->entry;

        if ($entry->id() && $this->links->enabledFor($entry)) {
            $this->links->assign($entry->id());
        }
    }
}
