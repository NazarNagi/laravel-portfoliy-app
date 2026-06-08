<?php
$title = "Blog | Portfolio";


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    @vite(['resources/css/fonts.css'])
    <link rel="stylesheet" href="{!! asset('assets/portfolio-theme.css') !!}">
    <style>
        .overview-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .icon-blue {
            background: #eff6ff;
            color: #3b82f6;
        }

        .overview-icon svg {
            width: 20px;
            height: 20px;
        }
    </style>
</head>

<body>
    @include('custom.partials._navbar')

    <main class="container">
        <div class="page-header">
            <h1>Blog</h1>
            <p>Thoughts on web development, design, and technology</p>
        </div>

        <div class="list-layout">
            @if(empty($blogs))
                <div class="empty-state">
                    <p>No active blogs found.</p>
                </div>
            @else
                @foreach($blogs as $index => $blog)


                    <a href="{{ url('/' . $portfolioUsername . '/blogs/' . $blog->id) }}"
                        class="card-horizontal">
                        <div style="display: flex; gap: 1rem; align-items: flex-start; width: 100%;">
                            <div class="overview-icon icon-blue" style="flex-shrink: 0;">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z">
                                    </path>
                                </svg>
                            </div>
                            <div style="flex-grow: 1;">
                                <div class="card-horizontal-header">
                                    <div>

                                        <h2 class="card-title">{{ $blog->title }}</h2>
                                        <div class="card-desc">
                                            <?php
                                            $desc = strip_tags($blog->description);
                                            echo htmlspecialchars(strlen($desc) > 150 ? substr($desc, 0, 147) . '...' : $desc);
                                            ?>
                                        </div>
                                    </div>
                                    <div class="card-horizontal-meta">
                                        <div>
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                                            </svg>
                                            April 20, 2026
                                        </div>
                                        <div>
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                            </svg>
                                            5 min read
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            @endif
        </div>
    </main>

    @include('custom.partials._footer')
</body>

</html>
