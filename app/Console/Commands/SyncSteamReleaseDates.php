<?php

namespace App\Console\Commands;

use App\Models\Game;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class SyncSteamReleaseDates extends Command
{
    protected $signature = 'steam:sync-release-dates
                            {--broken : Only sync games with missing, epoch (1970-01-01), or sync-date release dates}
                            {--limit=0 : Maximum number of games to sync (0 = all)}';

    protected $description = 'Sync game release dates from Steam Store API using multilingual date parsing';

    public function handle(): int
    {
        $query = Game::whereNotNull('steam_appid');

        if ($this->option('broken')) {
            $query->where(function ($q) {
                $q->where('release_date', '1970-01-01')
                  ->orWhereRaw('release_date = DATE(created_at)')
                  ->orWhereNull('release_date');
            });
        }

        $limit = (int) $this->option('limit');
        if ($limit > 0) {
            $query->limit($limit);
        }

        $games = $query->orderBy('id')->get();
        $total = $games->count();
        $this->info("Found {$total} game(s) to check release dates.");

        $updated = 0;
        $cleared = 0;
        $failed = 0;

        foreach ($games as $index => $game) {
            $appId = (string) $game->steam_appid;
            $response = $this->fetchSteamReleaseDate($appId);

            if ($response === null) {
                $failed++;
                $this->warn("[" . ($index + 1) . "/{$total}] Failed to fetch {$game->title} ({$appId}).");
                continue;
            }

            if (!isset($response[$appId]['success']) || !$response[$appId]['success']) {
                continue;
            }

            $rawDate = $response[$appId]['data']['release_date']['date'] ?? null;
            $parsedDate = Game::parseSteamReleaseDate($rawDate);
            $currentDate = $game->release_date?->format('Y-m-d');
            $createdDate = $game->created_at?->format('Y-m-d');
            $isBrokenCurrent = $currentDate === null || $currentDate === '1970-01-01' || ($createdDate && $currentDate === $createdDate);

            if ($parsedDate !== null && $parsedDate !== $currentDate) {
                $game->update(['release_date' => $parsedDate]);
                $updated++;
                $this->line("[" . ($index + 1) . "/{$total}] {$game->title}: {$currentDate} -> {$parsedDate}");
            } elseif ($parsedDate === null && $isBrokenCurrent && $currentDate !== null) {
                $game->update(['release_date' => null]);
                $cleared++;
                $this->line("[" . ($index + 1) . "/{$total}] {$game->title}: {$currentDate} -> NULL (Steam raw: " . ($rawDate ?: 'empty') . ")");
            }

            usleep(350000);
        }

        $this->info("Release Date Sync Complete! Updated: {$updated}, Cleared bogus dates: {$cleared}, Failed: {$failed}");
        return self::SUCCESS;
    }

    private function fetchSteamReleaseDate(string $appId): ?array
    {
        $waitSeconds = [5, 15, 30];

        for ($attempt = 0; $attempt <= count($waitSeconds); $attempt++) {
            try {
                $response = Http::timeout(15)->get('https://store.steampowered.com/api/appdetails', [
                    'appids'  => $appId,
                    'cc'      => 'id',
                    'l'       => 'english',
                    'filters' => 'release_date',
                ]);

                if ($response->status() === 429 || $response->serverError()) {
                    if ($attempt < count($waitSeconds)) {
                        $delay = $waitSeconds[$attempt];
                        $this->warn("Steam API status {$response->status()} on AppID {$appId}, retrying in {$delay}s...");
                        sleep($delay);
                        continue;
                    }
                    return null;
                }

                if (!$response->successful()) {
                    return null;
                }

                $json = $response->json();
                return is_array($json) ? $json : null;
            } catch (\Throwable $e) {
                if ($attempt < count($waitSeconds)) {
                    sleep($waitSeconds[$attempt]);
                    continue;
                }
                return null;
            }
        }

        return null;
    }
}
