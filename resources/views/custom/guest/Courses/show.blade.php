<?php 
$title = $course->title . " | Course"; 
$courseCover = $course->media()->wherePivot('role', 'course_cover')->first();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    @vite(['resources/css/fonts.css'])
    <link rel="stylesheet" href="{!! asset('assets/portfolio-theme.css') !!}">
</head>

<body>
    @include('custom.partials._navbar')

    <main class="container-reading">
        <a href="{{ url('/' . $portfolioUsername . '/courses') }}" class="back-link">&larr;
            Back to Courses</a>

        <header class="hero-header">
            <h1 class="hero-title">{{ $course->title }}</h1>
            <div class="hero-meta">
                <span><strong>Status:</strong> {{ ucfirst($course->status) }}</span>
            </div>
        </header>

        <div class="content-body">
            @if(!empty($courseCover))
                <div style="margin-bottom: 2rem; border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-sm); border: 1px solid var(--color-border);">
                    <img src="{{ $courseCover->file_url }}" alt="{{ $course->title }} Cover" style="width: 100%; height: auto; max-height: 400px; object-fit: cover; display: block;">
                </div>
            @endif

            <div style="margin-bottom: 3rem;">
                {!! $course->description !!}
            </div>

            <h2 style="margin-bottom: 1.5rem; font-size: 1.5rem;">Course Content</h2>
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                @if(empty($lectures))
                    <div class="empty-state">
                        <p>No lectures available for this course yet.</p>
                    </div>
                @else
                    @foreach($lectures as $lecture)
                        @if($lecture->lecture_status == 1)
                            <a href="{{ url('/' . $portfolioUsername . '/lectures/' . $lecture->id) }}"
                                style="text-decoration: none; color: inherit; display: block; border: 1px solid var(--color-border); border-radius: var(--radius-md); padding: 1.5rem; transition: box-shadow 0.2s, transform 0.2s; background: var(--color-surface);"
                                onmouseover="this.style.boxShadow='var(--shadow-md)'; this.style.transform='translateY(-2px)';"
                                onmouseout="this.style.boxShadow='none'; this.style.transform='none';">
                                <h3
                                    style="margin: 0 0 0.5rem 0; font-size: 1.125rem; font-weight: 600; display: flex; align-items: center; gap: 0.75rem;">
                                    <span
                                        style="background: var(--color-bg); padding: 0.25rem 0.5rem; border-radius: var(--radius-sm); font-size: 0.8rem; color: var(--color-text-muted); font-weight: 600;">Lecture
                                        {{ $lecture->order_index }}</span>
                                    {{ $lecture->title }}
                                </h3>
                                <div style="font-size: 0.95rem; color: var(--color-text-muted); margin-bottom: 1rem;">
                                    <?php
                                    $content = strip_tags($lecture->content);
                                    echo htmlspecialchars(strlen($content) > 100 ? substr($content, 0, 97) . '...' : $content);
                                    ?>
                                </div>
                            </a>
                        @endif
                    @endforeach
                @endif
            </div>
        </div>
    </main>

    @include('custom.partials._footer')
</body>

</html>
