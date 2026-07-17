<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        return view('frontend.profile', compact('user'));
    }

    public function updateName(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $user = auth()->user();
        $changed = $user->name !== $request->name;
        $data = ['name' => $request->name];

        if ($changed && $user->is_verified) {
            $data['is_verified'] = false;
            $data['verification_document'] = null;
        }

        $user->update($data);

        $message = 'Name updated successfully.';
        if ($changed && $user->is_verified === false) {
            $message .= ' Your account has been marked unverified. Please upload a new verification document.';
        }

        return back()->with('success', $message);
    }

    public function updateEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255|unique:users,email,' . auth()->id(),
        ]);

        $user = auth()->user();
        $changed = $user->email !== $request->email;
        $data = ['email' => $request->email];

        if ($changed && $user->is_verified) {
            $data['is_verified'] = false;
            $data['verification_document'] = null;
        }

        $user->update($data);

        $message = 'Email updated successfully.';
        if ($changed && $user->is_verified === false) {
            $message .= ' Your account has been marked unverified. Please upload a new verification document.';
        }

        return back()->with('success', $message);
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update(['password' => Hash::make($request->new_password)]);

        return back()->with('success', 'Password changed successfully.');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('home')->with('success', 'Logged out successfully.');
    }
}
