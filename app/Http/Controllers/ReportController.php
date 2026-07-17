<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use App\Report;

class ReportController extends Controller
{
    public function store(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'category' => 'required|string',
                'location_name' => 'required|string|max:255',
                'latitude' => 'nullable|numeric',
                'longitude' => 'nullable|numeric',
                'images' => 'nullable|array|max:10',
                'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => collect($e->errors())->first()[0] ?? 'Validation failed.',
            ], 422);
        }

        $data = $request->only([
            'title', 'description', 'category',
            'location_name', 'latitude', 'longitude',
        ]);
        $data['user_id'] = auth()->id();
        $data['status'] = 'pending';

        if ($request->hasFile('images')) {
            $paths = [];
            foreach ($request->file('images') as $file) {
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/reports'), $filename);
                $paths[] = 'uploads/reports/' . $filename;
            }
            $data['image'] = $paths;
        }

        $report = Report::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Report submitted successfully.',
            'report' => $this->formatReport($report),
        ]);
    }

    public function myComplaints()
    {
        $reports = Report::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($report) {
                return $this->formatReport($report);
            });

        return response()->json($reports);
    }

    public function overview()
    {
        $reports = Report::with('user')
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($report) {
                return $this->formatReport($report);
            });

        return response()->json($reports);
    }

    public function show($id)
    {
        $report = Report::with('user')->findOrFail($id);
        return response()->json($this->formatReport($report));
    }

    public function stats()
    {
        $userId = auth()->id();
        $all = Report::count();
        $pending = Report::where('status', 'pending')->count();
        $inProgress = Report::where('status', 'in_progress')->count();
        $resolved = Report::where('status', 'resolved')->count();

        return response()->json([
            'total' => $all,
            'pending' => $pending,
            'in_progress' => $inProgress,
            'resolved' => $resolved,
            'my_total' => Report::where('user_id', $userId)->count(),
            'my_resolved' => Report::where('user_id', $userId)->where('status', 'resolved')->count(),
        ]);
    }

    private function formatReport($report)
    {
        $statusColors = [
            'pending' => 'bg-red-100 text-red-800',
            'in_progress' => 'bg-amber-100 text-amber-800',
            'resolved' => 'bg-green-100 text-green-800',
        ];
        $statusLabels = [
            'pending' => 'Pending',
            'in_progress' => 'In Progress',
            'resolved' => 'Resolved',
        ];
        $categoryIcons = [
            'Roads' => 'signpost', 'Water' => 'water_drop', 'Electricity' => 'bolt',
            'Garbage' => 'delete', 'Drainage' => 'water', 'Parks' => 'park',
            'Traffic' => 'traffic', 'Public Safety' => 'security', 'Other' => 'more_horiz',
        ];
        $categoryColors = [
            'Roads' => 'bg-amber-100 text-amber-700', 'Water' => 'bg-blue-100 text-blue-700',
            'Electricity' => 'bg-red-100 text-red-700', 'Garbage' => 'bg-green-100 text-green-700',
            'Drainage' => 'bg-purple-100 text-purple-700', 'Parks' => 'bg-emerald-100 text-emerald-700',
            'Traffic' => 'bg-orange-100 text-orange-700', 'Public Safety' => 'bg-rose-100 text-rose-700',
            'Other' => 'bg-gray-100 text-gray-700',
        ];

        $images = is_array($report->image) ? $report->image : [];
        $imageUrls = array_map(function ($path) {
            return asset($path);
        }, $images);

        return [
            'id' => $report->id,
            'complaint_id' => 'CF-' . str_pad($report->id, 4, '0', STR_PAD_LEFT),
            'title' => $report->title,
            'description' => $report->description,
            'category' => $report->category,
            'location_name' => $report->location_name,
            'latitude' => $report->latitude,
            'longitude' => $report->longitude,
            'images' => $imageUrls,
            'status' => $report->status,
            'status_label' => $statusLabels[$report->status] ?? $report->status,
            'status_class' => $statusColors[$report->status] ?? 'bg-gray-100 text-gray-800',
            'category_icon' => $categoryIcons[$report->category] ?? 'more_horiz',
            'category_color' => $categoryColors[$report->category] ?? 'bg-gray-100 text-gray-700',
            'created_at' => $report->created_at->format('Y-m-d'),
            'created_at_human' => $report->created_at->format('M d, Y'),
        ];
    }
}
