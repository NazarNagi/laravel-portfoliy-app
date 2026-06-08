<?php
$title = $post->title . " | Blog";

$featuredMedia = $post->media()->wherePivot('role', 'featured_media')->first();
$inlineImages = $post->media()->wherePivot('role', 'inline_images')->get();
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
        <header class="hero-header" style="margin-top: 4rem;">
            <a href="{{ url('/' . $portfolioUsername . '/blogs/' . $blog->id) }}"
                class="back-link" style="margin-top: 0;">&larr; Back to
                {{ $blog->title }}</a>
            <h1 class="hero-title" style="margin-top: 1rem;">{{ $post->title }}</h1>
            <div class="hero-meta">
                <span><strong>Published:</strong>
                    {{ date('F j, Y', strtotime($post->created_at)) }}</span>
            </div>
        </header>

        @if(!empty($featuredMedia))
            <div style="margin: 2rem 0; border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-md);">
                <img src="{{ $featuredMedia->file_url }}" alt="Featured Image" style="width: 100%; height: auto; max-height: 500px; object-fit: cover; display: block;">
            </div>
        @endif

        <article class="content-body">
            {!! $post->content !!}
        </article>

        @if(!empty($inlineImages))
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
                <h3 style="padding: 1rem 1.5rem; margin: 0; border-bottom: 1px solid var(--color-border); color: var(--color-text-main); font-size: 1.25rem;">Media Gallery</h3>
                
                <div style="position: relative;">
                    @if(count($inlineImages) > 1)
                        <button class="slider-btn" style="left: 1rem;" onclick="this.nextElementSibling.scrollBy({left: -this.nextElementSibling.offsetWidth, behavior: 'smooth'})">&#10094;</button>
                    @endif
                    
                    <div class="slider-wrapper-hidden-scroll" style="display: flex; overflow-x: auto; scroll-snap-type: x mandatory; scroll-behavior: smooth; background: #0f172a;">
                        @foreach($inlineImages as $img)
                            <div class="slider-slide" style="flex: 0 0 100%; scroll-snap-align: start; min-width: 100%; display: flex; justify-content: center; align-items: center; padding: 2rem;">
                                <img src="{{ $img->file_url }}" style="max-width: 100%; height: auto; max-height: 600px; object-fit: contain; box-shadow: var(--shadow-sm); border-radius: 4px;">
                            </div>
                        @endforeach
                    </div>
                    
                    @if(count($inlineImages) > 1)
                        <button class="slider-btn" style="right: 1rem;" onclick="this.previousElementSibling.scrollBy({left: this.previousElementSibling.offsetWidth, behavior: 'smooth'})">&#10095;</button>
                    @endif
                </div>

                @if(count($inlineImages) > 1)
                    <div class="slider-nav" style="display: flex; justify-content: center; gap: 0.75rem; padding: 1rem; border-top: 1px solid var(--color-border);">
                        @foreach($inlineImages as $index => $img)
                            <button onclick="this.parentElement.previousElementSibling.children[1].children[{!! $index !!}].scrollIntoView({behavior: 'smooth', block: 'nearest'})" style="width: 10px; height: 10px; border-radius: 50%; border: none; background: #cbd5e1; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='var(--color-primary)'" onmouseout="this.style.background='#cbd5e1'"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if(!empty($mentionedProjects))
            <div style="margin-top: 3rem; padding-top: 2rem; border-top: 1px solid var(--color-border);">
                <h3 style="font-size: 1.5rem; color: var(--color-text-main); margin-bottom: 1.5rem;">Mentioned Projects</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 1.5rem;">
                    @foreach($mentionedProjects as $project)
                        <a href="{{ url('/' . $portfolioUsername . '/projects/' . $project->id) }}" style="text-decoration: none; color: inherit; display: block; border: 1px solid var(--color-border); border-radius: var(--radius-md); padding: 1.25rem; transition: transform 0.2s, box-shadow 0.2s; background: var(--color-surface);" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='var(--shadow-md)';" onmouseout="this.style.transform='none'; this.style.boxShadow='none';">
                            <h4 style="margin: 0 0 0.5rem 0; font-size: 1.1rem; color: var(--color-primary);">{{ $project->name }}</h4>
                            <p style="margin: 0; font-size: 0.9rem; color: var(--color-text-muted); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">{{ strip_tags($project->description ?? '') }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </main>

    @include('custom.partials._footer')
</body>

</html>
