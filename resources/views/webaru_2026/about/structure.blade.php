@extends('webaru_2026.layouts.app')
@section('title', 'โครงสร้างการแบ่งส่วนราชการ | มหาวิทยาลัยราชภัฏพระนครศรีอยุธยา')
@section('description', 'แผนผังการแบ่งส่วนราชการและการบริหารงานมหาวิทยาลัยราชภัฏพระนครศรีอยุธยา')

@section('content')
    @php
        $base = asset('images/webaru_2026/about/structure');
        $charts = [
            [
                'id' => 'divisions',
                'short' => 'โครงสร้างส่วนราชการ',
                'title' => 'โครงสร้างการแบ่งส่วนราชการ',
                'caption' => 'แผนผังส่วนราชการภายในมหาวิทยาลัย · 28 ธันวาคม 2566',
                'file' => 'aru-structure-red-gold.png',
                'alt' =>
                    'ผังส่วนราชการ สำนักงานอธิการบดี คณะ สถาบัน สำนัก บัณฑิตวิทยาลัย โรงเรียนสาธิต และหน่วยตรวจสอบภายใน',
            ],
            [
                'id' => 'administration',
                'short' => 'โครงสร้างการบริหาร',
                'title' => 'โครงสร้างและการบริหารงานมหาวิทยาลัย',
                'caption' => 'สภามหาวิทยาลัยและหน่วยงานบริหาร · 20 มกราคม 2568',
                'file' => 'aru-administration-red-gold.png',
                'alt' => 'สายการบริหารจากสภามหาวิทยาลัยและอธิการบดี สู่หน่วยงานบริหาร ด้านวิชาการ และสนับสนุนและบริการ',
            ],
        ];
    @endphp
    <div class="aru-org">
        <x-webaru.about-breadcrumb title="โครงสร้างการแบ่งส่วนราชการ" />
        <section class="org-hero" style="background-image:url('{{ $base }}/structure_banner.png')">
            <div class="webaru-container org-copy">
                <p lang="en">UNIVERSITY ORGANIZATION</p>
                <h1>โครงสร้างการแบ่งส่วนราชการ</h1>
                <p>มหาวิทยาลัยราชภัฏพระนครศรีอยุธยา</p>
            </div>
        </section>
        <div class="webaru-container org-content">
            <h2>โครงสร้างและการบริหารงานมหาวิทยาลัย</h2>
            <p>แผนผังหน่วยงานและสายการบริหารภายในมหาวิทยาลัย</p>
            <nav class="org-links" aria-label="ไปยังแผนผัง">
                @foreach ($charts as $chart)
                    <a href="#{{ $chart['id'] }}"
                        @if ($loop->first) aria-current="location" @endif>0{{ $loop->iteration }}　{{ $chart['short'] }}</a>
                @endforeach
            </nav>
            @foreach ($charts as $chart)
                <section class="org-panel" id="{{ $chart['id'] }}" aria-labelledby="{{ $chart['id'] }}-title">
                    <div class="org-head">
                        <span aria-hidden="true">0{{ $loop->iteration }}</span>
                        <div>
                            <h3 id="{{ $chart['id'] }}-title">{{ $chart['title'] }}</h3>
                            <p>{{ $chart['caption'] }}</p>
                        </div>
                        <a class="org-open" href="{{ $base }}/{{ $chart['file'] }}" target="_blank" rel="noopener"
                            aria-label="ดูภาพขยาย {{ $chart['title'] }}">ดูภาพขยาย</a>
                    </div>
                    <img src="{{ $base }}/{{ $chart['file'] }}" alt="{{ $chart['alt'] }}" decoding="async">
                </section>
            @endforeach
            <p class="org-source">ที่มา งานทรัพยากรบุคคล กองกลาง มหาวิทยาลัยราชภัฏพระนครศรีอยุธยา</p>
        </div>
        <dialog aria-labelledby="org-view-title">
            <div class="org-tools">
                <h3 id="org-view-title"></h3><button type="button" data-scale>ขนาดจริง</button><button type="button"
                    data-close autofocus>ปิด</button>
            </div>
            <div class="org-view" tabindex="0"><img alt=""></div>
        </dialog>
    </div>
@endsection

@push('styles')
    <style>
        .aru-org {
            --wine: #83162e;
            background: #f8f6f1;
            color: #574f49;
            line-height: 1.6
        }

        .aru-org :is(h1, h2, h3) {
            color: var(--wine);
            font-weight: 700;
            line-height: 1.4;
            margin: 0
        }

        .org-hero {
            position: relative;
            isolation: isolate;
            background-color: #fff6e7;
            background-position: center 45%;
            background-size: cover;
        }

        .org-copy {
            padding-block: clamp(38px, 4vw, 80px);
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 21vw;
        }

        .org-hero p:first-child {
            font: 700 clamp(12px, 1.15vw, 17px)/1.6 Arial, sans-serif;
            letter-spacing: .15em;
            color: var(--wine)
        }

        .org-hero h1 {
            font-size: clamp(27px, 2.85vw, 46px);
            margin: 9px 0 6px
        }

        .org-hero p:last-child {
            font-size: clamp(17px, 1.6vw, 24px);
            color: #443838
        }

        .org-hero p:last-child:after {
            content: '';
            display: block;
            background: #c2993e;
            width: 68px;
            height: 4px;
            margin-top: 17px
        }

        .org-content {
            padding-block: 26px 36px
        }

        .org-content h2 {
            font-size: clamp(23px, 2vw, 32px);
            margin-bottom: 4px
        }

        .org-links,
        .org-tools {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px
        }

        .org-links {
            margin: 17px 0 22px
        }

        .aru-org :is(.org-links a, .org-open, button) {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            border: 1px solid #dbbf88;
            background: #fff8e9;
            color: var(--wine);
            min-height: 42px;
            padding: 7px 17px;
            font-size: 15px;
            font-weight: 600;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none
        }

        .aru-org .org-links a {
            border-radius: 30px
        }

        .aru-org :is(.org-links a[aria-current], .org-links a:hover, .org-open:hover, button:hover) {
            background: var(--wine);
            color: white;
            border-color: var(--wine)
        }

        .aru-org :focus-visible {
            outline: 3px solid #a27518;
            outline-offset: 3px
        }

        .org-panel {
            background: white;
            padding: clamp(14px, 1.8vw, 24px);
            border-radius: 18px;
            border: 1px solid #e5d7c1;
            box-shadow: 0 3px 0 #eae3d7;
            margin-bottom: 25px;
            scroll-margin-top: 145px
        }

        .org-head {
            display: grid;
            grid-template-columns: auto 1fr auto;
            align-items: center;
            gap: 16px;
            border-bottom: 1px solid #ede4d6;
            margin-bottom: 14px;
            padding-bottom: 17px
        }

        .org-head>span {
            display: grid;
            place-items: center;
            width: 52px;
            height: 52px;
            border-radius: 12px;
            background: var(--wine);
            color: white;
            font-size: 20px;
            font-weight: 700
        }

        .org-head h3 {
            font-size: clamp(19px, 1.8vw, 27px)
        }

        .org-head p,
        .org-source {
            font-size: 14px;
            margin-top: 3px
        }

        .org-panel>img {
            width: 100%;
            height: auto;
            display: block;
            border-radius: 5px;
            cursor: zoom-in
        }

        .aru-org dialog {
            margin: auto;
            padding: 0;
            border: none;
            border-radius: 14px;
            background: white;
            width: 96vw;
            max-width: 96vw;
            max-height: 94dvh;
            overflow: hidden
        }

        .aru-org dialog[open] {
            display: flex;
            flex-direction: column
        }

        .aru-org dialog::backdrop {
            background: #210e17bf
        }

        .org-tools {
            padding: 12px 16px;
            border-bottom: 1px solid #eadfc9
        }

        .org-tools h3 {
            margin-right: auto;
            flex: 1;
            font-size: 18px
        }

        .org-view {
            overflow: auto;
            overscroll-behavior: contain;
            min-height: 0
        }

        .org-view img {
            display: block;
            width: 100%;
            max-width: none;
            height: auto;
            margin: auto
        }

        .org-view.actual img {
            width: auto
        }

        html:has(.aru-org dialog[open]) {
            overflow: hidden
        }

        @media(max-width:760px) {
            .org-hero {
                background-size: 100% auto;
                background-position: right bottom;
                background-repeat: no-repeat;
                background-color: #fff8eb;
            }

            .org-copy {
                padding-block: 25px 22vw;
            }

            .org-hero::before {
                z-index: -1;
            }

            .org-hero:before {
                position: absolute;
                content: '';
                inset: 0;
                background: linear-gradient(#fff8eb calc(100% - 33vw), transparent calc(100% - 19vw))
            }

            .org-head {
                grid-template-columns: auto 1fr;
                gap: 9px
            }

            .org-head>span {
                width: 39px;
                height: 39px;
                font-size: 16px
            }

            .org-open {
                grid-column: 2;
                justify-self: start
            }



            .org-tools h3 {
                flex-basis: 100%
            }

            .aru-org .org-links a {
                flex: 1;
                padding: 7px 10px;
                font-size: 14px;
                text-align: center
            }
        }

        @media(max-width: 760px) {
            .org-links {
                align-items: stretch
            }

            .aru-org .org-links a {
                font-size: 13px;
                padding-inline: 5px
            }
        }

        @media(max-width: 370px) {
            .org-links {
                flex-direction: column
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        (() => {
            const root = document.querySelector('.aru-org');
            const panels = [...root.querySelectorAll('.org-panel')];
            const links = root.querySelectorAll('.org-links a');

            function updateLinks() {
                const current = panels[1].getBoundingClientRect().top <= innerHeight * .45 ? 1 : 0;
                links.forEach((link, i) => {
                    if (i === current) link.setAttribute('aria-current', 'location');
                    else link.removeAttribute('aria-current');
                });
            }
            window.addEventListener('scroll', updateLinks, {
                passive: true
            });
            updateLinks();
            const modal = root.querySelector('dialog');
            const view = modal.querySelector('.org-view');
            const photo = view.querySelector('img');
            const scale = modal.querySelector('[data-scale]');
            for (const panel of panels) {
                const link = panel.querySelector('.org-open');
                const img = panel.querySelector('img');
                img.onclick = () => link.click();
                link.addEventListener('click', event => {
                    if (!modal.showModal || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey)
                        return;
                    event.preventDefault();
                    modal.querySelector('h3').textContent = panel.querySelector('h3').textContent;
                    photo.src = link.href;
                    photo.alt = img.alt;
                    view.classList.remove('actual');
                    scale.textContent = 'ขนาดจริง';
                    modal.showModal();
                    view.scrollTo(0, 0);
                });
            }
            scale.onclick = () => {
                scale.textContent = view.classList.toggle('actual') ? 'พอดีความกว้าง' : 'ขนาดจริง';
            };
            modal.querySelector('[data-close]').onclick = () => modal.close();
            modal.onclick = event => {
                if (event.target === modal) modal.close();
            };
        })();
    </script>
@endpush
