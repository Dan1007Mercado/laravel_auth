<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    // Show registration form
    public function show()
    {
        return view('register');
    }

    // Handle form submission
    public function submit(Request $request)
    {
        // Validate form data
        $validated = $request->validate([
            'name' => 'required|string|min:2|max:50',
            'email' => 'required|email|max:100',
            'password' => 'required|min:6|confirmed',
            'age' => 'required|integer|min:18|max:100',
            'bio' => 'nullable|string|max:500'
        ]);

        // Pass data to success view
        return view('success', [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'age' => $validated['age'],
            'bio' => $validated['bio'] ?? 'Not provided'
        ]);
    }
}