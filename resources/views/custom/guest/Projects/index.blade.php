<?php
$title = "Projects | Portfolio";
// Array of gradient classes for colorful covers
$gradientClasses = ['bg-gradient-blue', 'bg-gradient-purple', 'bg-gradient-orange', 'bg-gradient-green', 'bg-gradient-purple', 'bg-gradient-dark'];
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

    <main class="container">
        <div class="page-header">
            <h1>Projects</h1>
            <p>Explore my portfolio of web applications and tools</p>
        </div>

        <div class="grid-3">
            @if(empty($projects))
                <div class="empty-state" style="grid-column: 1 / -1;">
                    <p>No published projects found.</p>
                </div>
            @else
                @foreach($projects as $index => $project)
                    <?php
                    // Assign a gradient cyclically based on index
                    $gradientClass = $gradientClasses[$index % count($gradientClasses)];
                    $coverMedia = $project->media()->wherePivot('role', 'main_cover')->first();
                    ?>
                    <a href="{{ url('/' . $portfolioUsername . '/projects/' . $project->id) }}"
                        class="card">
                        @if($coverMedia)
                            <div class="card-cover">
                                <img src="{{ $coverMedia->file_url }}" alt="{{ $project->name }} Cover" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                            </div>
                        @else
                            <div class="card-cover {!! $gradientClass !!}">
                            </div>
                        @endif
                        <div class="card-body">
                            <h2 class="card-title">{{ $project->name }}</h2>
                            <p class="card-desc">
                                <?php
                                $desc = strip_tags($project->description);
                                echo htmlspecialchars(strlen($desc) > 120 ? substr($desc, 0, 117) . '...' : $desc);
                                ?>
                            </p>
                        </div>
                    </a>
                @endforeach
            @endif
        </div>
    </main>

    @include('custom.partials._footer')
</body>

</html>
