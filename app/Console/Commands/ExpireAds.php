<?php
// ─────────────────────────────────────────────────────────────────────────────
// app/Console/Commands/ExpireAds.php
// ─────────────────────────────────────────────────────────────────────────────
namespace App\Console\Commands;

use App\Models\Ad;
use Illuminate\Console\Command;

class ExpireAds extends Command
{
    protected $signature   = 'ads:expire';
    protected $description = 'Mark ads as expired when their expires_at has passed';

    public function handle(): void
    {
        $count = Ad::whereIn('status', ['active', 'promoted', 'paused'])
            ->where('expires_at', '<=', now())
            ->each(fn(Ad $ad) => $ad->expire());

        $this->info("Expired {$count} ads.");
    }
}

// ─────────────────────────────────────────────────────────────────────────────
// app/Jobs/ExpireAdsJob.php  (queue version)
// ─────────────────────────────────────────────────────────────────────────────
namespace App\Jobs;

use App\Models\Ad;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class ExpireAdsJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function handle(): void
    {
        Ad::whereIn('status', ['active', 'promoted', 'paused'])
            ->where('expires_at', '<=', now())
            ->chunkById(100, function ($ads) {
                $ads->each(fn(Ad $ad) => $ad->expire());
            });
    }
}

// ─────────────────────────────────────────────────────────────────────────────
// app/Console/Kernel.php  — ADD THIS to schedule()
// ─────────────────────────────────────────────────────────────────────────────
// protected function schedule(Schedule $schedule): void
// {
//     $schedule->command('ads:expire')->dailyAt('00:05');
//     // OR dispatch the job:
//     // $schedule->job(new \App\Jobs\ExpireAdsJob)->dailyAt('00:05');
// }