<?php
$title = $blog->title . " | Blog";

$blogCover = $blog->media()->wherePivot('role', 'blog_cover')->first();
$blogCovers = $blogCover ? [$blogCover] : [];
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
        <a href="{{ url('/' . $portfolioUsername . '/blogs') }}" class="back-link">&larr;
            Back to Blogs</a>

        @if(!empty($blogCovers))
            @if(count($blogCovers) > 1)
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
                <div class="post-slider-container" style="margin: 2rem 0; position: relative; border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-md); background: var(--color-surface); border: 1px solid var(--color-border);">
                    <div style="position: relative;">
                        <button class="slider-btn" style="left: 1rem;" onclick="this.nextElementSibling.scrollBy({left: -this.nextElementSibling.offsetWidth, behavior: 'smooth'})">&#10094;</button>
                        
                        <div class="slider-wrapper-hidden-scroll" style="display: flex; overflow-x: auto; scroll-snap-type: x mandatory; scroll-behavior: smooth; background: #0f172a;">
                            @foreach($blogCovers as $cover)
                                <div class="slider-slide" style="flex: 0 0 100%; scroll-snap-align: start; min-width: 100%; display: flex; justify-content: center; align-items: center; padding: 0;">
                                    <img src="{{ $cover->file_url }}" alt="{{ $blog->title }}" style="width: 100%; height: auto; max-height: 400px; object-fit: cover; display: block;">
                                </div>
                            @endforeach
                        </div>
                        
                        <button class="slider-btn" style="right: 1rem;" onclick="this.previousElementSibling.scrollBy({left: this.previousElementSibling.offsetWidth, behavior: 'smooth'})">&#10095;</button>
                    </div>
                    <div class="slider-nav" style="display: flex; justify-content: center; gap: 0.75rem; padding: 1rem; border-top: 1px solid var(--color-border);">
                        @foreach($blogCovers as $index => $cover)
                            <button onclick="this.parentElement.previousElementSibling.children[1].children[{!! $index !!}].scrollIntoView({behavior: 'smooth', block: 'nearest'})" style="width: 10px; height: 10px; border-radius: 50%; border: none; background: #cbd5e1; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='var(--color-primary)'" onmouseout="this.style.background='#cbd5e1'"></button>
                        @endforeach
                    </div>
                </div>
            @else
                <div style="margin: 2rem 0; border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-md);">
                    <img src="{{ $blogCovers[0]->file_url }}" alt="{{ $blog->title }}" style="width: 100%; height: auto; max-height: 400px; object-fit: cover; display: block;">
                </div>
            @endif
        @endif

        <header class="hero-header">
            <h1 class="hero-title">{{ $blog->title }}</h1>
            <div style="font-size: 1.125rem; color: var(--color-text-muted); line-height: 1.6; margin-top: 1rem;">
                {!! $blog->description !!}
            </div>
        </header>

        <div style="display: flex; flex-direction: column; gap: 1.5rem; margin-bottom: 4rem;">
            @if(empty($posts))
                <div class="empty-state">
                    <p>No published posts found in this blog.</p>
                </div>
            @else
                @foreach($posts as $post)
                    <a href="{{ url('/' . $portfolioUsername . '/posts/' . $post->id) }}"
                        style="text-decoration: none; color: inherit; display: block; border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 2rem; background: var(--color-surface); transition: box-shadow 0.2s, transform 0.2s;"
                        onmouseover="this.style.boxShadow='var(--shadow-md)'; this.style.transform='translateY(-2px)';"
                        onmouseout="this.style.boxShadow='var(--shadow-sm)'; this.style.transform='none';">
                        <h2 style="font-size: 1.5rem; font-weight: 700; color: var(--color-text-main); margin-bottom: 0.75rem;">
                            {{ $post->title }}
                        </h2>
                        <div
                            style="color: var(--color-text-muted); line-height: 1.6; margin-bottom: 1.5rem; font-size: 1.05rem;">
                            <?php
                            $content = strip_tags($post->content);
                            echo htmlspecialchars(strlen($content) > 200 ? substr($content, 0, 197) . '...' : $content);
                            ?>
                        </div>
                        <div
                            style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--color-border); padding-top: 1.25rem; font-size: 0.9rem;">
                            <span style="color: var(--color-text-muted); display: flex; align-items: center; gap: 0.5rem;">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                                    style="width: 1rem; height: 1rem;">
                                    <path fill-rule="evenodd"
                                        d="M5.75 2a.75.75 0 01.75.75V4h7V2.75a.75.75 0 011.5 0V4h.25A2.75 2.75 0 0118 6.75v8.5A2.75 2.75 0 0115.25 18H4.75A2.75 2.75 0 012 15.25v-8.5A2.75 2.75 0 014.75 4H5V2.75A.75.75 0 015.75 2zM4.75 5.5c-.69 0-1.25.56-1.25 1.25v.25h13V6.75c0-.69-.56-1.25-1.25-1.25H4.75z"
                                        clip-rule="evenodd" />
                                </svg>
                                {{ date('M j, Y', strtotime($post->created_at)) }}
                            </span>
                            <span
                                style="color: var(--color-primary); font-weight: 600; display: flex; align-items: center; gap: 0.25rem;">
                                Read Article &rarr;
                            </span>
                        </div>
                    </a>
                @endforeach
            @endif
        </div>
    </main>

    @include('custom.partials._footer')
</body>

</html>
