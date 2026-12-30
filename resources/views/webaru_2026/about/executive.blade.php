@extends('webaru_2026.layouts.app')
@section('title', 'คณะผู้บริหารมหาวิทยาลัย | มหาวิทยาลัยราชภัฏพระนครศรีอยุธยา')
@section('description', 'รายชื่อ ตำแหน่ง และช่องทางติดต่อคณะผู้บริหารมหาวิทยาลัยราชภัฏพระนครศรีอยุธยา')
@section('content')
    @php
        // https://www.aru.ac.th/index.php/home/executive/0
        $groups = [
            'อธิการบดี',
            'รองอธิการบดี',
            'ผู้ช่วยอธิการบดี',
            'คณบดี',
            'ผู้อำนวยการและประธานสภาคณาจารย์และข้าราชการ',
        ];
        $executives = [
            [
                'group' => 0,
                'name' => 'รศ.ดร.ชูสิทธิ์ ประดับเพ็ชร์',
                'role' => 'อธิการบดี',
                'ext' => '1001',
                'email' => 'pchoos@aru.ac.th,chusit.aru@gmail.com',
                'file' => '2023-07-13-050754.jpg',
                'units' => 'มหาวิทยาลัยราชภัฏพระนครศรีอยุธยา',
                'phone' => '035-276555',
                'order' => '',
            ],
            [
                'group' => 1,
                'name' => 'รศ.ดร.ธาตรี มหันตรัตน์',
                'role' => 'ฝ่ายบริหารทรัพยากร',
                'ext' => '1006',
                'email' => 'dhatreecu24@hotmail.com',
                'file' => '2023-07-10-085705.jpg',
                'units' =>
                    'งานนิติการ / งานบริหารงานทั่วไป / งานการเงินและบัญชี / งานทรัพยากรบุคคล / กองกลาง / ศูนย์ฝึกประสบการณ์วิชาชีพ (สวนหลวง)',
                'phone' => '035-276555',
                'order' => '346_2569',
            ],
            [
                'group' => 1,
                'name' => 'อาจารย์จิรศักดิ์ ชุมวรานนท์',
                'role' => 'ฝ่ายพัฒนานักศึกษาและเทคโนโลยีสารสนเทศ',
                'ext' => '1002',
                'email' => 'jirasak@aru.ac.th',
                'file' => 'jirasak.jpg',
                'units' => 'งานพัสดุ / งานอาคารสถานที่และภูมิสถาปัตย์ / กองพัฒนานักศึกษา',
                'phone' => '035-276555',
                'order' => '346_2569',
            ],
            [
                'group' => 1,
                'name' => 'ผศ.ดร.กรองทิพย์ เนียมถนอม',
                'role' => 'ฝ่ายบริหารงานวิชาการ',
                'ext' => '1003',
                'email' => 'nkrongthip@aru.ac.th',
                'file' => '2023-07-10-090000.jpg',
                'units' => 'กองบริการการศึกษา / งานยุทธศาสตร์การผลิตและพัฒนาครู และการยกระดับคุณภาพการศึกษา',
                'phone' => '035-276555',
                'order' => '346_2569',
            ],
            [
                'group' => 1,
                'name' => 'ผศ.ดร.กมลวรรณ วรรณธนัง',
                'role' => 'ฝ่ายวิจัย นวัตกรรม และพัฒนาท้องถิ่น',
                'ext' => '1005',
                'email' => 'duean_2520@hotmail.com',
                'file' => '2023-07-10-090053.jpg',
                'units' =>
                    'งานบริการวิชาการและจัดหารายได้ / งานวิเทศสัมพันธ์ / ศูนย์ภาษาและการศึกษานานาชาติ / งานยุทธศาสตร์พัฒนาท้องถิ่น',
                'phone' => '035-276555',
                'order' => '346_2569',
            ],
            [
                'group' => 1,
                'name' => 'ผศ.ดร.สุดารัตน์ เกลี้ยงสอาด',
                'role' => 'ฝ่ายยุทธศาสตร์ แผนงานและกิจการสภามหาวิทยาลัย',
                'ext' => '1013',
                'email' => 'Sudarat_k@hotmail.com',
                'file' => '2023-07-10-090240.jpg',
                'units' => 'งานกิจการสภา / งานศูนย์ดิจิทัลเพื่อการเรียนรู้และสื่อสารองค์กร / กองนโยบายและแผน',
                'phone' => '035-276555',
                'order' => '346_2569',
            ],
            [
                'group' => 2,
                'name' => 'ผศ.ยุพิน พวกยะ',
                'role' => 'ฝ่ายประกันคุณภาพการศึกษา',
                'ext' => '8082',
                'email' => 'pyupin@aru.ac.th',
                'file' => '2023-07-10-111637.jpg',
                'units' => 'สำนักมาตรฐานและประเมินผล',
                'phone' => '035-276555',
                'order' => '123-2565',
            ],
            [
                'group' => 2,
                'name' => 'อาจารย์นรินทร์ อุ่นแก้ว',
                'role' => 'ฝ่ายงานบริหารทั่วไปและกฎหมาย',
                'ext' => '1014',
                'email' => 'meeunkeaw0210@gmail.com',
                'file' => '2023-07-10-090143.jpg',
                'units' => 'งานนิติการ',
                'phone' => '035-276555',
                'order' => '504-2567',
            ],
            [
                'group' => 2,
                'name' => 'ผศ.สุกัลยา คงประดิษฐ์',
                'role' => 'ฝ่ายกิจการพิเศษ',
                'ext' => '8340',
                'email' => 'sukanlaya@aru.ac.th',
                'file' => 'sukanlaya_1.jpg',
                'units' => 'งานศูนย์ดิจิทัลเพื่อการเรียนรู้และสื่อสารองค์กร',
                'phone' => '035-276555',
                'order' => '1218-2568',
            ],
            [
                'group' => 3,
                'name' => 'ผศ.ดร.บริบูรณ์ ชอบทำดี',
                'role' => 'คณะครุศาสตร์',
                'ext' => '4000',
                'email' => 'cboriboon@aru.ac.th',
                'file' => '2023-07-10-090404.png',
                'units' => 'คณะครุศาสตร์',
                'phone' => '035-276581',
                'order' => '',
            ],
            [
                'group' => 3,
                'name' => 'รศ.ดร.ภาคิน โชติเวศย์ศิลป์',
                'role' => 'คณะมนุษยศาสตร์และสังคมศาสตร์',
                'ext' => '4501',
                'email' => 'pakin@aru.ac.th',
                'file' => 'pakin.jpg',
                'units' => 'คณะมนุษยศาสตร์และสังคมศาสตร์',
                'phone' => '035-276555',
                'order' => '',
            ],
            [
                'group' => 3,
                'name' => 'ผศ.ดร.สุขรักษ์ แซ่เจี่ย',
                'role' => 'คณะวิทยาศาสตร์และเทคโนโลยี',
                'ext' => '5001',
                'email' => 'sukkharak@gmail.com',
                'file' => 'sci001.png',
                'units' => 'คณะวิทยาศาสตร์และเทคโนโลยี',
                'phone' => '035-276555',
                'order' => '',
            ],
            [
                'group' => 3,
                'name' => 'รศ.ดร.อภิชาติ พานสุวรรณ',
                'role' => 'บัณฑิตวิทยาลัย',
                'ext' => '7502',
                'email' => 'Apichat_asm@hotmail.com',
                'file' => 'apichat.jpg',
                'units' => 'บัณฑิตวิทยาลัย',
                'phone' => '035-276555',
                'order' => '',
            ],
            [
                'group' => 3,
                'name' => 'อาจารย์ ดร.สมเกียรติ แดงเจริญ',
                'role' => 'คณะวิทยาการจัดการ',
                'ext' => '8398',
                'email' => 'toatanu@aru.ac.th',
                'file' => '2023-07-10-092108.jpg',
                'units' => 'คณะวิทยาการจัดการ',
                'phone' => '035-276555',
                'order' => '',
            ],
            [
                'group' => 4,
                'name' => 'ผศ.ดร.เลิศชาย สถิตย์พนาวงศ์',
                'role' => 'ผู้อำนวยการสถาบันวิจัยและพัฒนา',
                'ext' => '2101',
                'email' => 'lerdchai99@aru.ac.th',
                'file' => '2021-09-08-010539.png',
                'units' => 'สถาบันวิจัยและพัฒนา',
                'phone' => '035-276555',
                'order' => '',
            ],
            [
                'group' => 4,
                'name' => 'อาจารย์ ดร.กันยาลักษณ์ โพธิ์ดง',
                'role' => 'ผู้อำนวยการสำนักวิทยบริการและเทคโนโลยีสารสนเทศ',
                'ext' => '2501',
                'email' => 'pkanyalag@aru.ac.th',
                'file' => 'jib7.jpg',
                'units' => 'สำนักวิทยบริการและเทคโนโลยีสารสนเทศ',
                'phone' => '035-276555',
                'order' => '',
            ],
            [
                'group' => 4,
                'name' => 'อาจารย์ ดร.สุรินทร์ ศรีสังข์งาม',
                'role' => 'ผู้อำนวยการสถาบันอยุธยาศึกษา',
                'ext' => '2301',
                'email' => 'surin.thaiart@gmail.com',
                'file' => '2021-08-23-035735.png',
                'units' => 'สถาบันอยุธยาศึกษา',
                'phone' => '035-276555',
                'order' => '',
            ],
            [
                'group' => 4,
                'name' => 'นางลักขณา เตชวงษ์',
                'role' => 'ผู้อำนวยการสำนักงานอธิการบดี',
                'ext' => '1015 และ 1000',
                'email' => 'tachawong.lakana@gmail.com',
                'file' => 'lakana.jpg',
                'units' => 'สำนักงานอธิการบดี',
                'phone' => '035-276550',
                'order' => '',
            ],
            [
                'group' => 4,
                'name' => 'อาจารย์ ดร.นพดล ปรางค์ทอง',
                'role' => 'ประธานสภาคณาจารย์และข้าราชการ',
                'ext' => '1004',
                'email' => 'nopphadonpr@gmail.com',
                'file' => '2023-07-10-085907.jpg',
                'units' =>
                    'ให้คำปรึกษาและข้อเสนอแนะในกิจการของมหาวิทยาลัยและการพัฒนามหาวิทยาลัย แสวงหาแนวร่วมเพื่อส่งเสริมพัฒนาศักยภาพของคณาจารย์และข้าราชการในการปฏิบัติหน้าที่ตามจรรยาบรรณแห่งวิชาชีพ',
                'phone' => '035-276555',
                'order' => '',
            ],
        ];
    @endphp
    <x-webaru.about-breadcrumb title="คณะผู้บริหารมหาวิทยาลัย" />
    <div class="exec-page" id="home">
        <section class="exec-hero"
            style="background-image:url('{{ asset('images/webaru_2026/about/structure/structure_banner.png') }}')">
            <div class="webaru-container">
                <p lang="en">UNIVERSITY EXECUTIVES</p>
                <h1>คณะผู้บริหารมหาวิทยาลัย</h1>
                <p>มหาวิทยาลัยราชภัฏพระนครศรีอยุธยา</p>
            </div>
        </section>
        <div class="exec-bar">
            <div class="webaru-container exec-controls">
                <div role="group" aria-label="กรองตามตำแหน่ง" class="exec-tabs">
                    <button type="button" data-group="all" aria-pressed="true">ทั้งหมด</button>
                    @foreach ($groups as $index => $label)
                        <button type="button" data-group="{{ $index }}"
                            aria-pressed="false">{{ $index === 4 ? 'ผู้อำนวยการและประธานสภา' : $label }}</button>
                    @endforeach
                </div>
                <label class="exec-search">
                    <svg width="20" height="20" viewBox="0 0 24 24" stroke="currentColor" fill="none"
                        stroke-width="2" aria-hidden="true">
                        <circle cx="10" cy="10" r="7" />
                        <path d="m15 15 6 6" />
                    </svg>
                    <input type="search" aria-label="ค้นหาชื่อหรือตำแหน่ง" placeholder="ค้นหาชื่อหรือตำแหน่ง">
                </label>
            </div>
        </div>
        <div class="webaru-container exec-body">
            <p role="status" class="exec-status"></p>
            @foreach ($groups as $index => $label)
                <section class="exec-section" data-section="{{ $index }}" aria-label="{{ $label }}">
                    @if ($index !== 0)
                        <h2>{{ $label }}</h2>
                    @endif
                    <div class="exec-grid">
                        @foreach ($executives as $id => $person)
                            @continue($person['group'] !== $index)
                            @php
                                $title = (in_array($index, [1, 2, 3]) ? $label : '') . $person['role'];
                                $picture = 'https://www.aru.ac.th/public/images_executive/' . $person['file'];
                            @endphp
                            <article class="exec-card"
                                data-search="{{ $person['name'] }} {{ $title }} {{ $person['ext'] }}">
                                <div class="exec-pic"><img src="{{ $picture }}" alt="{{ $person['name'] }}"
                                        width="208" height="260" decoding="async"
                                        loading="{{ $index < 2 ? 'eager' : 'lazy' }}"></div>
                                <div class="exec-info">
                                    @if ($index === 0)
                                        <h2>อธิการบดี</h2>
                                    @endif
                                    <h3>{{ $person['name'] }}</h3>
                                    @if ($index === 0)
                                        <p class="exec-contact">โทร. {{ $person['phone'] }} ต่อ {{ $person['ext'] }}
                                            <span>{{ explode(',', $person['email'])[0] }}</span>
                                        </p>
                                    @else
                                        <p>{{ $person['role'] }}</p>
                                    @endif
                                    <div class="exec-action">
                                        @if ($index !== 0)
                                            <span>ต่อ {{ $person['ext'] }}</span>
                                        @endif
                                        <button type="button" aria-haspopup="dialog"
                                            aria-controls="profile-{{ $id }}"
                                            aria-label="ดูรายละเอียด {{ $person['name'] }}">{{ $index === 0 ? 'ดูรายละเอียด' : 'รายละเอียด' }}
                                            <span aria-hidden="true">→</span></button>
                                    </div>
                                </div>
                                <dialog id="profile-{{ $id }}" aria-labelledby="person-{{ $id }}">
                                    <form method="dialog"><button autofocus aria-label="ปิดรายละเอียด">×</button></form>
                                    <h3 id="person-{{ $id }}">{{ $person['name'] }}</h3>
                                    <p>{{ $title }}</p>
                                    <h4>โทรศัพท์</h4>
                                    @if ($person['phone'] === '035-276581')
                                        <a href="tel:035322084">035-322084</a> หรือ
                                    @endif
                                    <a href="tel:{{ str_replace('-', '', $person['phone']) }}">{{ $person['phone'] }}</a>
                                    ต่อ {{ $person['ext'] }}
                                    <h4>อีเมล</h4>
                                    @foreach (explode(',', $person['email']) as $mail)
                                        <a href="mailto:{{ $mail }}">{{ $mail }}</a><br>
                                    @endforeach
                                    <h4>{{ $id === 18 ? 'หน้าที่' : 'หน่วยงานภายใต้การกำกับดูแล' }}</h4>
                                    <p>{{ $person['units'] }}</p>
                                    @if ($person['order'])
                                        <a class="exec-order"
                                            href="https://www.aru.ac.th/public/pdf/{{ $person['order'] }}.pdf"
                                            target="_blank" rel="noopener">คำสั่งมอบหมายหน้าที่ (PDF) ↗</a>
                                    @endif
                                </dialog>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>
    </div>
@endsection
@push('styles')
    <style>
        .exec-page {
            --red: #88142b;
            --line: #e8e1d8;
            --gold: #c59a45;
            background: #faf9f6;
            color: #20283b;
            line-height: 1.55
        }

        .exec-page [hidden] {
            display: none !important
        }

        .exec-page button {
            cursor: pointer
        }

        .exec-page :focus-visible {
            outline: 3px solid #ae7a1f;
            outline-offset: 3px
        }

        .exec-hero {
            background: #fff7e8 center 45%/cover no-repeat;
            display: flex;
            align-items: center;
            min-height: clamp(225px, 18vw, 400px);
            padding-block: 36px
        }

        .exec-hero>div {
            width: 100%
        }

        .exec-hero p:first-child {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--red);
            font: 700 clamp(12px, 1.05vw, 17px) Arial, sans-serif;
            letter-spacing: .2em
        }

        .exec-hero p:first-child:before {
            content: '';
            height: 3px;
            width: 42px;
            background: var(--gold)
        }

        .exec-hero h1 {
            font-weight: 700;
            color: var(--red);
            font-size: clamp(1.5rem, 2.8vw, 2.5rem);
            line-height: 1.35;
            margin: 14px 0 5px
        }

        .exec-hero p:last-child {
            font-size: clamp(17px, 1.65vw, 25px)
        }

        .exec-bar {
            background: white;
            border-bottom: 1px solid var(--line)
        }

        .exec-controls,
        .exec-tabs,
        .exec-search,
        .exec-action,
        .exec-action button {
            display: flex;
            align-items: center
        }

        .exec-controls {
            gap: 20px;
            justify-content: space-between
        }

        .exec-tabs {
            gap: clamp(14px, 2vw, 36px);
            flex-wrap: wrap
        }

        .exec-tabs button {
            font-weight: 500;
            border-bottom: 3px solid transparent;
            padding: 22px 0 19px
        }

        .exec-tabs button[aria-pressed=true],
        .exec-tabs button:hover {
            color: var(--red);
            border-color: var(--red);
            font-weight: 700
        }

        .exec-search {
            border-radius: 30px;
            background: #fcfbfa;
            border: 1px solid #dcd7d0;
            color: #525d6c;
            padding: 10px 17px;
            gap: 10px;
            width: min(25%, 320px)
        }

        .exec-search input {
            min-width: 0;
            width: 100%;
            background: transparent;
            color: #20283b;
            outline: none
        }

        .exec-search input::placeholder {
            color: #656c78
        }

        .exec-search:focus-within {
            outline: 2px solid var(--gold)
        }

        .exec-body {
            padding-block: 32px 48px;
            min-height: 340px
        }

        .exec-status:not(:empty) {
            margin-bottom: 18px;
            color: var(--red)
        }

        .exec-section+.exec-section {
            margin-top: 30px
        }

        .exec-section>h2 {
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: clamp(21px, 2vw, 27px);
            line-height: 1.45;
            font-weight: 700;
            margin-bottom: 18px
        }

        .exec-section>h2:before,
        .exec-section>h2:after {
            content: '';
            background: var(--gold);
            width: 5px;
            height: 1em;
            flex: none
        }

        .exec-section>h2:after {
            height: 1px;
            background: var(--line);
            flex: 1
        }

        .exec-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 20px
        }

        .exec-card {
            background: white;
            border: 1px solid var(--line);
            border-radius: 16px;
            box-shadow: 0 3px 8px #36231009;
            display: flex;
            flex-direction: column;
            min-width: 0;
            padding: 12px;
            gap: 14px
        }

        .exec-card:hover {
            border-color: #d5bc8c
        }

        .exec-pic {
            overflow: hidden;
            aspect-ratio: 4/5;
            border-radius: 10px;
            background: #f1eee8;
            width: 100%
        }

        .exec-pic img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 12%
        }

        .exec-info {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
            padding: 0 3px
        }

        .exec-card h3 {
            font-size: clamp(16px, 1.18vw, 19px);
            font-weight: 700;
            line-height: 1.45
        }

        .exec-info>p {
            color: #535d6e;
            margin: 6px 0 15px;
            font-size: 15px
        }

        .exec-action {
            margin-top: auto;
            justify-content: space-between;
            border-top: 1px solid var(--line);
            font-size: 14px;
            color: #536073;
            padding-top: 6px;
            gap: 4px;
            flex-wrap: wrap
        }

        .exec-action button {
            color: var(--red);
            font-weight: 600;
            gap: 8px;
            min-height: 36px
        }

        .exec-action button:hover {
            text-decoration: underline
        }

        .exec-action button span {
            font: 20px Arial
        }

        .exec-section[data-section="0"] .exec-grid {
            grid-template-columns: 1fr
        }

        .exec-section[data-section="0"] .exec-card {
            flex-direction: row;
            align-items: center;
            gap: clamp(24px, 3vw, 52px);
            padding: 20px;
            border-color: #e3d6be;
            background: white;
            position: relative;
            isolation: isolate;
            overflow: hidden
        }

        .exec-section[data-section="0"] .exec-card:after {
            content: '';
            position: absolute;
            inset: 0 0 0 auto;
            width: 42%;
            z-index: -1;
            background: repeating-radial-gradient(ellipse 92% 86% at 22% -8%, transparent 0 6px, #d8b06088 6px 7px);
            mask-image: linear-gradient(150deg, transparent 45%, black 100%)
        }

        .exec-section[data-section="0"] .exec-pic {
            width: 208px
        }

        .exec-info h2 {
            font-weight: 600;
            color: var(--red);
            font-size: 22px
        }

        .exec-info h2+h3 {
            font-size: clamp(24px, 2.5vw, 36px);
            margin: 7px 0
        }

        .exec-info h2+h3:after {
            content: '';
            display: block;
            background: var(--gold);
            width: 58px;
            height: 3px;
            margin-top: 15px
        }

        .exec-info .exec-contact {
            font-size: 17px;
            display: flex;
            gap: 8px 24px;
            flex-wrap: wrap
        }

        .exec-contact span {
            padding-left: 24px;
            border-left: 1px solid #d7cec0
        }

        .exec-contact+.exec-action {
            border: none
        }

        .exec-contact+.exec-action button {
            background: var(--red);
            color: white;
            padding: 10px 20px;
            border-radius: 9px;
            gap: 18px;
            font-size: 16px
        }

        .exec-section[data-section="2"] .exec-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr))
        }

        .exec-section[data-section="2"] .exec-card {
            flex-direction: row;
            align-items: center
        }

        .exec-section[data-section="2"] .exec-pic {
            width: 31%
        }

        .exec-section[data-section="2"] .exec-action {
            border: none
        }

        .exec-card dialog {
            margin: auto;
            width: min(92vw, 540px);
            border: 0;
            border-top: 5px solid var(--red);
            border-radius: 16px;
            padding: 28px;
            max-height: 86dvh;
            overflow: auto;
            color: #20283b;
            overflow-wrap: anywhere
        }

        .exec-card dialog::backdrop {
            background: #180d18a8
        }

        .exec-card dialog button {
            float: right;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            font: 26px Arial;
            background: #f8f3eb;
            color: var(--red)
        }

        .exec-card dialog h3 {
            font-size: 22px;
            color: var(--red);
            margin-right: 42px
        }

        .exec-card dialog h4 {
            font-weight: 700;
            margin-top: 16px
        }

        .exec-card dialog a {
            color: var(--red);
            text-decoration: underline;
            text-underline-offset: 3px
        }

        .exec-order {
            display: inline-block;
            margin-top: 22px
        }

        html:has(.exec-card dialog[open]) {
            overflow: hidden
        }

        @media(max-width:1250px) {
            .exec-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr))
            }

            .exec-controls {
                flex-wrap: wrap;
                gap: 8px;
                padding-block: 12px
            }

            .exec-tabs button {
                padding: 9px 0
            }

            .exec-search {
                width: 100%
            }
        }

        @media(max-width:1023px){.exec-grid{grid-template-columns:repeat(3,minmax(0,1fr))}.exec-section[data-section="2"] .exec-card{flex-direction:column;align-items:stretch}.exec-section[data-section="2"] .exec-pic {
            width: 100%
        }

        .exec-contact span {
            border: 0;
            padding: 0
        }
        }

        @media(max-width:700px) {
            .exec-hero {
                padding: 25px 0 24vw;
                background-size: 100% auto;
                background-position: bottom center;
                background-color: #fff8eb;
                position: relative;
                isolation: isolate
            }

            .exec-hero:before {
                content: '';
                position: absolute;
                inset: 0;
                z-index: -1;
                background: linear-gradient(#fff8eb calc(100% - 33vw), transparent calc(100% - 21vw))
            }

            .exec-grid,.exec-section[data-section="2"] .exec-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px
            }

            .exec-tabs {
                gap: 4px 16px;
                font-size: 14px
            }

            .exec-card {
                padding: 8px;
                gap: 10px
            }

            .exec-info>p,
            .exec-action {
                font-size: 14px
            }

            .exec-section[data-section="0"] .exec-card {
                flex-direction: column;
                gap: 14px;
                text-align: center
            }

            .exec-section[data-section="0"] .exec-pic {
                width: 160px
            }

            .exec-info h2+h3:after {
                margin-inline: auto
            }

            .exec-info .exec-contact,
            .exec-contact+.exec-action {
                justify-content: center;
                font-size: 15px
            }

            .exec-body {
                padding-block: 20px 32px
            }

            .exec-section>h2:after {
                display: none
            }
        }
    </style>
@endpush
@push('scripts')
    <script>
        (() => {
            const root = document.querySelector('.exec-page');
            const input = root.querySelector('input');
            const tabs = root.querySelectorAll('[data-group]');
            const sections = root.querySelectorAll('[data-section]');
            const normalize = value => value.toLowerCase().replace(/[.\s]/g, '');
            let chosen = 'all';

            function filter() {
                let count = 0;
                const search = normalize(input.value);
                for (const section of sections) {
                    const before = count;
                    const enabled = chosen === 'all' || chosen === section.dataset.section;
                    for (const card of section.querySelectorAll('article')) {
                        card.hidden = !enabled || !normalize(card.dataset.search).includes(search);
                        if (!card.hidden) count++;
                    }
                    section.hidden = before === count;
                }
                root.querySelector('[role=status]').textContent = !count ?
                    'ไม่พบผู้บริหาร ลองเปลี่ยนคำค้นหรือเลือกทั้งหมด' : search || chosen !== 'all' ? 'พบ ' + count +
                    ' คน' : '';
            }
            tabs.forEach(tab => tab.onclick = () => {
                chosen = tab.dataset.group;
                tabs.forEach(item => item.setAttribute('aria-pressed', String(tab === item)));
                filter();
            });
            input.addEventListener('input', filter);
            root.querySelectorAll('[aria-controls]').forEach(button => {
                const modal = document.getElementById(button.getAttribute('aria-controls'));
                button.onclick = () => modal.showModal();
            });
            filter();
        })();
    </script>
@endpush
