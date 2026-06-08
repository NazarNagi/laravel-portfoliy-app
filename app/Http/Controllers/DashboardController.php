<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Eager load everything needed for the monolithic dashboard
        $user->load(['projects', 'courses.lectures', 'blogs.posts', 'contactMessages', 'certifications', 'media']);
        
        $projects = $user->projects;
        $courses = $user->courses;
        
        // Group posts by blog_id to match old nested structure: $posts[$blog_id] = [...]
        $posts = [];
        $blogs = $user->blogs;
        foreach ($blogs as $blog) {
            $posts[$blog->id] = $blog->posts;
        }

        // Group lectures by course_id: $lectures[$course_id] = [...]
        $lectures = [];
        foreach ($courses as $course) {
            $lectures[$course->id] = $course->lectures;
        }
        
        $messages = $user->contactMessages;
        $certifications = $user->certifications;
        
        // Media List
        $mediaList = $user->media; 
        
        // Profile
        $profile = $user->profile;

        $page = $request->query('page', 'dashboard');
        
        // Set dynamic title based on page
        $titles = [
            'dashboard' => 'Dashboard Overview',
            'profile' => 'Profile Settings',
            'projects' => 'Projects',
            'certifications' => 'Certifications',
            'blogs' => 'Blogs & Posts',
            'courses' => 'Courses & Lectures',
            'media' => 'Media Library',
            'messages' => 'Contact Messages',
        ];
        $title = $titles[$page] ?? 'Admin Panel';

        return view('custom.user.OwnerView.index', compact(
            'projects', 'courses', 'posts', 'blogs', 'lectures', 'messages', 'certifications', 'mediaList', 'profile', 'page', 'title'
        ));
    }
}
