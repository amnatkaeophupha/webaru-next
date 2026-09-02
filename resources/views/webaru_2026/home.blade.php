@extends('webaru_2026.layouts.app')

@section('title', 'มหาวิทยาลัยราชภัฏพระนครศรีอยุธยา')
@section('description', 'มหาวิทยาลัยราชภัฏพระนครศรีอยุธยา มหาวิทยาลัยแห่งเมืองมรดกโลก')

@section('content')

    @php
        $heroSlides = [
            [
                'desktop_image' => 'slide-01-desktop.webp',
                'mobile_image' => 'slide-01-mobile.webp',
                'alt' => 'วัดไชยวัฒนาราม มรดกโลกแห่งพระนครศรีอยุธยา',
            ],
            [
                'desktop_image' => 'slide-02-desktop.webp',
                'mobile_image' => 'slide-02-mobile.webp',
                'alt' => 'อาคารมหาวิทยาลัยราชภัฏพระนครศรีอยุธยาริมสระน้ำ',
            ],
        ];

        $quickServices = [
            [
                'label' => 'ระบบสารสนเทศมหาวิทยาลัย (UMIS)',
                'subtitle' => 'ระบบสารสนเทศสำหรับบุคลากร นักศึกษา และผู้สำเร็จการศึกษา',
                'url' => '#services',
                'card_class' => 'border-[#CFE4F1] bg-[#F0F7FB] hover:border-[#A9D0E3]',
                'number_class' => 'bg-[#DCEEF6] text-[#39799B] group-hover:bg-[#39799B] group-hover:text-white',
                'accent_class' => 'bg-[#39799B]',
                'focus_class' => 'focus-visible:outline-[#39799B]',
            ],
            [
                'label' => 'ค้นหาเบอร์โทรศัพท์ภายในมหาวิทยาลัย (Phonebook)',
                'subtitle' => 'รายชื่อบุคลากร มหาวิทยาลัยราชภัฏพระนครศรีอยุธยา',
                'url' => '#contact',
                'card_class' => 'border-[#EADDBA] bg-[#FBF6EA] hover:border-[#DDC98F]',
                'number_class' => 'bg-[#F1E5C5] text-[#85641F] group-hover:bg-[#9A7628] group-hover:text-white',
                'accent_class' => 'bg-[#9A7628]',
                'focus_class' => 'focus-visible:outline-[#9A7628]',
            ],
            [
                'label' => 'การประเมินคุณธรรมและความโปร่งใส (ITA)',
                'subtitle' => 'การประเมินคุณธรรมและความโปร่งใสในการดำเนินงานของหน่วยงานภาครัฐ',
                'url' => '#contact',
                'card_class' => 'border-[#CFE3D3] bg-[#EFF7F1] hover:border-[#AFCFB7]',
                'number_class' => 'bg-[#DCECDF] text-[#477A57] group-hover:bg-[#477A57] group-hover:text-white',
                'accent_class' => 'bg-[#477A57]',
                'focus_class' => 'focus-visible:outline-[#477A57]',
            ],
            [
                'label' => 'โรงเรียนสาธิตมหาวิทยาลัยราชภัฏพระนครศรีอยุธยา',
                'subtitle' => 'Demonstration School of Phranakhon Si Ayutthaya Rajabhat University',
                'url' => '#contact',
                'card_class' => 'border-[#DED3EB] bg-[#F5F1FA] hover:border-[#C6B5DA]',
                'number_class' => 'bg-[#E8DFF2] text-[#765D93] group-hover:bg-[#765D93] group-hover:text-white',
                'accent_class' => 'bg-[#765D93]',
                'focus_class' => 'focus-visible:outline-[#765D93]',
            ],
        ];

        $aruNews = [
            [
                'volume' => 11,
                'issue' => 275,
                'date' => '13 สิงหาคม 2569',

                'title' =>
                    'สำนักวิทยบริการและเทคโนโลยีสารสนเทศ เข้าร่วมกิจกรรมเนื่องในวันคล้ายวันพระราชสมภพ สมเด็จพระนางเจ้าสิริกิติ์ พระบรมราชินีนาถ พระบรมราชชนนีพันปีหลวง และวันแม่แห่งชาติ ประจำปี 2569',

                'excerpt' =>
                    'วันพุธที่ 12 สิงหาคม 2569 สำนักวิทยบริการและเทคโนโลยีสารสนเทศ พร้อมด้วยบุคลากร เข้าร่วมกิจกรรมเนื่องในวันคล้ายวันพระราชสมภพ และวันแม่แห่งชาติ ประจำปี 2569',

                'thumbnail_url' => asset('storage/webaru_2026/arunews/thumbnails/2026-08-14-110643.webp'),

                'pdf_url' => asset('storage/webaru_2026/arunews/pdfs/2026-08-14-110643.pdf'),
            ],

            [
                'volume' => 11,
                'issue' => 274,
                'date' => '13 สิงหาคม 2569',

                'title' =>
                    'สถาบันอยุธยาศึกษา จัดกิจกรรมเปิดเส้นทางเดินทัพพระเจ้าตากสินมหาราช “อรุโณทัยแห่งชัยชนะ รอยทางวีรกษัตริย์กู้แผ่นดิน” สืบสานประวัติศาสตร์เชื่อมโยงเครือข่าย สู่การท่องเที่ยวเชิงวัฒนธรรม',

                'excerpt' => null,

                'thumbnail_url' => asset('storage/webaru_2026/arunews/thumbnails/2026-08-14-110414.webp'),

                'pdf_url' => asset('storage/webaru_2026/arunews/pdfs/2026-08-14-110414.pdf'),
            ],

            [
                'volume' => 11,
                'issue' => 273,
                'date' => '13 สิงหาคม 2569',

                'title' => 'คณะมนุษยศาสตร์และสังคมศาสตร์ ลงพื้นที่แนะแนวการศึกษาต่อ ณ โรงเรียนวรดิตถ์วิทยาประสูทน์',

                'excerpt' => null,

                'thumbnail_url' => asset('storage/webaru_2026/arunews/thumbnails/2026-08-14-110110.webp'),

                'pdf_url' => asset('storage/webaru_2026/arunews/pdfs/2026-08-14-110110.pdf'),
            ],

            [
                'volume' => 11,
                'issue' => 272,
                'date' => '13 สิงหาคม 2569',

                'title' => 'สาขาวิชาภาษาอังกฤษ ร่วมกับสาขาวิชาภาษาจีน จัด English & Chinese Language Camp 2026',

                'excerpt' => null,

                'thumbnail_url' => asset('storage/webaru_2026/arunews/thumbnails/2026-08-14-105946.webp'),

                'pdf_url' => asset('storage/webaru_2026/arunews/pdfs/2026-08-14-105946.pdf'),
            ],
        ];

        $photoGallery = [
            [
                'thumbnail_url' => asset('storage/webaru_2026/gallery/thumbnails/gallery-01.webp'),
                'title' => 'พิธีถวายราชสดุดีวันเฉลิมพระชนมพรรษา สมเด็จพระนางเจ้าฯ พระบรมราชินี',
                'date' => '3 มิถุนายน 2569',
                'day' => '03',
                'month' => 'มิ.ย.',
                'views' => 1245,
                'url' => '#',
            ],
            [
                'thumbnail_url' => asset('storage/webaru_2026/gallery/thumbnails/gallery-02.webp'),
                'title' => 'ARU OPEN HOUSE เปิดบ้านราชภัฏอยุธยา ต้อนรับน้องๆ สู่รั้วมหาวิทยาลัย',
                'date' => '31 พฤษภาคม 2569',
                'day' => '31',
                'month' => 'พ.ค.',
                'views' => 2186,
                'url' => '#',
            ],
            [
                'thumbnail_url' => asset('storage/webaru_2026/gallery/thumbnails/gallery-03.webp'),
                'title' => 'มหาวิทยาลัยจัดโครงการพัฒนาศักยภาพนักศึกษาและบุคลากร',
                'date' => '28 พฤษภาคม 2569',
                'day' => '28',
                'month' => 'พ.ค.',
                'views' => 980,
                'url' => '#',
            ],
            [
                'thumbnail_url' => asset('storage/webaru_2026/gallery/thumbnails/gallery-04.webp'),
                'title' => 'ประกาศรายชื่อผู้มีสิทธิ์สอบคัดเลือกเข้าศึกษาต่อ ประจำปีการศึกษา 2569',
                'date' => '25 พฤษภาคม 2569',
                'day' => '25',
                'month' => 'พ.ค.',
                'views' => 1532,
                'url' => '#',
            ],
        ];

        $announcementCategories = [
            ['key' => 'public', 'label' => 'ประชาสัมพันธ์ทั่วไป', 'icon' => 'megaphone'],
            ['key' => 'procurement', 'label' => 'จัดซื้อจัดจ้าง', 'icon' => 'cart'],
            ['key' => 'jobs', 'label' => 'รับสมัครงาน', 'icon' => 'briefcase'],
            ['key' => 'student', 'label' => 'ข่าวสารนักศึกษา', 'icon' => 'student'],
            ['key' => 'calendar-regular', 'label' => 'ปฏิทินภาคปกติ', 'icon' => 'calendar'],
            ['key' => 'calendar-special', 'label' => 'ปฏิทิน กศ.บป.', 'icon' => 'calendar'],
        ];

        $announcements = [
            [
                'category' => 'jobs',
                'category_label' => 'รับสมัครงาน',
                'title' =>
                    'ประกาศมหาวิทยาลัยราชภัฏพระนครศรีอยุธยา เรื่อง รายชื่อผู้มีสิทธิ์เข้ารับการสอบแข่งขันภาคความรู้ความสามารถเฉพาะตำแหน่ง และภาคความเหมาะสมกับตำแหน่ง เพื่อบรรจุและแต่งตั้งเป็นพนักงานมหาวิทยาลัย ตำแหน่งประเภทวิชาการ ครั้งที่ 18/2569 (สังกัดคณะมนุษยศาสตร์และสังคมศาสตร์)',
                'department' => 'งานทรัพยากรบุคคล',
                'published_at' => '2026-08-18T17:00:40+07:00',
                'updated_at' => '2026-08-18T17:00:40+07:00',
                'url' => '#',
                'attachments' => [
                    [
                        'name' => 'ประกาศรายชื่อผู้มีสิทธิ์เข้ารับการสอบแข่งขัน',
                        'type' => 'pdf',
                        'url' => 'https://www.aru.ac.th/myadmin/uploads/staff/content/48fd52c5-554.pdf',
                    ],
                    [
                        'name' => 'แบบตอบรับและเอกสารประกอบ',
                        'type' => 'docx',
                        'url' => 'https://www.aru.ac.th/myadmin/uploads/staff/content/9d381c75-537.pdf',
                    ],
                ],
            ],
            [
                'category' => 'jobs',
                'category_label' => 'รับสมัครงาน',
                'title' =>
                    'ประกาศมหาวิทยาลัยราชภัฏพระนครศรีอยุธยา เรื่อง รายชื่อผู้ผ่านการทดสอบภาคความรู้ความสามารถเฉพาะตำแหน่ง (ภาค ข) และมีสิทธิ์เข้ารับการทดสอบภาคความเหมาะสมกับตำแหน่ง (ภาค ค) เพื่อจ้างเป็นเจ้าหน้าที่ประจำตามสัญญา ครั้งที่ 3/2569',
                'department' => 'งานทรัพยากรบุคคล',
                'published_at' => '2026-08-19T11:06:32+07:00',
                'updated_at' => '2026-08-14T11:06:32+07:00',
                'url' => 'https://www.aru.ac.th/myadmin/uploads/staff/content/73dece2e-p547-2569.pdf',
            ],
            [
                'category' => 'jobs',
                'category_label' => 'รับสมัครงาน',
                'title' =>
                    'ประกาศมหาวิทยาลัยราชภัฏพระนครศรีอยุธยา เรื่อง รายชื่อผู้มีสิทธิ์เข้ารับการคัดเลือกเพื่อบรรจุและแต่งตั้งบุคคลเข้าเป็นพนักงานมหาวิทยาลัย ตำแหน่งประเภทวิชาการ ครั้งที่ 17/2569 (สังกัดคณะวิทยาศาสตร์และเทคโนโลยี)',
                'department' => 'งานทรัพยากรบุคคล',
                'published_at' => '2026-08-07T16:42:46+07:00',
                'updated_at' => '2026-08-07T16:42:46+07:00',
                'url' => 'https://www.aru.ac.th/myadmin/uploads/staff/content/e72f491c-539.pdf',
            ],
            [
                'category' => 'jobs',
                'category_label' => 'รับสมัครงาน',
                'title' =>
                    'ประกาศมหาวิทยาลัยราชภัฏพระนครศรีอยุธยา เรื่อง บัญชีผู้ผ่านการสอบแข่งขันเพื่อบรรจุและแต่งตั้งเป็นพนักงานมหาวิทยาลัยเงินรายได้ ตำแหน่งประเภทครูโรงเรียนสาธิต ครั้งที่ 3/2569 (สังกัดโรงเรียนสาธิตมหาวิทยาลัยราชภัฏพระนครศรีอยุธยา)',
                'department' => 'งานทรัพยากรบุคคล',
                'published_at' => '2026-08-10T10:14:01+07:00',
                'updated_at' => '2026-08-10T10:14:01+07:00',
                'url' => 'https://www.aru.ac.th/myadmin/uploads/staff/content/9d381c75-537.pdf',
            ],
            [
                'category' => 'student',
                'category_label' => 'ข่าวสารนักศึกษา',
                'title' =>
                    'ประกาศมหาวิทยาลัยราชภัฏพระนครศรีอยุธยา เรื่อง ตารางสอบกลางภาคของนักศึกษาภาคพิเศษ ภาคการศึกษาที่ 3 ปีการศึกษา 2568 เฉพาะรายวิชาที่จัดการเรียนการสอนแบบออนไลน์ (Online)',
                'department' => 'สำนักส่งเสริมวิชาการและงานทะเบียน',
                'published_at' => '2026-08-14T14:11:44+07:00',
                'updated_at' => null,
                'url' => 'https://www.aru.ac.th/myadmin/uploads/regis/content/1c0f6d55-542-3-68.pdf',
            ],
            [
                'category' => 'calendar-regular',
                'category_label' => 'ปฏิทินภาคปกติ',
                'title' =>
                    'ประกาศมหาวิทยาลัยราชภัฏพระนครศรีอยุธยา เรื่อง การงดการเรียนการสอน กำหนดวันสอนชดเชย เปลี่ยนแปลงวันสอบปลายภาคและวันส่งผลการเรียน สำหรับนักศึกษาระดับปริญญาตรี ภาคปกติ ทุกชั้นปี',
                'department' => 'สำนักส่งเสริมวิชาการและงานทะเบียน',
                'published_at' => '2026-07-08T14:50:01+07:00',
                'updated_at' => null,
                'url' => 'https://www.aru.ac.th/myadmin/uploads/regis/content/9243651b-.pdf',
            ],
            [
                'category' => 'calendar-special',
                'category_label' => 'ปฏิทิน กศ.บป.',
                'title' => 'ปฏิทินการศึกษาภาคพิเศษ ระดับปริญญาตรี ประจำภาคการศึกษาที่ 3 ปีการศึกษา 2568',
                'department' => 'สำนักส่งเสริมวิชาการและงานทะเบียน',
                'published_at' => '2026-06-30T13:41:04+07:00',
                'updated_at' => null,
                'url' => 'https://www.aru.ac.th/myadmin/uploads/regis/content/2ee91de4-32568.pdf',
            ],
            [
                'category' => 'public',
                'category_label' => 'ประชาสัมพันธ์ทั่วไป',
                'title' =>
                    'สวทช. ขอเชิญส่งบุคลากรเข้าร่วมฝึกอบรมในโปรแกรมฝึกอบรมพัฒนาทักษะด้าน Soft Skills จำนวน ๓ หลักสูตร',
                'department' => null,
                'published_at' => '2026-07-16T09:28:37+07:00',
                'updated_at' => '2026-07-14T09:28:37+07:00',
                'url' => 'https://www.aru.ac.th/uploads/aru_tab/2026-07-14-2837.pdf',
            ],
            [
                'category' => 'public',
                'category_label' => 'ประชาสัมพันธ์ทั่วไป',
                'title' =>
                    'สำนักงาน สกสค. จ.อยุธยา ขอประชาสัมพันธ์การลงทะเบียนเข้าร่วมโครงการช่วยเหลือและแก้ไขปัญหาทางกฏหมาย เกี่ยวกับการแก้ไขปัญหาหนี้สินครูและบุคลากรทางการศึกษา เพื่อช่วยเหลือผู้กู้โครงการเงินกู้สวัสดิการ ชพค. กับธนาคารออมสิน โดยสามารถลงทะเบียนได้ตั้งแต่วันที่ ๑๑',
                'department' => null,
                'published_at' => '2026-07-18T09:28:00+07:00',
                'updated_at' => '2026-07-16T09:28:00+07:00',
                'url' => 'https://www.aru.ac.th/uploads/aru_tab/2026-07-16-2800.pdf',
            ],
            [
                'category' => 'procurement',
                'category_label' => 'จัดซื้อจัดจ้าง',
                'title' => 'ประกาศผู้ชนะการเสนอราคา จัดซื้อวัสดุสำนักงาน ประจำปีงบประมาณ พ.ศ. 2569 โดยวิธีเฉพาะเจาะจง',
                'department' => 'งานพัสดุ กองกลาง สำนักงานอธิการบดี',
                'published_at' => '2026-08-12T10:00:00+07:00',
                'updated_at' => '2026-08-12T10:00:00+07:00',
                'url' => '#',
                'attachments' => [
                    [
                        'name' => 'ประกาศผู้ชนะการเสนอราคา',
                        'type' => 'pdf',
                        'url' => '#',
                    ],
                    [
                        'name' => 'รายละเอียดรายการวัสดุและราคากลาง',
                        'type' => 'xlsx',
                        'url' => '#',
                    ],
                ],
            ],
        ];

        $faculties = [
            ['no' => '01', 'name' => 'คณะครุศาสตร์', 'meta' => 'Education'],
            ['no' => '02', 'name' => 'คณะวิทยาศาสตร์และเทคโนโลยี', 'meta' => 'Science & Technology'],
            ['no' => '03', 'name' => 'คณะมนุษยศาสตร์และสังคมศาสตร์', 'meta' => 'Humanities & Social Sciences'],
            ['no' => '04', 'name' => 'คณะวิทยาการจัดการ', 'meta' => 'Management Science'],
            ['no' => '05', 'name' => 'คณะเทคโนโลยีอุตสาหกรรม', 'meta' => 'Industrial Technology'],
        ];

        $statistics = [
            ['number' => '10,000+', 'label' => 'นักศึกษาปัจจุบัน'],
            ['number' => '5 คณะ', 'label' => '42 สาขาวิชา'],
            ['number' => '500+', 'label' => 'บุคลากรคุณภาพ'],
            ['number' => '50+', 'label' => 'หน่วยงานภายใน'],
            ['number' => '200+', 'label' => 'เครือข่ายความร่วมมือ'],
        ];

        $aruTubeFeatured = [
            'video_id' => '2qlrjaGQqyY',
            'title' => 'วีดิทัศน์แนะนำมหาวิทยาลัยราชภัฏพระนครศรีอยุธยา 2569',
            'excerpt' =>
                'ทำความรู้จักมหาวิทยาลัยราชภัฏพระนครศรีอยุธยา มหาวิทยาลัยแห่งเมืองมรดกโลก และบทบาทของมหาวิทยาลัยเพื่อการพัฒนาท้องถิ่นอย่างยั่งยืน',
            'published_at' => '12 มิ.ย. 2569',
            'duration' => '5:48',
            'thumbnail_url' => 'https://i.ytimg.com/vi/2qlrjaGQqyY/maxresdefault.jpg',
        ];

        $aruTubeLatest = [
            [
                'video_id' => '3nLxnGDIb88',
                'title' => 'การพัฒนาการคิดเชิงจริยธรรมและการแยกแยะผลประโยชน์ทับซ้อนเพื่อเสริมสร้างธรรมาภิบาลองค์กร',
                'published_at' => '11 พ.ค. 2569',
                'duration' => '4:27:04',
                'thumbnail_url' => 'https://i.ytimg.com/vi/3nLxnGDIb88/maxresdefault.jpg',
            ],
            [
                'video_id' => 'ylFuHaxHIs8',
                'title' => 'ระบำอัคราภิรักษ์ - ไทยพระราชนิยม',
                'published_at' => '29 ม.ค. 2569',
                'duration' => '12:35',
                'thumbnail_url' => 'https://i.ytimg.com/vi/ylFuHaxHIs8/maxresdefault.jpg',
            ],
            [
                'video_id' => 'kTv_NtUL0qg',
                'title' => 'ระบำเทิดพระเกียรติและถวายความอาลัย ชุด “ระบำอัคราภิรักษ”',
                'published_at' => '29 ม.ค. 2569',
                'duration' => '15:44',
                'thumbnail_url' => 'https://i.ytimg.com/vi/kTv_NtUL0qg/maxresdefault.jpg',
            ],
        ];

        $quickLinkFeatured = [
            [
                'key' => 'phonebook',
                'title' => 'สมุดโทรศัพท์',
                'description' => 'รายชื่อบุคลากร มหาวิทยาลัยอยุธยา',
                'count' => '2.0k',
                'count_label' => 'ครั้ง',
                'url' => '#',
                'theme' => 'red',
            ],
            [
                'key' => 'knowledge',
                'title' => 'การจัดการความรู้',
                'description' => 'คลังความรู้และองค์ความรู้ เพื่อการเรียนรู้และพัฒนาอย่างต่อเนื่อง',
                'count' => '12.4k',
                'count_label' => 'ครั้ง',
                'url' => '#',
                'theme' => 'gold',
            ],
            [
                'key' => 'assessment',
                'title' => 'ทะเบียนผู้ประเมิน',
                'description' => 'ขึ้นทะเบียนผู้ประเมินคุณภาพการศึกษา',
                'count' => '2.1k',
                'count_label' => 'ครั้ง',
                'url' => '#',
                'theme' => 'blue',
            ],
            [
                'key' => 'mooc',
                'title' => 'ARU MOOC',
                'description' => 'ระบบเรียนรู้ออนไลน์ สำหรับทุกคน',
                'count' => '18.7k',
                'count_label' => 'ครั้ง',
                'url' => '#',
                'theme' => 'neutral',
            ],
            [
                'key' => 'legacy120',
                'title' => 'ตำรา/หนังสือ',
                'description' => 'โครงการตำรา/หนังสือเนื่องในโอกาสมหาวิทยาลัยราชภัฏพระนครศรีอยุธยา ครบรอบ 120 ปี',
                'count' => '9.3k',
                'count_label' => 'ครั้ง',
                'url' => '#',
                'theme' => 'amber',
            ],
        ];

        $quickLinkGroups = [
            [
                'key' => 'student',
                'title' => 'สำหรับนักศึกษา',
                'icon' => 'student-cap',
                'accent' => 'red',
                'all_url' => '#',
                'items' => [
                    [
                        'key' => 'athens',
                        'title' => 'Open Athens',
                        'description' => 'ระบบเข้าใช้งานทรัพยากรอิเล็กทรอนิกส์',
                        'count' => '8.6k',
                        'url' => '#',
                    ],
                    [
                        'key' => 'report',
                        'title' => 'รายงานผล',
                        'description' => 'การติดตาม ตรวจสอบ และประเมินผล',
                        'count' => '5.2k',
                        'url' => '#',
                    ],
                    [
                        'key' => 'external-journal',
                        'title' => 'รายงานต่างประเทศ',
                        'description' => 'ฐานข้อมูลข่าวสารนานาชาติ',
                        'count' => '2.9k',
                        'url' => '#',
                    ],
                    [
                        'key' => 'student-dev',
                        'title' => 'กองพัฒนานักศึกษา',
                        'description' => 'บริการและสวัสดิการนักศึกษา',
                        'count' => '7.1k',
                        'url' => '#',
                    ],
                    [
                        'key' => 'scholarship',
                        'title' => 'ทุนการศึกษา',
                        'description' => 'ข้อมูลทุนการศึกษาและทุนสนับสนุน',
                        'count' => '4.3k',
                        'url' => '#',
                    ],
                ],
            ],
            [
                'key' => 'personnel',
                'title' => 'รายงานผลการดำเนินงาน',
                'icon' => 'briefcase',
                'accent' => 'orange',
                'all_url' => '#',
                'items' => [
                    [
                        'key' => 'ethics',
                        'title' => 'องค์กรคุณธรรม',
                        'description' => 'องค์กรคุณธรรม',
                        'count' => '3.1k',
                        'url' => '#',
                    ],
                    [
                        'key' => 'personnel-system',
                        'title' => 'ระบบสารสนเทศบุคลากร',
                        'description' => 'ระบบบริหารจัดการบุคลากร',
                        'count' => '6.8k',
                        'url' => '#',
                    ],
                    [
                        'key' => 'hr-news',
                        'title' => 'งานทรัพยากรบุคคล',
                        'description' => 'ข่าวสารและบริการด้านบุคลากร',
                        'count' => '5.4k',
                        'url' => '#',
                    ],
                    [
                        'key' => 'ita',
                        'title' => 'ITA',
                        'description' => 'การประเมินคุณธรรมและความโปร่งใส',
                        'count' => '4.7k',
                        'url' => '#',
                    ],
                    [
                        'key' => 'law',
                        'title' => 'กฎหมายที่เกี่ยวข้อง',
                        'description' => 'กฎหมายและระเบียบที่เกี่ยวข้อง',
                        'count' => '2.2k',
                        'url' => '#',
                    ],
                ],
            ],
            [
                'key' => 'information',
                'title' => 'ข้อมูลและสารสนเทศ',
                'icon' => 'chart',
                'accent' => 'blue',
                'all_url' => '#',
                'items' => [
                    [
                        'key' => 'open-data',
                        'title' => 'การเปิดเผยข้อมูลสาธารณะ (Open Data)',
                        'description' => 'ข้อมูลสาธารณะของมหาวิทยาลัย',
                        'count' => '12.7k',
                        'url' => '#',
                    ],
                    [
                        'key' => 'powerpolicy',
                        'title' => 'PowerPolicy',
                        'description' => 'เอกสารประกอบการบรรยาย/การสอน',
                        'count' => '3.6k',
                        'url' => '#',
                    ],
                    [
                        'key' => 'service-stats',
                        'title' => 'ข้อมูลเชิงสถิติการให้บริการ',
                        'description' => 'สถิติการให้บริการของมหาวิทยาลัย',
                        'count' => '2.8k',
                        'url' => '#',
                    ],
                    [
                        'key' => 'e-meeting',
                        'title' => 'ระบบการประชุมอิเล็กทรอนิกส์',
                        'description' => 'จองห้องประชุมออนไลน์',
                        'count' => '4.9k',
                        'url' => '#',
                    ],
                    [
                        'key' => 'e-office',
                        'title' => 'ระบบสารบรรณอิเล็กทรอนิกส์',
                        'description' => 'ระบบจัดการเอกสารราชการ',
                        'count' => '6.5k',
                        'url' => '#',
                    ],
                ],
            ],
            [
                'key' => 'security',
                'title' => 'ความปลอดภัยและนโยบาย',
                'icon' => 'shield',
                'accent' => 'green',
                'all_url' => '#',
                'items' => [
                    [
                        'key' => 'pdpa',
                        'title' => 'นโยบายคุ้มครองข้อมูลส่วนบุคคล (PDPA)',
                        'description' => 'นโยบายและแบบปฏิบัติ PDPA',
                        'count' => '4.0k',
                        'url' => '#',
                    ],
                    [
                        'key' => 'complaint',
                        'title' => 'กฎหมายที่เกี่ยวข้อง',
                        'description' => 'พระราชบัญญัติ ระเบียบ ข้อบังคับ ประกาศ และคำสั่ง',
                        'count' => '3.2k',
                        'url' => '#',
                    ],
                    [
                        'key' => 'air-quality',
                        'title' => 'วาระการดำรงตำแหน่ง',
                        'description' => 'วาระการดำรงตำแหน่งของผู้บริหารและกรรมการชุดต่างๆ',
                        'count' => '1.8k',
                        'url' => '#',
                    ],
                    [
                        'key' => 'procurement',
                        'title' => 'งานพัสดุ',
                        'description' => 'จัดซื้อจัดจ้างและพัสดุ',
                        'count' => '5.2k',
                        'url' => '#',
                    ],
                    [
                        'key' => 'privacy',
                        'title' => 'ข้อมูลส่วนบุคคล',
                        'description' => 'จัดการการขอใช้สิทธิ์ข้อมูลส่วนบุคคล',
                        'count' => '2.6k',
                        'url' => '#',
                    ],
                ],
            ],
            [
                'key' => 'support',
                'title' => 'บริการและระบบสนับสนุน',
                'icon' => 'book-open',
                'accent' => 'purple',
                'all_url' => '#',
                'items' => [
                    [
                        'key' => 'planning',
                        'title' => 'กองนโยบายและแผน',
                        'description' => 'แผนยุทธศาสตร์และงบประมาณ',
                        'count' => '4.1k',
                        'url' => '#',
                    ],
                    [
                        'key' => 'u2t',
                        'title' => 'U2T',
                        'description' => 'มหาวิทยาลัยสู่ตำบล',
                        'count' => '2.3k',
                        'url' => '#',
                    ],
                    [
                        'key' => 'sdgs',
                        'title' => 'SDGs',
                        'description' => 'เป้าหมายการพัฒนาที่ยั่งยืน',
                        'count' => '3.6k',
                        'url' => '#',
                    ],
                    [
                        'key' => 'dictionary',
                        'title' => 'อักษรวิสุทธิ์',
                        'description' => 'ตรวจสอบการใช้ภาษาไทย',
                        'count' => '1.6k',
                        'url' => '#',
                    ],
                    [
                        'key' => 'phonebook',
                        'title' => 'สมุดโทรศัพท์',
                        'description' => 'รายชื่อและหมายเลขโทรศัพท์',
                        'count' => '2.0k',
                        'url' => '#',
                    ],
                ],
            ],
        ];

    @endphp

    @include('webaru_2026.sections.carousel', [
        'slides' => $heroSlides,
        'quickServices' => $quickServices,
        'interval' => 6000,
    ])

    {{-- =========================================================
        ADMISSION
    ========================================================== --}}
    @include('webaru_2026.sections.admission')

    {{-- =========================================================
        YOUR VOICE
    ========================================================== --}}
    @include('webaru_2026.sections.yourvoice')

    {{-- =========================================================
        ARUNEWS
    ========================================================== --}}
    @include('webaru_2026.sections.arunews', [
        'items' => $aruNews,
        'allUrl' => '#',
        'lineQrUrl' => asset('images/webaru_2026/arunews/line-qr.png'),
    ])

    {{-- =========================================================
        NEWS / ANNOUNCEMENTS
    ========================================================== --}}
    @include('webaru_2026.sections.announcements', [
        'items' => $announcements,
        'categories' => $announcementCategories,
        'allUrl' => '#',
    ])

    {{-- =========================================================
        ARU TUBE CHANNEL
    ========================================================== --}}
    @include('webaru_2026.sections.arutube-channel', [
        'featuredVideo' => $aruTubeFeatured,
        'latestVideos' => $aruTubeLatest,
        'channelHandle' => 'https://www.youtube.com/@ARU-Official-Channel',
    ])



    {{-- =========================================================
        ARU PHOTO GALLERY
    ========================================================== --}}
    @include('webaru_2026.sections.photogallery', [
        'items' => $photoGallery,
        'allUrl' => '#',
    ])

    {{-- =========================================================
        QUICK LINKS
    ========================================================== --}}
    @include('webaru_2026.sections.quick-link', [
        'featuredLinks' => $quickLinkFeatured,
        'quickLinkGroups' => $quickLinkGroups,
    ])


    {{-- =========================================================
        FACULTIES
    ========================================================== --}}
    <section id="faculties" class="border-y border-aru-border/50 bg-white py-14 sm:py-16 lg:py-20">
        <div class="webaru-container">
            <div class="mb-10 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between lg:mb-12">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-aru-primary">Academic Units</p>
                    <h2 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">คณะและหน่วยงาน</h2>
                </div>
                <a href="#" class="text-sm font-semibold text-aru-primary transition hover:translate-x-1">ดูทั้งหมด
                    →</a>
            </div>

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-5 lg:gap-6">
                @foreach ($faculties as $faculty)
                    <a href="#"
                        class="group relative min-h-[190px] overflow-hidden rounded-[24px] border border-aru-border/60 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-aru-primary/30 hover:shadow-xl hover:shadow-black/5">
                        <span
                            class="absolute -right-2 -top-5 text-[72px] font-black leading-none text-aru-primary/[0.045] transition group-hover:text-aru-primary/[0.08]">{{ $faculty['no'] }}</span>

                        <div class="relative flex h-full flex-col">
                            <span
                                class="flex h-12 w-12 items-center justify-center rounded-2xl bg-aru-primary/10 text-sm font-extrabold text-aru-primary">{{ $faculty['no'] }}</span>
                            <h3 class="mt-5 text-[15px] font-bold leading-6 text-aru-text group-hover:text-aru-primary">
                                {{ $faculty['name'] }}</h3>
                            <p class="mt-1 text-[10px] uppercase tracking-wide text-aru-muted">{{ $faculty['meta'] }}</p>
                            <span class="mt-auto pt-5 text-xs font-semibold text-aru-primary">ดูรายละเอียด →</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>


    {{-- =========================================================
        STATISTICS
    ========================================================== --}}
    <section class="bg-[#F8F4EE] py-10 sm:py-12 lg:py-14">
        <div class="webaru-container">
            <div
                class="grid overflow-hidden rounded-[24px] border border-aru-border/60 bg-gradient-to-br from-white to-aru-surface-soft/50 shadow-[0_18px_45px_rgba(39,39,42,0.06)] sm:grid-cols-2 lg:grid-cols-5">
                @foreach ($statistics as $index => $stat)
                    <div
                        class="relative px-5 py-6 text-center lg:py-7 {{ $index > 0 ? 'border-t border-aru-border/70 sm:border-t-0 lg:border-l' : '' }} {{ $index === 2 || $index === 4 ? 'sm:border-t' : '' }}">
                        <div class="text-2xl font-extrabold tracking-tight text-aru-primary lg:text-[28px]">
                            {{ $stat['number'] }}</div>
                        <div class="mt-1 text-xs font-medium text-aru-muted">{{ $stat['label'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>



@endsection
