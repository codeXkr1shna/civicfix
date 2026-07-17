<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Report;
use App\ReportActivity;
use App\Mail\ReportStatusUpdated;
use Illuminate\Support\Facades\Mail;

class AdminComplaintController extends Controller
{
    public function index()
    {
        $admins = \App\User::where('role', 'admin')->orderBy('name')->get(['id', 'name']);
        return view('backend.complains.index', compact('admins'));
    }

    public function list(Request $request)
    {
        $query = Report::with('user')->whereNull('merged_into_id');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('id', 'like', "%{$s}%")
                  ->orWhere('category', 'like', "%{$s}%")
                  ->orWhere('location_name', 'like', "%{$s}%");
            });
        }

        $sortField = $request->get('sort', 'created_at');
        $sortDir = $request->get('dir', 'desc');
        if (in_array($sortField, ['created_at', 'status', 'priority', 'title', 'id'])) {
            $query->orderBy($sortField, $sortDir === 'asc' ? 'asc' : 'desc');
        }

        $reports = $query->get()->map(function ($r) {
            return $this->formatListItem($r);
        });

        return response()->json($reports);
    }

    public function show($id)
    {
        $report = Report::with(['user', 'activities.user', 'assignedAdmin', 'mergedReports' => function ($q) {
            $q->with('user');
        }])->findOrFail($id);
        return response()->json($this->formatDetail($report));
    }

    public function update(Request $request, $id)
    {
        $report = Report::findOrFail($id);
        $changes = [];
        $notify = false;

        if ($request->has('status') && $request->status !== $report->status) {
            $changes[] = 'status changed from "' . $report->status . '" to "' . $request->status . '"';
            $report->status = $request->status;
            $notify = true;
        }

        if ($request->has('assigned_department') && $request->assigned_department !== $report->assigned_department) {
            $changes[] = 'department assigned to "' . $request->assigned_department . '"';
            $report->assigned_department = $request->assigned_department;
        }

        if ($request->has('assigned_to') && $request->assigned_to !== $report->assigned_to) {
            $admin = \App\User::find($request->assigned_to);
            $changes[] = 'assigned to "' . ($admin->name ?? 'Unknown') . '"';
            $report->assigned_to = $request->assigned_to ?: null;
        }

        if ($request->has('priority') && $request->priority !== $report->priority) {
            $changes[] = 'priority changed from "' . $report->priority . '" to "' . $request->priority . '"';
            $report->priority = $request->priority;
        }

        $report->save();

        if (!empty($changes)) {
            ReportActivity::create([
                'report_id' => $report->id,
                'user_id' => auth()->id(),
                'type' => 'update',
                'content' => implode('; ', $changes),
            ]);
        }

        if ($notify && $report->user && $report->user->email) {
            try {
                Mail::to($report->user->email)->send(new ReportStatusUpdated($report));
            } catch (\Exception $e) {}
        }

        return response()->json(['success' => true, 'report' => $this->formatListItem($report)]);
    }

    public function addNote(Request $request, $id)
    {
        $request->validate([
            'content' => 'required|string|max:2000',
        ]);

        $report = Report::findOrFail($id);

        $activity = ReportActivity::create([
            'report_id' => $report->id,
            'user_id' => auth()->id(),
            'type' => 'note',
            'content' => $request->content,
        ]);

        $activity->load('user');

        return response()->json(['success' => true, 'activity' => [
            'id' => $activity->id,
            'type' => $activity->type,
            'content' => $activity->content,
            'created_at' => $activity->created_at->diffForHumans(),
            'user' => ['name' => $activity->user->name],
        ]]);
    }

    public function merge(Request $request)
    {
        $request->validate([
            'parent_id' => 'required|exists:reports,id',
            'child_ids' => 'required|array',
            'child_ids.*' => 'exists:reports,id',
        ]);

        $parent = Report::findOrFail($request->parent_id);

        foreach ($request->child_ids as $childId) {
            if ((int) $childId === (int) $request->parent_id) continue;

            $child = Report::find($childId);
            if (!$child) continue;

            $child->activities()->update(['report_id' => $parent->id]);
            $child->update(['merged_into_id' => $parent->id]);

            ReportActivity::create([
                'report_id' => $parent->id,
                'user_id' => auth()->id(),
                'type' => 'note',
                'content' => "Merged report #{$child->complaint_id} into this report.",
            ]);
        }

        return response()->json(['success' => true]);
    }

    public function trends()
    {
        $months = collect();
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $label = $date->format('M Y');
            $start = $date->copy()->startOfMonth();
            $end = $date->copy()->endOfMonth();

            $months->push([
                'label' => $label,
                'total' => Report::whereBetween('created_at', [$start, $end])->count(),
                'resolved' => Report::where('status', 'resolved')->whereBetween('created_at', [$start, $end])->count(),
                'pending' => Report::whereIn('status', ['pending', 'in_progress'])->whereBetween('created_at', [$start, $end])->count(),
            ]);
        }

        return response()->json($months);
    }

    public function export(Request $request)
    {
        $query = Report::with('user')->whereNull('merged_into_id');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $reports = $query->orderBy('created_at', 'desc')->get();

        $filename = 'complaints-' . now()->format('Y-m-d-His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($reports) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Title', 'Category', 'Status', 'Priority', 'Location', 'Department', 'Reported By', 'Date']);

            foreach ($reports as $r) {
                fputcsv($handle, [
                    $r->complaint_id,
                    $r->title,
                    $r->category,
                    $r->status,
                    $r->priority,
                    $r->location_name,
                    $r->assigned_department ?? '—',
                    $r->user?->name ?? 'Anonymous',
                    $r->created_at?->format('Y-m-d H:i') ?? '—',
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function formatListItem($report)
    {
        return [
            'id' => $report->id,
            'complaint_id' => $report->complaint_id,
            'title' => $report->title,
            'category' => $report->category,
            'location_name' => $report->location_name,
            'status' => $report->status,
            'priority' => $report->priority,
            'assigned_department' => $report->assigned_department,
            'assigned_to' => $report->assigned_to,
            'created_at' => $report->created_at->diffForHumans(),
            'created_at_raw' => $report->created_at?->format('Y-m-d H:i:s'),
            'user_name' => $report->user ? $report->user->name : 'Anonymous',
        ];
    }

    private function formatDetail($report)
    {
        $categoryConfig = $this->categoryConfig($report->category);

        $mergedList = [];
        foreach ($report->mergedReports as $merged) {
            $mergedList[] = [
                'id' => $merged->id,
                'complaint_id' => $merged->complaint_id,
                'title' => $merged->title,
                'user_name' => $merged->user?->name ?? 'Anonymous',
            ];
        }

        return [
            'id' => $report->id,
            'complaint_id' => $report->complaint_id,
            'title' => $report->title,
            'description' => $report->description,
            'category' => $report->category,
            'category_label' => $categoryConfig['label'],
            'category_color' => $categoryConfig['color'],
            'location_name' => $report->location_name,
            'latitude' => $report->latitude,
            'longitude' => $report->longitude,
            'status' => $report->status,
            'priority' => $report->priority,
            'assigned_department' => $report->assigned_department,
            'assigned_to' => $report->assigned_to,
            'images' => $report->image ? array_map(function ($img) {
                return asset($img);
            }, (array) $report->image) : [],
            'created_at' => $report->created_at ? $report->created_at->format('M d, Y \a\t h:i A') : 'N/A',
            'created_at_human' => $report->created_at ? $report->created_at->diffForHumans() : 'N/A',
            'user' => $report->user ? [
                'id' => $report->user->id,
                'name' => $report->user->name,
                'email' => $report->user->email,
                'is_verified' => $report->user->is_verified ?? false,
            ] : null,
            'assigned_admin' => $report->assignedAdmin ? ['id' => $report->assignedAdmin->id, 'name' => $report->assignedAdmin->name] : null,
            'merged_reports' => $mergedList,
            'activities' => $report->activities->map(function ($a) {
                return [
                    'id' => $a->id,
                    'type' => $a->type,
                    'content' => $a->content,
                    'created_at' => $a->created_at->diffForHumans(),
                    'user' => ['name' => $a->user ? $a->user->name : 'System'],
                ];
            }),
        ];
    }

    private function categoryConfig($category)
    {
        $configs = [
            'Roads' => ['label' => 'ROADS & INFRASTRUCTURE', 'color' => 'bg-amber-100 text-amber-800'],
            'Water' => ['label' => 'WATER & SANITATION', 'color' => 'bg-blue-100 text-blue-800'],
            'Electricity' => ['label' => 'ELECTRICITY', 'color' => 'bg-yellow-100 text-yellow-800'],
            'Garbage' => ['label' => 'WASTE MANAGEMENT', 'color' => 'bg-emerald-100 text-emerald-800'],
            'Drainage' => ['label' => 'DRAINAGE', 'color' => 'bg-cyan-100 text-cyan-800'],
            'Parks' => ['label' => 'PARKS & RECREATION', 'color' => 'bg-green-100 text-green-800'],
            'Traffic' => ['label' => 'TRAFFIC', 'color' => 'bg-orange-100 text-orange-800'],
            'Public Safety' => ['label' => 'PUBLIC SAFETY', 'color' => 'bg-red-100 text-red-800'],
            'Other' => ['label' => 'OTHER', 'color' => 'bg-gray-100 text-gray-800'],
        ];
        return $configs[$category] ?? ['label' => strtoupper($category), 'color' => 'bg-gray-100 text-gray-800'];
    }
}
