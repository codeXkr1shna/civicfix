<?php

namespace App\Console\Commands;

use App\Report;
use App\ReportActivity;
use Illuminate\Console\Command;

class EscalatePendingReports extends Command
{
    protected $signature = 'reports:escalate {--days=7 : Days after which unresolved reports escalate}';
    protected $description = 'Auto-escalate priority of unresolved reports older than specified days';

    public function handle(): void
    {
        $days = (int) $this->option('days');
        $cutoff = now()->subDays($days);

        $reports = Report::whereIn('status', ['pending', 'in_progress'])
            ->where('created_at', '<=', $cutoff)
            ->where('priority', '!=', 'high')
            ->get();

        $count = 0;
        foreach ($reports as $report) {
            $oldPriority = $report->priority;
            $newPriority = match ($report->priority) {
                'low' => 'medium',
                'medium' => 'high',
                default => 'high',
            };

            $report->update(['priority' => $newPriority]);

            ReportActivity::create([
                'report_id' => $report->id,
                'user_id' => 1,
                'type' => 'update',
                'content' => "Priority auto-escalated from \"{$oldPriority}\" to \"{$newPriority}\" (unresolved for {$days}+ days)",
            ]);

            $count++;
        }

        $this->info("Escalated {$count} reports.");
    }
}
