@php
    $menus = [
        /*
        |--------------------------------------------------------------------------
        | หน้าแรก
        |--------------------------------------------------------------------------
        */
        [
            'label' => 'หน้าแรก',
            'url' => route('2026.home'),
        ],

        /*
        |--------------------------------------------------------------------------
        | เกี่ยวกับมหาวิทยาลัย
        | เดิม: แนะนำมหาวิทยาลัย
        |--------------------------------------------------------------------------
        */
        [
            'label' => 'เกี่ยวกับมหาวิทยาลัย',
            'pattern' => 'about*',

            'children' => [
                [
                    'label' => 'ประวัติมหาวิทยาลัย',
                    'url' => 'https://www.aru.ac.th/index.php/home/history',
                    'new_tab' => true,
                ],

                [
                    'label' => 'วีดิทัศน์แนะนำมหาวิทยาลัย',
                    'url' => 'https://www.aru.ac.th/index.php/home/videointro',
                    'new_tab' => true,
                ],

                [
                    'label' => 'สัญลักษณ์ของมหาวิทยาลัย',
                    'url' => 'https://www.aru.ac.th/index.php/home/symbol',
                    'new_tab' => true,
                ],

                [
                    'label' => 'ปรัชญา พันธกิจ วิสัยทัศน์',
                    'url' => 'https://www.aru.ac.th/index.php/home/strategic',
                    'new_tab' => true,
                ],

                [
                    'label' => 'แผนผังมหาวิทยาลัย',
                    'url' => 'https://www.aru.ac.th/index.php/home/map',
                    'new_tab' => true,
                ],

                [
                    'label' => 'นโยบาย แผนยุทธศาสตร์',
                    'url' => 'https://www.aru.ac.th/myadmin/uploads/plan/download/20240625-e7e488a8.pdf',
                    'new_tab' => true,
                ],

                [
                    'label' => 'กฏหมายที่เกี่ยวข้อง',

                    'children' => [
                        [
                            'label' => 'กฎหมายเกี่ยวกับทรัพยากรบุคคล',
                            'url' => 'https://aru.ac.th/law_aru/?page=directive',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'กฎหมายเกี่ยวกับมหาวิทยาลัย',
                            'url' => 'https://aru.ac.th/council/edoc-council/',
                            'new_tab' => true,
                        ],
                    ],
                ],

                [
                    'label' => 'โครงสร้างการแบ่งส่วนราชการภายใน',
                    'url' => 'https://www.aru.ac.th/index.php/home/structure',
                    'new_tab' => true,
                ],

                [
                    'label' => 'คณะกรรมการสภามหาวิทยาลัย',
                    'url' => 'https://www.aru.ac.th/council/?page=committee_new',
                    'new_tab' => true,
                ],

                [
                    'label' => 'คณะผู้บริหาร',
                    'url' => 'https://www.aru.ac.th/index.php/home/executive/0',
                    'new_tab' => true,
                ],

                [
                    'label' => 'ARU EdPEx KPI Dashboard',
                    'url' => 'https://www.aru.ac.th/edpex-kpi/',
                    'new_tab' => true,
                ],
            ],
        ],

        /*
        |--------------------------------------------------------------------------
        | หน่วยงาน
        | เดิม: หน่วยงาน/คณะ
        |--------------------------------------------------------------------------
        */
        [
            'label' => 'หน่วยงาน',
            'pattern' => 'organizations*',

            'children' => [
                /*
                |--------------------------------------------------------------------------
                | คณะ
                |--------------------------------------------------------------------------
                */
                [
                    'label' => 'คณะ',

                    'children' => [
                        [
                            'label' => 'คณะครุศาสตร์',
                            'url' => 'https://www.aru.ac.th/edu',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'คณะมนุษยศาสตร์และสังคมศาสตร์',
                            'url' => 'https://www.aru.ac.th/human',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'คณะวิทยาศาสตร์และเทคโนโลยี',
                            'url' => 'https://www.aru.ac.th/sci',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'คณะวิทยาการจัดการ',
                            'url' => 'https://www.aru.ac.th/ms',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'บัณฑิตวิทยาลัย',
                            'url' => 'https://www.aru.ac.th/grad',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'โรงเรียนสาธิตมหาวิทยาลัยราชภัฏพระนครศรีอยุธยา',
                            'url' => 'https://www.aru.ac.th/stay',
                            'new_tab' => true,
                        ],
                    ],
                ],

                /*
                |--------------------------------------------------------------------------
                | สภา / สำนัก / สถาบัน
                |--------------------------------------------------------------------------
                */
                [
                    'label' => 'สภา/สำนัก/สถาบัน',

                    'children' => [
                        [
                            'label' => 'สภามหาวิทยาลัย',
                            'url' => 'https://www.aru.ac.th/council/',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'สภาวิชาการ',
                            'url' => 'https://www.aru.ac.th/academic/',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'สภาคณาจารย์และข้าราชการ',
                            'url' => 'https://www.aru.ac.th/senate/',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'สำนักงานอธิการบดี',
                            'url' => 'https://www.aru.ac.th/ops',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'สำนักวิทยบริการและเทคโนโลยีสารสนเทศ',
                            'url' => 'https://www.aru.ac.th/arit',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'สถาบันวิจัยและพัฒนา',
                            'url' => 'https://www.aru.ac.th/rdi/',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'สถาบันอยุธยาศึกษา',
                            'url' => 'https://www.aru.ac.th/asi',
                            'new_tab' => true,
                        ],
                    ],
                ],

                /*
                |--------------------------------------------------------------------------
                | ศูนย์ / กอง
                |--------------------------------------------------------------------------
                */
                [
                    'label' => 'ศูนย์/กอง',

                    'children' => [
                        [
                            'label' => 'ศูนย์ภาษาและวิเทศสัมพันธ์',
                            'url' => 'https://www.aru.ac.th/isc',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'ศูนย์บ่มเพาะวิสาหกิจ(ARUBI)',
                            'url' => 'https://www.aru.ac.th/ubi/',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'ศูนย์ฝึกปฏิบัติการวิชาชีพธุรกิจ อาคารสวนหลวง',
                            'url' => 'https://www.facebook.com/arusuanluang/',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'ศูนย์นวัตกรรมและดิจิทัลเพื่อการเรียนรู้',
                            'url' => 'https://www.aru.ac.th/idlc/',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'ศูนย์สหกิจศึกษา',
                            'url' => 'https://www.aru.ac.th/coop/',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'กองกลาง สำนักงานอธิการบดี',
                            'url' => 'https://www.aru.ac.th/central',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'กองบริการการศึกษา สำนักงานอธิการบดี',
                            'url' => 'https://www.aru.ac.th/regis/',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'กองนโยบายและแผน สำนักงานอธิการบดี',
                            'url' => 'https://www.aru.ac.th/plan/',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'กองพัฒนานักศึกษา สำนักงานอธิการบดี',
                            'url' => 'https://www.aru.ac.th/dsd/',
                            'new_tab' => true,
                        ],
                    ],
                ],

                /*
                |--------------------------------------------------------------------------
                | งาน / อื่น ๆ
                |--------------------------------------------------------------------------
                */
                [
                    'label' => 'งาน/อื่นๆ',

                    'children' => [
                        [
                            'label' => 'งานทรัพยากรบุคคล กองกลาง สำนักงานอธิการบดี',
                            'url' => 'https://www.aru.ac.th/staff/',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'งานพัสดุ กองกลาง สำนักงานอธิการบดี',
                            'url' => 'https://www.aru.ac.th/central/?page=supply',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'งานการเงินและบัญชี กองกลาง สำนักงานอธิการบดี',
                            'url' => 'https://www.aru.ac.th/finance/',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'งานบริการวิชาการและจัดหารายได้',
                            'url' => 'https://www.aru.ac.th/asig/',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'มหาวิทยาลัยสีเขียว (Green ARU)',
                            'url' => 'https://www.aru.ac.th/greenaru/',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'หน่วยตรวจสอบภายใน',
                            'url' => 'https://aru.ac.th/audit-web/',
                            'new_tab' => true,
                        ],
                    ],
                ],
            ],
        ],

        /*
        |--------------------------------------------------------------------------
        | บริการมหาวิทยาลัย
        |
        | รวมเมนูเดิม:
        |   - สำหรับนักศึกษา
        |   - สำหรับบุคลากร
        |   - ผู้สำเร็จการศึกษา
        |--------------------------------------------------------------------------
        */
        [
            'label' => 'บริการมหาวิทยาลัย',
            'pattern' => 'services*',

            'children' => [
                /*
                |--------------------------------------------------------------------------
                | สำหรับนักศึกษา
                |--------------------------------------------------------------------------
                */
                [
                    'label' => 'สำหรับนักศึกษา',

                    'children' => [
                        [
                            'label' => 'ปฏิทินการศึกษา',
                            'url' => 'https://www.aru.ac.th/regis/?page=tabs&subpage=tab_home2&cid=100&ctid=101',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'ระบบบริการนักศึกษา',
                            'url' => 'https://e-student.aru.ac.th',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'ระบบงานกิจกรรมนักศึกษา',
                            'url' => 'https://activity.aru.ac.th/th',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'บริการ email@aru.ac.th',
                            'url' => 'http://gmail.com',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'ตรวจสอบรายชื่อผู้สำเร็จการศึกษา',
                            'url' => 'https://www.aru.ac.th/regis/?page=graduate',
                            'new_tab' => true,
                        ],
                    ],
                ],

                /*
                |--------------------------------------------------------------------------
                | สำหรับบุคลากร
                |--------------------------------------------------------------------------
                */
                [
                    'label' => 'สำหรับบุคลากร',

                    'children' => [
                        [
                            'label' => 'ระบบบริหารการศึกษา',
                            'url' => 'http://e-uni.aru.ac.th',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'บริการ gmail@aru.ac.th',
                            'url' => 'https://gmail.com',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'ARU DIGITAL WORKFLOW',
                            'url' => 'https://edoc.aru.ac.th/',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'ระบบการลาออนไลน์',
                            'url' => 'https://edoc.aru.ac.th/',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'แบบฟอร์มบุคลากร',
                            'url' => 'https://www.aru.ac.th/staff/?page=hr&subpage=hr_form',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'เอกสารวิชาการ',
                            'url' => 'https://www.aru.ac.th/arit/index.php?pages=informationsystems',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'ระบบรายงานการลงพื้นที่',
                            'url' => 'https://apps.aru.ac.th/space/',
                            'new_tab' => true,
                        ],
                    ],
                ],

                /*
                |--------------------------------------------------------------------------
                | ผู้สำเร็จการศึกษา
                |--------------------------------------------------------------------------
                */
                [
                    'label' => 'ผู้สำเร็จการศึกษา',

                    'children' => [
                        [
                            'label' => 'ลงทะเบียนบัณฑิตปี ๒๕๖๗',
                            'url' => 'https://www.aru.ac.th/graduation/',
                            'new_tab' => true,
                        ],

                        [
                            'label' => 'สมาคมศิษย์เก่า มรภ.อย.',
                            'url' => 'https://www.aru.ac.th/alumni/',
                            'new_tab' => true,
                        ],
                    ],
                ],
            ],
        ],

        /*
        |--------------------------------------------------------------------------
        | สมัครเรียน
        |--------------------------------------------------------------------------
        */
        [
            'label' => 'รายงานผลการดำเนินงาน',
            'pattern' => 'report-aru*',

            'children' => [
                [
                    'label' => 'การเปิดเผยข้อมูลสาธารณะ',
                    'url' => 'https://www.aru.ac.th/opendata/',
                    'new_tab' => true,
                ],

                [
                    'label' => 'รายงานการขับเคลื่อนเป้าหมายการพัฒนาที่ยั่งยืน (SDGs)',
                    'url' => 'https://www.aru.ac.th/SDGs2025/',
                    'new_tab' => true,
                ],
            ],
        ],

        /*
        |--------------------------------------------------------------------------
        | ITA
        |--------------------------------------------------------------------------
        */
        [
            'label' => 'ITA',
            'pattern' => 'ita*',

            'children' => [
                [
                    'label' => 'ITA',
                    'url' => 'https://www.aru.ac.th/ita-aru/',
                    'new_tab' => true,
                ],

                [
                    'label' => 'การเปิดเผยข้อมูลสาธารณะ',
                    'url' => 'https://www.aru.ac.th/ita-aru/itadata2569/',
                    'new_tab' => true,
                ],

                [
                    'label' => 'องค์กรคุณธรรม',
                    'url' => 'https://www.aru.ac.th/aru-virtue/',
                    'new_tab' => true,
                ],
            ],
        ],

        /*
        |--------------------------------------------------------------------------
        | ติดต่อเรา
        |--------------------------------------------------------------------------
        */
        [
            'label' => 'ติดต่อเรา',
            'url' => 'https://www.aru.ac.th/index.php/home/contact',
            'pattern' => 'contact*',
            'new_tab' => true,
        ],
    ];

@endphp

<nav id="mobile-navigation" aria-label="เมนูหลัก" x-cloak
    x-data="{ activeMenu: null, pinned: false }"
    :class="{ 'hidden': !mobileMenuOpen }"
    x-effect="if (!mobileMenuOpen) activeMenu = null"
    @click.outside="if (!$refs.mobileToggle.contains($event.target)) { mobileMenuOpen = false; activeMenu = null }"
    @focusout="if ($event.relatedTarget && !$el.contains($event.relatedTarget) && !$refs.mobileToggle.contains($event.relatedTarget)) { mobileMenuOpen = false; activeMenu = null }"
    class="absolute inset-x-0 top-full ml-auto max-h-[calc(100dvh-8rem)] overflow-y-auto overscroll-contain bg-white p-4 shadow-lg lg:static lg:flex lg:max-h-none lg:items-stretch lg:self-stretch lg:overflow-visible lg:p-0 lg:shadow-none">
    <ul class="space-y-1 lg:space-y-0 lg:flex lg:items-stretch lg:whitespace-nowrap text-sm lg:text-[13px] xl:text-sm">
        @foreach ($menus as $index => $menu)
            @php
                $triggerClass = 'flex min-h-11 w-full items-center gap-3 rounded-lg px-4 py-3 font-medium transition-colors hover:bg-aru-primary/5 hover:text-aru-primary focus-visible:outline-aru-primary lg:gap-1.5 lg:px-3 lg:py-2 xl:px-4';
            @endphp
            @if (empty($menu['children']))
                <li class="flex items-center">
                    <a href="{{ $menu['url'] }}" @if ($menu['new_tab'] ?? false) target="_blank" rel="noopener noreferrer" @endif
                        @if ($loop->first && request()->routeIs('2026.home')) aria-current="page" @endif
                        class="{{ $triggerClass }} aria-[current=page]:bg-aru-primary/5 aria-[current=page]:text-aru-primary">
                        {{ $menu['label'] }}
                    </a>
                </li>
            @else
                <li class="relative lg:flex lg:items-center" x-data="{ index: {{ $index }} }"
                    @pointerenter="if ($event.pointerType === 'mouse' && $refs.mobileToggle.offsetWidth === 0 && activeMenu !== index) { activeMenu = index; pinned = false }"
                    @pointerleave="if ($event.pointerType === 'mouse' && activeMenu === index && !pinned) activeMenu = null"
                    @focusout="if ($event.relatedTarget && !$el.contains($event.relatedTarget) && activeMenu === index) activeMenu = null"
                    @keydown.escape="if (activeMenu === index) { $event.stopPropagation(); activeMenu = null; $refs.trigger.focus() }">
                    <button type="button" x-ref="trigger" aria-controls="menu-{{ $index }}"
                        :aria-expanded="(activeMenu === index).toString()"
                        @click="activeMenu = activeMenu === index && pinned ? null : index; pinned = true"
                        class="{{ $triggerClass }} justify-between aria-expanded:bg-aru-primary/5 aria-expanded:text-aru-primary">
                        {{ $menu['label'] }}
                        <svg aria-hidden="true" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"
                            class="size-4 shrink-0 lg:size-3.5 transition-transform motion-reduce:transition-none" :class="{ 'rotate-180': activeMenu === index }">
                            <path d="m3 6 5 5 5-5" />
                        </svg>
                    </button>
                    <div id="menu-{{ $index }}" x-show="activeMenu === index" x-transition:enter.opacity.duration.150ms
                        x-data="{ alignPanel() {
                            const available = document.documentElement.clientWidth - $el.parentElement.getBoundingClientRect().left - 12
                            $el.style.left = Math.min(0, available - $el.offsetWidth) + 'px'
                        } }"
                        x-effect="if (activeMenu === index) $nextTick(() => alignPanel())"
                        @resize.window="if (activeMenu === index) alignPanel()"
                        class="whitespace-normal lg:absolute lg:top-full lg:max-h-[calc(100dvh-9rem)] lg:w-96 lg:overflow-y-auto lg:overscroll-contain lg:rounded-b-xl lg:border lg:border-aru-border lg:border-t-2 lg:border-t-aru-primary lg:bg-white lg:p-3 lg:shadow-xl">
                        @include('webaru_2026.partials.navigation_tree', ['items' => $menu['children'], 'branch' => "menu-$index"])
                    </div>
                </li>
            @endif
        @endforeach
    </ul>
</nav>
