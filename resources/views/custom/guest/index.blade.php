<?php
// System Landing Page
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = auth()->check();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professional Portfolio Platform</title>
    <link rel="stylesheet" href="{!! asset('assets/home.css') !!}">
</head>

<body>
    <!-- CUSTOM HOMEPAGE NAVBAR -->
    @include('custom.partials._navbar')

    <!-- HERO SECTION -->
    <section class="hero" id="home">
        <div class="container">
            <h1>Build Your Professional Identity</h1>
            <p>The all-in-one platform for professionals to showcase projects, write insightful blogs, manage educational courses, and display verified certifications.</p>
            @if(!$isLoggedIn)
                <a href="{{ route('register') }}" class="btn btn-primary" style="font-size: 1.1rem; padding: 14px 28px;">Start Building for Free</a>
            @else
                <a href="{{ route('dashboard') }}" class="btn btn-primary" style="font-size: 1.1rem; padding: 14px 28px;">Go to Dashboard</a>
            @endif
        </div>
    </section>

    <!-- FEATURES SECTION -->
    <section id="features">
        <div class="container">
            <h2 class="section-title">Everything You Need</h2>
            <p class="section-subtitle">A comprehensive suite of tools designed specifically for creators, developers, and educators to highlight their work.</p>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">💻</div>
                    <h3 class="feature-title">Project Portfolios</h3>
                    <p class="feature-desc">Upload detailed case studies of your software, design, or business projects. Include live demonstration links, GitHub repository URLs, and photo galleries to prove your expertise.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">✍️</div>
                    <h3 class="feature-title">Technical Blogging</h3>
                    <p class="feature-desc">Share your knowledge with an integrated blog platform. Write tutorials, industry insights, and thought leadership articles to build an audience and establish credibility in your field.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">🎓</div>
                    <h3 class="feature-title">Course Management</h3>
                    <p class="feature-desc">Go beyond traditional portfolios. Create structured online courses and upload educational lectures (with video and text support) to teach others what you know best.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🏆</div>
                    <h3 class="feature-title">Certifications & Credentials</h3>
                    <p class="feature-desc">Digitize your hard-earned achievements. Upload your certificates, badges, and professional licenses with verifiable issuer details and expiration dates.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT SECTION -->
    <section class="about-section" id="about">
        <div class="container">
            <h2 class="section-title">About Portfolify</h2>
            <p class="section-subtitle">Why we built this platform</p>
            
            <div class="about-content">
                <p>We created this system because modern professionals need more than just a static PDF resume. In today's digital landscape, you need a dynamic, centralized hub to display the full scope of your abilities.</p>
                <p>Whether you're a software engineer pushing code to open source, an educator structuring learning modules, or a designer compiling visual case studies, this platform provides the exact infrastructure you need to host your work beautifully and efficiently.</p>
                <p>No coding required, no complex hosting setups—just a clean, intuitive dashboard that translates your career milestones into a professional online presence.</p>
            </div>
        </div>
    </section>

    <!-- CONTACT SECTION -->
    <section id="contact">
        <div class="container">
            <h2 class="section-title">Get in Touch</h2>
            <p class="section-subtitle">Have questions about the platform? Reach out to our team.</p>
            
            <form class="contact-form">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" class="form-control" placeholder="John Doe" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" class="form-control" placeholder="john@example.com" required>
                </div>
                
                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" rows="5" class="form-control" placeholder="How can we help you?" required></textarea>
                </div>
                
                <button type="button" class="btn btn-primary" onclick="alert('Thank you for reaching out. We will get back to you shortly.');">Send Message</button>
            </form>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <p>&copy; {!! date('Y') !!} Professional Portfolio Platform. All rights reserved.</p>
    </footer>
</body>
</html>
