<?php 
$title = "Courses | Portfolio"; 

// Array of gradient classes for colorful covers
$gradientClasses = ['bg-gradient-blue', 'bg-gradient-purple', 'bg-gradient-green', 'bg-gradient-orange', 'bg-gradient-purple', 'bg-gradient-yellow'];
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
            <h1>Courses</h1>
            <p>Learn new skills with comprehensive video courses</p>
        </div>

        <div class="grid-3">
            @if(empty($courses))
                <div class="empty-state" style="grid-column: 1 / -1;">
                    <p>No published courses found.</p>
                </div>
            @else
                @foreach($courses as $index => $course)
                    <?php 
                        $gradientClass = $gradientClasses[$index % count($gradientClasses)];
                        $coverMedia = $course->media()->wherePivot('role', 'course_cover')->first();
                    ?>
                    <a href="{{ url('/' . $portfolioUsername . '/courses/' . $course->id) }}" class="card">
                        @if($coverMedia)
                            <div class="card-cover">
                                <img src="{{ $coverMedia->file_url }}" alt="{{ $course->title }} Cover" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                            </div>
                        @else
                            <div class="card-cover {!! $gradientClass !!}">
                            </div>
                        @endif
                        <div class="card-body">

                            <h2 class="card-title">{{ $course->title }}</h2>
                            <p class="card-desc">
                                <?php 
                                $desc = strip_tags($course->description); 
                                echo htmlspecialchars(strlen($desc) > 120 ? substr($desc, 0, 117) . '...' : $desc); 
                                ?>
                            </p>
                            <div class="card-footer">
                                <div class="card-footer-item">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                                    </svg>
                                    <span>{!! isset($lectureCounts[$course->id]) ? $lectureCounts[$course->id] : 0 !!} lectures</span>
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
