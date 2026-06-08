<?php
$pageTitle = htmlspecialchars($project->name) . " | Project";

$projectCover = $project->media()->wherePivot('role', 'main_cover')->first();
$projectGallery = $project->media()->wherePivot('role', 'gallery')->get();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{!! $pageTitle !!}</title>
    @vite(['resources/css/fonts.css'])
    <link rel="stylesheet" href="{!! asset('assets/portfolio-theme.css') !!}">
</head>

<body>
    <!-- NAVBAR -->
    @include('custom.partials._navbar')

    <!-- PROJECT CONTENT -->
    <main class="container-reading">
        <a href="{{ url('/' . $portfolioUsername . '/projects') }}"
            class="back-link">&larr; Back to Projects</a>

        <header class="hero-header">
            <h1 class="hero-title">
                {{ $project->name }}
            </h1>

            <div class="hero-meta">
                @if($project->start_date)
                    <span><strong>Started:</strong>
                        {{ date('M Y', strtotime($project->start_date)) }}</span>
                @endif
                @if($project->end_date)
                    <span><strong>Ended:</strong>
                        {{ date('M Y', strtotime($project->end_date)) }}</span>
                @elseif($project->start_date)
                    <span><strong>Ended:</strong> Ongoing</span>
                @endif
                <span><strong>Status:</strong> {!! $project->project_status ? 'Active' : 'Draft' !!}</span>
            </div>
        </header>

        <div class="content-body">
            @if(!empty($projectCover))
                <div style="margin: 2rem 0; border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-md);">
                    <img src="{{ $projectCover->file_url }}" alt="{{ $project->name }}" style="width: 100%; height: auto; max-height: 400px; object-fit: cover; display: block;">
                </div>
            @endif

            <div>
                {!! $project->description ?? 'No description provided.' !!}
            </div>
            
            @if(!empty($projectGallery))
                <style>
                    .slider-wrapper-hidden-scroll::-webkit-scrollbar { display: none; }
                    .slider-wrapper-hidden-scroll { -ms-overflow-style: none; scrollbar-width: none; }
                    .slider-btn {
                        position: absolute; top: 50%; transform: translateY(-50%); z-index: 10; 
                        background: rgba(255,255,255,0.8); color: #333; border: 1px solid #ccc; 
                        border-radius: 50%; width: 40px; height: 40px; cursor: pointer; 
                        display: flex; align-items: center; justify-content: center; font-size: 1.25rem;
                        box-shadow: 0 2px 4px rgba(0,0,0,0.1); transition: background 0.2s;
                    }
                    .slider-btn:hover { background: #fff; }
                </style>
                <div class="post-slider-container" style="margin-top: 3rem; position: relative; border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-md); background: var(--color-surface); border: 1px solid var(--color-border);">
                    <h3 style="padding: 1rem 1.5rem; margin: 0; border-bottom: 1px solid var(--color-border); color: var(--color-text-main); font-size: 1.25rem;">Project Gallery</h3>
                    
                    <div style="position: relative;">
                        @if(count($projectGallery) > 1)
                            <button class="slider-btn" style="left: 1rem;" onclick="this.nextElementSibling.scrollBy({left: -this.nextElementSibling.offsetWidth, behavior: 'smooth'})">&#10094;</button>
                        @endif
                        
                        <div class="slider-wrapper-hidden-scroll" style="display: flex; overflow-x: auto; scroll-snap-type: x mandatory; scroll-behavior: smooth; background: #0f172a;">
                            @foreach($projectGallery as $img)
                                <div class="slider-slide" style="flex: 0 0 100%; scroll-snap-align: start; min-width: 100%; display: flex; justify-content: center; align-items: center; padding: 2rem;">
                                    <img src="{{ $img->file_url }}" style="max-width: 100%; height: auto; max-height: 600px; object-fit: contain; box-shadow: var(--shadow-sm); border-radius: 4px;">
                                </div>
                            @endforeach
                        </div>
                        
                        @if(count($projectGallery) > 1)
                            <button class="slider-btn" style="right: 1rem;" onclick="this.previousElementSibling.scrollBy({left: this.previousElementSibling.offsetWidth, behavior: 'smooth'})">&#10095;</button>
                        @endif
                    </div>

                    @if(count($projectGallery) > 1)
                        <div class="slider-nav" style="display: flex; justify-content: center; gap: 0.75rem; padding: 1rem; border-top: 1px solid var(--color-border);">
                            @foreach($projectGallery as $index => $img)
                                <button onclick="this.parentElement.previousElementSibling.children[1].children[{!! $index !!}].scrollIntoView({behavior: 'smooth', block: 'nearest'})" style="width: 10px; height: 10px; border-radius: 50%; border: none; background: #cbd5e1; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='var(--color-primary)'" onmouseout="this.style.background='#cbd5e1'"></button>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif

            @if($project->live_url || $project->repository_url)
                <div style="display: flex; gap: 1rem; margin-top: 2.5rem;">
                    @if($project->live_url)
                        <a href="{{ $project->live_url }}" target="_blank" rel="noopener noreferrer"
                            class="btn btn-primary">
                            View Live Project
                        </a>
                    @endif
                    @if($project->repository_url)
                        <a href="{{ $project->repository_url }}" target="_blank"
                            rel="noopener noreferrer" class="btn btn-outline">
                            Source Code
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </main>

    <!-- FOOTER -->
    @include('custom.partials._footer')
</body>

</html>
