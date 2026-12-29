@extends('webaru_2026.layouts.app')

@section('title', 'ประวัติมหาวิทยาลัย | มหาวิทยาลัยราชภัฏพระนครศรีอยุธยา')
@section('description',
    'ประวัติมหาวิทยาลัยราชภัฏพระนครศรีอยุธยา จากโรงเรียนฝึกหัดครูเมืองกรุงเก่า ก่อตั้ง ๑ กรกฎาคม
    พ.ศ. ๒๔๔๘ สู่มหาวิทยาลัยใน พ.ศ. ๒๕๔๗')

    @push('styles')
        <style>
            .aru-history {
                --history-red: #981b25;
                --history-gold: #d4a017;
                --history-navy: #102344;
                color: var(--history-navy);
                background: white;
            }

            .aru-history .history-hero {
                position: relative;
                isolation: isolate;
                overflow: hidden;
                background: linear-gradient(#80d7ff, #c8efff 29%, #effbff 58%, #c6efff 85%, #fff);
                color: #101c36;
            }

            .aru-history .history-hero h1 {
                color: #a60020;
            }

            .aru-history .history-hero .history-subtitle,
            .aru-history .history-hero .history-founded {
                color: #101c36;
            }

            .aru-history .history-hero .history-kicker {
                color: #00675f;
                font-family: Georgia, serif;
                letter-spacing: .16em;
                font-weight: 700;
            }

            .aru-history .history-hero .history-sun {
                display: none;
            }

            @media (min-width: 640px) {
                .aru-history .history-hero::before {
                    content: '';
                    position: absolute;
                    inset: 0;
                    background:
                        radial-gradient(ellipse 3% 8% at 47% 8%, #fff 20%, transparent),
                        radial-gradient(ellipse 6% 5% at 45% 12%, #fff 25%, transparent),
                        radial-gradient(ellipse 4% 6% at 50% 11%, #fffd 20%, transparent),
                        radial-gradient(ellipse 3% 6% at 66% 6%, #fffe 24%, transparent),
                        radial-gradient(ellipse 6% 4% at 65% 9%, #fffd 28%, transparent),
                        radial-gradient(ellipse 4% 8% at 98% 13%, #fff 25%, transparent),
                        radial-gradient(ellipse 8% 5% at 96% 17%, #fffd 30%, transparent),
                        radial-gradient(ellipse 47% 53% at 81% 71%, white 60%, transparent);
                }

                .aru-history .history-hero .history-kicker {
                    font-size: clamp(13px, 1.4vw, 18px);
                }

                .aru-history .history-hero h1 {
                    font-size: clamp(31px, 4.7vw, 62px);
                }

                .aru-history .history-hero .history-subtitle {
                    font-size: clamp(16px, 2.15vw, 27px);
                    line-height: 1.35;
                }

                .aru-history .history-hero .history-founded {
                    font-size: clamp(14px, 1.8vw, 21px);
                }

                .aru-history .history-hero .history-wave {
                    height: 32%;
                    filter: saturate(1.45);
                }

                .aru-history .history-hero .history-photo {
                    left: 32%;
                    width: calc(18% + 50vw);
                    max-width: none;
                    top: 12%;
                    height: 88%;
                    object-position: 62% center;
                    filter: grayscale(1) contrast(1.16);
                    mix-blend-mode: multiply;
                    mask-image: linear-gradient(108deg, transparent 13%, #000 26%),
                        linear-gradient(transparent, #000 10%);
                    mask-composite: intersect;
                }

                .aru-history .history-hero .history-fish {
                    right: 3%;
                    bottom: 1%;
                    filter: brightness(1.32) drop-shadow(0 3px 2px #004e5377);
                }
            }

            .aru-history .history-hero-inner {
                position: relative;
                min-height: clamp(360px, 32vw, 470px);
                display: flex;
                align-items: center;
            }

            .aru-history .history-copy {
                position: relative;
                z-index: 3;
                max-width: 53%;
                padding: 30px 0 98px;
            }

            .aru-history .history-kicker {
                display: flex;
                align-items: center;
                gap: 12px;
                color: #075e60;
                font-size: .76rem;
                font-weight: 800;
                letter-spacing: .18em;
            }

            .aru-history .history-kicker::before {
                content: '';
                width: 42px;
                height: 3px;
                background: var(--history-gold);
            }

            .aru-history h1 {
                margin: 15px 0 10px;
                color: var(--history-red);
                font-size: clamp(2rem, 3.6vw, 3.35rem);
                font-weight: 800;
                line-height: 1.25;
            }

            .aru-history .history-subtitle {
                font-size: clamp(1.05rem, 1.5vw, 1.4rem);
                font-weight: 550;
                line-height: 1.65;
            }

            .aru-history .history-founded {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                margin-top: 22px;
                background: #fff;
                border-radius: 999px;
                padding: 11px 18px;
                color: var(--history-navy);
                font-size: .95rem;
                font-weight: 650;
            }

            .aru-history .history-sun {
                position: absolute;
                z-index: 0;
                width: clamp(165px, 20vw, 300px);
                aspect-ratio: 1;
                border-radius: 50%;
                background: #ffd34e;
                right: 9%;
                top: 5%;
            }

            .aru-history .history-photo {
                position: absolute;
                z-index: 1;
                right: 0;
                bottom: 35px;
                width: 59%;
                height: 85%;
                object-fit: cover;
                object-position: 66% center;
                mask-image: linear-gradient(90deg, transparent 0, #000 19%);
            }

            .aru-history .history-wave {
                position: absolute;
                z-index: 2;
                inset: auto 0 0;
                width: 100%;
                height: clamp(75px, 9vw, 130px);
                pointer-events: none;
            }

            .aru-history .history-fish {
                position: absolute;
                z-index: 3;
                right: 4%;
                bottom: 8px;
                width: clamp(130px, 18vw, 235px);
                height: auto;
                pointer-events: none;
            }

            .aru-history .history-section-title {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: clamp(9px, 2vw, 24px);
                text-align: center;
                font-size: clamp(1.42rem, 2.5vw, 2rem);
                font-weight: 800;
                line-height: 1.5;
            }

            .aru-history .history-section-title::before,
            .aru-history .history-section-title::after {
                content: '';
                width: clamp(16px, 5vw, 70px);
                height: 3px;
                flex-shrink: 0;
                background: var(--history-gold);
            }

            .aru-history .history-grid {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: clamp(14px, 1.7vw, 24px);
                margin-top: 28px;
            }

            .aru-history .history-card {
                display: flex;
                flex-direction: column;
                min-width: 0;
                overflow: hidden;
                border: 1px solid var(--history-border);
                border-radius: 24px;
                background: var(--history-surface);
                box-shadow: 0 10px 25px #1023440a;
            }

            .aru-history .history-card-photo {
                overflow: hidden;
                aspect-ratio: 3/2;
                background: #e8e8e8;
            }

            .aru-history .history-card-photo img {
                display: block;
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform .35s ease;
            }

            .aru-history .history-card:hover .history-card-photo img {
                transform: scale(1.025);
            }

            .aru-history .history-card-body {
                padding: clamp(18px, 2vw, 28px);
                flex: 1;
            }

            .aru-history .history-year {
                display: block;
                color: var(--history-accent);
                font-weight: 800;
                font-size: clamp(1.08rem, 1.5vw, 1.3rem);
            }

            .aru-history .history-year::after {
                display: block;
                content: '';
                width: 46px;
                height: 2px;
                margin: 8px 0 12px;
                background: var(--history-accent);
            }

            .aru-history .history-card h3 {
                font-size: clamp(1.24rem, 1.65vw, 1.5rem);
                line-height: 1.5;
                font-weight: 750;
                margin-bottom: 9px;
            }

            .aru-history .history-card p,
            .aru-history .history-full p {
                font-family: Sarabun, 'Noto Sans Thai', sans-serif;
                font-size: clamp(1rem, 1.2vw, 1.125rem);
                line-height: 1.85;
                color: #273244;
            }

            .aru-history .history-amber {
                --history-surface: #fff0b3;
                --history-accent: #a3420a;
                --history-border: #f0d98b;
            }

            .aru-history .history-mint {
                --history-surface: #cff7df;
                --history-accent: #075e48;
                --history-border: #afe3c5;
            }

            .aru-history .history-teal {
                --history-surface: #c8f4ee;
                --history-accent: #075e60;
                --history-border: #a6e0d8;
            }

            .aru-history .history-blue {
                --history-surface: #cdefff;
                --history-accent: #17469f;
                --history-border: #adddf0;
            }

            .aru-history .history-toggle-row {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 18px;
                margin-top: 28px;
            }

            .aru-history .history-toggle {
                display: inline-flex;
                min-height: 48px;
                align-items: center;
                justify-content: center;
                gap: 10px;
                list-style: none;
                cursor: pointer;
                border: 1.5px solid var(--history-red);
                border-radius: 999px;
                padding: 11px 28px;
                color: white;
                background: var(--history-red);
                box-shadow: 0 4px 12px #981b2526;
                font-size: 1rem;
                font-weight: 650;
                transition: color .2s, background .2s;
            }

            .aru-history .history-details>summary {
                display: flex;
                width: fit-content;
                margin-inline: auto;
            }

            .aru-history .history-toggle::-webkit-details-marker {
                display: none;
            }

            .aru-history .history-toggle::marker {
                content: '';
            }

            .aru-history .history-toggle:hover,
            .aru-history .history-details[open]>summary {
                background: #74151d;
                color: #fff;
            }

            .aru-history .history-toggle:focus-visible {
                outline: 3px solid #d4a017;
                outline-offset: 4px;
            }

            .aru-history .history-details:not([open]) .history-label-open,
            .aru-history .history-details[open] .history-label-closed {
                display: none;
            }

            .aru-history .history-details>summary {
                margin-inline: auto;
                width: fit-content;
            }

            .aru-history .history-details[open] .history-full {
                animation: aru-history-enter .28s ease-out;
            }

            .aru-history .history-full {
                margin-top: 28px;
                position: relative;
                padding-top: 36px;
                border-top: 1px solid #eadbb2;
                scroll-margin-top: 145px;
            }

            .aru-history .history-full>h2 {
                color: var(--history-red);
                margin-bottom: 32px;
            }

            .aru-history .history-timeline {
                margin: 0;
                list-style: none;
                padding: 0;
            }

            .aru-history .history-event {
                display: grid;
                grid-template-columns: minmax(138px, 17%) minmax(0, 1fr);
                gap: 0;
            }

            .aru-history .history-event-time {
                position: relative;
                align-self: stretch;
                display: flex;
                justify-content: flex-end;
                align-items: flex-start;
                padding: 22px 19px 0 0;
                border-right: 1px solid #dac28a;
            }

            .aru-history .history-event-time::after {
                content: '';
                position: absolute;
                z-index: 1;
                width: 13px;
                height: 13px;
                border: 2px solid white;
                border-radius: 50%;
                background: var(--history-accent);
                right: -7px;
                top: 33px;
                box-shadow: 0 0 0 1px var(--history-border);
            }

            .aru-history .history-date-pill {
                display: inline-block;
                text-align: center;
                border-radius: 999px;
                background: var(--history-surface);
                color: var(--history-accent);
                padding: 8px 15px;
                font-weight: 750;
                font-size: .98rem;
            }

            .aru-history .history-event-content {
                padding: 20px 0 27px 26px;
                margin-left: 7px;
                border-bottom: 1px solid #eadbb2;
                overflow-wrap: anywhere;
            }

            .aru-history .history-event:last-child .history-event-content {
                border-bottom: 0;
            }

            .aru-history .history-event h3 {
                font-size: clamp(1.18rem, 1.8vw, 1.52rem);
                font-weight: 750;
                line-height: 1.55;
                margin-bottom: 10px;
            }

            .aru-history .history-full-fish {
                position: absolute;
                width: 110px;
                top: 7px;
                right: 0;
                opacity: .16;
                pointer-events: none;
            }

            @keyframes aru-history-enter {
                from {
                    opacity: 0;
                    transform: translateY(-8px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            @media (max-width: 1023px) {
                .aru-history .history-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }

                .aru-history .history-copy {
                    max-width: 55%;
                }

                .aru-history .history-photo {
                    width: 57%;
                    object-fit: cover;
                }
            }

            @media (max-width: 639px) {
                .aru-history .history-hero-inner {
                    display: block;
                    min-height: 0;
                    padding-top: 27px;
                }

                .aru-history .history-copy {
                    max-width: 100%;
                    padding: 0 0 18px;
                }

                .aru-history .history-photo {
                    position: relative;
                    display: block;
                    width: 100%;
                    height: auto;
                    aspect-ratio: 851/315;
                    object-fit: contain;
                    bottom: auto;
                    margin-top: 19px;
                    mask-image: none;
                    border-radius: 12px 12px 0 0;
                }

                .aru-history .history-hero-inner {
                    padding-bottom: 40px;
                }

                .aru-history .history-sun {
                    width: 120px;
                    top: auto;
                    bottom: 65px;
                    right: 8%;
                }

                .aru-history .history-wave {
                    height: 48px;
                }

                .aru-history .history-fish {
                    width: 94px;
                    bottom: 4px;
                    right: 5%;
                }

                .aru-history .history-founded {
                    margin-top: 15px;
                    font-size: .88rem;
                }

                .aru-history .history-grid {
                    grid-template-columns: minmax(0, 1fr);
                    margin-top: 20px;
                }

                .aru-history .history-event {
                    display: block;
                    border-left: 1px solid #dac28a;
                    margin-left: 8px;
                    padding-left: 19px;
                }

                .aru-history .history-event-time {
                    justify-content: flex-start;
                    padding: 18px 0 0;
                    border: 0;
                }

                .aru-history .history-event-time::after {
                    left: -26px;
                    right: auto;
                    top: 30px;
                }

                .aru-history .history-event-content {
                    padding: 10px 0 21px;
                    margin: 0;
                }

                .aru-history .history-full-fish {
                    width: 65px;
                }

                .aru-history .history-details {
                    padding-bottom: 24px;
                }

                .aru-history .history-toggle {
                    width: min(100%, 320px);
                }

                .aru-history .history-details > summary {
                    width: min(100%, 320px);
                }

                .aru-history .history-full {
                    scroll-margin-top: 135px;
                }
            }

            @media (prefers-reduced-motion: reduce) {

                .aru-history *,
                .aru-history *::before,
                .aru-history *::after {
                    animation: none !important;
                    transition: none !important;
                    scroll-behavior: auto !important;
                }
            }
        </style>
    @endpush

@section('content')
    @php
        $historyImagePath = 'images/webaru_2026/about/history/';
        $fishPath = 'images/webaru_2026/about/aru-fish-gold.png';
        $eras = [
            [
                'theme' => 'amber',
                'year' => 'พ.ศ. ๒๔๔๘',
                'image' => 'history-2448.webp',
                'alt' => 'ภาพหมู่นักเรียนหน้าโรงเรียนฝึกหัดครูในอดีต',
                'title' => 'จุดเริ่มต้นที่กรุงเก่า',
                'summary' =>
                    'รัชกาลที่ ๕ พระราชทานพระราชทรัพย์ ๓๐,๐๐๐ บาท เพื่อจัดตั้งโรงเรียนฝึกหัดครูเมืองกรุงเก่า ณ บริเวณหลังพระราชวังจันทร์เกษม',
            ],
            [
                'theme' => 'mint',
                'year' => 'พ.ศ. ๒๕๓๕–๒๕๓๘',
                'image' => 'history-2535.webp',
                'alt' => 'ภาพถ่ายทางอากาศบริเวณสถานศึกษาในอดีต',
                'title' => 'สถาบันราชภัฏ',
                'summary' =>
                    'รัชกาลที่ ๙ พระราชทานนาม “สถาบันราชภัฏ” แก่วิทยาลัยครูทั้ง ๓๖ แห่ง ก่อนประกาศใช้พระราชบัญญัติสถาบันราชภัฏในปี พ.ศ. ๒๕๓๘',
            ],
            [
                'theme' => 'blue',
                'year' => 'พ.ศ. ๒๕๔๒–๒๕๔๗',
                'image' => 'history-2547.webp',
                'alt' => 'ป้ายชื่อมหาวิทยาลัยราชภัฏพระนครศรีอยุธยาในปัจจุบัน',
                'title' => 'ก้าวสู่มหาวิทยาลัย',
                'summary' =>
                    'ภายหลังการปฏิรูปการศึกษา สถาบันราชภัฏพระนครศรีอยุธยาได้รับการยกฐานะเป็นมหาวิทยาลัย เมื่อวันที่ ๑๕ มิถุนายน พ.ศ. ๒๕๔๗',
            ],
        ];
        $milestones = [
            [
                'theme' => 'amber',
                'year' => 'พ.ศ. ๒๔๔๘',
                'title' => 'จุดกำเนิดโรงเรียนฝึกหัดครูเมืองกรุงเก่า',
                'body' =>
                    'มหาวิทยาลัยราชภัฏพระนครศรีอยุธยา กำเนิดจากโรงเรียนฝึกหัดครูเมืองกรุงเก่า ซึ่งพระบาทสมเด็จพระจุลจอมเกล้าเจ้าอยู่หัว (รัชกาลที่ ๕) ทรงมีพระมหากรุณาโปรดเกล้าฯ พระราชทานพระราชทรัพย์จำนวน ๓๐,๐๐๐ บาท ให้กระทรวงธรรมการดำเนินการจัดตั้งโรงเรียนฝึกหัดครูขึ้น ณ บริเวณหลังพระราชวังจันทร์เกษม เมื่อวันที่ ๑ กรกฎาคม พ.ศ. ๒๔๔๘ จากนั้นได้พัฒนาเป็นโรงเรียนฝึกหัดครูพระนครศรีอยุธยา และวิทยาลัยครูพระนครศรีอยุธยาตามลำดับ',
            ],
            [
                'theme' => 'mint',
                'year' => 'พ.ศ. ๒๕๓๕',
                'title' => 'พระราชทานนาม “สถาบันราชภัฏ”',
                'body' =>
                    'เมื่อวันที่ ๑๔ กุมภาพันธ์ พ.ศ. ๒๕๓๕ พระบาทสมเด็จพระเจ้าอยู่หัวภูมิพลอดุลยเดช ทรงมีพระมหากรุณาโปรดเกล้าฯ พระราชทานชื่อวิทยาลัยครูทั้ง ๓๖ แห่งว่า “สถาบันราชภัฏ” นับเป็นพระมหากรุณาธิคุณสูงสุด แต่โดยนิตินัยยังไม่สามารถใช้ชื่อดังกล่าวได้ เพราะต้องมีการปรับพระราชบัญญัติวิทยาลัยครูให้เป็นพระราชบัญญัติสถาบันราชภัฏเสียก่อน',
            ],
            [
                'theme' => 'teal',
                'year' => 'พ.ศ. ๒๕๓๘',
                'title' => 'พระราชบัญญัติสถาบันราชภัฏ',
                'body' =>
                    'กระทั่งวันที่ ๒๕ มกราคม พ.ศ. ๒๕๓๘ มีประกาศใช้พระราชบัญญัติสถาบันราชภัฏ รวมทั้งได้รับพระราชทาน “ตราพระราชลัญจกร” อันเป็นตราประจำรัชกาล ให้เป็นตราสัญลักษณ์ของสถาบันราชภัฏ ต่อมาในปี พ.ศ. ๒๕๔๒ ได้มีการปฏิรูประบบการศึกษาให้มีเอกภาพมากยิ่งขึ้นตามเจตนารมณ์ของพระราชบัญญัติการศึกษาแห่งชาติ',
            ],
            [
                'theme' => 'blue',
                'year' => 'พ.ศ. ๒๕๔๒–๒๕๔๗',
                'title' => 'ก้าวสู่มหาวิทยาลัยราชภัฏพระนครศรีอยุธยา',
                'body' =>
                    'ต่อมาใน พ.ศ. ๒๕๔๒ รัฐบาลได้ยุบรวมทบวงมหาวิทยาลัยและกระทรวงศึกษาธิการเข้าด้วยกัน และมีการปรับโครงสร้างการบริหารกิจการภาคอุดมศึกษาของประเทศใหม่ โดยกำหนดให้องค์กรทั้งหลายที่ดูแลกิจการภาคอุดมศึกษาในขณะนั้นต้องผนวกรวมกันเป็นองค์กรเดียว ซึ่งรวมถึงสำนักงานสภาสถาบันราชภัฏด้วย แล้วให้ดำเนินงานภายใต้การกำกับดูแลของสำนักงานคณะกรรมการการอุดมศึกษา กระทรวงศึกษาธิการ พร้อมทั้งออกพระราชบัญญัติมหาวิทยาลัยราชภัฏ เพื่อยกฐานะสถาบันราชภัฏทั่วประเทศเป็นมหาวิทยาลัย โดยมีผลตั้งแต่วันที่ ๑๕ มิถุนายน พ.ศ. ๒๕๔๗ ทำให้สถาบันราชภัฏพระนครศรีอยุธยาได้รับการยกฐานะให้เป็น “มหาวิทยาลัยราชภัฏพระนครศรีอยุธยา” นับแต่นั้นเป็นต้นมา',
            ],
        ];
    @endphp

    <div class="aru-history" id="home">
        <nav aria-label="เส้นทางการนำทาง" class="border-b border-aru-border/60 bg-white">
            <ol class="webaru-container flex min-h-12 flex-wrap items-center py-2 text-xs sm:text-sm lg:max-[1100px]:px-3"
                style="column-gap: 10px; row-gap: 4px;">
                <li><a href="{{ route('2026.home') }}"
                        class="inline-flex items-center gap-2 text-aru-primary hover:underline focus-visible:outline-aru-primary"><svg
                            aria-hidden="true" viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m3 10 9-7 9 7M5 9v12h5v-7h4v7h5V9" />
                        </svg>หน้าแรก</a></li>
                <li aria-hidden="true" style="color: #9ca3af;">/</li>
                <li>เกี่ยวกับมหาวิทยาลัย</li>
                <li aria-hidden="true" style="color: #9ca3af;">/</li>
                <li aria-current="page" class="font-semibold text-aru-primary">ประวัติมหาวิทยาลัย</li>
            </ol>
        </nav>

        {{-- Hero banner --}}
        <section aria-labelledby="history-title" class="history-hero">
            <div class="webaru-container lg:max-[1100px]:px-3">
                <div class="history-hero-inner">
                    <div class="history-copy">
                        <p class="history-kicker" lang="en">UNIVERSITY HISTORY</p>
                        <h1 id="history-title">ประวัติมหาวิทยาลัย</h1>
                        <p class="history-subtitle">จากโรงเรียนฝึกหัดครูเมืองกรุงเก่า<br>สู่มหาวิทยาลัยราชภัฏพระนครศรีอยุธยา
                        </p>
                        <p class="history-founded"><svg aria-hidden="true" viewBox="0 0 24 24" width="22" height="22"
                                fill="none" stroke="#b77913" stroke-width="1.8" stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect x="3" y="5" width="18" height="16" rx="2" />
                                <path d="M16 3v4M8 3v4M3 10h18" />
                            </svg><span>ก่อตั้ง ๑ กรกฎาคม พ.ศ. ๒๔๔๘</span></p>
                    </div>
                    <div class="history-sun" aria-hidden="true"></div>
                    <img src="{{ asset($historyImagePath . 'history-hero.webp') }}"
                        alt="ทางเข้าวิทยาลัยครูพระนครศรีอยุธยาในอดีต" class="history-photo" width="851" height="315"
                        fetchpriority="high" decoding="async">
                </div>
            </div>
            <img src="{{ asset($historyImagePath . 'history-wave.svg') }}" alt="" aria-hidden="true"
                class="history-wave" width="1920" height="280">
            <img src="{{ asset($fishPath) }}" alt="" aria-hidden="true" class="history-fish" width="1619"
                height="971">
        </section>

        {{-- Journey and full history --}}
        <section aria-labelledby="history-journey-title"
            class="webaru-container lg:max-[1100px]:px-3 py-9 sm:py-12 lg:py-14">
            <h2 id="history-journey-title" class="history-section-title">เส้นทางแห่งการเติบโต</h2>
            <div class="history-grid">
                @foreach ($eras as $era)
                    <article class="history-card history-{{ $era['theme'] }}">
                        <div class="history-card-photo"><img src="{{ asset($historyImagePath . $era['image']) }}"
                                alt="{{ $era['alt'] }}" width="518" height="337" decoding="async"></div>
                        <div class="history-card-body">
                            <p class="history-year" style="color: var(--history-accent); font-weight: 800;">
                                {{ $era['year'] }}</p>
                            <h3>{{ $era['title'] }}</h3>
                            <p>{{ $era['summary'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
            <details id="history-details" class="history-details mt-7" x-data
                @toggle="if ($el.open) { $nextTick(() => $refs.full.scrollIntoView({ behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth', block: 'start' })) }">
                <summary id="history-summary" x-ref="summary" class="history-toggle" aria-controls="history-full">
                    <span class="history-label-closed">อ่านประวัติฉบับเต็ม <span aria-hidden="true">↓</span></span>
                    <span class="history-label-open">ย่อประวัติ <span aria-hidden="true">↑</span></span>
                </summary>
                <div id="history-full" x-ref="full" class="history-full">
                    <img src="{{ asset($fishPath) }}" class="history-full-fish" width="1619" height="971"
                        alt="" aria-hidden="true">
                    <h2 class="history-section-title">ประวัติมหาวิทยาลัยฉบับเต็ม</h2>
                    <ol class="history-timeline">
                        @foreach ($milestones as $milestone)
                            <li class="history-event history-{{ $milestone['theme'] }}">
                                <div class="history-event-time"><span
                                        class="history-date-pill">{{ $milestone['year'] }}</span></div>
                                <div class="history-event-content">
                                    <h3>{{ $milestone['title'] }}</h3>
                                    <p>{{ $milestone['body'] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                    <div class="history-toggle-row">
                        <button type="button" class="history-toggle" x-cloak
                            @click="$root.open = false; $nextTick(() => { $refs.summary.focus({ preventScroll: true }); $refs.summary.scrollIntoView({ behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth', block: 'center' }) })"
                            aria-controls="history-full">ย่อประวัติ <span aria-hidden="true">↑</span></button>
                    </div>
                </div>
            </details>
        </section>
    </div>
@endsection
