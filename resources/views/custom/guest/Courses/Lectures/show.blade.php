<?php 
$title = $lecture->title . " | Lecture"; 
$lectureVideo = $lecture->media()->wherePivot('role', 'lecture_video')->first();
$lectureFiles = $lecture->media()->wherePivot('role', 'lecture_files')->get();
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
        <a href="{{ url('/' . $portfolioUsername . '/courses/' . $course->id) }}" class="back-link">&larr; Back to {{ $course->title }}</a>

        <header class="hero-header">
            <div style="color: var(--color-primary); font-weight: 600; font-size: 0.95rem; margin-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 0.05em;">Lecture {{ $lecture->order_index }}</div>
            <h1 class="hero-title">{{ $lecture->title }}</h1>
            <div class="hero-meta">
                <span><strong>Added on:</strong> {{ date('F j, Y', strtotime($lecture->created_at)) }}</span>
            </div>
        </header>

        <div class="content-body">
            @if(!empty($lectureVideo))
                <div style="margin-bottom: 2.5rem; border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-sm); border: 1px solid var(--color-border); background: #000;">
                    <video controls style="width: 100%; max-height: 600px; display: block;">
                        <source src="{{ $lectureVideo->file_url }}">
                        Your browser does not support the video tag.
                    </video>
                </div>
            @endif

            @if(!empty($lectureFiles))
                <div style="margin-bottom: 2.5rem;">
                    <h3 style="font-size: 1.2rem; margin-bottom: 1rem; border-bottom: 2px solid var(--color-border); padding-bottom: 0.5rem;">Supplementary Files</h3>
                    <ul style="list-style: none; padding: 0; display: flex; flex-direction: column; gap: 0.5rem;">
                        @foreach($lectureFiles as $fileMedia)
                            <li>
                                <a href="{{ $fileMedia->file_url }}" target="_blank" style="display: flex; align-items: center; gap: 0.5rem; text-decoration: none; color: var(--color-primary); background: var(--color-surface); padding: 0.75rem 1rem; border: 1px solid var(--color-border); border-radius: var(--radius-md); transition: background 0.2s;">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 1.25rem; height: 1.25rem;">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m.75 12 3 3m0 0 3-3m-3 3v-6m-1.5-9H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                    </svg>
                                    {{ basename($fileMedia->file_name) }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div>
                {!! $lecture->content !!}
            </div>
        </div>
    </main>

    @include('custom.partials._footer')
</body>
</html>
