@extends('webaru_2026.layouts.app')

@section('title', 'สัญลักษณ์ของมหาวิทยาลัย | มหาวิทยาลัยราชภัฏพระนครศรีอยุธยา')
@section('description', 'ดาวน์โหลดชุดอัตลักษณ์ ตราสัญลักษณ์ ชุดตัวอักษร และเทมเพลตของมหาวิทยาลัยราชภัฏพระนครศรีอยุธยา')

@php
    $symbolAsset = 'images/webaru_2026/about/symbol/';
    $symbolItems = [
        [
            'title' => 'ตราสัญลักษณ์หลัก',
            'image' => 'symbol-primary.jpg',
            'url' => asset($symbolAsset . 'ARU_SUB.zip'),
        ],
        [
            'title' => 'ตราสัญลักษณ์รอง',
            'image' => 'symbol-secondary.png',
            'url' => asset($symbolAsset . 'ARU_SUB-LOGO.zip'),
        ],
        [
            'title' => 'ตราสัญลักษณ์หน่วยงาน',
            'image' => 'symbol-unit.png',
            'url' => asset($symbolAsset . 'FACALTY-LOGO.zip'),
        ],
        [
            'title' => 'ชุดตัวอักษร',
            'image' => 'symbol-font.jpg',
            'detail' => 'LINE Seed Sans / TH Sarabun',
            'url' => asset($symbolAsset . 'FONT-ARU.zip'),
        ],
        [
            'title' => 'เทมเพลต PowerPoint',
            'image' => 'symbol-powerpoint.png',
            'url' => asset($symbolAsset . 'ARU_Template.pptx'),
        ],
        [
            'title' => 'ตราสัญลักษณ์ครบรอบ 120 ปี',
            'image' => 'symbol-120.jpg',
            'url' => asset($symbolAsset . '120th_ARU_LOGO.ai'),
        ],
    ];
@endphp

@push('styles')
    <style>
        .aru-symbol {
            --symbol-red: #981b25;
            --symbol-yellow: #f7c538;
            --symbol-ink: #142641;
            color: var(--symbol-ink);
            background: #fff;
        }

        .aru-symbol .symbol-breadcrumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .65rem;
            min-height: 3rem;
            padding-block: .85rem;
            font-size: .875rem;
            color: #5b6470;
        }

        .aru-symbol .symbol-breadcrumb a {
            color: inherit;
            text-decoration: none;
        }

        .aru-symbol .symbol-breadcrumb a:hover,
        .aru-symbol .symbol-breadcrumb [aria-current] {
            color: var(--symbol-red);
        }

        .aru-symbol .symbol-breadcrumb [aria-current] {
            font-weight: 700;
        }

        .aru-symbol .symbol-hero {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            background: linear-gradient(105deg, #fffcf4 0%, #fbf4e7 48%, #f8e5a6 100%);
        }

        .aru-symbol .symbol-hero::before {
            content: '';
            position: absolute;
            z-index: -1;
            pointer-events: none;
            inset: 0;
            background: url('{{ asset($symbolAsset . 'symbol-hero-bg.svg') }}') center bottom / max(100%, 3440px) auto no-repeat;
        }

        @media (max-width: 900px) {
            .aru-symbol .symbol-hero::before {
                background-position: 62% bottom;
                background-size: auto 240px;
            }
        }

        .aru-symbol .symbol-hero-inner {
            display: grid;
            grid-template-columns: minmax(0, 1.02fr) minmax(0, 1fr);
            align-items: center;
            min-height: 320px;
            padding-block: 1.5rem;
        }

        .aru-symbol .symbol-hero-copy {
            position: relative;
            z-index: 1;
            padding: 1.8rem 0 3.5rem;
        }

        .aru-symbol .symbol-eyebrow {
            margin: 0 0 .8rem;
            font-size: clamp(.8rem, 1.2vw, 1rem);
            font-weight: 700;
            letter-spacing: .16em;
        }

        .aru-symbol h1 {
            margin: 0;
            color: var(--symbol-red);
            font-size: clamp(1.5rem, 2.8vw, 2.5rem);
            line-height: 1.3;
            font-weight: 800;
        }

        .aru-symbol .symbol-accent {
            display: block;
            width: 4.4rem;
            height: .3rem;
            margin: 1.15rem 0;
            background: var(--symbol-yellow);
        }

        .aru-symbol .symbol-lead {
            margin: 0;
            font-size: clamp(1rem, 1.8vw, 1.35rem);
            font-weight: 500;
        }

        .aru-symbol .symbol-hero-art {
            display: block;
            width: 100%;
            max-height: 350px;
            object-fit: contain;
        }

        .aru-symbol .symbol-colors {
            background: #fffbf3;
            border-bottom: 1px solid #f2e8d4;
        }

        .aru-symbol .symbol-colors-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.5rem;
            flex-wrap: wrap;
            padding-block: 1.25rem;
        }

        .aru-symbol .symbol-colors h2 {
            font-weight: 800;
            font-size: clamp(1.05rem, 2vw, 1.45rem);
            margin: 0;
        }

        .aru-symbol .symbol-swatches {
            display: flex;
            flex: 1;
            justify-content: space-evenly;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .aru-symbol .symbol-swatch {
            display: flex;
            align-items: center;
            gap: .8rem;
            font-weight: 700;
        }

        .aru-symbol .symbol-swatch-mark {
            width: clamp(62px, 10vw, 144px);
            height: 42px;
            border-radius: 9px;
        }

        .aru-symbol .symbol-downloads {
            padding-block: 2.5rem 3.5rem;
        }

        .aru-symbol .symbol-downloads h2 {
            margin: 0 0 1.5rem;
            border-left: 5px solid var(--symbol-yellow);
            padding-left: .85rem;
            color: var(--symbol-red);
            font-size: clamp(1.45rem, 2.6vw, 2rem);
            font-weight: 800;
        }

        .aru-symbol .symbol-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1.25rem;
        }

        .aru-symbol .symbol-card {
            display: flex;
            flex-direction: column;
            padding: .75rem;
            border: 1px solid #e7e4df;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 4px 17px rgba(20, 38, 65, .045);
            text-align: center;
            transition: box-shadow .2s, border-color .2s;
        }

        .aru-symbol .symbol-card:hover {
            border-color: #dfba67;
            box-shadow: 0 9px 24px rgba(20, 38, 65, .09);
        }

        .aru-symbol .symbol-preview {
            display: grid;
            place-items: center;
            aspect-ratio: 5 / 3;
            overflow: hidden;
            border-radius: 9px;
            background: #fcf5e6 url('{{ asset($symbolAsset . 'symbol-card-bg.svg') }}') center / cover no-repeat;
        }

        .aru-symbol .symbol-preview img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
            mix-blend-mode: multiply;
        }

        .aru-symbol .symbol-card-body {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: .95rem .45rem .5rem;
        }

        .aru-symbol .symbol-card h3 {
            margin: 0 0 .35rem;
            font-size: clamp(1rem, 1.6vw, 1.22rem);
            line-height: 1.5;
            font-weight: 700;
        }

        .aru-symbol .symbol-detail {
            margin: 0;
            color: #5b6470;
            font-size: .86rem;
        }

        .aru-symbol .symbol-download {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .55rem;
            margin-top: auto;
            min-height: 42px;
            padding: .6rem 1.25rem;
            border-radius: 9px;
            background: var(--symbol-red);
            color: #fff;
            font-weight: 600;
            text-decoration: none;
        }

        .aru-symbol .symbol-download:hover {
            background: #78121e;
            color: #fff;
        }

        .aru-symbol .symbol-download:focus-visible,
        .aru-symbol a:focus-visible {
            outline: 3px solid #d9a500;
            outline-offset: 3px;
        }

        .aru-symbol .symbol-card-action {
            display: flex;
            flex: 1;
            align-items: end;
            padding-top: .85rem;
        }

        @media (max-width: 900px) {
            .aru-symbol .symbol-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .aru-symbol .symbol-hero-inner {
                min-height: 265px;
            }
        }

        @media (max-width: 620px) {
            .aru-symbol .symbol-breadcrumb {
                font-size: .8rem;
                gap: .45rem;
            }

            .aru-symbol .symbol-hero {
                background-size: cover;
                background-position: center bottom;
            }

            .aru-symbol .symbol-hero-inner {
                grid-template-columns: 1fr;
                padding-block: 1rem;
            }

            .aru-symbol .symbol-hero-copy {
                padding: .75rem 0 .2rem;
            }

            .aru-symbol .symbol-hero-art {
                max-height: 225px;
            }

            .aru-symbol .symbol-colors-inner {
                gap: .8rem;
            }

            .aru-symbol .symbol-swatches {
                flex-basis: 100%;
                justify-content: flex-start;
                gap: 1.4rem;
            }

            .aru-symbol .symbol-swatch-mark {
                height: 35px;
            }

            .aru-symbol .symbol-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: .85rem;
            }

            .aru-symbol .symbol-downloads {
                padding-block: 1.65rem 2.25rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .aru-symbol .symbol-card {
                transition: none;
            }
        }
    </style>
@endpush

@section('content')
    <div class="aru-symbol">
        <nav class="webaru-container symbol-breadcrumb" aria-label="เส้นทางการนำทาง">
            <a href="{{ route('2026.home') }}">หน้าแรก</a>
            <span aria-hidden="true">/</span>
            <span>เกี่ยวกับมหาวิทยาลัย</span>
            <span aria-hidden="true">/</span>
            <span aria-current="page">สัญลักษณ์ของมหาวิทยาลัย</span>
        </nav>

        <section class="symbol-hero" aria-labelledby="symbol-title">
            <div class="webaru-container symbol-hero-inner">
                <div class="symbol-hero-copy">
                    <p class="symbol-eyebrow" lang="en">CORPORATE IDENTITY</p>
                    <h1 id="symbol-title">สัญลักษณ์ของมหาวิทยาลัย</h1>
                    <span class="symbol-accent" aria-hidden="true"></span>
                    <p class="symbol-lead">ดาวน์โหลดชุดอัตลักษณ์มหาวิทยาลัย</p>
                </div>
                <img class="symbol-hero-art" src="{{ asset($symbolAsset . 'symbol-hero-art.svg') }}"
                    alt="ตราสัญลักษณ์หลัก ตราสัญลักษณ์รอง และลายปลาตะเพียนสีทอง" width="780" height="390"
                    fetchpriority="high">
            </div>
        </section>

        <section class="symbol-colors" aria-labelledby="symbol-colors-title">
            <div class="webaru-container symbol-colors-inner">
                <h2 id="symbol-colors-title">สีประจำมหาวิทยาลัย</h2>
                <div class="symbol-swatches">
                    <div class="symbol-swatch"><span class="symbol-swatch-mark" style="background: var(--symbol-red)"
                            aria-hidden="true"></span>สีแดง</div>
                    <div class="symbol-swatch"><span class="symbol-swatch-mark" style="background: var(--symbol-yellow)"
                            aria-hidden="true"></span>สีเหลือง</div>
                </div>
            </div>
        </section>

        <section class="webaru-container symbol-downloads" aria-labelledby="symbol-download-title">
            <h2 id="symbol-download-title">ดาวน์โหลดชุดอัตลักษณ์</h2>
            <div class="symbol-grid">
                @foreach ($symbolItems as $item)
                    <article class="symbol-card">
                        <div class="symbol-preview">
                            <img src="{{ asset($symbolAsset . $item['image']) }}" alt="{{ $item['title'] }}" loading="lazy"
                                decoding="async" width="750" height="450">
                        </div>
                        <div class="symbol-card-body">
                            <h3>{{ $item['title'] }}</h3>
                            @isset($item['detail'])
                                <p class="symbol-detail">{{ $item['detail'] }}</p>
                            @endisset
                            <div class="symbol-card-action">
                                <a class="symbol-download" href="{{ $item['url'] }}" download
                                    aria-label="ดาวน์โหลด {{ $item['title'] }}">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M12 3v12m-5-5 5 5 5-5M4 16v4h16v-4" />
                                    </svg>
                                    ดาวน์โหลด
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    </div>
@endsection
