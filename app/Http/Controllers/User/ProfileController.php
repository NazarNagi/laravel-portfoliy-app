<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Profile;
use Illuminate\Support\Facades\Auth;
use App\Traits\HandlesMediaUploads;

class ProfileController extends Controller
{
    use HandlesMediaUploads;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'about_info' => 'nullable|string',
            'contact_email' => 'required|email|max:255',
            'github_username' => 'nullable|string|max:255',
            'profile_photo' => 'nullable|image|max:10240', // Max 10MB
            'navbar_logo' => 'nullable|image|max:10240',
        ]);

        $profile = Profile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'title' => $data['title'],
                'about_info' => $data['about_info'],
                'contact_email' => $data['contact_email'],
                'github_username' => $data['github_username'],
            ]
        );

        if ($request->hasFile('profile_photo')) {
            $this->replaceMedia($profile, $request->file('profile_photo'), 'profile_photo');
        }

        if ($request->hasFile('navbar_logo')) {
            $this->replaceMedia($profile, $request->file('navbar_logo'), 'navbar_logo');
        }

        return redirect()->route('dashboard', ['page' => 'profile'])->with('success', 'Profile updated successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
