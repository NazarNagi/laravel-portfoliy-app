<?php
// Footer Partial
$isSystemLanding = \Illuminate\Support\Facades\Route::currentRouteName() === 'landing';

// Resolve portfolio username for footer links
$footerUsername = '';
if (isset($_GET['url'])) {
    $footerParts = explode('/', trim($_GET['url'], '/'));
    $footerUsername = $footerParts[0] ?? '';
} elseif (isset($user) && is_object($user) && method_exists($user, 'getUsername')) {
    $footerUsername = $user->getUsername();
} elseif (auth()->check()) {
    $footerUsername = auth()->user()->username;
}
$footerDisplayName = $footerUsername ? ucfirst($footerUsername) : 'Portfolify';
$platformUrl = url('/');
?>
<!-- FOOTER -->
<footer class="site-footer">
    <div class="footer-inner">

        <!-- Top grid: brand + link columns -->
        <div class="footer-top">

            <!-- Brand -->
            <div class="footer-brand">
                <a href="{!! $platformUrl !!}" class="footer-logo">Portfolify</a>
                <p class="footer-tagline">
                    @if($isSystemLanding)
                        Build and share your professional portfolio — showcase projects, certifications and more.
                    @else
                        {{ $footerDisplayName }}'s personal portfolio, powered by Portfolify.
                    @endif
                </p>
                @if(!$isSystemLanding)
                    <a href="{!! $platformUrl !!}" class="footer-back-link">
                        ← Back to Portfolify
                    </a>
                @endif
            </div>

            @if(!$isSystemLanding && !empty($footerUsername))
            <!-- Portfolio quick links -->
            <div class="footer-col">
                <h5 class="footer-col-title">Quick Links</h5>
                <ul class="footer-col-list">
                    <li><a href="{{ url('/' . $footerUsername) }}">Home</a></li>
                    <li><a href="{{ url('/' . $footerUsername . '/blogs') }}">Blog</a></li>
                    <li><a href="{{ url('/' . $footerUsername . '/projects') }}">Projects</a></li>
                    <li><a href="{{ url('/' . $footerUsername . '/courses') }}">Courses</a></li>
                    <li><a href="{{ url('/' . $footerUsername . '/certifications') }}">Certifications</a></li>
                </ul>
            </div>

            <!-- Platform links -->
            <div class="footer-col">
                <h5 class="footer-col-title">Platform</h5>
                <ul class="footer-col-list">
                    <li><a href="{!! $platformUrl !!}">Portfolify Home</a></li>
                    <li><a href="{{ route('login') }}">Login</a></li>
                    <li><a href="{{ route('register') }}">Sign Up</a></li>
                    <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                </ul>
            </div>

            @else
            <!-- System landing links -->
            <div class="footer-col">
                <h5 class="footer-col-title">Platform</h5>
                <ul class="footer-col-list">
                    <li><a href="#features">Features</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#contact">Contact</a></li>
                    <li><a href="{{ route('register') }}">Sign Up Free</a></li>
                    <li><a href="{{ route('login') }}">Login</a></li>
                </ul>
            </div>
            @endif

        </div>

        <!-- Bottom bar -->
        <div class="footer-bottom">
            <span class="footer-copy">&copy; {!! date('Y') !!} {{ $footerDisplayName }}. All rights reserved.</span>
            <span class="footer-made">Made with <span class="footer-heart">♥</span> using Portfolify</span>
        </div>
    </div>
</footer>

<style>
/* ── Site Footer ── */
.site-footer {
    background-color: #0f172a;
    color: #94a3b8;
    padding: 3.5rem 0 0;
    margin-top: 5rem;
    font-family: var(--font-family, 'Inter', sans-serif);
}

.footer-inner {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 1.5rem;
}

/* Top grid */
.footer-top {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr;
    gap: 3rem;
    padding-bottom: 3rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.07);
}

/* Brand */
.footer-brand {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.footer-logo {
    font-size: 1.4rem;
    font-weight: 700;
    color: #ffffff;
    letter-spacing: -0.02em;
    text-decoration: none;
    transition: color 0.2s;
    width: fit-content;
}

.footer-logo:hover {
    color: #818cf8;
}

.footer-tagline {
    font-size: 0.875rem;
    line-height: 1.7;
    color: #64748b;
    max-width: 300px;
    margin: 0;
}

.footer-back-link {
    display: inline-flex;
    align-items: center;
    font-size: 0.82rem;
    font-weight: 500;
    color: #6366f1;
    text-decoration: none;
    margin-top: 0.25rem;
    transition: color 0.2s, letter-spacing 0.2s;
    width: fit-content;
}

.footer-back-link:hover {
    color: #818cf8;
    letter-spacing: 0.01em;
}

/* Link columns */
.footer-col-title {
    font-size: 0.7rem;
    font-weight: 600;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: #e2e8f0;
    margin: 0 0 1rem 0;
}

.footer-col-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 0.6rem;
}

.footer-col-list a {
    font-size: 0.875rem;
    color: #64748b;
    text-decoration: none;
    transition: color 0.15s;
}

.footer-col-list a:hover {
    color: #e2e8f0;
}

/* Bottom bar */
.footer-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.25rem 0;
    font-size: 0.8rem;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.footer-copy,
.footer-made {
    color: #334155;
}

.footer-heart {
    color: #f87171;
}

/* Responsive */
@media (max-width: 768px) {
    .footer-top {
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
    }

    .footer-brand {
        grid-column: 1 / -1;
    }

    .footer-tagline {
        max-width: 100%;
    }
}

@media (max-width: 480px) {
    .footer-top {
        grid-template-columns: 1fr;
    }

    .footer-bottom {
        flex-direction: column;
        text-align: center;
    }
}
</style>
