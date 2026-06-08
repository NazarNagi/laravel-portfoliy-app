<?php
$title = "Certifications | Portfolio";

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
            <h1>Certifications</h1>
            <p>Professional certifications and achievements</p>
        </div>

        <div class="grid-2">
            @if(empty($certifications))
                <div class="empty-state" style="grid-column: 1 / -1;">
                    <p>No active certifications found.</p>
                </div>
            @else
                @foreach($certifications as $cert)
                    <a href="{{ url('/' . $portfolioUsername . '/certifications/' . $cert->id) }}"
                        style="text-decoration: none; color: inherit; display: block;">
                        <div class="cert-card">
                            <div class="cert-icon-wrapper">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                    stroke="currentColor" style="width: 24px; height: 24px;">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 0 0 7.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 0 0 2.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 0 1 2.916.52 6.003 6.003 0 0 1-5.395 4.972m0 0a6.726 6.726 0 0 1-2.749 1.35m0 0a6.772 6.772 0 0 1-3.044 0" />
                                </svg>
                            </div>
                            <div class="cert-content">
                                <h2 class="cert-title">{{ $cert->name }}</h2>
                                <div class="cert-org">{{ $cert->issuing_organization }}</div>
                                <div class="cert-meta">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                                        </svg>
                                        {{ $cert->issue_date ? date('F Y', strtotime($cert->issue_date)) : 'N/A' }}
                                    </div>
                                </div>

                                <div>
                                    <span class="verify-link" style="color: var(--color-primary); font-weight: 500;">
                                        View Details &rarr;
                                    </span>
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
