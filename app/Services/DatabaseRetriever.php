<?php

namespace App\Services;

use App\Report;
use App\News;
use App\ReportActivity;
use Illuminate\Support\Facades\DB;

class DatabaseRetriever
{
    public function retrieve(string $message): array
    {
        $intent = $this->classifyIntent($message);
        $data = $this->query($intent, $message);
        $summary = $this->summarize($intent, $data);

        return [
            'intent' => $intent,
            'data' => $data,
            'summary' => $summary,
        ];
    }

    private function classifyIntent(string $message): string
    {
        $msg = strtolower($message);

        $patterns = [
            'my_reports' => ['\bmy\b.*\b(reports?|complaints?|issues?)\b', '\bi\s+(reported|submitted|have)\b'],
            'report_status' => ['\b(cf-|#)\d{4}\b', '\bstatus\b.*\b(report|complaint|issue)\b', '\bwhere.*(report|complaint)\b'],
            'users' => ['\b(user|citizen|people)s?\b', '\bregist(er|ered|ration)\b', '\bverif(y|ied)\b'],
            'today' => ['\btoday\b', '\bthis (morning|afternoon|evening)\b', '\blast 24\b'],
            'pending' => ['\bpending\b', '\bunresolved\b', '\bnot.*(fix|resolve|done)\b', '\bopen\b'],
            'resolved' => ['\bresolved?\b', '\bfixed?\b', '\bcompleted?\b', '\bdone\b', '\bsolved?\b'],
            'category' => ['\bcategor(y|ies)\b', '\btype\b', '\bkind\b', '\bdepartment\b', '\bbreakdown\b'],
            'news' => ['\bnews\b', '\banouncement\b', '\blatest\b'],
            'overview' => ['\b(overview|summary|dashboard|stats|statistics)\b', '\bwhat.*happen', '\bwhat.*going', '\bwhat.*status', '\ball reports?\b', '\bshow.*(all|every)\b'],
            'help' => ['\bhelp\b', '\bwhat can you\b', '\bhow.*(use|work|do)\b', '\bcommands?\b', '\bcapabilities?\b'],
            'greeting' => ['\b(hi|hello|hey|good morning|good afternoon|good evening)\b'],
        ];

        foreach ($patterns as $intent => $regexes) {
            foreach ($regexes as $regex) {
                if (preg_match('/' . $regex . '/i', $msg)) {
                    return $intent;
                }
            }
        }

        return 'general';
    }

    private function query(string $intent, string $message): array
    {
        return match ($intent) {
            'news' => $this->getNews(),
            'my_reports' => $this->getMyReports(),
            'report_status' => $this->getReportStatus($message),
            'overview' => $this->getOverview(),
            'pending' => $this->getPendingReports(),
            'resolved' => $this->getResolvedReports(),
            'category' => $this->getCategoryBreakdown(),
            'today' => $this->getTodayReports(),
            'users' => $this->getUserStats(),
            'help' => $this->getHelp(),
            default => [],
        };
    }

    private function summarize(string $intent, array $data): string
    {
        if (empty($data)) return '';

        return match ($intent) {
            'news' => $this->summarizeNews($data),
            'my_reports' => $this->summarizeMyReports($data),
            'report_status' => $this->summarizeReportStatus($data),
            'overview' => $this->summarizeOverview($data),
            'pending' => $this->summarizePending($data),
            'resolved' => $this->summarizeResolved($data),
            'category' => $this->summarizeCategory($data),
            'today' => $this->summarizeToday($data),
            'users' => $this->summarizeUsers($data),
            default => '',
        };
    }

    private function getNews(): array
    {
        $news = News::published()->latest()->take(5)->get();
        return [
            'total' => News::published()->count(),
            'items' => $news->map(fn($n) => [
                'title' => $n->title,
                'excerpt' => str($n->content)->limit(120),
                'date' => $n->created_at?->format('M d, Y'),
                'url' => route('news.show', $n->slug),
            ])->toArray(),
        ];
    }

    private function getMyReports(): array
    {
        if (!auth()->check()) return ['error' => 'Please log in to see your reports.'];
        $reports = Report::where('user_id', auth()->id())->latest()->get();
        return [
            'total' => $reports->count(),
            'pending' => $reports->whereIn('status', ['pending', 'in_progress'])->count(),
            'resolved' => $reports->where('status', 'resolved')->count(),
            'items' => $reports->take(5)->map(fn($r) => [
                'id' => $r->complaint_id,
                'title' => $r->title,
                'status' => $r->status,
                'date' => $r->created_at?->diffForHumans(),
            ])->toArray(),
        ];
    }

    private function getReportStatus(string $message): array
    {
        preg_match('/(?:cf-|#)?(\d{3,4})/i', $message, $m);
        $id = $m[1] ?? null;
        if (!$id) return ['error' => 'Please provide a report ID (e.g., CF-0001).'];

        $report = Report::with(['activities.user'])->find((int) $id);
        if (!$report) {
            $report = Report::where('id', 'like', "%{$id}%")->first();
        }
        if (!$report) return ['error' => "No report found with ID #{$id}."];

        return [
            'id' => $report->complaint_id,
            'title' => $report->title,
            'status' => $report->status,
            'category' => $report->category,
            'location' => $report->location_name,
            'priority' => $report->priority,
            'department' => $report->assigned_department ?? 'Not assigned',
            'date' => $report->created_at?->format('M d, Y'),
            'description' => str($report->description)->limit(200),
            'activities' => $report->activities->take(3)->map(fn($a) => [
                'content' => str($a->content)->limit(80),
                'date' => $a->created_at?->diffForHumans(),
            ])->toArray(),
        ];
    }

    private function getOverview(): array
    {
        return [
            'total' => Report::count(),
            'pending' => Report::where('status', 'pending')->count(),
            'in_progress' => Report::where('status', 'in_progress')->count(),
            'resolved' => Report::where('status', 'resolved')->count(),
            'recent' => Report::latest()->take(3)->get()->map(fn($r) => [
                'title' => $r->title,
                'status' => $r->status,
                'date' => $r->created_at?->diffForHumans(),
            ])->toArray(),
        ];
    }

    private function getPendingReports(): array
    {
        $reports = Report::whereIn('status', ['pending', 'in_progress'])->latest()->take(5)->get();
        return [
            'total' => Report::whereIn('status', ['pending', 'in_progress'])->count(),
            'items' => $reports->map(fn($r) => [
                'id' => $r->complaint_id,
                'title' => $r->title,
                'status' => $r->status,
                'priority' => $r->priority,
                'date' => $r->created_at?->diffForHumans(),
            ])->toArray(),
        ];
    }

    private function getResolvedReports(): array
    {
        $count = Report::where('status', 'resolved')->count();
        $recent = Report::where('status', 'resolved')->latest()->take(5)->get();
        return [
            'total' => $count,
            'items' => $recent->map(fn($r) => [
                'id' => $r->complaint_id,
                'title' => $r->title,
                'date' => $r->created_at?->diffForHumans(),
            ])->toArray(),
        ];
    }

    private function getCategoryBreakdown(): array
    {
        $categories = Report::select('category', DB::raw('count(*) as count'))
            ->groupBy('category')->orderByDesc('count')->get();
        return [
            'total' => Report::count(),
            'categories' => $categories->map(fn($c) => [
                'name' => $c->category,
                'count' => $c->count,
            ])->toArray(),
        ];
    }

    private function getTodayReports(): array
    {
        $reports = Report::whereDate('created_at', today())->get();
        return [
            'total' => $reports->count(),
            'pending' => $reports->whereIn('status', ['pending', 'in_progress'])->count(),
            'resolved' => $reports->where('status', 'resolved')->count(),
            'items' => $reports->take(5)->map(fn($r) => [
                'title' => $r->title,
                'status' => $r->status,
                'location' => $r->location_name,
            ])->toArray(),
        ];
    }

    private function getUserStats(): array
    {
        return [
            'restricted' => true,
        ];
    }

    private function getHelp(): array
    {
        return [
            'commands' => [
                ['cmd' => '"What\'s happening?"', 'desc' => 'Platform overview & stats'],
                ['cmd' => '"My reports"', 'desc' => 'Your submitted reports'],
                ['cmd' => '"Status of CF-0001"', 'desc' => 'Check a specific report'],
                ['cmd' => '"Pending reports"', 'desc' => 'Unresolved reports'],
                ['cmd' => '"Resolved reports"', 'desc' => 'Recently resolved'],
                ['cmd' => '"Category breakdown"', 'desc' => 'Reports by category'],
                ['cmd' => '"Today\'s reports"', 'desc' => 'Reports filed today'],
                ['cmd' => '"Latest news"', 'desc' => 'Recent news & announcements'],
            ],
        ];
    }

    private function summarizeNews(array $data): string
    {
        if (empty($data['items'])) return 'No news published yet.';
        $text = "📰 **Latest News** ({$data['total']} total)\n\n";
        foreach ($data['items'] as $i => $item) {
            $text .= ($i + 1) . ". **{$item['title']}** ({$item['date']})\n   {$item['excerpt']}\n\n";
        }
        return $text;
    }

    private function summarizeMyReports(array $data): string
    {
        if (isset($data['error'])) return $data['error'];
        if ($data['total'] === 0) return 'You haven\'t submitted any reports yet.';
        $text = "📋 **Your Reports** ({$data['total']} total — {$data['pending']} active, {$data['resolved']} resolved)\n\n";
        foreach ($data['items'] as $item) {
            $icon = $item['status'] === 'resolved' ? '✅' : '⏳';
            $text .= "{$icon} **#{$item['id']}** — {$item['title']} ({$item['date']})\n";
        }
        return $text;
    }

    private function summarizeReportStatus(array $data): string
    {
        if (isset($data['error'])) return $data['error'];
        $statusIcons = ['pending' => '⏳ Pending', 'in_progress' => '🔄 In Progress', 'resolved' => '✅ Resolved'];
        $status = $statusIcons[$data['status']] ?? ucfirst($data['status']);
        $text = "📌 **#{$data['id']}** — {$data['title']}\n\n";
        $text .= "**Status:** {$status}\n";
        $text .= "**Category:** {$data['category']}\n";
        $text .= "**Priority:** " . strtoupper($data['priority']) . "\n";
        $text .= "**Location:** {$data['location']}\n";
        $text .= "**Department:** {$data['department']}\n";
        $text .= "**Reported:** {$data['date']}\n\n";
        $text .= "_{$data['description']}_\n\n";
        if (!empty($data['activities'])) {
            $text .= "**Recent Activity:**\n";
            foreach ($data['activities'] as $a) {
                $text .= "• {$a['content']} ({$a['date']})\n";
            }
        }
        return $text;
    }

    private function summarizeOverview(array $data): string
    {
        $pct = $data['total'] > 0 ? round(($data['resolved'] / $data['total']) * 100) : 0;
        $text = "📊 **Platform Overview**\n\n";
        $text .= "**Reports:** {$data['total']} total\n";
        $text .= "⏳ Pending: {$data['pending']} | 🔄 In Progress: {$data['in_progress']} | ✅ Resolved: {$data['resolved']} ({$pct}%)\n\n";
        $text .= "**Recent Reports:**\n";
        foreach ($data['recent'] as $r) {
            $text .= "• {$r['title']} — {$r['date']}\n";
        }
        return $text;
    }

    private function summarizePending(array $data): string
    {
        if ($data['total'] === 0) return '🎉 No pending reports! Everything is up to date.';
        $text = "⏳ **Pending Reports** ({$data['total']} total)\n\n";
        foreach ($data['items'] as $item) {
            $priorityIcon = $item['priority'] === 'high' ? '🔴' : ($item['priority'] === 'medium' ? '🟡' : '🟢');
            $text .= "{$priorityIcon} **#{$item['id']}** — {$item['title']} ({$item['date']})\n";
        }
        return $text;
    }

    private function summarizeResolved(array $data): string
    {
        if ($data['total'] === 0) return 'No resolved reports yet.';
        $text = "✅ **Resolved Reports** ({$data['total']} total)\n\n";
        foreach ($data['items'] as $item) {
            $text .= "• **#{$item['id']}** — {$item['title']} ({$item['date']})\n";
        }
        return $text;
    }

    private function summarizeCategory(array $data): string
    {
        if (empty($data['categories'])) return 'No reports categorized yet.';
        $text = "📁 **Reports by Category**\n\n";
        foreach ($data['categories'] as $c) {
            $pct = round(($c['count'] / $data['total']) * 100);
            $bar = str_repeat('█', max(1, (int) ($pct / 10)));
            $text .= "**{$c['name']}** — {$c['count']} ({$pct}%)\n{$bar}\n\n";
        }
        return $text;
    }

    private function summarizeToday(array $data): string
    {
        if ($data['total'] === 0) return 'No reports filed today.';
        $text = "📅 **Today's Reports** ({$data['total']} total — {$data['pending']} pending, {$data['resolved']} resolved)\n\n";
        foreach ($data['items'] as $item) {
            $text .= "• {$item['title']} ({$item['location']})\n";
        }
        return $text;
    }

    private function summarizeUsers(array $data): string
    {
        if (isset($data['restricted'])) {
            return 'I am sorry, but user information is not available through this chat. Please contact an administrator if you need user statistics.';
        }
        $text = "👥 **User Statistics**\n\n";
        $text .= "**Total Users:** {$data['total']}\n";
        $text .= "**Verified Citizens:** {$data['verified']}\n";
        $text .= "**Active Accounts:** {$data['active']}\n";
        $text .= "**Admins:** {$data['admins']}\n\n";
        $text .= "**Recent Registrations:**\n";
        foreach ($data['recent'] as $u) {
            $v = $u['verified'] ? '✅' : '⏳';
            $text .= "• {$v} {$u['name']} — {$u['joined']}\n";
        }
        return $text;
    }
}
