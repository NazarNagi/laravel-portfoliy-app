<?php
$title = $certification->name . " | Certification";
$certificateMedia = $certification->media()->wherePivot('role', 'certificate_file')->first();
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
        <a href="{{ url('/' . $portfolioUsername . '/certifications') }}"
            class="back-link">&larr; Back to Certifications</a>

        <div
            style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-lg); padding: 3rem 2rem; text-align: center; margin-bottom: 4rem; box-shadow: var(--shadow-sm);">
            @if(!empty($certificateMedia))
                <div
                    style="margin-bottom: 3rem; border-radius: var(--radius-md); overflow: hidden; box-shadow: var(--shadow-sm); border: 1px solid var(--color-border);">
                    @if($certificateMedia->media_type === 'image')
                        <img src="{{ $certificateMedia->file_url }}"
                            alt="Certificate" style="max-width: 100%; height: auto; display: block; margin: 0 auto;">
                    @else
                        <iframe src="{{ $certificateMedia->file_url }}"
                            width="100%" height="600px" style="border: none;"></iframe>
                    @endif
                </div>
            @endif
            <h1 style="font-size: 2rem; font-weight: 700; color: var(--color-text-main); margin-bottom: 0.5rem;">
                {{ $certification->name }}
            </h1>
            <div style="font-size: 1.1rem; color: var(--color-primary); font-weight: 500; margin-bottom: 2.5rem;">
                {{ $certification->issuing_organization }}
            </div>



            <div
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; text-align: left; margin-bottom: 3rem; background: var(--color-bg); padding: 2rem; border-radius: var(--radius-md);">
                <div>
                    <div
                        style="color: var(--color-text-muted); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem;">
                        Issue Date</div>
                    <div style="font-weight: 500; color: var(--color-text-main);">
                        {!! $certification->issue_date ? htmlspecialchars(date('F j, Y', strtotime($certification->issue_date))) : 'N/A' !!}
                    </div>
                </div>
                <div>
                    <div
                        style="color: var(--color-text-muted); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem;">
                        Expiration Date</div>
                    <div style="font-weight: 500; color: var(--color-text-main);">
                        {!! $certification->expiration_date ? htmlspecialchars(date('F j, Y', strtotime($certification->expiration_date))) : 'Does not expire' !!}
                    </div>
                </div>
                <div>
                    <div
                        style="color: var(--color-text-muted); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem;">
                        Status</div>
                    <div style="font-weight: 500; color: var(--color-text-main);">
                        {!! $certification->certification_status == 1 ? '<span style="color: #10b981;">Active</span>' : '<span style="color: #ef4444;">Inactive</span>' !!}
                    </div>
                </div>
            </div>

            @if($certification->cert_url)
                <a href="{{ $certification->cert_url }}" target="_blank"
                    class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                        style="width: 1.25rem; height: 1.25rem; margin-right: 0.5rem;">
                        <path fill-rule="evenodd"
                            d="M4.25 5.5a.75.75 0 00-.75.75v8.5c0 .414.336.75.75.75h8.5a.75.75 0 00.75-.75v-4a.75.75 0 011.5 0v4A2.25 2.25 0 0112.75 17h-8.5A2.25 2.25 0 012 14.75v-8.5A2.25 2.25 0 014.25 4h5a.75.75 0 010 1.5h-5z"
                            clip-rule="evenodd" />
                        <path fill-rule="evenodd"
                            d="M6.194 12.753a.75.75 0 001.06.053L16.5 4.44v2.81a.75.75 0 001.5 0v-4.5a.75.75 0 00-.75-.75h-4.5a.75.75 0 000 1.5h2.553l-9.056 8.194a.75.75 0 00-.053 1.06z"
                            clip-rule="evenodd" />
                    </svg>
                    Verify Credential Online
                </a>
            @endif
        </div>
    </main>

    @include('custom.partials._footer')
</body>

</html>
