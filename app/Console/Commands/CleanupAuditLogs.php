<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\AuditLog;
use Carbon\Carbon;

class CleanupAuditLogs extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'audit:cleanup';

    /**
     * The console command description.
     */
    protected $description = 'Delete audit logs older than 1 month safely using chunks';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $totalDeleted = 0;

        AuditLog::where('created_at', '<', Carbon::now()->subMonth())
            ->chunkById(1000, function ($logs) use (&$totalDeleted) {
                $ids = $logs->pluck('id')->toArray();
                $deleted = AuditLog::whereIn('id', $ids)->delete();
                $totalDeleted += $deleted;
            });

        $this->info("{$totalDeleted} old audit logs deleted safely.");

        return Command::SUCCESS;
    }
}
