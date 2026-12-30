@props(['title'])

@pushOnce('styles', 'webaru-about-breadcrumb')
    <style>
        .aru-about-trail {
            position: relative;
            z-index: 3;
            color: #10182d;
            font-size: .875rem;
            line-height: 1.5;
            text-align: left;
        }
        .aru-about-trail ol {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .25rem .65rem;
            min-height: 40px;
            padding-block: .5rem;
            list-style: none;
        }
        .aru-about-trail li, .aru-about-trail a {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
        }
        .aru-about-trail a { color: inherit; text-decoration: none; }
        .aru-about-trail a:is(:hover, :focus-visible) { color: #920d20; text-decoration: underline; }
        .aru-about-trail [aria-current] { font-weight: 700; color: #920d20; }
        .aru-about-trail [aria-hidden] { color: #10182d; font-weight: 400; }
        @media (min-width: 768px) {
            .aru-about-trail { margin-bottom: -40px; }
        }
        @media (max-width: 480px) {
            .aru-about-trail ol { column-gap: .45rem; }
            .aru-about-trail li { gap: .4rem; }
        }
    </style>
@endPushOnce

<nav class="aru-about-trail" aria-label="เส้นทางการนำทาง">
    <ol class="webaru-container lg:max-[1100px]:px-3">
        <li>
            <a href="{{ route('2026.home') }}">
                <svg width="16" height="16" aria-hidden="true" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" stroke-linecap="round">
                    <path d="M2 11 12 2l10 9M5 9v12h5v-7h4v7h5V9" />
                </svg>
                หน้าแรก
            </a>
        </li>
        <li><span aria-hidden="true">›</span>เกี่ยวกับมหาวิทยาลัย</li>
        <li aria-current="page"><span aria-hidden="true">›</span>{{ $title }}</li>
    </ol>
</nav>
