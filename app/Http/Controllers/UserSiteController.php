<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserSiteController extends Controller
{
    private function getUser($username) {
        $user = User::where('username', $username)->where('user_status', true)->firstOrFail();
        return $user;
    }

    public function index($username)
    {
        $user = $this->getUser($username);
        return view('custom.guest.LandingPage.index', ['portfolioUsername' => $username, 'user' => $user, 'profile' => $user->profile]);
    }

    public function projectsIndex($username)
    {
        $user = $this->getUser($username);
        $projects = $user->projects()->where('project_status', 1)->get();
        return view('custom.guest.Projects.index', ['portfolioUsername' => $username, 'user' => $user, 'profile' => $user->profile, 'projects' => $projects]);
    }

    public function projectShow($username, $project)
    {
        $user = $this->getUser($username);
        $project = $user->projects()->where('id', $project)->firstOrFail();
        return view('custom.guest.Projects.show', ['portfolioUsername' => $username, 'user' => $user, 'profile' => $user->profile, 'project' => $project]);
    }
    
    public function blogsIndex($username)
    {
        $user = $this->getUser($username);
        $blogs = $user->blogs;
        return view('custom.guest.Blog.index', ['portfolioUsername' => $username, 'user' => $user, 'profile' => $user->profile, 'blogs' => $blogs]);
    }

    public function blogShow($username, $blog)
    {
        $user = $this->getUser($username);
        $blog = $user->blogs()->where('id', $blog)->firstOrFail();
        $posts = $blog->posts()->where('publish_state', 'published')->where('post_status', 1)->get();
        return view('custom.guest.Blog.show', ['portfolioUsername' => $username, 'user' => $user, 'profile' => $user->profile, 'blog' => $blog, 'posts' => $posts]);
    }

    public function postShow($username, $post)
    {
        $user = $this->getUser($username);
        $post = \App\Models\Post::where('id', $post)->whereHas('blog', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })->firstOrFail();
        $mentionedProjects = $post->mentionedProjects()->where('project_status', 1)->get();
        return view('custom.guest.Blog.Posts.show', ['portfolioUsername' => $username, 'user' => $user, 'profile' => $user->profile, 'post' => $post, 'blog' => $post->blog, 'mentionedProjects' => $mentionedProjects]);
    }

    public function coursesIndex($username)
    {
        $user = $this->getUser($username);
        $courses = $user->courses;
        return view('custom.guest.Courses.index', ['portfolioUsername' => $username, 'user' => $user, 'profile' => $user->profile, 'courses' => $courses]);
    }

    public function courseShow($username, $course)
    {
        $user = $this->getUser($username);
        $course = $user->courses()->where('id', $course)->firstOrFail();
        $lectures = $course->lectures()->where('lecture_status', 1)->orderBy('order_index')->get();
        return view('custom.guest.Courses.show', ['portfolioUsername' => $username, 'user' => $user, 'profile' => $user->profile, 'course' => $course, 'lectures' => $lectures]);
    }

    public function lecturesIndex($username)
    {
        // Typically not accessed directly without a course, but redirecting to courses
        return redirect()->route('portfolio.courses', $username);
    }

    public function lectureShow($username, $lecture)
    {
        $user = $this->getUser($username);
        $lecture = \App\Models\Lecture::where('id', $lecture)->whereHas('course', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })->firstOrFail();
        return view('custom.guest.Courses.Lectures.show', ['portfolioUsername' => $username, 'user' => $user, 'profile' => $user->profile, 'lecture' => $lecture, 'course' => $lecture->course]);
    }

    public function certificationsIndex($username)
    {
        $user = $this->getUser($username);
        $certifications = $user->certifications;
        return view('custom.guest.Certifications.index', ['portfolioUsername' => $username, 'user' => $user, 'profile' => $user->profile, 'certifications' => $certifications]);
    }

    public function certificationShow($username, $certification)
    {
        $user = $this->getUser($username);
        $certification = $user->certifications()->where('id', $certification)->firstOrFail();
        return view('custom.guest.Certifications.show', ['portfolioUsername' => $username, 'user' => $user, 'profile' => $user->profile, 'certification' => $certification]);
    }
}