<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BackendSettingsController extends Controller
{
    public function store(Request $request)
    {

        $request->validate([
            'site_name' => 'required|string|max:255',
            'site_email' => 'required|email|max:255',
            'site_phone' => 'required|string|max:20',
            'site_address' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Handle the logo upload if a file is provided
        $logo_name = null;
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $path = 'uploads/logo/'; // Specify the path where you want to store the logo
            $logo_name = time().rand(1,10000). $file->getClientOriginalName();
            $file->move(public_path($path), $logo_name);
        }
           

        // Store the settings in the database or configuration file
        \App\Utils\Options::set('site_name', $request->site_name);
        \App\Utils\Options::set('site_email', $request->site_email);
        \App\Utils\Options::set('site_phone', $request->site_phone);
        \App\Utils\Options::set('site_address', $request->site_address);
        \App\Utils\Options::set('logo', $logo_name);
        return redirect()->back()->with('success', 'Settings updated successfully.');
    }
}
