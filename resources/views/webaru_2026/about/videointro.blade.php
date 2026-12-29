@extends('webaru_2026.layouts.app')

@section('title', 'วีดิทัศน์แนะนำมหาวิทยาลัย | มหาวิทยาลัยราชภัฏพระนครศรีอยุธยา')
@section('description', 'รับชมและดาวน์โหลดวีดิทัศน์แนะนำมหาวิทยาลัยราชภัฏพระนครศรีอยุธยา ภาษาไทย')

@push('styles')
    <style>
        .aru-videointro {
            --video-red: #981b25;
            --video-navy: #102344;
            --video-teal: #075e60;
            --video-gold: #d4a017;
            color: var(--video-navy);
            background: #fffaf2;
        }

        .aru-videointro .video-hero {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            padding: clamp(30px, 3.4vw, 52px) 0 38px;
            background: #e9f9f4 url('{{ asset('images/webaru_2026/about/videointro-bg.png') }}') left top / 100% 100% no-repeat;
        }

        .aru-videointro .video-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .aru-videointro .video-kicker {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: clamp(10px, 1.8vw, 25px);
            color: var(--video-teal);
            font: 700 clamp(.76rem, 1.4vw, 1.3rem)/1.5 Georgia, serif;
            letter-spacing: .16em;
        }

        .aru-videointro .video-kicker::before,
        .aru-videointro .video-kicker::after {
            content: '';
            width: clamp(24px, 4.5vw, 64px);
            height: 3px;
            background: var(--video-gold);
            border-radius: 3px;
        }

        .aru-videointro h1 {
            margin: 14px 0 4px;
            color: var(--video-red);
            font-size: clamp(1.65rem, 3.4vw, 3.25rem);
            font-weight: 800;
            line-height: 1.25;
        }

        .aru-videointro .video-subtitle {
            font-size: clamp(1.05rem, 2.15vw, 1.9rem);
            font-weight: 700;
            line-height: 1.45;
        }

        .aru-videointro .video-player {
            position: relative;
            width: 100%;
            max-width: 1000px;
            aspect-ratio: 16 / 9;
            margin: clamp(22px, 3vw, 36px) auto 0;
            border: 5px solid white;
            border-radius: 18px;
            overflow: hidden;
            background: #000;
            box-shadow: 0 12px 32px #0b424126, 0 2px 7px #0002;
        }

        .aru-videointro .video-player iframe {
            display: block;
            width: 100%;
            height: 100%;
            border: 0;
        }

        .aru-videointro .video-wave {
            position: absolute;
            inset: auto 0 0;
            z-index: 0;
            width: 100%;
            height: clamp(105px, 16vw, 240px);
            object-fit: fill;
            pointer-events: none;
        }

        .aru-videointro .video-fish {
            position: absolute;
            z-index: 1;
            right: max(2%, calc((100vw - 1550px) / 2));
            bottom: 12px;
            width: clamp(100px, 15vw, 245px);
            pointer-events: none;
            filter: brightness(1.12) drop-shadow(0 3px 3px #07545044);
        }

        .aru-videointro .video-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            width: 100%;
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px 0 40px;
        }

        .aru-videointro .video-language {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin-right: auto;
            color: var(--video-teal);
            font-weight: 700;
            font-size: 1.05rem;
        }

        .aru-videointro .video-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 46px;
            padding: 10px 18px;
            border: 2px solid var(--video-red);
            border-radius: 10px;
            font-weight: 700;
            text-decoration: none;
            transition: background-color .2s, color .2s;
        }

        .aru-videointro .video-link-youtube {
            background: white;
            color: var(--video-red);
        }

        .aru-videointro .video-link-download {
            background: var(--video-red);
            color: white;
        }

        .aru-videointro .video-link-youtube:hover {
            background: #fff0f2;
        }

        .aru-videointro .video-link-download:hover {
            background: #77131b;
        }

        .aru-videointro .video-link:focus-visible {
            outline: 3px solid var(--video-gold);
            outline-offset: 3px;
        }

        @media (max-width: 1199px) {
            .aru-videointro .video-content {
                padding-inline: 18px;
            }

            .aru-videointro .video-hero {
                padding-bottom: 84px;
            }

            .aru-videointro .video-fish {
                width: clamp(76px, 12vw, 130px);
                bottom: 3px;
                right: 12px;
            }
        }

        @media (max-width: 639px) {
            .aru-videointro .video-hero {
                padding-bottom: 58px;
                background-size: cover;
            }

            .aru-videointro .video-content {
                padding-inline: 4px;
            }

            .aru-videointro .video-player {
                border-width: 3px;
                border-radius: 12px;
            }

            .aru-videointro .video-wave {
                height: 94px;
            }

            .aru-videointro .video-fish {
                width: 85px;
                bottom: 0;

            }

            .aru-videointro .video-actions {
                padding: 18px 4px 32px;
                gap: 10px;
            }

            .aru-videointro .video-language {
                width: 100%;
            }

            .aru-videointro .video-link {
                flex: 1 1 145px;
                padding-inline: 10px;
                font-size: .9rem;
            }
        }
    </style>
@endpush

@section('content')
    <div class="aru-videointro" id="home">
        <nav aria-label="เส้นทางการนำทาง" class="border-b border-aru-border/60 bg-white">
            <ol class="webaru-container flex min-h-12 flex-wrap items-center py-2 text-xs sm:text-sm lg:max-[1100px]:px-3"
                style="column-gap: 10px; row-gap: 4px;">
                <li><a href="{{ route('2026.home') }}"
                        class="inline-flex items-center gap-2 text-aru-primary hover:underline focus-visible:outline-aru-primary">
                        <svg aria-hidden="true" viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m3 10 9-7 9 7M5 9v12h5v-7h4v7h5V9" />
                        </svg>หน้าแรก</a></li>
                <li aria-hidden="true" style="color: #9ca3af;">/</li>
                <li>เกี่ยวกับมหาวิทยาลัย</li>
                <li aria-hidden="true" style="color: #9ca3af;">/</li>
                <li aria-current="page" class="font-semibold text-aru-primary">วีดิทัศน์แนะนำมหาวิทยาลัย</li>
            </ol>
        </nav>

        <section class="video-hero" aria-labelledby="video-title">
            <img class="video-wave" src="{{ asset('images/webaru_2026/about/history/history-wave.svg') }}" alt=""
                aria-hidden="true">
            <img class="video-fish" src="{{ asset('images/webaru_2026/about/aru-fish-gold.png') }}" alt=""
                aria-hidden="true">
            <div class="webaru-container video-content">
                <p class="video-kicker" lang="en">UNIVERSITY VIDEO</p>
                <h1 id="video-title">วีดิทัศน์แนะนำมหาวิทยาลัย</h1>
                <p class="video-subtitle">มหาวิทยาลัยราชภัฏพระนครศรีอยุธยา</p>
                <div class="video-player">
                    <iframe src="https://www.youtube.com/embed/2qlrjaGQqyY?si=k5PhrsFVIUPKn5Lv"
                        title="วีดิทัศน์แนะนำมหาวิทยาลัยราชภัฏพระนครศรีอยุธยา ภาษาไทย"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </div>
            </div>
        </section>
        <div class="webaru-container">
            <div class="video-actions">
                <span class="video-language"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M2 12h20M12 2c3 3 4 6 4 10s-1 7-4 10c-3-3-4-6-4-10s1-7 4-10Z" />
                    </svg>ภาษาไทย</span>
                <a class="video-link video-link-youtube" href="https://www.youtube.com/watch?v=2qlrjaGQqyY" target="_blank"
                    rel="noopener noreferrer"><svg aria-hidden="true" width="26" height="19" viewBox="0 0 24 18">
                        <rect width="24" height="18" rx="5" fill="#f00" />
                        <path d="m10 5 7 4-7 4Z" fill="#fff" />
                    </svg>ดูบน YouTube</a>
                <a class="video-link video-link-download"
                    href="https://drive.google.com/drive/folders/1QpuJiADHlaec4XOY7WRIA-aZ2mQQL_hg?usp=sharing"
                    target="_blank" rel="noopener noreferrer"><svg aria-hidden="true" width="22" height="22"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M12 3v12m-5-5 5 5 5-5M4 16v3a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-3" />
                    </svg>ดาวน์โหลดวีดิทัศน์</a>
            </div>
        </div>
    </div>
@endsection
