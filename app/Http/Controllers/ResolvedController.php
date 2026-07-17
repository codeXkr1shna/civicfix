<?php

namespace App\Http\Controllers;

use App\Models\ResolvedComplaint;

class ResolvedController extends Controller
{
    public function index()
    {
        $complaints = ResolvedComplaint::with('creator')->latest()->get();
        return view('frontend.resolved', compact('complaints'));
    }
}
