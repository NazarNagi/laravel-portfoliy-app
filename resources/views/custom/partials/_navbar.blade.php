<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = auth()->check();
$isOwnPortfolio = false;
if ($isLoggedIn && isset($_GET['url'])) {
    $parts = explode('/', trim($_GET['url'], '/'));
    if (!empty($parts) && auth()->user()->username === $parts[0]) {
        $isOwnPortfolio = true;
    }
} elseif ($isLoggedIn && isset($_GET['username']) && auth()->user()->username === explode('/', $_GET['username'])[0]) {
    $isOwnPortfolio = true;
}

$isSystemLanding = \Illuminate\Support\Facades\Route::currentRouteName() === 'landing';

// Helper to determine active user's URL for linking back to their portfolio
$portfolioBaseUrl = url('/');
$portfolioUsername = '';

if (isset($_GET['url'])) {
    $parts = explode('/', trim($_GET['url'], '/'));
    if (!empty($parts)) {
        $portfolioUsername = $parts[0];
    }
} elseif (isset($_GET['username'])) {
    $parts = explode('/', trim($_GET['username'], '/'));
    if (!empty($parts)) {
        $portfolioUsername = $parts[0];
    }
} elseif (isset($user) && is_object($user) && method_exists($user, 'getUsername')) {
    $portfolioUsername = $user->getUsername();
} elseif (auth()->check()) {
    $portfolioUsername = auth()->user()->username;
}

if (!empty($portfolioUsername)) {
    $portfolioBaseUrl = url('/' . $portfolioUsername);
}

global $navbarLogo;
if (!$isSystemLanding && empty($navbarLogo) && !empty($portfolioUsername)) {
    $userNav = \App\Models\User::where('username', $portfolioUsername)->first();
    if ($userNav) {
        $profileNav = $userNav->profile;
        if ($profileNav) {
            $navbarLogo = $profileNav->media()->wherePivot('role', 'navbar_logo')->first();
        }
    }
}
?>

@if($isSystemLanding)
    <nav class="home-nav">
        <a href="{{ url('/') }}" class="logo">Portfolify</a>
        <button class="mobile-menu-toggle" aria-label="Toggle menu">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="24" height="24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
        </button>
        <div class="nav-links">
            <a href="#home">Home</a>
            <a href="#features">Features</a>
            <a href="#about">About Us</a>
            <a href="#contact">Contact</a>
        </div>
        <div class="nav-actions">
            @if(!$isLoggedIn)
                <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Sign Up</a>
            @else
                <a href="{{ route('dashboard') }}" class="btn btn-primary">Dashboard</a>
            @endif
        </div>
    </nav>
@else
    <nav class="site-nav">
        <?php
        // Detect current section from ?url=username/subPage (portfolio routes)
        $currentSection = '';
        if (isset($_GET['url'])) {
            $urlSegments = explode('/', trim($_GET['url'], '/'));
            $currentSection = $urlSegments[1] ?? ''; // e.g. 'blogs', 'projects', etc.
        } elseif (isset($_GET['action'])) {
            // Fallback for legacy ?action= routes
            $currentSection = $_GET['action'];
        }

        $isHomeActive = ($currentSection === '');

        // Try to get username for initials
        $displayName = !empty($portfolioUsername) ? ucfirst($portfolioUsername) : "John Doe";
        $initials = "JD";
        if (!empty($portfolioUsername)) {
            $parts = explode(' ', trim($displayName));
            if (count($parts) > 1) {
                $initials = strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1));
            } else {
                $initials = strtoupper(substr($displayName, 0, 2));
            }
        }
        ?>
        <a href="{{ $portfolioBaseUrl }}" class="nav-brand">
            @if(isset($navbarLogo) && $navbarLogo)
                <img src="{{ $navbarLogo->file_url }}" alt="{{ $displayName }} Logo" style="height: 32px; width: auto; object-fit: contain; margin-right: 8px;">
            @else
                <div class="nav-brand-icon">{{ $initials }}</div>
            @endif
            {{ $displayName }}
        </a>
        <button class="mobile-menu-toggle" aria-label="Toggle menu">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="24" height="24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
        </button>
        <div class="nav-links">
            <a href="{{ $portfolioBaseUrl }}" class="nav-link {!! $isHomeActive ? 'active' : '' !!}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                </svg>
                Home
            </a>
            @if($isHomeActive)
                <a href="#about" class="nav-link">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                    About
                </a>
            @else
                <a href="{{ $portfolioBaseUrl }}#about" class="nav-link">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                    About
                </a>
            @endif
            <a href="{{ url('/' . $portfolioUsername . '/blogs') }}"
                class="nav-link {!! $currentSection === 'blogs' ? 'active' : '' !!}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                </svg>
                Blog
            </a>
            <a href="{{ url('/' . $portfolioUsername . '/projects') }}"
                class="nav-link {!! $currentSection === 'projects' ? 'active' : '' !!}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z" />
                </svg>
                Projects
            </a>
            <a href="{{ url('/' . $portfolioUsername . '/courses') }}"
                class="nav-link {!! $currentSection === 'courses' ? 'active' : '' !!}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                </svg>
                Courses
            </a>
            <a href="{{ url('/' . $portfolioUsername . '/certifications') }}"
                class="nav-link {!! $currentSection === 'certifications' ? 'active' : '' !!}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 0 0 7.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 0 0 2.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 0 1 2.916.52 6.003 6.003 0 0 1-5.395 4.972m0 0a6.726 6.726 0 0 1-2.749 1.35m0 0a6.772 6.772 0 0 1-3.044 0" />
                </svg>
                Certifications
            </a>
            @if($isHomeActive)
                <a href="#github" class="nav-link">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M14.25 9.75L16.5 12l-2.25 2.25m-4.5 0L7.5 12l2.25-2.25M6 20.25h12A2.25 2.25 0 0020.25 18V6A2.25 2.25 0 0018 3.75H6A2.25 2.25 0 003.75 6v12A2.25 2.25 0 006 20.25z" />
                    </svg>
                    GitHub
                </a>
                <a href="#contact" class="nav-link">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.909A2.25 2.25 0 0 1 2.25 6.993V6.75m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.909A2.25 2.25 0 0 1 2.25 6.993V6.75" />
                    </svg>
                    Contact
                </a>
            @else
                <a href="{{ $portfolioBaseUrl }}#github" class="nav-link">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M14.25 9.75L16.5 12l-2.25 2.25m-4.5 0L7.5 12l2.25-2.25M6 20.25h12A2.25 2.25 0 0020.25 18V6A2.25 2.25 0 0018 3.75H6A2.25 2.25 0 003.75 6v12A2.25 2.25 0 006 20.25z" />
                    </svg>
                    GitHub
                </a>
                <a href="{{ $portfolioBaseUrl }}#contact" class="nav-link">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.909A2.25 2.25 0 0 1 2.25 6.993V6.75m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.909A2.25 2.25 0 0 1 2.25 6.993V6.75" />
                    </svg>
                    Contact
                </a>
            @endif
        </div>
        <div class="nav-actions">
            @if($isLoggedIn)
                <a href="{{ route('dashboard') }}" class="nav-link">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 0 1 1.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.56.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.893.149c-.425.07-.765.383-.93.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 0 1-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.397.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 0 1-.12-1.45l.527-.737c.25-.35.273-.806.108-1.204-.165-.397-.505-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.107-1.204l-.527-.738a1.125 1.125 0 0 1 .12-1.45l.773-.773a1.125 1.125 0 0 1 1.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                    Dashboard
                </a>

            @endif
        </div>
    </nav>
@endif

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleButtons = document.querySelectorAll('.mobile-menu-toggle');
        toggleButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const nav = this.closest('nav');
                nav.classList.toggle('mobile-menu-active');
            });
        });

        const navLinks = document.querySelectorAll('.nav-links a, .nav-actions a');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                const nav = this.closest('nav');
                if (nav && nav.classList.contains('mobile-menu-active')) {
                    nav.classList.remove('mobile-menu-active');
                }
            });
        });
    });
</script>
