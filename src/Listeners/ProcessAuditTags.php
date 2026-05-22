<?php

namespace OwenIt\Auditing\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Config;
use OwenIt\Auditing\Contracts\AuditTag;
use OwenIt\Auditing\Events\Audited;

class ProcessAuditTags implements ShouldQueue
{
    public function viaConnection(): string
    {
        return Config::get('audit.queue.connection', 'sync');
    }

    public function viaQueue(): string
    {
        return Config::get('audit.queue.queue', 'default');
    }

    public function shouldQueue(): bool
    {
        return Config::get('audit.tag_enabled');
    }

    public function handle(Audited $event): void
    {
        $tags = $event->audit
            ?->getTags();

        if (! $tags) {
            return;
        }

        $tagModels = [];

        foreach ($tags as $tag) {
            $tagModels[] = app(AuditTag::class)->firstOrCreate(['tag' => $tag]);
        }

        $event->audit
            ->auditTags()
            ->sync($tagModels);
    }
}
