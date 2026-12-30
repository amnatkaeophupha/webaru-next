@extends('webaru_2026.layouts.app')

@section('title', 'ปรัชญา พันธกิจ วิสัยทัศน์ | มหาวิทยาลัยราชภัฏพระนครศรีอยุธยา')
@section('description', 'ปรัชญา วิสัยทัศน์ พันธกิจ ค่านิยมองค์กร และอัตลักษณ์ของมหาวิทยาลัยราชภัฏพระนครศรีอยุธยา')

@php
    $strategicAsset = 'images/webaru_2026/about/strategic/';
    $missions = [
        [
            'title' => 'ผลิตและพัฒนากำลังคนขั้นสูง',
            'description' => 'พัฒนาคนทุกช่วงวัยให้มีคุณภาพ ตอบโจทย์ท้องถิ่นและมีทักษะในศตวรรษที่ 21',
            'icon' => 'graduation',
        ],
        [
            'title' => 'พัฒนางานวิจัยและนวัตกรรม',
            'description' => 'สร้างผลงานวิจัยที่ตอบสนองความต้องการและเกิดผลต่อการพัฒนาท้องถิ่น',
            'icon' => 'flask',
        ],
        [
            'title' => 'พัฒนาท้องถิ่น',
            'description' => 'ร่วมพัฒนาชุมชนให้เข้มแข็ง บริหารจัดการตนเองและทรัพยากรได้อย่างยั่งยืน',
            'icon' => 'sprout',
        ],
        [
            'title' => 'พัฒนามหาวิทยาลัย',
            'description' => 'พัฒนาองค์กรสู่มหาวิทยาลัยดิจิทัล พร้อมบริหารจัดการอย่างมีประสิทธิภาพ',
            'icon' => 'building',
        ],
        [
            'title' => 'สร้างคุณค่าทุนทางวัฒนธรรมและภูมิอยุธยา',
            'description' => 'สืบสาน รักษา และต่อยอดภูมิปัญญาแห่งเมืองมรดกโลก',
            'icon' => 'lotus',
        ],
    ];
    $statutoryMissions = [
        'แสวงหาความจริงเพื่อความเป็นเลิศทางวิชาการ โดยใช้ภูมิปัญญาท้องถิ่น ไทย และสากล',
        'ผลิตบัณฑิตที่มีความรู้คู่คุณธรรม ผูกพันกับท้องถิ่น และส่งเสริมการเรียนรู้ตลอดชีวิตในชุมชน',
        'เสริมสร้างความเข้าใจและความภาคภูมิใจในคุณค่าของวัฒนธรรมท้องถิ่นและของชาติ',
        'เสริมสร้างศักยภาพผู้นำชุมชน ผู้นำศาสนา และนักการเมืองท้องถิ่น ให้มีจิตสำนึกประชาธิปไตยและคุณธรรม',
        'พัฒนาวิชาชีพครูและบุคลากรทางการศึกษาให้มีคุณภาพและมาตรฐานวิชาชีพ',
        'ประสานความร่วมมือระหว่างมหาวิทยาลัย ชุมชน องค์กรปกครองส่วนท้องถิ่น และองค์กรทั้งในและต่างประเทศ',
        'ศึกษาและพัฒนาเทคโนโลยีที่เหมาะสมกับท้องถิ่น พร้อมส่งเสริมการจัดการทรัพยากรและสิ่งแวดล้อมอย่างยั่งยืน',
        'ศึกษา วิจัย ส่งเสริม และสืบสานโครงการอันเนื่องมาจากพระราชดำริเพื่อพัฒนาท้องถิ่น',
    ];
    $education = [
        [
            'title' => 'ความรู้',
            'description' =>
                'มุ่งพัฒนาผลลัพธ์การเรียนรู้ตามความต้องการของผู้มีส่วนได้ส่วนเสีย ควบคู่การปฏิบัติและการทำงานจริง',
        ],
        [
            'title' => 'สู่ปัญญา',
            'description' => 'พัฒนาทักษะเดิม เสริมทักษะใหม่ ปรับตัวต่อการเปลี่ยนแปลง และเรียนรู้ตลอดชีวิต',
        ],
        [
            'title' => 'พัฒนาสังคม',
            'description' => 'นำองค์ความรู้ไปพัฒนาชุมชน สังคมและท้องถิ่น ด้วยคุณธรรม จริยธรรม และความรับผิดชอบต่อสังคม',
        ],
    ];
    $values = [
        ['letter' => 'D', 'title' => 'ดิจิทัล', 'english' => 'Digital and Smart University'],
        ['letter' => 'C', 'title' => 'วัฒนธรรม', 'english' => 'Culture Capital and Sustainable Community'],
        [
            'letter' => 'I',
            'title' => 'นวัตกรรม',
            'english' => 'Innovation and Integration of Study, Research, and Academic Service',
        ],
        ['letter' => 'D', 'title' => 'การพัฒนา', 'english' => 'Development for Global Citizen and Global Talent'],
        [
            'letter' => 'E',
            'title' => 'ความเป็นเลิศ',
            'english' => 'Excellence of Education for Career and Collaboration',
        ],
    ];
    $performance = [
        'เชี่ยวชาญมรดกทางวัฒนธรรมและภูมิปัญญาท้องถิ่น',
        'พัฒนาทรัพยากรท้องถิ่นให้เติบโตและเกิดประโยชน์',
        'เข้าใจ เข้าถึง และมุ่งแก้ไขปัญหาท้องถิ่น',
        'มีเครือข่ายความร่วมมือกับหน่วยงานภาครัฐและเอกชนในท้องถิ่น',
    ];
    $identity = [
        ['letter' => 'H', 'title' => 'Human'],
        ['letter' => 'L', 'title' => 'Local Wisdom'],
        ['letter' => 'A', 'title' => 'Arts and Culture'],
        ['letter' => 'W', 'title' => 'World Heritage'],
    ];
    $graduates = [
        [
            'title' => 'วินัยดี',
            'description' => 'ยึดมั่นกฎหมาย ระเบียบ จรรยาบรรณ คุณธรรม และเป็นพลเมืองดี',
            'icon' => 'clipboard',
        ],
        [
            'title' => 'มีจิตอาสา',
            'description' => 'เสียสละเพื่อส่วนรวม ใช้ความรู้ร่วมแก้ปัญหาและพัฒนาสังคม',
            'icon' => 'heart',
        ],
        [
            'title' => 'นำพาเทคโนโลยี',
            'description' => 'บูรณาการทักษะแห่งศตวรรษที่ 21 สร้างนวัตกรรมและเรียนรู้ตลอดชีวิต',
            'icon' => 'laptop',
        ],
        [
            'title' => 'มีภาวะผู้นำ',
            'description' => 'กล้าคิด กล้าตัดสินใจ สื่อสารดี และทำงานร่วมกับผู้อื่นได้',
            'icon' => 'users',
        ],
    ];
    $culture = [
        ['title' => 'ร่วมคิด', 'description' => 'มีส่วนร่วมกำหนดทิศทางและพัฒนาองค์กร'],
        ['title' => 'ร่วมทำ', 'description' => 'ทำงานร่วมกันเพื่อบรรลุเป้าหมายของมหาวิทยาลัย'],
        ['title' => 'น้อมนำศาสตร์พระราชา', 'description' => 'ประยุกต์ศาสตร์พระราชาในการพัฒนาองค์กรและท้องถิ่น'],
        ['title' => 'อย่างยั่งยืน', 'description' => 'พัฒนาองค์กรสมรรถนะสูงและเป็นที่พึ่งของสังคม'],
    ];
@endphp

@push('styles')
    <style>
        .aru-strategic {
            --st-red: #981b25;
            --st-deep: #75111e;
            --st-gold: #eebc25;
            --st-ink: #17243a;
            --st-cream: #fcf8ed;
            --st-border: #e9dfcf;
            color: var(--st-ink);
            background: #fff;
        }

        .aru-strategic .st-hero {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            background: linear-gradient(105deg, #fffcf4, #f7e7b7);
        }

        .aru-strategic .st-hero::before {
            content: '';
            position: absolute;
            z-index: -1;
            inset: 0;
            pointer-events: none;
            background: url('{{ asset($strategicAsset . 'strategic-hero-bg.svg') }}') center bottom / max(100%, 3440px) auto no-repeat;
        }

        .aru-strategic .st-hero-inner {
            min-height: 390px;
            display: grid;
            grid-template-columns: minmax(0, 1.02fr) minmax(0, 1fr);
            align-items: center;
            gap: 1.2rem;
        }

        .aru-strategic .st-hero-copy {
            padding: 2.4rem 0 4rem;
            position: relative;
            z-index: 1;
        }

        .aru-strategic .st-kicker {
            font-size: clamp(.72rem, 1.05vw, .98rem);
            font-weight: 700;
            letter-spacing: .12em;
            margin: 0 0 .85rem;
        }

        .aru-strategic h1 {
            font-size: clamp(1.5rem, 2.8vw, 2.5rem);
            line-height: 1.35;
            font-weight: 800;
            color: var(--st-red);
            margin: 0;
        }

        .aru-strategic .st-lead {
            margin: .65rem 0 0;
            font-size: clamp(1rem, 1.4vw, 1.35rem);
            line-height: 1.55;
            font-weight: 500;
        }

        .aru-strategic .st-accent {
            display: block;
            width: 4.4rem;
            height: 4px;
            margin-top: 1.25rem;
            background: var(--st-gold);
        }

        .aru-strategic .st-hero-art {
            display: block;
            width: 100%;
            height: 390px;
            object-fit: contain;
            object-position: center bottom;
            transform: translateY(34px) scale(1.08);
            transform-origin: bottom center;
        }

        .aru-strategic .st-content {
            padding-block: 1.7rem 3.5rem;
        }

        .aru-strategic .st-section {
            margin-top: clamp(1.7rem, 3vw, 3rem);
        }

        .aru-strategic .st-heading {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: .55rem .85rem;
            margin: 0 0 1.1rem;
            font-size: clamp(1.3rem, 1.8vw, 1.75rem);
            font-weight: 800;
            line-height: 1.4;
        }

        .aru-strategic .st-heading::before {
            content: '';
            width: 5px;
            height: 1.35em;
            flex: none;
            background: var(--st-gold);
        }

        .aru-strategic .st-heading-en {
            font-size: .75rem;
            font-weight: 600;
            color: #67707e;
            letter-spacing: .065em;
            text-transform: uppercase;
        }

        .aru-strategic .st-split {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1.1rem;
        }

        .aru-strategic .st-panel {
            padding: clamp(1.25rem, 2vw, 2rem);
            border-radius: 14px;
            border: 1px solid var(--st-border);
            background: var(--st-cream);
            overflow: hidden;
            position: relative;
        }

        .aru-strategic .st-panel>* {
            position: relative;
        }

        .aru-strategic .st-panel--vision {
            color: #fff;
            background: linear-gradient(125deg, var(--st-red), var(--st-deep));
            border-color: transparent;
        }

        .aru-strategic .st-panel--vision .st-heading-en {
            color: #f8df96;
        }

        .aru-strategic .st-philosophy {
            min-height: 115px;
            display: grid;
            place-items: center;
            padding: 1rem 0;
            color: var(--st-red);
            font-size: clamp(1.3rem, 2vw, 1.8rem);
            line-height: 1.7;
            font-weight: 750;
            text-align: center;
        }

        .aru-strategic .st-vision-content {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 1.25rem;
            align-items: center;
        }

        .aru-strategic .st-vision-copy {
            font-size: clamp(.95rem, 1.15vw, 1.12rem);
            line-height: 1.8;
            margin: 0;
        }

        .aru-strategic .st-year {
            font-weight: 850;
            font-size: clamp(2.4rem, 4vw, 4.5rem);
            line-height: 1;
            color: #f7d36d;
            border-left: 1px solid #f6d77d88;
            padding-left: 1.12rem;
        }

        .aru-strategic .st-five {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: .9rem;
        }

        .aru-strategic .st-card {
            border: 1px solid var(--st-border);
            border-radius: 12px;
            background: #fff;
            padding: 1.2rem .95rem;
            text-align: center;
            box-shadow: 0 3px 12px #4c28110b;
        }

        .aru-strategic .st-icon {
            display: block;
            width: 46px;
            height: 46px;
            margin: 0 auto .8rem;
            color: var(--st-red);
        }

        .aru-strategic .st-card h3 {
            margin: 0 0 .5rem;
            font-size: 1.04rem;
            font-weight: 750;
            line-height: 1.5;
        }

        .aru-strategic .st-card p {
            margin: 0;
            font-size: .89rem;
            line-height: 1.7;
            color: #535e6b;
        }

        .aru-strategic .st-laws {
            margin-top: 1rem;
            border: 1px solid var(--st-border);
            border-radius: 10px;
            background: var(--st-cream);
        }

        .aru-strategic .st-laws-body {
            padding: 0 1.25rem 1.25rem;
            line-height: 1.8;
        }

        .aru-strategic .st-laws-body ol {
            list-style: decimal;
            padding-left: 1.6rem;
            margin: .6rem 0;
        }

        .aru-strategic .st-laws-body li {
            padding: .2rem 0;
        }

        .aru-strategic .st-quote {
            font-size: clamp(1.4rem, 2.4vw, 2.1rem);
            color: var(--st-red);
            font-weight: 800;
            text-align: center;
            margin: .6rem 0 1.4rem;
            line-height: 1.5;
        }

        .aru-strategic .st-three {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
            text-align: center;
        }

        .aru-strategic .st-education-item {
            padding: .8rem 1.1rem;
            border-left: 1px solid var(--st-border);
        }

        .aru-strategic .st-education-item:first-child {
            border-left: 0;
        }

        .aru-strategic .st-education-item h3 {
            font-size: 1.16rem;
            font-weight: 750;
            margin: 0 0 .35rem;
        }

        .aru-strategic .st-education-item p {
            font-size: .92rem;
            line-height: 1.7;
            margin: 0;
            color: #535e6b;
        }

        .aru-strategic .st-value {
            position: relative;
            overflow: hidden;
            min-height: 195px;
            padding: 1rem .75rem 2rem;
            background: linear-gradient(180deg, #fff 15%, #fff9eb 100%);
        }

        .aru-strategic .st-value::after {
            content: '';
            position: absolute;
            inset: auto 0 0;
            height: 32px;
            background: url('data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%20280%2040%22%20preserveAspectRatio%3D%22none%22%3E%3Cpath%20d%3D%22M0%2023C100%2042%20135%2028%20280%203V40H0Z%22%20fill%3D%22%23F7DEA0%22%20fill-opacity%3D%22.45%22%2F%3E%3Cpath%20d%3D%22M0%2019C93%2042%20167%2031%20280%203%22%20fill%3D%22none%22%20stroke%3D%22%23D9A31F%22%20stroke-width%3D%22.8%22%2F%3E%3Cpath%20d%3D%22M0%2022C93%2044%20167%2033%20280%207%22%20fill%3D%22none%22%20stroke%3D%22%23D9A31F%22%20stroke-width%3D%22.8%22%2F%3E%3Cpath%20d%3D%22M0%2025C93%2046%20167%2035%20280%2011%22%20fill%3D%22none%22%20stroke%3D%22%23D9A31F%22%20stroke-width%3D%22.8%22%2F%3E%3Cpath%20d%3D%22M0%2028C93%2048%20167%2037%20280%2015%22%20fill%3D%22none%22%20stroke%3D%22%23D9A31F%22%20stroke-width%3D%22.8%22%2F%3E%3Cpath%20d%3D%22M0%2031C93%2050%20167%2039%20280%2019%22%20fill%3D%22none%22%20stroke%3D%22%23D9A31F%22%20stroke-width%3D%22.8%22%2F%3E%3C%2Fsvg%3E') center bottom / 100% 100% no-repeat;
            opacity: .85;
            pointer-events: none;
        }

        .aru-strategic .st-letter {
            font-family: Georgia, serif;
            color: var(--st-red);
            font-size: 3.5rem;
            font-weight: 700;
            line-height: 1.1;
            display: block;
            margin-bottom: .25rem;
        }

        .aru-strategic .st-value h3 {
            margin: 0 0 .5rem;
            font-size: 1.13rem;
        }

        .aru-strategic .st-value p {
            font-size: .8rem;
            line-height: 1.5;
        }

        .aru-strategic .st-identity-panel {
            border: 1px solid var(--st-border);
            border-radius: 12px;
            overflow: hidden;
            background: var(--st-cream);
        }

        .aru-strategic .st-band {
            background: linear-gradient(90deg, var(--st-red), #aa2336);
            color: #fff;
            padding: .8rem 1.15rem;
            font-size: 1.2rem;
            font-weight: 750;
            margin: 0;
        }

        .aru-strategic .st-identity-body {
            padding: 1.25rem;
        }

        .aru-strategic .st-identity-name {
            text-align: center;
            color: var(--st-red);
            font-size: clamp(1.5rem, 2.3vw, 2.12rem);
            font-weight: 850;
            margin: 0;
        }

        .aru-strategic .st-local {
            font-size: 1.13rem;
            font-weight: 750;
            text-align: center;
            margin: .25rem 0 .9rem;
        }

        .aru-strategic .st-performance-list {
            padding-left: 1.25rem;
            list-style: disc;
            margin: 0;
            font-size: .91rem;
            line-height: 1.75;
            color: #3b4654;
        }

        .aru-strategic .st-hlaw {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            text-align: center;
            gap: .25rem;
            margin: .5rem 0 1.15rem;
        }

        .aru-strategic .st-hlaw>div {
            padding: .3rem;
            border-left: 1px solid #e2c979;
        }

        .aru-strategic .st-hlaw>div:first-child {
            border-left: 0;
        }

        .aru-strategic .st-hlaw strong {
            color: var(--st-red);
            font-size: 2.2rem;
            display: block;
            font-weight: 850;
        }

        .aru-strategic .st-hlaw span {
            display: block;
            font-size: .75rem;
            line-height: 1.35;
            font-weight: 600;
        }

        .aru-strategic .st-identity-quote {
            font-size: 1rem;
            line-height: 1.7;
            text-align: center;
            font-weight: 650;
            margin: 0;
        }

        .aru-strategic .st-four {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1rem;
        }

        .aru-strategic .st-culture {
            background: linear-gradient(110deg, #fdf9ef, #fff4d9);
            border: 1px solid var(--st-border);
            border-radius: 14px;
            padding: 1.5rem;
        }

        .aru-strategic .st-culture .st-quote {
            font-size: clamp(1.2rem, 1.8vw, 1.6rem);
        }

        .aru-strategic .st-culture-item {
            text-align: center;
            padding: .5rem;
        }

        .aru-strategic .st-culture-item h3 {
            color: var(--st-red);
            font-weight: 750;
            margin: 0 0 .3rem;
        }

        .aru-strategic .st-culture-item p {
            margin: 0;
            color: #535e6b;
            font-size: .9rem;
            line-height: 1.7;
        }

        @media(max-width:920px) {
            .aru-strategic .st-hero-inner {
                min-height: 320px;
            }

            .aru-strategic .st-hero-art {
                height: 320px;
            }

            .aru-strategic .st-five {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .aru-strategic .st-vision-content {
                grid-template-columns: 1fr;
                gap: .8rem;
            }

            .aru-strategic .st-year {
                border-left: 0;
                border-top: 1px solid #f6d77d88;
                padding: .75rem 0 0;
            }
        }

        @media(max-width:767px) {
            .aru-strategic .st-hero-inner {
                grid-template-columns: 1fr;
                gap: 0;
                min-height: 0;
            }

            .aru-strategic .st-hero-copy {
                padding: 1.8rem 0 0;
            }

            .aru-strategic .st-hero::before {
                top: auto;
                height: min(70vw, 315px);
                background-size: auto 100%;
                background-position: 57% bottom;
            }

            .aru-strategic .st-hero-art {
                height: min(66vw, 300px);
                transform: translateY(12%) scale(1.13);
            }

            .aru-strategic .st-split,
            .aru-strategic .st-three {
                grid-template-columns: 1fr;
            }

            .aru-strategic .st-five,
            .aru-strategic .st-four {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: .7rem;
            }

            .aru-strategic .st-education-item {
                border-left: 0;
                border-top: 1px solid var(--st-border);
            }

            .aru-strategic .st-education-item:first-child {
                border-top: 0;
            }

            .aru-strategic .st-philosophy {
                min-height: 100px;
            }

            .aru-strategic .st-card {
                padding: 1rem .65rem;
            }
        }

        @media(max-width:380px) {

            .aru-strategic .st-five,
            .aru-strategic .st-four {
                grid-template-columns: 1fr;
            }

            .aru-strategic .st-kicker {
                letter-spacing: .055em;
            }
        }

        .aru-strategic {
            --waves: url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%20500%2050%22%20preserveAspectRatio%3D%22none%22%3E%3Cpath%20d%3D%22M0%203%20C65%204%2088%2062%20210%2056%20S360%2062%20412%2033%20Q457%205%20500%203%22%20stroke%3D%22%23dba62d%22%20stroke-opacity%3D%22.54%22%20fill%3D%22none%22%2F%3E%3Cpath%20d%3D%22M0%208%20C65%209%2088%2062%20210%2056%20S360%2062%20412%2037%20Q457%2010%20500%208%22%20stroke%3D%22%23dba62d%22%20stroke-opacity%3D%22.54%22%20fill%3D%22none%22%2F%3E%3Cpath%20d%3D%22M0%2013%20C65%2014%2088%2062%20210%2056%20S360%2062%20412%2041%20Q457%2015%20500%2013%22%20stroke%3D%22%23dba62d%22%20stroke-opacity%3D%22.54%22%20fill%3D%22none%22%2F%3E%3Cpath%20d%3D%22M0%2018%20C65%2019%2088%2062%20210%2056%20S360%2062%20412%2045%20Q457%2020%20500%2018%22%20stroke%3D%22%23dba62d%22%20stroke-opacity%3D%22.54%22%20fill%3D%22none%22%2F%3E%3Cpath%20d%3D%22M0%2023%20C65%2024%2088%2062%20210%2056%20S360%2062%20412%2049%20Q457%2025%20500%2023%22%20stroke%3D%22%23dba62d%22%20stroke-opacity%3D%22.54%22%20fill%3D%22none%22%2F%3E%3Cpath%20d%3D%22M0%2028%20C65%2029%2088%2062%20210%2056%20S360%2062%20412%2053%20Q457%2030%20500%2028%22%20stroke%3D%22%23dba62d%22%20stroke-opacity%3D%22.54%22%20fill%3D%22none%22%2F%3E%3Cpath%20d%3D%22M0%2033%20C65%2034%2088%2062%20210%2056%20S360%2062%20412%2057%20Q457%2035%20500%2033%22%20stroke%3D%22%23dba62d%22%20stroke-opacity%3D%22.54%22%20fill%3D%22none%22%2F%3E%3Cpath%20d%3D%22M0%2038%20C65%2039%2088%2062%20210%2056%20S360%2062%20412%2061%20Q457%2040%20500%2038%22%20stroke%3D%22%23dba62d%22%20stroke-opacity%3D%22.54%22%20fill%3D%22none%22%2F%3E%3Cpath%20d%3D%22M0%2043%20C65%2044%2088%2062%20210%2056%20S360%2062%20412%2065%20Q457%2045%20500%2043%22%20stroke%3D%22%23dba62d%22%20stroke-opacity%3D%22.54%22%20fill%3D%22none%22%2F%3E%3C%2Fsvg%3E");
            --st-red: #920d20;
            --st-ink: #10182d;
            --st-border: #eee9df;
        }

        .aru-strategic .st-kicker {
            font-weight: 500;
            letter-spacing: .055em;
            margin-bottom: .4rem;
        }

        .aru-strategic .st-content {
            padding-block: 1.25rem;
        }

        .aru-strategic .st-section {
            margin-top: 1.35rem;
        }

        .aru-strategic .st-section[aria-labelledby="st-values-title"] {
            margin-top: clamp(2rem, 3vw, 3rem);
        }

        .aru-strategic .st-heading {
            margin: 0 0 .65rem;
            font-size: clamp(1.42rem, 2.45vw, 1.88rem);
            line-height: 1.25;
        }

        .aru-strategic .st-heading::before {
            height: .86em;
            width: 6px;
        }

        .aru-strategic .st-panel,
        .aru-strategic .st-identity-panel,
        .aru-strategic .st-culture {
            background: var(--waves) center bottom/100% 45px no-repeat, #fdf9ef;
        }

        .aru-strategic .st-panel {
            padding: .9rem 1.35rem 1.15rem;
            border: 0;
        }

        .aru-strategic .st-panel--vision {
            background: var(--waves) right bottom -9px/100% 42px no-repeat, linear-gradient(115deg, #970c20, #780919);
        }

        .aru-strategic .st-philosophy {
            min-height: 0;
            padding: .5rem 0;
            font-style: italic;
            text-wrap: balance;
            line-height: 1.45;
            margin: 0;
            font-size: clamp(1.25rem, 2.25vw, 1.85rem);
        }

        .aru-strategic .st-vision-copy {
            line-height: 1.55;
            text-wrap: pretty;
        }

        .aru-strategic .st-year {
            position: relative;
            font-style: italic;
            font-size: clamp(3rem, 5.2vw, 4.7rem);
        }

        .aru-strategic .st-year::after {
            content: '';
            position: absolute;
            left: 20%;
            bottom: -.3em;
            width: 76%;
            height: .24em;
            border-top: 3px solid #ffeabc;
            border-radius: 50%;
            transform: rotate(-7deg);
        }

        .aru-strategic .st-card {
            box-shadow: 0 4px 8px #59411712;
        }

        .aru-strategic .st-mission-card {
            padding: 1rem .85rem;
        }

        .aru-strategic .st-mission-card h3,
        .aru-strategic .st-four .st-card h3 {
            font-size: 1.1rem;
            text-wrap: balance;
        }

        .aru-strategic .st-laws h3 {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: 1rem 1.25rem .5rem;
            font-size: 1.15rem;
            font-weight: 700;
            margin: 0;
        }

        .aru-strategic .st-laws h3 svg {
            color: var(--st-red);
            flex: none;
        }

        .aru-strategic .st-culture>.st-four {
            grid-column: 1/-1;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #e5d6b7;
        }

        .aru-strategic .st-band span {
            font-size: .85rem;
            font-weight: 500;
        }

        .aru-strategic .st-identity-body .st-performance-list,
        .aru-strategic .st-identity-body .st-identity-quote {
            margin: 1rem .6rem 1.5rem;
        }

        .aru-strategic .st-icon {
            width: 58px;
            height: 58px;
            margin-bottom: .3rem;
        }

        .aru-strategic .st-quote {
            font-style: italic;
            margin: .15rem 0 .85rem;
            text-wrap: balance;
        }

        .aru-strategic .st-section[aria-labelledby="st-education-title"] .st-quote {
            display: flex;
            align-items: center;
            gap: 1.2rem;
            justify-content: center;
        }

        .aru-strategic #st-education-title {
            margin: 0;
        }

        .aru-strategic .st-education-item {
            padding: .15rem .7rem;
        }

        .aru-strategic .st-education-item p {
            line-height: 1.5;
        }

        .aru-strategic .st-value {
            min-height: 0;
            padding: .4rem .6rem 1.6rem;
        }

        .aru-strategic .st-value h3,
        .aru-strategic .st-letter {
            margin: 0;
        }

        .aru-strategic .st-value p {
            position: relative;
            z-index: 1;
        }

        .aru-strategic .st-band {
            padding: .38rem 1.25rem;
            font-size: 1.35rem;
        }

        .aru-strategic .st-identity-body {
            padding: .5rem .75rem;
        }

        .aru-strategic .st-local,
        .aru-strategic .st-hlaw {
            margin: 0;
        }

        .aru-strategic .st-hlaw strong {
            line-height: 1.1;
        }

        .aru-strategic .st-hlaw span {
            text-transform: uppercase;
        }

        .aru-strategic .st-four .st-card {
            box-shadow: none;
            border: 0;
            border-radius: 0;
            background: none;
            padding: .5rem .8rem;
        }

        .aru-strategic .st-four .st-icon {
            width: 45px;
            height: 45px;
        }

        .aru-strategic .st-culture {
            padding: 1rem 1.35rem .55rem;
        }

        .aru-strategic .st-culture .st-quote,
        .aru-strategic .st-culture .st-heading {
            margin: 0;
        }

        @media(min-width:768px) {
            .aru-strategic .st-hero {
                --banner: clamp(245px, 25vw, 370px);
            }

            .aru-strategic .st-hero::before {
                background-size: max(100%, calc(var(--banner) * 7.82)) 100%;
                background-position: 52% bottom;
            }

            .aru-strategic .st-hero-inner {
                min-height: var(--banner);
                grid-template-columns: 46% 54%;
                gap: 0;
            }

            .aru-strategic .st-hero-copy {
                padding: 2.5rem 0 1.8rem;
            }

            .aru-strategic h1 {
                line-height: 1.23;
            }

            .aru-strategic .st-lead {
                font-size: clamp(1.06rem, 1.94vw, 1.55rem);
                margin-top: .35rem;
            }

            .aru-strategic .st-hero-art {
                height: var(--banner);
                transform: translateY(16%) scale(1.285);
                transform-origin: 50% bottom;
            }

            .aru-strategic .st-split {
                grid-template-columns: minmax(0, 46fr) minmax(0, 54fr);
            }

            .aru-strategic .st-four .st-card+.st-card {
                border-left: 1px solid #d6c8aa;
            }

            .aru-strategic .st-culture {
                display: grid;
                grid-template-columns: auto 1fr;
                align-items: center;
            }

            .aru-strategic .st-culture .st-heading {
                padding-right: 2rem;
                border-right: 1px solid #d7ad4c;
            }

            .aru-strategic #st-education-title+.st-quote::before,
            .aru-strategic #st-education-title+.st-quote::after {
                content: '';
                width: 12%;
                height: 2px;
                background: linear-gradient(90deg, transparent, #d5ae45);
            }

            .aru-strategic #st-education-title+.st-quote::after {
                transform: rotate(180deg);
            }
        }

        @media(min-width:768px) and (max-width:1199px) {
            .aru-strategic .webaru-container:not(.aru-about-trail ol) {
                width: 94%;
                max-width: none;
                padding-inline: 0;
            }

            .aru-strategic .st-five {
                gap: .65rem;
            }

            .aru-strategic .st-panel {
                padding: .7rem 1rem .9rem;
            }

            .aru-strategic .st-vision-content {
                gap: .6rem;
            }

            .aru-strategic .st-vision-copy {
                font-size: .92rem;
            }

            .aru-strategic .st-hero-art {
                transform: translateY(16%) scale(1.31);
            }
        }

        @media(max-width:767px) {
            .aru-strategic .st-culture .st-heading {
                margin-bottom: .75rem;
            }

            .aru-strategic .st-hlaw span {
                font-size: .68rem;
                overflow-wrap: anywhere;
            }

            .aru-strategic .st-split {
                grid-template-columns: minmax(0, 1fr);
            }
        }
    </style>
@endpush

@section('content')
    <div class="aru-strategic" id="home">
        <svg xmlns="http://www.w3.org/2000/svg" width="0" height="0" aria-hidden="true" focusable="false"
            style="position:absolute;overflow:hidden">
            <defs>
                <symbol id="st-graduation" viewBox="0 0 48 48">
                    <path d="m3 18 21-10 21 10-21 10L3 18Zm9 6v10c7 6 17 6 24 0V24m9-6v14" />
                </symbol>
                <symbol id="st-flask" viewBox="0 0 48 48">
                    <path d="M17 5h14m-11 0v13L7 37a4 4 0 0 0 3 6h28a4 4 0 0 0 3-6L28 18V5M13 30h22m-15 6h1m8-2h1" />
                </symbol>
                <symbol id="st-sprout" viewBox="0 0 48 48">
                    <path
                        d="M24 40V22C24 10 34 5 44 6c0 11-7 18-20 18M24 25C24 12 13 8 4 9c0 11 8 17 20 17M5 38c7-3 14-3 19 1 6-4 13-4 19-1" />
                </symbol>
                <symbol id="st-building" viewBox="0 0 48 48">
                    <path d="M4 17 24 5l20 12M6 18h36M9 40h30M5 44h38M12 20v18m8-18v18m8-18v18m8-18v18" />
                </symbol>
                <symbol id="st-lotus" viewBox="0 0 48 48">
                    <path
                        d="M24 41C10 40 4 31 3 18c10 0 18 5 21 15 3-10 11-15 21-15-1 13-7 22-21 23Zm0-8C14 23 15 12 24 5c9 7 10 18 0 28Z" />
                </symbol>
                <symbol id="st-clipboard" viewBox="0 0 48 48">
                    <path d="M17 9H9v34h30V9h-8M17 5h14v9H17zM15 28l6 6 13-14" />
                </symbol>
                <symbol id="st-heart" viewBox="0 0 48 48">
                    <path
                        d="M24 27 9 13C3 6 12 0 18 6l6 6 6-6c6-6 15 0 9 7L24 27ZM4 39l9-8h10c5 0 5 7 0 7h-6m10-5 11-4c6-2 8 4 3 7l-13 8H13" />
                </symbol>
                <symbol id="st-laptop" viewBox="0 0 48 48">
                    <path d="M10 8h28v26H10zM4 38h40l-4 5H8z" />
                </symbol>
                <symbol id="st-users" viewBox="0 0 48 48">
                    <circle cx="24" cy="11" r="6" />
                    <circle cx="8" cy="19" r="5" />
                    <circle cx="40" cy="19" r="5" />
                    <path d="M13 42v-8c0-13 22-13 22 0v8M2 42v-7c0-6 6-9 11-7m33 14v-7c0-6-6-9-11-7" />
                </symbol>
            </defs>
        </svg>
        <x-webaru.about-breadcrumb title="ปรัชญา พันธกิจ วิสัยทัศน์" />
        <section class="st-hero" aria-labelledby="strategic-title">

            <div class="webaru-container st-hero-inner">
                <div class="st-hero-copy">
                    <p lang="en" class="st-kicker">PHILOSOPHY · MISSION · VISION</p>
                    <h1 id="strategic-title">ปรัชญา พันธกิจ วิสัยทัศน์</h1>
                    <p class="st-lead">ทิศทางสู่การพัฒนาท้องถิ่นอย่างยั่งยืน</p>
                    <span class="st-accent" aria-hidden="true"></span>
                </div>
                <img class="st-hero-art" src="{{ asset($strategicAsset . 'strategic-hero-people.png') }}" width="1536"
                    height="1024" alt="ภาพประกอบอาจารย์และนักศึกษาเรียนรู้ร่วมกัน พร้อมปลาตะเพียนและดอกบัวสีทอง"
                    fetchpriority="high" decoding="async">
            </div>
        </section>
        <div class="webaru-container st-content">
            <div class="st-split">
                <section class="st-panel" aria-labelledby="st-philosophy-title">
                    <h2 class="st-heading" id="st-philosophy-title">ปรัชญา <span class="st-heading-en"
                            lang="en">Philosophy</span></h2>
                    <blockquote class="st-philosophy">“คุณธรรม นำความรู้ สู่การพัฒนาท้องถิ่น สานศิลป์มรดกโลก”</blockquote>
                </section>
                <section class="st-panel st-panel--vision" aria-labelledby="st-vision-title">
                    <h2 class="st-heading" id="st-vision-title">วิสัยทัศน์ <span class="st-heading-en"
                            lang="en">Vision</span></h2>
                    <div class="st-vision-content">
                        <p class="st-vision-copy">
                            เป็นมหาวิทยาลัยราชภัฏที่มีความเป็นเลิศด้านการพัฒนานวัตกรรมที่สอดคล้องกับการศึกษาและพัฒนาท้องถิ่นอย่างยั่งยืน
                            ด้วยทุนทางวัฒนธรรมแห่งเมืองมรดกโลก ภายในปี 2570</p><span class="st-year"
                            aria-hidden="true">2570</span>
                    </div>
                </section>
            </div>
            <section class="st-section" aria-labelledby="st-mission-title">
                <h2 class="st-heading" id="st-mission-title">พันธกิจ <span class="st-heading-en"
                        lang="en">Mission</span></h2>
                <div class="st-five">
                    @foreach ($missions as $mission)
                        <article class="st-card st-mission-card">
                            <svg class="st-icon" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.3"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <use href="#st-{{ $mission['icon'] }}" />
                            </svg>
                            <h3>{{ $mission['title'] }}</h3>
                            <p>{{ $mission['description'] }}</p>
                        </article>
                    @endforeach
                </div>
                <section class="st-laws">
                    <h3><svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.6" aria-hidden="true">
                            <path d="M8 4H4v17h16V4h-4M9 2h6v5H9zM8 11h8M8 15h8" />
                        </svg>ภารกิจตามพระราชบัญญัติมหาวิทยาลัยราชภัฏ พ.ศ. 2547</h3>
                    <div class="st-laws-body">
                        <p>มาตรา 7 และ 8 กำหนดให้มหาวิทยาลัยเป็นสถาบันอุดมศึกษาเพื่อพัฒนาท้องถิ่น มีหน้าที่จัดการศึกษา วิจัย
                            บริการวิชาการ ถ่ายทอดเทคโนโลยี ทำนุบำรุงศิลปวัฒนธรรม และผลิตและพัฒนาครู โดยมีภารกิจสำคัญดังนี้
                            (สรุปสาระสำคัญ)</p>
                        <ol>
                            @foreach ($statutoryMissions as $mission)
                                <li>{{ $mission }}</li>
                            @endforeach
                        </ol>
                    </div>
                </section>
            </section>
            <section class="st-section" aria-labelledby="st-education-title">
                <h2 class="st-heading" id="st-education-title">ปรัชญาการศึกษา <span class="st-heading-en"
                        lang="en">Educational Philosophy</span></h2>
                <blockquote class="st-quote">“ความรู้ สู่ปัญญา พัฒนาสังคม”</blockquote>
                <div class="st-three">
                    @foreach ($education as $item)
                        <article class="st-education-item">
                            <h3>{{ $item['title'] }}</h3>
                            <p>{{ $item['description'] }}</p>
                        </article>
                    @endforeach
                </div>
            </section>
            <section class="st-section" aria-labelledby="st-values-title">
                <h2 class="st-heading" id="st-values-title">ค่านิยมองค์กร <span class="st-heading-en"
                        lang="en">Core Values</span></h2>
                <div class="st-five">
                    @foreach ($values as $value)
                        <article class="st-card st-value"><span class="st-letter"
                                lang="en">{{ $value['letter'] }}</span>
                            <h3>{{ $value['title'] }}</h3>
                            <p lang="en">{{ $value['english'] }}</p>
                        </article>
                    @endforeach
                </div>
            </section>
            <div class="st-section st-split">
                <section class="st-identity-panel" aria-labelledby="st-performance-title">
                    <h2 id="st-performance-title" class="st-band">สมรรถนะ <span lang="en">(Performance)</span></h2>
                    <div class="st-identity-body">
                        <p class="st-identity-name" lang="en">LOCAL WISDOM</p>
                        <p class="st-local">ปัญญาของท้องถิ่น</p>
                        <ul class="st-performance-list">
                            @foreach ($performance as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                </section>
                <section class="st-identity-panel" aria-labelledby="st-identity-title">
                    <h2 id="st-identity-title" class="st-band">อัตลักษณ์ <span lang="en">(Identity)</span></h2>
                    <div class="st-identity-body">
                        <div class="st-hlaw" lang="en">
                            @foreach ($identity as $item)
                                <div><strong>{{ $item['letter'] }}</strong><span>{{ $item['title'] }}</span></div>
                            @endforeach
                        </div>
                        <blockquote class="st-identity-quote">“หล่อหลอมการพัฒนากำลังคน ด้วยภูมิปัญญาอันทรงคุณค่า สืบสาน
                            รักษา ศิลปวัฒนธรรมแห่งเมืองมรดกโลก”</blockquote>
                    </div>
                </section>
            </div>
            <section class="st-section" aria-labelledby="st-graduates-title">
                <h2 class="st-heading" id="st-graduates-title">คุณลักษณะบัณฑิตที่พึงประสงค์</h2>
                <div class="st-four">
                    @foreach ($graduates as $item)
                        <article class="st-card"><svg class="st-icon" viewBox="0 0 48 48" fill="none"
                                stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <use href="#st-{{ $item['icon'] }}" />
                            </svg>
                            <h3>{{ $item['title'] }}</h3>
                            <p>{{ $item['description'] }}</p>
                        </article>
                    @endforeach
                </div>
            </section>
            <section class="st-section st-culture" aria-labelledby="st-culture-title">
                <h2 class="st-heading" id="st-culture-title">วัฒนธรรมองค์กร</h2>
                <blockquote class="st-quote">“ร่วมคิด ร่วมทำ น้อมนำศาสตร์พระราชาเพื่อการพัฒนาองค์กร และท้องถิ่น
                    อย่างยั่งยืน”</blockquote>
                <div class="st-four">
                    @foreach ($culture as $item)
                        <article class="st-culture-item">
                            <h3>{{ $item['title'] }}</h3>
                            <p>{{ $item['description'] }}</p>
                        </article>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
@endsection
