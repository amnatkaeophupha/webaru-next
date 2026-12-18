{{--
    ARU website footer

    Optional variables:
    - $visitorCount       int
    - $footerLogo         string
    - $footerMenus        array
    - $footerSocialLinks  array
--}}

@php
    $visitorCount = (int) ($visitorCount ?? 0);
    $footerLogo = $footerLogo ?? asset('images/webaru_2026/logo/aru-wordmark.png');

    $footerMenus = $footerMenus ?? [
        [
            'title' => 'รู้จัก ARU',
            'links' => [
                ['label' => 'เกี่ยวกับมหาวิทยาลัย', 'url' => url('/about')],
                ['label' => 'คณะและหน่วยงาน', 'url' => url('/organizations')],
                ['label' => 'ข่าวสารและกิจกรรม', 'url' => url('/news')],
                ['label' => 'ข้อมูลสาธารณะ', 'url' => url('/public-information')],
            ],
        ],
        [
            'title' => 'บริการสำคัญ',
            'links' => [
                ['label' => 'ระบบสารสนเทศ', 'url' => url('/information-systems')],
                ['label' => 'ห้องสมุด', 'url' => url('/library')],
                ['label' => 'ปฏิทินการศึกษา', 'url' => url('/academic-calendar')],
                ['label' => 'บริการนักศึกษา', 'url' => url('/student-services')],
            ],
        ],
        [
            'title' => 'ติดต่อและเยี่ยมชม',
            'links' => [
                ['label' => 'ติดต่อเรา', 'url' => url('/contact')],
                ['label' => 'แผนที่และการเดินทาง', 'url' => url('/contact#map')],
                ['label' => 'ร่วมงานกับเรา', 'url' => url('/careers')],
                ['label' => 'แจ้งปัญหาเว็บไซต์', 'url' => url('/website-feedback')],
            ],
        ],
    ];

    $footerSocialLinks = $footerSocialLinks ?? [
        ['name' => 'facebook', 'label' => 'Facebook', 'url' => '#'],
        ['name' => 'youtube', 'label' => 'YouTube', 'url' => '#'],
        ['name' => 'tiktok', 'label' => 'TikTok', 'url' => '#'],
        ['name' => 'line', 'label' => 'LINE', 'url' => '#'],
    ];
@endphp

<footer id="contact"
    class="relative isolate overflow-hidden border-t-[8px] border-[#D99A4D] bg-[#681315] text-white xl:border-t-[14px]">
    <div class="pointer-events-none absolute inset-0 -z-20"
        style="background-image: radial-gradient(circle at 52% 46%, rgba(49, 0, 3, .34), transparent 34%), linear-gradient(180deg, #6B1517 0%, #5B0B0E 56%, #6C1518 100%);"
        aria-hidden="true"></div>

    <div class="pointer-events-none absolute inset-x-0 bottom-0 -z-10 h-[72%] bg-repeat"
        style="background-image: url('{{ asset('images/webaru_2026/footer/footer-thai-pattern.svg') }}'); background-position: center bottom; background-size: 280px 280px; -webkit-mask-image: linear-gradient(to bottom, transparent 0%, rgba(0, 0, 0, .2) 24%, #000 100%); mask-image: linear-gradient(to bottom, transparent 0%, rgba(0, 0, 0, .2) 24%, #000 100%);"
        aria-hidden="true"></div>

    <div class="webaru-container relative grid gap-8 py-8 lg:py-10 xl:grid-cols-[38%_62%] xl:gap-0">
        <section class="xl:pr-12" aria-labelledby="footer-university-name">
            <a href="{{ route('2026.home') }}"
                class="inline-flex rounded focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#FBB040] focus-visible:ring-offset-4 focus-visible:ring-offset-[#681315]"
                aria-label="กลับสู่หน้าแรก มหาวิทยาลัยราชภัฏพระนครศรีอยุธยา">
                <img src="{{ $footerLogo }}" width="150" height="60"
                    class="h-auto w-[120px] object-contain sm:w-[135px] xl:w-[150px]" alt="ARU" loading="lazy"
                    decoding="async">
            </a>

            <h2 id="footer-university-name" class="mt-6 text-lg font-bold leading-tight sm:text-xl">
                มหาวิทยาลัยราชภัฏพระนครศรีอยุธยา
            </h2>
            <p class="mt-1 text-xs font-medium leading-4 text-white/90 sm:text-sm">
                Phranakhon Si Ayutthaya Rajabhat University
            </p>

            <address class="mt-4 flex flex-col gap-4 text-xs not-italic leading-5 text-white/90 sm:text-sm lg:gap-5">
                <div class="flex items-start gap-3">
                    <svg class="mt-0.5 h-6 w-6 shrink-0 text-[#FBB040]" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 21s7-5.2 7-12a7 7 0 1 0-14 0c0 6.8 7 12 7 12Z" />
                        <circle cx="12" cy="9" r="2.25" />
                    </svg>
                    <span>
                        96 ถนนปรีดีพนมยงค์ ตำบลประตูชัย อำเภอพระนครศรีอยุธยา<br class="hidden sm:block">
                        จังหวัดพระนครศรีอยุธยา 13000
                    </span>
                </div>

                <div class="flex items-center gap-3">
                    <svg class="h-6 w-6 shrink-0 text-[#FBB040]" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4.5 3.75 8 3l2 5-2.25 1.5a15 15 0 0 0 6.75 6.75L16 14l5 2-.75 3.5A2 2 0 0 1 18.3 21C9.85 20.55 3.45 14.15 3 5.7a2 2 0 0 1 1.5-1.95Z" />
                    </svg>
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                        <a href="tel:+6635276555"
                            class="rounded transition-colors hover:text-[#FBB040] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#FBB040]">
                            โทร. 0 3527 6555
                        </a>
                        <span class="text-[#FBB040]" aria-hidden="true">|</span>
                        <a href="mailto:saraban@aru.ac.th"
                            class="inline-flex items-center gap-1.5 rounded transition-colors hover:text-[#FBB040] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#FBB040]"
                            aria-label="อีเมล saraban@aru.ac.th">
                            <svg class="h-6 w-6 shrink-0 text-[#FBB040]" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 7.5 10.59 12a2.75 2.75 0 0 0 2.82 0L21 7.5M5.25 19.5h13.5A2.25 2.25 0 0 0 21 17.25V6.75a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 6.75v10.5a2.25 2.25 0 0 0 2.25 2.25Z" />
                            </svg>
                            <span>saraban@aru.ac.th</span>
                        </a>
                    </div>
                </div>
            </address>
        </section>

        <nav aria-label="เมนูส่วนท้ายเว็บไซต์"
            class="border-t border-[#FBB040]/55 pt-8 xl:border-l xl:border-t-0 xl:pl-[64px] xl:pt-0">
            <div class="grid gap-x-10 gap-y-12 sm:grid-cols-2 xl:grid-cols-3 xl:gap-x-12">
                @foreach ($footerMenus as $group)
                    <section aria-labelledby="footer-menu-{{ $loop->index }}">
                        <h2 id="footer-menu-{{ $loop->index }}" class="text-base font-bold text-[#FBB040] sm:text-lg">
                            {{ $group['title'] }}
                        </h2>
                        <span class="mt-2 block h-0.5 w-10 bg-[#FBB040]" aria-hidden="true"></span>

                        <ul class="mt-4 flex flex-col gap-3 xl:gap-4">
                            @foreach ($group['links'] as $link)
                                <li>
                                    <a href="{{ $link['url'] }}"
                                        class="group inline-flex items-start gap-3 rounded text-xs leading-4 text-white/90 transition-colors hover:text-[#FBB040] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#FBB040] sm:text-sm">
                                        <svg class="mt-1 h-4 w-4 shrink-0 text-[#FBB040] transition-transform group-hover:translate-x-1"
                                            viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"
                                            aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 3 5 5-5 5" />
                                        </svg>
                                        <span>{{ $link['label'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endforeach
            </div>
        </nav>

    </div>

    <div class="border-t border-[#D99A4D]/85 bg-[#4B0F10]">
        <div
            class="webaru-container flex flex-col gap-4 py-2 xl:min-h-[64px] xl:flex-row xl:flex-wrap xl:items-center xl:justify-between xl:gap-4 xl:py-0 2xl:flex-nowrap">
            <div
                class="flex flex-col gap-4 text-xs text-white/85 sm:flex-row sm:flex-wrap sm:items-center sm:text-[13px] xl:flex-nowrap xl:gap-5">
                <p>&copy; {{ now()->year }} ARU. All rights reserved.</p>
                <span class="hidden h-6 w-px bg-[#D99A4D]/65 sm:block" aria-hidden="true"></span>
                <a href="{{ url('/privacy-policy') }}"
                    class="w-fit rounded transition-colors hover:text-[#FBB040] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#FBB040]">
                    นโยบายความเป็นส่วนตัว
                </a>
                <span class="hidden h-6 w-px bg-[#D99A4D]/65 sm:block" aria-hidden="true"></span>
                <a href="{{ url('/cookie-policy') }}"
                    class="w-fit rounded transition-colors hover:text-[#FBB040] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#FBB040]">
                    นโยบายคุกกี้
                </a>
            </div>

            <div
                class="flex flex-col gap-4 sm:flex-row sm:flex-wrap sm:items-center xl:justify-end xl:gap-4 2xl:flex-nowrap">
                <span class="hidden h-6 w-px bg-[#D99A4D]/65 xl:block" aria-hidden="true"></span>

                <div class="inline-flex w-fit items-center gap-2 text-xs sm:text-[13px]"
                    aria-label="จำนวนผู้เข้าชมเว็บไซต์ {{ number_format($visitorCount) }} ครั้ง">
                    <svg class="h-4 w-4 text-[#FBB040]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z" />
                        <circle cx="12" cy="12" r="2.75" />
                    </svg>
                    <span class="text-white/85">Visitor การเข้าชม</span>
                    <strong class="font-semibold tabular-nums text-white">{{ number_format($visitorCount) }}</strong>
                </div>

                <span class="hidden h-6 w-px bg-[#D99A4D]/65 sm:block" aria-hidden="true"></span>

                <ul class="flex items-center gap-2.5" aria-label="ช่องทางสังคมออนไลน์">
                    @foreach ($footerSocialLinks as $social)
                        <li>
                            <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer"
                                class="flex h-9 w-9 items-center justify-center rounded-full border border-white/75 text-white transition hover:border-[#FBB040] hover:bg-[#FBB040] hover:text-[#4B0F10] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#FBB040] focus-visible:ring-offset-2 focus-visible:ring-offset-[#4B0F10] xl:h-10 xl:w-10"
                                aria-label="{{ $social['label'] }} ของมหาวิทยาลัยราชภัฏพระนครศรีอยุธยา">
                                @switch($social['name'])
                                    @case('facebook')
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path
                                                d="M14 8.25V6.4c0-.9.6-1.15 1.03-1.15H17V2.1L14.29 2C11.28 2 10.6 4.24 10.6 5.68v2.57H8v3.53h2.6V22H14V11.78h2.83l.45-3.53H14Z" />
                                        </svg>
                                    @break

                                    @case('youtube')
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path
                                                d="M21.6 7.2a2.9 2.9 0 0 0-2-2C17.8 4.7 12 4.7 12 4.7s-5.8 0-7.6.5a2.9 2.9 0 0 0-2 2A30 30 0 0 0 2 12a30 30 0 0 0 .4 4.8 2.9 2.9 0 0 0 2 2c1.8.5 7.6.5 7.6.5s5.8 0 7.6-.5a2.9 2.9 0 0 0 2-2A30 30 0 0 0 22 12a30 30 0 0 0-.4-4.8ZM10 15.2V8.8l5.5 3.2-5.5 3.2Z" />
                                        </svg>
                                    @break

                                    @case('tiktok')
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path
                                                d="M15.55 3c.3 2.55 1.72 4.08 4.45 4.24v3.08a8.7 8.7 0 0 1-4.42-1.2v5.76a6.12 6.12 0 1 1-5.27-6.06c.36-.05.72-.07 1.08-.04v3.16a2.97 2.97 0 1 0 1.08 2.94V3h3.08Z" />
                                        </svg>
                                    @break

                                    @case('line')
                                        <svg class="h-6 w-6" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                                            <path
                                                d="M24 12.7c0-5-4.48-9-10-9s-10 4-10 9c0 4.47 3.57 8.21 8.4 8.9L14 24l1.74-2.37C20.47 20.91 24 17.2 24 12.7Z"
                                                stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" />
                                            <text x="14" y="15" fill="currentColor" font-family="Arial, sans-serif"
                                                font-size="5.3" font-weight="700" text-anchor="middle">LINE</text>
                                        </svg>
                                    @break

                                    @default
                                        <span class="text-xs font-bold"
                                            aria-hidden="true">{{ mb_substr($social['label'], 0, 1) }}</span>
                                @endswitch
                            </a>
                        </li>
                    @endforeach
                </ul>

                <span class="hidden h-6 w-px bg-[#D99A4D]/65 sm:block" aria-hidden="true"></span>

                <a href="#home"
                    class="group inline-flex w-fit items-center gap-2 rounded-full text-xs font-semibold text-[#FBB040] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#FBB040] focus-visible:ring-offset-2 focus-visible:ring-offset-[#4B0F10] sm:text-[13px]"
                    aria-label="กลับไปด้านบน">
                    <span
                        class="flex h-9 w-9 items-center justify-center rounded-full bg-[#FBB040] text-[#4B0F10] shadow-lg shadow-black/20 transition-transform group-hover:-translate-y-1 xl:h-10 xl:w-10"
                        aria-hidden="true">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor"
                            stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4 12 6-6 6 6" />
                        </svg>
                    </span>
                    <span>กลับไปด้านบน</span>
                </a>
            </div>
        </div>
    </div>
</footer>
