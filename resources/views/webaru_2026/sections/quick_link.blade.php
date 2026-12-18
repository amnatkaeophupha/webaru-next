@php
    $sectionLabel = $sectionLabel ?? 'QUICK LINKS';
    $sectionTitleAccent = $sectionTitleAccent ?? 'ลิงก์ด่วน';
    $sectionTitleSuffix = $sectionTitleSuffix ?? ' สำหรับคุณ';
    $sectionDescription = $sectionDescription ?? 'บริการและระบบสำคัญที่คุณอาจต้องการใช้งาน';
    $allDirectoryUrl = $allDirectoryUrl ?? '#';

    $featuredLinks = collect($featuredLinks ?? [])->values();
    $quickLinkGroups = collect($quickLinkGroups ?? [])->values();

    $themes = [
        'red' => [
            'text' => 'text-[#B5121B]',
            'soft' => 'bg-[#B5121B]/[0.075]',
            'soft_hover' => 'group-hover:bg-[#B5121B]/[0.12]',
            'border' => 'border-[#B5121B]/20',
            'line' => 'bg-gradient-to-br from-[#C91525] to-[#970E19]',
            'badge' => 'border-[#B5121B]/15 bg-[#B5121B]/[0.055] text-[#B5121B]',
            'button' => 'border-[#B5121B] text-[#B5121B] hover:bg-[#B5121B] hover:text-white',
            'ring' => 'focus-visible:outline-[#B5121B]',
        ],
        'orange' => [
            'text' => 'text-[#E88700]',
            'soft' => 'bg-[#F59E0B]/[0.10]',
            'soft_hover' => 'group-hover:bg-[#F59E0B]/[0.16]',
            'border' => 'border-[#F59E0B]/20',
            'line' => 'bg-gradient-to-br from-[#FF9D16] to-[#E66F00]',
            'badge' => 'border-[#F59E0B]/20 bg-[#FFF7E8] text-[#D87800]',
            'button' => 'border-[#F59E0B] text-[#D87800] hover:bg-[#F59E0B] hover:text-white',
            'ring' => 'focus-visible:outline-[#F59E0B]',
        ],
        'green' => [
            'text' => 'text-[#2E7D32]',
            'soft' => 'bg-[#2E7D32]/[0.08]',
            'soft_hover' => 'group-hover:bg-[#2E7D32]/[0.13]',
            'border' => 'border-[#2E7D32]/20',
            'line' => 'bg-gradient-to-br from-[#4A9B43] to-[#246528]',
            'badge' => 'border-[#2E7D32]/15 bg-[#2E7D32]/[0.055] text-[#2E7D32]',
            'button' => 'border-[#2E7D32] text-[#2E7D32] hover:bg-[#2E7D32] hover:text-white',
            'ring' => 'focus-visible:outline-[#2E7D32]',
        ],
        'purple' => [
            'text' => 'text-[#6948A4]',
            'soft' => 'bg-[#6948A4]/[0.08]',
            'soft_hover' => 'group-hover:bg-[#6948A4]/[0.13]',
            'border' => 'border-[#6948A4]/20',
            'line' => 'bg-gradient-to-br from-[#8464BE] to-[#59388F]',
            'badge' => 'border-[#6948A4]/15 bg-[#6948A4]/[0.055] text-[#6948A4]',
            'button' => 'border-[#6948A4] text-[#6948A4] hover:bg-[#6948A4] hover:text-white',
            'ring' => 'focus-visible:outline-[#6948A4]',
        ],
        'blue' => [
            'text' => 'text-[#245CB5]',
            'soft' => 'bg-[#245CB5]/[0.08]',
            'soft_hover' => 'group-hover:bg-[#245CB5]/[0.13]',
            'border' => 'border-[#245CB5]/20',
            'line' => 'bg-gradient-to-br from-[#3976D5] to-[#174A9B]',
            'badge' => 'border-[#245CB5]/15 bg-[#245CB5]/[0.055] text-[#245CB5]',
            'button' => 'border-[#245CB5] text-[#245CB5] hover:bg-[#245CB5] hover:text-white',
            'ring' => 'focus-visible:outline-[#245CB5]',
        ],
        'gold' => [
            'text' => 'text-[#B7791F]',
            'soft' => 'bg-[#FBB040]/[0.12]',
            'soft_hover' => 'group-hover:bg-[#FBB040]/[0.20]',
            'border' => 'border-[#D69E2E]/20',
            'line' => 'bg-gradient-to-br from-[#E4AF3B] to-[#AD7417]',
            'badge' => 'border-[#D69E2E]/20 bg-[#FBB040]/[0.10] text-[#9A6610]',
            'button' => 'border-[#D69E2E] text-[#9A6610] hover:bg-[#D69E2E] hover:text-white',
            'ring' => 'focus-visible:outline-[#D69E2E]',
        ],
    ];

    $formatVisits = function ($value): string {
        if (is_string($value) && preg_match('/[a-zA-Z]/', $value)) {
            return $value;
        }

        $number = is_numeric($value) ? (float) $value : 0;

        if ($number >= 1000000) {
            return rtrim(rtrim(number_format($number / 1000000, 1), '0'), '.') . 'M';
        }

        if ($number >= 1000) {
            return rtrim(rtrim(number_format($number / 1000, 1), '0'), '.') . 'k';
        }

        return number_format($number, 0);
    };

    $icon = function (string $name, string $class = 'h-7 w-7'): string {
        return match ($name) {
            'knowledge'
                => "<svg class=\"{$class}\" viewBox=\"0 0 64 64\" fill=\"none\" aria-hidden=\"true\"><path d=\"M8 24c8-2 15 0 24 6v25c-9-6-16-8-24-6V24Z\" fill=\"#FFF\" stroke=\"#B5121B\" stroke-width=\"3\" stroke-linejoin=\"round\"/><path d=\"M56 24c-8-2-15 0-24 6v25c9-6 16-8 24-6V24Z\" fill=\"#FFF\" stroke=\"#B5121B\" stroke-width=\"3\" stroke-linejoin=\"round\"/><path d=\"M32 30v25M14 32c5-.5 9 .7 13 3M14 39c5-.5 9 .7 13 3M50 32c-5-.5-9 .7-13 3M50 39c-5-.5-9 .7-13 3\" stroke=\"#E88700\" stroke-width=\"2.4\" stroke-linecap=\"round\"/><path d=\"M26 15a6 6 0 1 1 12 0c0 2.5-1.3 4-3 5.5V24h-6v-3.5c-1.7-1.5-3-3-3-5.5Z\" fill=\"#FFF4DE\" stroke=\"#E88700\" stroke-width=\"2.5\"/><path d=\"M29 28h6M32 4V1M21 8l-3-2M43 8l3-2\" stroke=\"#E88700\" stroke-width=\"2.5\" stroke-linecap=\"round\"/></svg>",
            'assessment'
                => "<svg class=\"{$class}\" viewBox=\"0 0 64 64\" fill=\"none\" aria-hidden=\"true\"><rect x=\"10\" y=\"13\" width=\"43\" height=\"45\" rx=\"5\" fill=\"#FFF\" stroke=\"#B5121B\" stroke-width=\"3\"/><path d=\"M24 13v-2a8 8 0 0 1 16 0v2\" stroke=\"#B5121B\" stroke-width=\"3\"/><rect x=\"21\" y=\"8\" width=\"22\" height=\"10\" rx=\"4\" fill=\"#B5121B\"/><circle cx=\"24\" cy=\"31\" r=\"6\" fill=\"#B5121B\"/><path d=\"M15 46c1-7 4-10 9-10s8 3 9 10H15Z\" fill=\"#B5121B\"/><path d=\"M38 29h9M38 36h7\" stroke=\"#B5121B\" stroke-width=\"2.5\" stroke-linecap=\"round\"/><circle cx=\"50\" cy=\"49\" r=\"11\" fill=\"#E88700\" stroke=\"#FFF\" stroke-width=\"2\"/><path d=\"m44.5 49 3.5 3.5 7-7\" stroke=\"#FFF\" stroke-width=\"3\" stroke-linecap=\"round\" stroke-linejoin=\"round\"/></svg>",
            'mooc'
                => "<svg class=\"{$class}\" viewBox=\"0 0 64 64\" fill=\"none\" aria-hidden=\"true\"><path d=\"m7 14 25-11 25 11-25 11L7 14Z\" fill=\"#B5121B\"/><path d=\"M16 20v10c0 5 7 9 16 9s16-4 16-9V20\" fill=\"#FFF\" stroke=\"#B5121B\" stroke-width=\"3\"/><path d=\"M56 15v14\" stroke=\"#E88700\" stroke-width=\"3\" stroke-linecap=\"round\"/><circle cx=\"56\" cy=\"32\" r=\"3\" fill=\"#E88700\"/><rect x=\"13\" y=\"31\" width=\"38\" height=\"27\" rx=\"4\" fill=\"#FFF\" stroke=\"#B5121B\" stroke-width=\"3\"/><path d=\"m28 39 12 7-12 7V39Z\" fill=\"#E88700\"/><path d=\"M23 62h18\" stroke=\"#B5121B\" stroke-width=\"3\" stroke-linecap=\"round\"/></svg>",
            'legacy120'
                => "<svg class=\"{$class}\" viewBox=\"0 0 64 64\" fill=\"none\" aria-hidden=\"true\"><path d=\"M17 50C8 42 7 27 14 17M47 50c9-8 10-23 3-33\" stroke=\"#E88700\" stroke-width=\"2.5\" stroke-linecap=\"round\"/><path d=\"M14 42 7 39M12 35l-7-5M12 27l-5-7M17 48l-7 1M50 42l7-3M52 35l7-5M52 27l5-7M47 48l7 1\" stroke=\"#E88700\" stroke-width=\"3\" stroke-linecap=\"round\"/><path d=\"M21 18c6-5 16-5 22 0\" stroke=\"#B5121B\" stroke-width=\"2.5\" stroke-linecap=\"round\"/><text x=\"32\" y=\"39\" fill=\"#E88700\" font-family=\"Arial, sans-serif\" font-size=\"21\" font-weight=\"800\" text-anchor=\"middle\">120</text><path d=\"M20 46h24\" stroke=\"#B5121B\" stroke-width=\"2.5\" stroke-linecap=\"round\"/><text x=\"32\" y=\"56\" fill=\"#B5121B\" font-family=\"Arial, sans-serif\" font-size=\"7\" font-weight=\"700\" letter-spacing=\"1\" text-anchor=\"middle\">ARU</text></svg>",
            'powerpoint'
                => "<svg class=\"{$class}\" viewBox=\"0 0 64 64\" fill=\"none\" aria-hidden=\"true\"><path d=\"M15 4h25l12 12v42H15V4Z\" fill=\"#FFF\" stroke=\"#B5121B\" stroke-width=\"3\" stroke-linejoin=\"round\"/><path d=\"M40 4v13h12\" fill=\"#FFF0F1\" stroke=\"#B5121B\" stroke-width=\"3\" stroke-linejoin=\"round\"/><path d=\"M22 25h22M22 32h17M22 39h12\" stroke=\"#E88700\" stroke-width=\"2.5\" stroke-linecap=\"round\"/><rect x=\"33\" y=\"37\" width=\"25\" height=\"22\" rx=\"6\" fill=\"#B5121B\" stroke=\"#FFF\" stroke-width=\"2\"/><path d=\"M41 53V43h5.5a4 4 0 0 1 0 8H41M41 47h5\" stroke=\"#FFF\" stroke-width=\"3\" stroke-linecap=\"round\" stroke-linejoin=\"round\"/></svg>",
            'council' => '<svg class="' .
                $class .
                '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 10h18"/><path d="M5 10v8M9 10v8M15 10v8M19 10v8"/><path d="M2 20h20"/><path d="m12 3 9 5H3l9-5Z"/></svg>',
            'report' => '<svg class="' .
                $class .
                '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 20V9"/><path d="M10 20v-6"/><path d="M15 20V5"/><path d="M20 20v-9"/><path d="M3 20h19"/></svg>',
            'term' => '<svg class="' .
                $class .
                '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="8" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path d="M3 19c.8-3.2 2.7-5 5-5s4.2 1.8 5 5"/><path d="M13 18c.6-2.5 2-4 4-4s3.4 1.5 4 4"/></svg>',
            'open-data' => '<svg class="' .
                $class .
                '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 3h8l4 4v14H7z"/><path d="M15 3v5h5"/><path d="M10 12h6M10 16h6"/><path d="M10 9h.01"/></svg>',
            'pdpa' => '<svg class="' .
                $class .
                '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3 5 6v5c0 4.5 2.9 8.3 7 10 4.1-1.7 7-5.5 7-10V6l-7-3Z"/><path d="M9 11V9a3 3 0 0 1 6 0v2"/><rect x="8" y="11" width="8" height="6" rx="1.5"/></svg>',
            'ita' => '<svg class="' .
                $class .
                '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 18c4-1 7-4.5 8-10 3 1 5.2 3.2 6 6-2.4 4.5-6.8 6.5-12 5"/><path d="M6 19c2-5 5-7.5 10-9"/></svg>',
            'u2t' => '<svg class="' .
                $class .
                '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 18v-7l8-6 8 6v7"/><path d="M9 18v-5h6v5"/><path d="M2 20h20"/></svg>',
            'sdgs' => '<svg class="' .
                $class .
                '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 19c6-.5 10-4.2 12-11 1.7 4.8-.2 9.8-5.5 12"/><path d="M6 18c2.6-4.5 5.7-7.4 10-9"/></svg>',
            'law' => '<svg class="' .
                $class .
                '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v16M7 7h10"/><path d="m5 7-3 6h6L5 7ZM19 7l-3 6h6l-3-6Z"/><path d="M8 20h8"/></svg>',
            'hr' => '<svg class="' .
                $class .
                '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3"/><path d="M5 20c.8-3.5 3.2-5.5 7-5.5s6.2 2 7 5.5"/><path d="M18 5v5M15.5 7.5h5"/></svg>',
            'student-development' => '<svg class="' .
                $class .
                '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 8 9-4 9 4-9 4-9-4Z"/><path d="M7 10v5c0 1.7 2.2 3 5 3s5-1.3 5-3v-5"/><path d="M21 8v6"/></svg>',
            'planning' => '<svg class="' .
                $class .
                '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20V5"/><path d="M20 20H4"/><path d="m7 15 3-3 3 2 4-6"/></svg>',
            'procurement' => '<svg class="' .
                $class .
                '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16v13H4z"/><path d="m4 7 8 5 8-5"/><path d="M8 4h8v3H8z"/></svg>',
            'education-services' => '<svg class="' .
                $class .
                '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H12v17H6.5A2.5 2.5 0 0 0 4 22V5.5Z"/><path d="M20 5.5A2.5 2.5 0 0 0 17.5 3H12v17h5.5A2.5 2.5 0 0 1 20 22V5.5Z"/></svg>',
            'building' => '<svg class="' .
                $class .
                '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 21V5h10v16"/><path d="M14 9h6v12"/><path d="M8 9h2M8 13h2M8 17h2M17 13h1M17 17h1"/><path d="M2 21h20"/></svg>',
            default => '<svg class="' .
                $class .
                '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="8"/><path d="M8 12h8M13 8l4 4-4 4"/></svg>',
        };
    };

    $eyeIcon =
        '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5"/></svg>';
@endphp

<section id="quick-links"
    class="relative isolate overflow-hidden border-y border-aru-border/50 bg-[#FCFCFB] py-10 sm:py-12 lg:py-14"
    aria-labelledby="quick-links-title">

    <div class="pointer-events-none absolute inset-0" aria-hidden="true">
        <div class="absolute -left-28 -top-24 h-72 w-72 rounded-full bg-aru-primary/[0.045] blur-3xl"></div>
        <div class="absolute -right-24 top-0 h-72 w-72 rounded-full bg-aru-gold/[0.08] blur-3xl"></div>
        <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-aru-primary/15 to-transparent">
        </div>
    </div>

    <div class="webaru-container relative">
        {{-- Section header --}}
        <header class="mx-auto max-w-4xl text-center">
            <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#E88700]">
                {{ $sectionLabel }}
            </p>
            <h2 id="quick-links-title" class="mt-2 text-3xl font-black tracking-tight sm:text-4xl lg:text-[42px]">
                <span class="text-[#B5121B]">{{ $sectionTitleAccent }}</span>
                <span class="text-[#20252D]">{{ $sectionTitleSuffix }}</span>
            </h2>
            <p class="mt-2 text-sm font-medium text-aru-muted sm:text-base">
                {{ $sectionDescription }}
            </p>
        </header>

        {{-- Featured links: no numeric labels and no previous/next controls --}}
        @if ($featuredLinks->isNotEmpty())
            <div
                class="mt-7 overflow-hidden rounded-2xl border border-[#E7E8EA] bg-white shadow-[0_8px_24px_rgba(15,23,42,0.05)] sm:mt-10">
                <div class="grid sm:grid-cols-2 lg:grid-cols-5">
                    @foreach ($featuredLinks as $item)
                        @php($theme = $themes[$item['theme'] ?? 'red'] ?? $themes['red'])

                        <a href="{{ $item['url'] ?? '#' }}"
                            @if (!empty($item['new_tab'])) target="_blank"
                    rel="noopener noreferrer" @endif
                            class="group relative flex min-h-[260px] flex-col items-center px-5 py-6 text-center transition duration-300 hover:bg-[#FCFCFC] focus-visible:z-10 focus-visible:outline-2 focus-visible:outline-offset-[-2px] {{ $theme['ring'] }}">

                            @if (!$loop->first)
                                <span aria-hidden="true"
                                    class="pointer-events-none absolute inset-x-6 top-0 h-px bg-[#E7E8EA] {{ $loop->index === 1 ? 'sm:hidden' : 'sm:block' }} lg:hidden">
                                </span>
                            @endif

                            {{-- sm: เส้นแบ่งระหว่าง 2 columns --}}
                            @if ($loop->index % 2 === 1)
                                <span aria-hidden="true"
                                    class="pointer-events-none absolute inset-y-6 left-0 hidden w-px bg-[#E7E8EA] sm:block lg:hidden">
                                </span>
                            @endif

                            {{-- lg: เส้นแบ่งระหว่าง 5 columns --}}
                            @if ($loop->index % 5 !== 0)
                                <span aria-hidden="true"
                                    class="pointer-events-none absolute inset-y-6 left-0 hidden w-px bg-[#E7E8EA] lg:block">
                                </span>
                            @endif

                            <span
                                class="flex h-24 w-24 items-center justify-center rounded-full {{ $theme['soft'] }} {{ $theme['text'] }} transition duration-300 {{ $theme['soft_hover'] }}">
                                {!! $icon($item['key'] ?? 'default', 'h-14 w-14') !!}
                            </span>

                            <h3
                                class="mt-4 flex min-h-[58px] items-center justify-center text-[15px] font-extrabold leading-6 text-[#202126] transition-colors group-hover:text-aru-primary lg:text-base">
                                {{ $item['title'] ?? '' }}
                            </h3>

                            <div class="mt-auto pt-4">
                                <span
                                    class="inline-flex min-h-10 items-center gap-2 rounded-full border px-4 py-2 text-xs font-extrabold {{ $theme['badge'] }}">
                                    {!! $eyeIcon !!}
                                    <span>เข้าชม {{ $formatVisits($item['visits'] ?? 0) }} ครั้ง</span>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Directory groups --}}
        @if ($quickLinkGroups->isNotEmpty())
            <div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-5">
                @foreach ($quickLinkGroups as $group)
                    @php($theme = $themes[$group['theme'] ?? 'red'] ?? $themes['red'])
                    <section
                        class="flex flex-col overflow-hidden rounded-2xl xl:min-h-[430px] border border-black/[0.055] bg-white shadow-[0_8px_24px_rgba(15,23,42,0.05)]"
                        aria-labelledby="quick-link-group-{{ $group['key'] ?? $loop->index }}">

                        <header class="border-b border-black/[0.065] px-4 pb-3 pt-4">
                            <div class="flex items-center gap-3">
                                <span
                                    class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg text-white shadow-sm {{ $theme['line'] }}">
                                    {!! $icon($group['icon'] ?? 'building', 'h-7 w-7') !!}
                                </span>
                                <h3 id="quick-link-group-{{ $group['key'] ?? $loop->index }}"
                                    class="text-[15px] font-extrabold leading-6 text-[#202126] lg:text-base">
                                    {{ $group['title'] ?? '' }}
                                </h3>
                            </div>
                        </header>

                        <div class="flex-1 divide-y divide-black/[0.065] px-3">
                            @foreach (collect($group['items'] ?? [])->values() as $service)
                                <a href="{{ $service['url'] ?? '#' }}"
                                    @if (!empty($service['new_tab'])) target="_blank" rel="noopener noreferrer" @endif
                                    class="group group/service flex items-start gap-3 px-1 py-4 focus-visible:outline-2 focus-visible:outline-offset-[-2px] {{ $theme['ring'] }}">
                                    <span
                                        class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center {{ $theme['text'] }} transition duration-300 group-hover:scale-105">
                                        {!! $icon($service['key'] ?? 'default', 'h-7 w-7') !!}
                                    </span>

                                    <span class="min-w-0 flex-1">
                                        <span
                                            class="block text-[13px] font-bold leading-[1.6] text-[#34363C] transition-colors group-hover/service:text-aru-primary lg:text-[13px]">
                                            {{ $service['title'] ?? '' }}
                                        </span>

                                        <span class="mt-2 flex justify-end">
                                            <span
                                                class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-[10px] font-extrabold {{ $theme['badge'] }}">
                                                {!! $eyeIcon !!}
                                                เข้าชม {{ $formatVisits($service['visits'] ?? 0) }} ครั้ง
                                            </span>
                                        </span>
                                    </span>
                                </a>
                            @endforeach
                        </div>

                        <footer class="px-3 pb-4 pt-3">
                            <a href="{{ $group['all_url'] ?? '#' }}"
                                class="flex min-h-11 items-center justify-center gap-2 rounded-full border bg-white px-4 text-sm font-extrabold transition focus-visible:outline-2 focus-visible:outline-offset-2 {{ $theme['button'] }} {{ $theme['ring'] }}">
                                ดูทั้งหมด
                                <span aria-hidden="true">›</span>
                            </a>
                        </footer>
                    </section>
                @endforeach
            </div>
        @endif

        {{-- Full directory CTA --}}
        <div
            class="relative mx-auto mt-6 max-w-6xl overflow-hidden rounded-2xl border border-[#B5121B]/10 bg-gradient-to-r from-[#FFF7F7] via-white to-[#FFF9EE] shadow-[0_10px_30px_rgba(122,16,28,0.08)]">
            <span
                class="pointer-events-none absolute inset-y-0 left-0 hidden w-40 bg-gradient-to-r from-[#B5121B] via-[#B5121B] to-transparent sm:block"
                aria-hidden="true"></span>
            <div
                class="relative grid items-center gap-4 px-5 py-5 text-[#27303A] sm:grid-cols-[120px_1fr_auto] sm:gap-5 sm:px-7">
                <span
                    class="flex h-14 w-14 items-center justify-center rounded-full border-2 border-white/90 bg-[#B5121B] text-white shadow-md sm:justify-self-center"
                    aria-hidden="true">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10 13a5 5 0 0 0 7.1.1l2-2a5 5 0 0 0-7.1-7.1l-1.1 1.1" />
                        <path d="M14 11a5 5 0 0 0-7.1-.1l-2 2A5 5 0 0 0 12 20l1.1-1.1" />
                    </svg>
                </span>

                <div class="min-w-0">
                    <p class="text-xl font-extrabold sm:text-2xl">ไม่พบสิ่งที่คุณต้องการ?</p>
                    <p class="mt-1 text-sm text-aru-muted">ค้นหาบริการและข้อมูลอื่น ๆ ของมหาวิทยาลัย</p>
                </div>

                <a href="{{ $allDirectoryUrl }}"
                    class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl bg-[#B5121B] px-5 text-sm font-extrabold text-white shadow-sm transition hover:bg-[#8F0D15] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white sm:min-w-[210px]">
                    ดูไดเรกทอรีทั้งหมด
                    <span aria-hidden="true">›</span>
                </a>
            </div>
        </div>
    </div>
</section>
