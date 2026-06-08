<?php
// Data is now provided directly by the DashboardController.
// Variables available: $userId, $page, $title, $projects, $certifications
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ htmlspecialchars($title) }} - Admin</title>
    <link rel="stylesheet" href="{{ asset('assets/admin.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .dataTables_wrapper { margin-top: 20px; }
        .dataTables_wrapper .dataTables_paginate .paginate_button { padding: 0.2em 0.8em; margin-left: 2px; }
    </style>
</head>

<body>

    <!-- Sidebar Layout -->
    <div class="sidebar-overlay"></div>
    <aside>
        <div class="logo">Admin Panel</div>
        <a href="{{ route('dashboard', ['page' => 'dashboard']) }}" class="{{ $page === 'dashboard' ? 'active' : '' }}">Dashboard
            Overview</a>
        <a href="{{ route('dashboard', ['page' => 'profile']) }}" class="{{ $page === 'profile' ? 'active' : '' }}">Profile Settings</a>
        <a href="{{ route('dashboard', ['page' => 'projects']) }}" class="{{ $page === 'projects' ? 'active' : '' }}">Projects</a>
        <a href="{{ route('dashboard', ['page' => 'certifications']) }}"
            class="{{ $page === 'certifications' ? 'active' : '' }}">Certifications</a>
        <a href="{{ route('dashboard', ['page' => 'blogs']) }}" class="{{ $page === 'blogs' ? 'active' : '' }}">Blogs & Posts</a>
        <a href="{{ route('dashboard', ['page' => 'courses']) }}" class="{{ $page === 'courses' ? 'active' : '' }}">Courses &
            Lectures</a>
        <a href="{{ route('dashboard', ['page' => 'media']) }}" class="{{ $page === 'media' ? 'active' : '' }}">Media Library</a>
        <a href="{{ route('dashboard', ['page' => 'messages']) }}" class="{{ $page === 'messages' ? 'active' : '' }}">Contact Messages</a>
    </aside>

    <!-- Main Content Area -->
    <main>
        <div class="header">
            <button class="sidebar-toggle" aria-label="Toggle Sidebar">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="24" height="24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
            </button>
            <!-- Dynamic Title based on the active tab -->
            <h1>{{ htmlspecialchars($title) }}</h1>
            <div class="top-nav">
                <a href="{{ route('portfolio.index', ['username' => auth()->user()->username]) }}" target="_blank">View Live Site</a>
                <form action="{{ route('logout') }}" method="POST" style="display:inline-block; margin: 0;">
            @csrf

                    <button type="submit" class="logout"
                        style="border:none; cursor:pointer; font-size:16px;">Logout</button>
                </form>
            </div>
        </div>

                @if(isset($_GET['success']))
            <div
                style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
                {{ htmlspecialchars($_GET['success']) }}
            </div>
        @endif

        @if(isset($_GET['error']))
            <div
                style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
                {{ htmlspecialchars($_GET['error']) }}
            </div>
        @endif

        @if($page === 'dashboard')
            @include('custom.user.OwnerView.dashboard_overview')

        @elseif($page === 'profile')
            <?php
            // Load current profile photo once for use in both sidebar and form
            $dashProfilePhoto = null;
            if ($profile) {
                // Fetch media from Eloquent
                $dashProfilePhoto = $profile->media()->wherePivot('role', 'profile_photo')->first();
            }
            ?>
            <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                <!-- Profile Summary -->
                <div
                    style="flex: 1; min-width: 250px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-align: center;">
                    @if($dashProfilePhoto)
                        <img src="{{ htmlspecialchars($dashProfilePhoto->file_url) }}"
                             alt="Profile Photo"
                             style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; margin: 0 auto 20px; display: block; border: 3px solid #007BFF; box-shadow: 0 4px 12px rgba(0,123,255,0.2);">
                    @else
                        <div
                            style="width: 100px; height: 100px; background: #007BFF; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.5em; font-weight: bold; margin: 0 auto 20px;">
                            {{ strtoupper(substr(auth()->check() ? auth()->user()->username : 'U', 0, 1)) }}
                        </div>
                    @endif
                    <h2 style="margin: 0 0 10px 0;">{{ htmlspecialchars(auth()->check() ? auth()->user()->username : 'Admin') }}</h2>
                    <p style="color: #6c757d; margin: 0 0 20px 0;">System Administrator</p>
                    <span class="status status-active" style="padding: 8px 15px;">Account Active</span>
                </div>

                <!-- Update Forms -->
                <div style="flex: 2; min-width: 250px; display: flex; flex-direction: column; gap: 20px;">
                    <!-- Portfolio Profile Info -->
                    <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); box-sizing: border-box; max-width: 100%; overflow: hidden;">
                        <h3 style="margin-top: 0; border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 20px;">
                            Portfolio Profile Settings</h3>
                        <form action="{{ route('user.profile.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

                            <div style="margin-bottom: 20px;">
                                <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #333;">Professional Title</label>
                                <input type="text" name="title" value="{{ $profile ? htmlspecialchars($profile->title ?? '') : '' }}"
                                    placeholder="e.g. Senior Web Developer"
                                    style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;" required>
                            </div>
                            <div style="margin-bottom: 20px;">
                                <?php
                                $editorName = 'about_info';
                                $editorLabel = 'About Me';
                                $initialContent = $profile ? $profile->about_info : '';
                                ?>
@include('custom.partials._wysiwyg_editor')
<?php
                                ?>
                            </div>
                            <div style="margin-bottom: 25px;">
                                <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #333;">Public Contact Email</label>
                                <input type="email" name="contact_email" value="{{ $profile ? htmlspecialchars($profile->contact_email ?? '') : '' }}"
                                    placeholder="e.g. hello@example.com"
                                    style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;" required>
                            </div>
                            <div style="margin-bottom: 25px;">
                                <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #333;">GitHub Username</label>
                                <input type="text" name="github_username" value="{{ $profile ? htmlspecialchars($profile->github_username ?? '') : '' }}"
                                    placeholder="e.g. torvalds"
                                    style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
                                <small style="color: #6c757d;">Your GitHub handle, used to link repositories on your landing page.</small>
                            </div>
                            <div style="margin-bottom: 25px;">
                                <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #333;">Profile Photo</label>
                                @if($dashProfilePhoto)
                                    <div style="margin-bottom: 12px; display: flex; align-items: center; gap: 15px;">
                                        <img src="{{ htmlspecialchars($dashProfilePhoto->file_url) }}" alt="Current Profile Photo"
                                            style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 3px solid #007BFF;">
                                                                                <span style="color: #6c757d; font-size: 0.9rem;">Current photo — upload a new one to replace it.</span>
                                    </div>
                                @endif
                                <input type="file" name="profile_photo" accept="image/*"
                                    style="width: 100%; padding: 10px; border: 1px dashed #ccc; border-radius: 4px; box-sizing: border-box;">
                                <small style="color: #6c757d;">Accepted: JPG, PNG, GIF, WebP. Max 10 MB.</small>
                            </div>
                            <div style="margin-bottom: 25px;">
                                <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #333;">Navbar Logo</label>
                                <?php
                                $dashNavbarLogo = null;
                                if ($profile) {
                                    // Media will be fetched via Eloquent once fully verified.
                                    $dashNavbarLogo = $profile->media()->wherePivot('role', 'navbar_logo')->first();
                                }
                                ?>
                                @if($dashNavbarLogo)
                                    <div style="margin-bottom: 12px; display: flex; align-items: center; gap: 15px;">
                                        <img src="{{ htmlspecialchars($dashNavbarLogo->file_url) }}" alt="Current Navbar Logo"
                                            style="max-width: 150px; max-height: 80px; object-fit: contain; border: 1px solid #ccc; background: #f9f9f9; padding: 5px;">
                                        <span style="color: #6c757d; font-size: 0.9rem;">Current logo — upload a new one to replace it.</span>
                                    </div>
                                @endif
                                <input type="file" name="navbar_logo" accept="image/*"
                                    style="width: 100%; padding: 10px; border: 1px dashed #ccc; border-radius: 4px; box-sizing: border-box;">
                                <small style="color: #6c757d;">Accepted: JPG, PNG, GIF, WebP. Max 10 MB.</small>
                            </div>
                            <button type="submit" class="btn btn-primary">Save Profile Info</button>
                        </form>
                    </div>


                    <!-- Update Account Info -->
                    <div
                        style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); box-sizing: border-box; max-width: 100%;">
                        <h3
                            style="margin-top: 0; border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 20px;">
                            Account Settings</h3>
                        <form action="{{ route('profile.update') }}" method="POST">
            @csrf

                            <div style="margin-bottom: 20px;">
                                <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #333;">Username
                                </label>
                                <input type="text" name="username" value="{{ htmlspecialchars(auth()->user()->username) }}"
                                    style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; background-color: #e9ecef; color: #6c757d; cursor: not-allowed;"
                                    readonly>
                            </div>
                            <div style="margin-bottom: 25px;">
                                <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #333;">Email
                                    Address</label>
                                <input type="email" name="email" value="{{ htmlspecialchars(auth()->check() ? auth()->user()->email : '') }}"
                                    placeholder="Enter your email address"
                                    style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;"
                                    required>
                            </div>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </form>
                    </div>

                    <!-- Change Password -->
                    <div
                        style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); box-sizing: border-box; max-width: 100%;">
                        <h3
                            style="margin-top: 0; border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 20px;">
                            Update Password</h3>
                        <form action="{{ route('password.update') }}" method="POST">
            @csrf

                            <div style="margin-bottom: 20px;">
                                <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #333;">Current
                                    Password</label>
                                <input type="password" name="current_password"
                                    style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;"
                                    required>
                            </div>
                            <div style="margin-bottom: 20px;">
                                <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #333;">New
                                    Password</label>
                                <input type="password" name="new_password"
                                    style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;"
                                    required>
                            </div>
                            <div style="margin-bottom: 25px;">
                                <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #333;">Confirm
                                    New Password</label>
                                <input type="password" name="confirm_password"
                                    style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;"
                                    required>
                            </div>
                            <button type="submit" class="btn btn-primary">Update Password</button>
                        </form>
                    </div>
                </div>
            </div>

        @elseif($page === 'projects')
            <div class="section-header">
                <p>Showing all database records for: <strong>Projects</strong></p>
                <a href="{{ route('user.projects.create') }}" class="btn btn-primary">+ Create New Project</a>
            </div>
            <div class="table-responsive">
            <table class="datatable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Project Name</th>
                        <th>Live URL</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @if(count($projects) == 0)
                        <tr>
                            <td colspan="5" style="text-align: center;">No projects found.</td>
                        </tr>
                    @else
                        @foreach($projects as $proj)
                            <tr>
                                <td>{{ htmlspecialchars($proj->id) }}</td>
                                <td>{{ htmlspecialchars($proj->name) }}</td>
                                <td><a href="{{ htmlspecialchars($proj->live_url) }}" target="_blank">Link</a></td>
                                <td>
                                    <span class="status {{ $proj->project_status ? 'status-active' : 'status-draft' }}">
                                        {{ $proj->project_status ? 'Active' : 'Draft' }}
                                    </span>
                                </td>
                                <td>
                                    <!-- Add action buttons here if needed -->
                                    <div style="display: flex; gap: 5px;">
                                        <a href="{{ route('user.projects.show', $proj->id) }}"
                                            class="btn btn-sm btn-view" target="_blank">Live View</a>
                                        <a href="{{ route('user.projects.edit', $proj->id) }}"
                                            class="btn btn-sm btn-edit">Edit</a>
                                        <form action="{{ route('user.projects.destroy', $proj->id) }}" method="POST"
                                            style="margin: 0;"
                                            onsubmit="return confirm('Are you sure you want to delete this project?');">
                                            @csrf
                                            @method('DELETE')<button type="submit" class="btn btn-sm btn-delete"
                                                style="border: none; cursor: pointer;">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
            </div>

        @elseif($page === 'certifications')
            <div class="section-header">
                <p>Showing all database records for: <strong>Certifications</strong></p>
                <a href="{{ route('user.certifications.create') }}" class="btn btn-primary">+ Add New Certification</a>
            </div>
            <div class="table-responsive">
            <table class="datatable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Organization</th>
                        <th>URL</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @if(count($certifications) == 0)
                        <tr>
                            <td colspan="6" style="text-align: center;">No certifications found.</td>
                        </tr>
                    @else
                        @foreach($certifications as $cert)
                            <tr>
                                <td>{{ htmlspecialchars($cert->id) }}</td>
                                <td>{{ htmlspecialchars($cert->name) }}</td>
                                <td>{{ htmlspecialchars($cert->issuing_organization) }}</td>
                                <td>
                                    @if($cert->cert_url)
                                        <a href="{{ htmlspecialchars($cert->cert_url) }}" target="_blank">Link</a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    <span class="status {{ $cert->certification_status ? 'status-active' : 'status-draft' }}">
                                        {{ $cert->certification_status ? 'Active' : 'Draft' }}
                                    </span>
                                </td>
                                <td>
                                    <!-- Add action buttons here if needed -->
                                    <div style="display: flex; gap: 5px;">
                                        <a href="{{ route('user.certifications.show', $cert->id) }}"
                                            class="btn btn-sm btn-view" target="_blank">Live View</a>
                                        <a href="{{ route('user.certifications.edit', $cert->id) }}"
                                            class="btn btn-sm btn-edit">Edit</a>
                                        <form action="{{ route('user.certifications.destroy', $cert->id) }}"
                                            method="POST" style="margin: 0;"
                                            onsubmit="return confirm('Are you sure you want to delete this certification?');">
                                            @csrf
                                            @method('DELETE')<button type="submit" class="btn btn-sm btn-delete"
                                                style="border: none; cursor: pointer;">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
            </div>

        @elseif($page === 'blogs')
            <div class="section-header">
                <p>Showing all database records for: <strong>Blogs & Posts</strong></p>
                <div class="section-actions">
                    <a href="{{ route('user.blogs.create') }}" class="btn"
                        style="background:#e2e6ea; color:#333;">+ Create Blog Feed</a>
                    @if(count($blogs) == 0)
                        <span class="btn btn-primary" style="opacity: 0.5; cursor: not-allowed;"
                            title="You must create a Blog Feed first.">+ Write New Post</span>
                    @else
                        <a href="{{ route('user.posts.create') }}" class="btn btn-primary">+ Write New Post</a>
                    @endif
                </div>
            </div>
            <div class="table-responsive">
            <table class="datatable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @if(count($blogs) == 0)
                        <tr>
                            <td colspan="5" style="text-align: center;">No blogs & posts found.</td>
                        </tr>
                    @else
                        @foreach($blogs as $blog)
                            <tr style="background: #eef2f5;">
                                <td><strong>{{ htmlspecialchars($blog->id) }}</strong></td>
                                <td><strong>{{ htmlspecialchars($blog->title) }}</strong></td>
                                <td><strong>Blog Feed</strong></td>
                                <td>
                                    <span class="status {{ $blog->blog_status ? 'status-active' : 'status-draft' }}">
                                        {{ $blog->blog_status ? 'Active' : 'Disabled' }}
                                    </span>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 5px;">
                                        <a href="{{ route('user.blogs.show', $blog->id) }}"
                                            class="btn btn-sm btn-view" target="_blank">Live View</a>
                                        <a href="{{ route('user.blogs.edit', $blog->id) }}"
                                            class="btn btn-sm btn-edit">Edit</a>
                                        <form action="{{ route('user.blogs.destroy', $blog->id) }}" method="POST"
                                            style="margin: 0;"
                                            onsubmit="return confirm('Are you sure you want to disable this blog?');">
                                            @csrf
                                            @method('DELETE')<button type="submit" class="btn btn-sm btn-delete"
                                                style="border: none; cursor: pointer;">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @if(count($posts[$blog->id]) > 0)
                                @foreach($posts[$blog->id] as $post)
                                    <tr>
                                        <td style="padding-left: 30px;">&#8627; {{ htmlspecialchars($post->id) }}</td>
                                        <td>{{ htmlspecialchars($post->title) }}</td>
                                        <td>Post</td>
                                        <td>
                                            <span
                                                class="status {{ $post->publish_state === 'published' ? 'status-active' : 'status-draft' }}">
                                                {{ ucfirst(htmlspecialchars($post->publish_state)) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div style="display: flex; gap: 5px;">
                                                <a href="{{ route('user.posts.show', $post->id) }}"
                                                    class="btn btn-sm btn-view" target="_blank">Live View</a>
                                                <a href="{{ route('user.posts.edit', $post->id) }}"
                                                    class="btn btn-sm btn-edit">Edit</a>
                                                @if($post->publish_state === 'published')
                                                    <form action="{{ route('user.posts.update', $post->id) }}" method="POST"
                                                        style="margin: 0;">
                                                        <button type="submit" class="btn btn-sm"
                                                            style="background:#6c757d; color:white; border:none; cursor:pointer;">Unpublish</button>
                                                    </form>
                                                @else
                                                    <form action="{{ route('user.posts.update', $post->id) }}" method="POST"
                                                        style="margin: 0;">
                                                        <button type="submit" class="btn btn-sm"
                                                            style="background:#28a745; color:white; border:none; cursor:pointer;">Publish</button>
                                                    </form>
                                                @endif
                                                <form action="{{ route('user.posts.destroy', $post->id) }}" method="POST"
                                                    style="margin: 0;"
                                                    onsubmit="return confirm('Are you sure you want to delete this post?');">
                                            @csrf
                                            @method('DELETE')<button type="submit" class="btn btn-sm btn-delete"
                                                        style="border: none; cursor: pointer;">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        @endforeach
                    @endif
                </tbody>
            </table>
            </div>

        @elseif($page === 'courses')
            <div class="section-header">
                <p>Showing all database records for: <strong>Courses & Lectures</strong></p>
                <div class="section-actions">
                    <a href="{{ route('user.courses.create') }}" class="btn"
                        style="background:#e2e6ea; color:#333;">+ Create Course</a>
                    @if(count($courses) == 0)
                        <span class="btn btn-primary" style="opacity: 0.5; cursor: not-allowed;"
                            title="You must create a Course first.">+ Add New Lecture</span>
                    @else
                        <a href="{{ route('user.lectures.create') }}" class="btn btn-primary">+ Add New Lecture</a>
                    @endif
                </div>
            </div>
            <div class="table-responsive">
            <table class="datatable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @if(count($courses) == 0)
                        <tr>
                            <td colspan="5" style="text-align: center;">No courses & lectures found.</td>
                        </tr>
                    @else
                        @foreach($courses as $course)
                            <tr style="background: #eef2f5;">
                                <td><strong>{{ htmlspecialchars($course->id) }}</strong></td>
                                <td><strong>{{ htmlspecialchars($course->title) }}</strong></td>
                                <td><strong>Course</strong></td>
                                <td>
                                    <span
                                        class="status {{ $course->status === 'published' ? 'status-active' : 'status-draft' }}">
                                        {{ $course->status === 'published' ? 'Active' : 'Disabled' }}
                                    </span>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 5px;">
                                        <a href="{{ route('user.courses.show', $course->id) }}"
                                            class="btn btn-sm btn-view" target="_blank">Live View</a>
                                        <a href="{{ route('user.courses.edit', $course->id) }}"
                                            class="btn btn-sm btn-edit">Edit</a>
                                        <form action="{{ route('user.courses.destroy', $course->id) }}" method="POST"
                                            style="margin: 0;"
                                            onsubmit="return confirm('Are you sure you want to disable this course?');">
                                            @csrf
                                            @method('DELETE')<button type="submit" class="btn btn-sm btn-delete"
                                                style="border: none; cursor: pointer;">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @if(count($lectures[$course->id]) > 0)
                                @foreach($lectures[$course->id] as $lecture)
                                    <tr>
                                        <td style="padding-left: 30px;">&#8627; {{ htmlspecialchars($lecture->id) }}</td>
                                        <td>{{ htmlspecialchars($lecture->title) }}</td>
                                        <td>Lecture (Order: {{ htmlspecialchars($lecture->order_index) }})</td>
                                        <td>
                                            <span
                                                class="status {{ $lecture->lecture_status == 1 ? 'status-active' : 'status-draft' }}">
                                                {{ $lecture->lecture_status == 1 ? 'Active' : 'Hidden' }}
                                            </span>
                                        </td>
                                        <td>
                                            <div style="display: flex; gap: 5px;">
                                                <a href="{{ route('user.lectures.show', $lecture->id) }}"
                                                    class="btn btn-sm btn-view" target="_blank">Live View</a>
                                                <a href="{{ route('user.lectures.edit', $lecture->id) }}"
                                                    class="btn btn-sm btn-edit">Edit</a>
                                                <form action="{{ route('user.lectures.destroy', $lecture->id) }}"
                                                    method="POST" style="margin: 0;"
                                                    onsubmit="return confirm('Are you sure you want to delete this lecture?');">
                                            @csrf
                                            @method('DELETE')<button type="submit" class="btn btn-sm btn-delete"
                                                        style="border: none; cursor: pointer;">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        @endforeach
                    @endif
                </tbody>
            </table>
            </div>

        @elseif($page === 'media')
            <div class="section-header">
                <p>Showing all database records for: <strong>Media</strong></p>
                <a href="{{ route('user.media.create') }}" class="btn btn-primary">+ Upload Media</a>
            </div>
            <div class="table-responsive">
            <table class="datatable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>File Name</th>
                        <th>Type</th>
                        <th>Size</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @if(count($mediaList) == 0)
                        <tr>
                            <td colspan="6" style="text-align: center;">No media files found.</td>
                        </tr>
                    @else
                        @foreach($mediaList as $mediaItem)
                            <tr>
                                <td><strong>{{ htmlspecialchars($mediaItem->id) }}</strong></td>
                                <td>
                                    @if($mediaItem->media_type === 'image')
                                        <img src="{{ htmlspecialchars($mediaItem->file_url) }}"
                                            alt="{{ htmlspecialchars($mediaItem->file_name) }}"
                                            style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px; vertical-align: middle; margin-right: 10px;">
                                    @endif
                                    <a href="{{ htmlspecialchars($mediaItem->file_url) }}" target="_blank"
                                        style="text-decoration: none; color: #007BFF;">
                                        {{ htmlspecialchars($mediaItem->file_name) }}
                                    </a>
                                </td>
                                <td>{{ htmlspecialchars($mediaItem->media_type) }}</td>
                                <td>{{ htmlspecialchars(number_format($mediaItem->file_size_bytes / 1024, 2)) }} KB</td>
                                <td>
                                    <span
                                        class="status {{ $mediaItem->media_status == 1 ? 'status-active' : 'status-draft' }}">
                                        {{ $mediaItem->media_status == 1 ? 'Active' : 'Hidden' }}
                                    </span>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 5px;">
                                        <form action="{{ route('user.media.destroy', $mediaItem->id) }}"
                                            method="POST" style="margin: 0;"
                                            onsubmit="return confirm('Are you sure you want to delete this media file?');">
                                            @csrf
                                            @method('DELETE')<button type="submit" class="btn btn-sm btn-delete"
                                                style="border: none; cursor: pointer;">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
            </div>

        @elseif($page === 'messages')
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <p>Showing all database records for: <strong>Contact Messages</strong></p>
            </div>
            <div class="table-responsive">
            <table class="datatable">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Sender</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @if(count($messages) == 0)
                        <tr>
                            <td colspan="6" style="text-align: center;">No contact messages found.</td>
                        </tr>
                    @else
                        @foreach($messages as $msg)
                            <tr style="{{ !$msg->isRead() ? 'font-weight: bold; background: #f0f8ff;' : '' }}">
                                <td style="white-space: nowrap;">{{ htmlspecialchars(date('M j, Y g:i A', strtotime($msg->created_at))) }}</td>
                                <td>
                                    {{ htmlspecialchars($msg->sender_name) }}<br>
                                    <small style="color: #6c757d; font-weight: normal;">{{ htmlspecialchars($msg->sender_email) }}</small>
                                </td>
                                <td>{{ htmlspecialchars($msg->subject ?: 'No Subject') }}</td>
                                <td style="max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ htmlspecialchars($msg->message) }}">
                                    {{ htmlspecialchars($msg->message) }}
                                </td>
                                <td>
                                    <span class="status {{ $msg->isRead() ? 'status-active' : 'status-draft' }}">
                                        {{ $msg->isRead() ? 'Read' : 'Unread' }}
                                    </span>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 5px;">
                                        @if(!$msg->isRead())
                                            <form action="{{ route('user.messages.update', $msg->id) }}" method="POST" style="margin: 0;">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-sm btn-view" style="border: none; cursor: pointer;">Mark Read</button>
                                            </form>
                                        @endif
                                        <form action="{{ route('user.messages.destroy', $msg->id) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Are you sure you want to delete this message?');">
                                            @csrf
                                            @method('DELETE')<button type="submit" class="btn btn-sm btn-delete" style="border: none; cursor: pointer;">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
            </div>

        @endif

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.querySelector('.sidebar-toggle');
            const sidebar = document.querySelector('aside');
            const overlay = document.querySelector('.sidebar-overlay');

            if (toggleBtn && sidebar && overlay) {
                toggleBtn.addEventListener('click', function() {
                    sidebar.classList.toggle('active');
                    overlay.classList.toggle('active');
                });

                overlay.addEventListener('click', function() {
                    sidebar.classList.remove('active');
                    overlay.classList.remove('active');
                });
            }
        });
    </script>

    <script type="module">
        $(document).ready(function() {
            $('.datatable').DataTable({
                pageLength: 10,
                responsive: true
            });
        });
    </script>

</body>

</html>