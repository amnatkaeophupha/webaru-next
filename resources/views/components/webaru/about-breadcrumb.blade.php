@props(['title'])

@pushOnce('styles', 'webaru-about-breadcrumb')
    <style>
        .aru-about-trail {
            background: #fff;
            color: #59606c;
            font-size: .875rem;
            line-height: 1.5;
            text-align: left;
        }

        .aru-about-trail ol {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .25rem .75rem;
            padding-block: 1rem;
            list-style: none;
        }

        .aru-about-trail li,
        .aru-about-trail a {
            display: inline-flex;
            align-items: center;
            gap: .75rem;
        }

        .aru-about-trail a {
            gap: .5rem;
            color: inherit;
            text-decoration: none;
        }

        .aru-about-trail a:is(:hover, :focus-visible) {
            color: #951629;
            text-decoration: underline;
        }

        .aru-about-trail [aria-current] {
            font-weight: 700;
            color: #951629;
        }

        .aru-about-trail span[aria-hidden] {
            color: #59606c;
            font-weight: 400;
        }

        @media (max-width: 480px) {

            .aru-about-trail ol,
            .aru-about-trail li {
                column-gap: .45rem;
            }
        }
    </style>
@endPushOnce

<nav class="aru-about-trail" aria-label="เส้นทางการนำทาง">
    <ol class="webaru-container">
        <li>
            <a href="{{ route('2026.home') }}">
                <svg width="16" height="16" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.7" stroke-linejoin="round" stroke-linecap="round">
                    <path d="M2 11 12 2l10 9M5 9v12h5v-7h4v7h5V9" />
                </svg>
                หน้าแรก
            </a>
        </li>
        <li><span aria-hidden="true">&gt;</span>เกี่ยวกับมหาวิทยาลัย</li>
        <li aria-current="page"><span aria-hidden="true">&gt;</span>{{ $title }}</li>
    </ol>
</nav>
