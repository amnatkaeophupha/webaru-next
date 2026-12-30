@extends('webaru_2026.layouts.app')
@section('title', 'แผนผังมหาวิทยาลัย | มหาวิทยาลัยราชภัฏพระนครศรีอยุธยา')
@section('description', 'แผนผังอาคารและสถานที่ มหาวิทยาลัยราชภัฏพระนครศรีอยุธยา')
@section('content')
    @php $mapImage = asset('images/webaru_2026/about/map/map.jpg'); @endphp
    <main class="aru-campus-map">
        <x-webaru.about-breadcrumb title="แผนผังมหาวิทยาลัย" />
        <section class="map-hero" aria-labelledby="map-title">
            <div class="webaru-container map-hero-inner">
                <div class="map-copy">
                    <p class="map-kicker">CAMPUS MAP</p>
                    <h1 id="map-title">แผนผังมหาวิทยาลัย</h1>
                    <p>มหาวิทยาลัยราชภัฏพระนครศรีอยุธยา</p>
                </div>
                <div class="map-art" aria-hidden="true">
                    <img class="map-preview" src="{{ $mapImage }}" alt="">
                    <img class="map-fish" src="{{ asset('images/webaru_2026/about/aru-fish-gold.png') }}" alt="">
                </div>
            </div>
        </section>
        <section class="webaru-container map-content" aria-labelledby="map-heading">
            <div class="map-toolbar">
                <h2 id="map-heading">แผนผังอาคารและสถานที่</h2>
                <div class="map-actions">
                    <button type="button" onclick="document.getElementById('map-dialog').showModal()">ดูเต็มหน้าจอ</button>
                    <a href="{{ $mapImage }}" download="map.jpg">ดาวน์โหลดแผนผัง</a>
                </div>
            </div>
            <figure class="map-figure"><img src="{{ $mapImage }}" alt="แผนผังอาคารและรายชื่อสถานที่ในมหาวิทยาลัย"
                    width="3480" height="1800"></figure>
            <div class="map-address"><strong>มหาวิทยาลัยราชภัฏพระนครศรีอยุธยา</strong>
                <p>96 ถนนปรีดีพนมยงค์ ตำบลประตูชัย อำเภอพระนครศรีอยุธยา จังหวัดพระนครศรีอยุธยา 13000</p><a
                    href="https://www.google.com/maps/search/?api=1&query=มหาวิทยาลัยราชภัฏพระนครศรีอยุธยา" target="_blank"
                    rel="noopener noreferrer">เปิดใน Google Maps</a>
            </div>
        </section>
        <dialog id="map-dialog" aria-label="แผนผังเต็มหน้าจอ">
            <form method="dialog"><button type="submit">ปิด</button></form><img src="{{ $mapImage }}"
                alt="แผนผังมหาวิทยาลัยแบบขยาย">
        </dialog>
    </main>
    <style>
        .aru-campus-map {
            color: #17243a;
            background: #fff
        }

        .aru-campus-map .map-trail {
            display: flex;
            align-items: center;
            gap: .75rem;
            flex-wrap: wrap;
            padding-block: 1rem;
            font-size: .875rem;
            color: #59606c
        }

        .aru-campus-map .map-trail strong {
            color: #951629
        }

        .aru-campus-map a {
            color: inherit
        }

        .aru-campus-map .map-hero {
            background: #fbf1dc url('{{ asset('images/webaru_2026/about/map/aru-campus-hero-bg.svg') }}') center bottom/cover no-repeat;
            overflow: hidden
        }

        .aru-campus-map .map-hero-inner {
            min-height: clamp(250px, 29vw, 420px);
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 1rem;
            padding-block: 1.5rem 3rem
        }

        .aru-campus-map .map-kicker {
            font-weight: 700;
            letter-spacing: .15em;
            color: #8d1b2c;
            font-size: .9rem;
            margin: 0 0 .65rem
        }

        .aru-campus-map h1 {
            font-size: clamp(1.5rem, 2.8vw, 2.5rem);
            line-height: 1.3;
            color: #90162a;
            font-weight: 800;
            margin: 0
        }

        .aru-campus-map .map-copy>p:last-child {
            font-size: clamp(1rem, 1.6vw, 1.3rem);
            margin: .6rem 0 0
        }

        .aru-campus-map .map-art {
            position: relative;
            padding-right: 20%;
            min-width: 0
        }

        .aru-campus-map .map-preview {
            width: 100%;
            height: auto;
            border: 5px solid #fffaf0;
            border-radius: 10px;
            box-shadow: 0 10px 25px #50152235;
            transform: rotate(-2deg)
        }

        .aru-campus-map .map-fish {
            position: absolute;
            width: 24%;
            right: 0;
            bottom: 0;
            height: auto
        }

        .aru-campus-map .map-content {
            padding-block: 2rem 3rem
        }

        .aru-campus-map .map-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 1.25rem
        }

        .aru-campus-map h2 {
            font-size: clamp(1.3rem, 2vw, 1.75rem);
            font-weight: 800;
            border-left: 5px solid #e6b329;
            padding-left: .8rem;
            margin: 0
        }

        .aru-campus-map .map-actions {
            display: flex;
            gap: .6rem;
            flex-wrap: wrap
        }

        .aru-campus-map .map-actions a,
        .aru-campus-map button,
        .aru-campus-map .map-address a {
            border: 1px solid #951629;
            border-radius: 8px;
            padding: .55rem 1rem;
            font-weight: 600;
            background: #951629;
            color: white;
            cursor: pointer;
            text-decoration: none
        }

        .aru-campus-map .map-figure {
            margin: 0;
            border: 1px solid #e8ddc7;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 18px #502b1014
        }

        .aru-campus-map .map-figure img {
            display: block;
            width: 100%;
            height: auto
        }

        .aru-campus-map .map-address {
            margin-top: 1.5rem;
            background: #faf4e7;
            border-radius: 12px;
            padding: 1.25rem
        }

        .aru-campus-map .map-address p {
            margin: .4rem 0 .8rem
        }

        .aru-campus-map #map-dialog {
            width: 96vw;
            max-width: 96vw;
            max-height: 94vh;
            border: 0;
            border-radius: 12px;
            padding: 1rem;
            background: #fffaf0
        }

        .aru-campus-map #map-dialog::backdrop {
            background: #20151dbb
        }

        .aru-campus-map #map-dialog img {
            display: block;
            width: 100%;
            height: auto
        }

        .aru-campus-map #map-dialog form {
            text-align: right;
            margin-bottom: .6rem
        }

        @media(max-width:767px) {
            .aru-campus-map .map-hero-inner {
                grid-template-columns: 1fr;
                padding-block: 1.5rem 2.5rem
            }

            .aru-campus-map .map-art {
                max-width: 480px
            }

            .aru-campus-map .map-actions {
                width: 100%
            }

            .aru-campus-map .map-content {
                padding-block: 1.5rem 2rem
            }
        }

        /* Campus map frame */
        .aru-campus-map .map-content .map-toolbar {
            margin: 0;
            padding: 1rem 1.25rem;
            background: linear-gradient(110deg, #861126, #a51b30);
            color: #fff;
            border: 1px solid #c89a3d;
            border-bottom: 3px solid #e8bd5e;
            border-radius: 14px 14px 0 0;
        }

        .aru-campus-map .map-toolbar h2 {
            color: #fff;
            border-left-color: #f5cf72;
        }

        .aru-campus-map .map-toolbar .map-actions a,
        .aru-campus-map .map-toolbar .map-actions button {
            background: #fff8e8;
            border-color: #e8bd5e;
            color: #801226;
        }

        .aru-campus-map .map-content .map-figure {
            padding: clamp(5px, 0.8vw, 12px);
            background: #fbf2df;
            border: 1px solid #c89a3d;
            border-top: 0;
            border-radius: 0 0 14px 14px;
            box-shadow: 0 6px 20px #502b1020;
        }

        .aru-campus-map .map-figure img {
            border-radius: 4px;
        }

        @media (max-width: 767px) {
            .aru-campus-map .map-content .map-toolbar {
                padding: .85rem;
            }
        }
    </style>
@endsection
