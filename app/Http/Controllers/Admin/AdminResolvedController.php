<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ResolvedComplaint;
use Illuminate\Http\Request;

class AdminResolvedController extends Controller
{
    public function index()
    {
        $complaints = ResolvedComplaint::with('creator')->latest()->get();
        return view('backend.resolved.index', compact('complaints'));
    }

    public function create()
    {
        return view('backend.resolved.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'ward' => 'required|string|max:100',
            'department' => 'required|string|max:100',
            'category' => 'required|string|max:100',
            'location' => 'required|string|max:255',
            'resolved_on' => 'required|date',
            'resolution_time' => 'required|string|max:50',
            'before_image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'after_image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'description' => 'required|string',
            'reported_by' => 'required|string|max:255',
            'reported_on' => 'required|date',
            'action_taken' => 'nullable|string',
            'note' => 'nullable|string',
        ]);

        $data = $request->except(['before_image', 'after_image']);

        $data['before_image'] = $this->uploadImage($request->file('before_image'), 'before');
        $data['after_image'] = $this->uploadImage($request->file('after_image'), 'after');
        $data['created_by'] = auth()->id();

        ResolvedComplaint::create($data);

        return redirect()->route('admin.resolved.index')
            ->with('success', 'Resolved complaint published successfully.');
    }

    private function uploadImage($file, string $prefix): string
    {
        $name = $prefix . '_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/resolved'), $name);
        return 'uploads/resolved/' . $name;
    }
}
