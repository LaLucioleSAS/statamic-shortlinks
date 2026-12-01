<?php

namespace Laluciole\ShortLinks\Listeners;

use Laluciole\ShortLinks\ShortLinks;
use Statamic\Events\EntryDeleted;

class RemoveShortLink {
    public function __construct(protected ShortLinks $links) {}

    public function handle(EntryDeleted $event): void {
        if ($id = $event->entry->id()) {
            $this->links->release($id);
        }
    }
}
