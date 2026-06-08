<?php $title = "Lectures | Portfolio"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
</head>
<body>
    @include('custom.partials._navbar')

    <main class="container--narrow">
        <div class="page-header">
            <h1>All Lectures</h1>
            <p>A global index of every lecture available across my courses.</p>
        </div>

        <div class="lecture-cards-list">
            @if(empty($lectures))
                <div class="empty-state">
                    <p>No active lectures found.</p>
                </div>
            @else
                @foreach($lectures as $lecture)
                    <a href="{{ url('/' . $portfolioUsername . '/lectures/' . $lecture->id) }}" class="lecture-card">
                        <div class="lecture-card__course">Course ID #{{ $lecture->id }}</div>
                        <h2 class="lecture-card__title">
                            Lecture {{ $lecture->order_index }}: 
                            {{ $lecture->title }}
                        </h2>
                        <div class="lecture-card__excerpt">
                            <?php 
                            $content = strip_tags($lecture->content);
                            echo htmlspecialchars(strlen($content) > 120 ? substr($content, 0, 117) . '...' : $content); 
                            ?>
                        </div>
                        <div class="lecture-card__meta">
                            <span>Added: {{ date('M j, Y', strtotime($lecture->created_at)) }}</span>
                            @if($lecture->video_url)
                                <span class="lecture-card__video-badge">▶ Video Available</span>
                            @endif
                        </div>
                    </a>
                @endforeach
            @endif
        </div>
    </main>

    @include('custom.partials._footer')
</body>
</html>
