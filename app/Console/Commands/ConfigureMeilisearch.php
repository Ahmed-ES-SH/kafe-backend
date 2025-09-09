<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class ConfigureMeilisearch extends Command
{
    protected $signature = 'meilisearch:configure';
    protected $description = 'Configure Meilisearch index settings (e.g. filterable attributes)';

    public function handle(): int
    {
        $host = config('scout.meilisearch.host');
        $key = config('scout.meilisearch.key');

        $response = Http::withToken($key)
            ->patch("$host/indexes/articles/settings", [
                'filterableAttributes' => ['status', 'category_id', 'author_id'],
            ]);

        if ($response->successful()) {
            $this->info('✅ Meilisearch settings updated successfully.');
        } else {
            $this->error('❌ Failed to update Meilisearch settings:');
            $this->line($response->body());
        }

        return Command::SUCCESS;
    }
}
