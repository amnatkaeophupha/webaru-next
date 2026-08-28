@php
    use Illuminate\Support\Carbon;

    $items = collect($items ?? [])
        ->sortByDesc(fn ($item) => $item["published_at"] ?? "")
        ->values();
    $allUrl = $allUrl ?? '#';

    $categories = collect(
        $categories ?? [
            ['key' => 'public', 'label' => 'ประชาสัมพันธ์ทั่วไป', 'icon' => 'megaphone'],
            ['key' => 'procurement', 'label' => 'จัดซื้อจัดจ้าง', 'icon' => 'cart'],
            ['key' => 'jobs', 'label' => 'รับสมัครงาน', 'icon' => 'briefcase'],
            ['key' => 'student', 'label' => 'ข่าวสารนักศึกษา', 'icon' => 'student'],
            ['key' => 'calendar-regular', 'label' => 'ปฏิทินภาคปกติ', 'icon' => 'calendar'],
            ['key' => 'calendar-special', 'label' => 'ปฏิทิน กศ.บป.', 'icon' => 'calendar'],
        ],
    )->values();

    /*
    |--------------------------------------------------------------------------
    | Weekday color system
    |--------------------------------------------------------------------------
    | สีประจำวันใช้เฉพาะ Date Card เพื่อเป็น visual cue เท่านั้น
    | ส่วน Navigation / Action / Heading ยังคงใช้ ARU Corporate Identity
    |
    | ISO weekday: 1 = Monday ... 7 = Sunday
    */
    $weekdayColors = [
        1 => [
            'name' => 'จันทร์',
            'header' => 'bg-[#D6A700]',
            'text' => 'text-[#A97F00]',
            'border' => 'border-[#D6A700]/30',
            'surface' => 'bg-[#D6A700]/[0.035]',
        ],
        2 => [
            'name' => 'อังคาร',
            'header' => 'bg-[#D94B78]',
            'text' => 'text-[#C83D69]',
            'border' => 'border-[#D94B78]/30',
            'surface' => 'bg-[#D94B78]/[0.035]',
        ],
        3 => [
            'name' => 'พุธ',
            'header' => 'bg-[#27945A]',
            'text' => 'text-[#207B4B]',
            'border' => 'border-[#27945A]/30',
            'surface' => 'bg-[#27945A]/[0.035]',
        ],
        4 => [
            'name' => 'พฤหัสบดี',
            'header' => 'bg-[#D96B20]',
            'text' => 'text-[#B95414]',
            'border' => 'border-[#D96B20]/30',
            'surface' => 'bg-[#D96B20]/[0.035]',
        ],
        5 => [
            'name' => 'ศุกร์',
            'header' => 'bg-[#2977C9]',
            'text' => 'text-[#2467AD]',
            'border' => 'border-[#2977C9]/30',
            'surface' => 'bg-[#2977C9]/[0.035]',
        ],
        6 => [
            'name' => 'เสาร์',
            'header' => 'bg-[#7651B5]',
            'text' => 'text-[#6743A4]',
            'border' => 'border-[#7651B5]/30',
            'surface' => 'bg-[#7651B5]/[0.035]',
        ],
        7 => [
            'name' => 'อาทิตย์',
            'header' => 'bg-[#C43A3A]',
            'text' => 'text-[#AF3030]',
            'border' => 'border-[#C43A3A]/30',
            'surface' => 'bg-[#C43A3A]/[0.035]',
        ],
    ];

    $thaiMonths = [
        1 => 'ม.ค.',
        2 => 'ก.พ.',
        3 => 'มี.ค.',
        4 => 'เม.ย.',
        5 => 'พ.ค.',
        6 => 'มิ.ย.',
        7 => 'ก.ค.',
        8 => 'ส.ค.',
        9 => 'ก.ย.',
        10 => 'ต.ค.',
        11 => 'พ.ย.',
        12 => 'ธ.ค.',
    ];

    $alpineItems = $items
        ->map(
            fn($item) => [
                'category' => (string) ($item['category'] ?? ''),
                'search' => implode(
                    ' ',
                    array_filter([
                        $item['title'] ?? '',
                        $item['department'] ?? '',
                        $item['category_label'] ?? '',
                        collect($item['attachments'] ?? [])
                            ->pluck('name')
                            ->implode(' '),
                    ]),
                ),
            ],
        )
        ->values();
@endphp

<section id="announcements" class="border-y border-aru-border/50 bg-aru-surface-soft/65 py-14 sm:py-16 lg:py-20"
    aria-labelledby="announcements-title" x-data="announcementBoard({ items: @js($alpineItems), mobilePageSize: 4, desktopPageSize: 6 })">

    <div class="webaru-container">
        {{-- =====================================================
            SECTION HEADER
        ====================================================== --}}
        <div class="text-center">
            <div class="mx-auto flex max-w-xl items-center gap-4 sm:gap-6" aria-hidden="true">
                <span class="h-px flex-1 bg-gradient-to-r from-transparent to-aru-primary/35"></span>
                <span
                    class="flex h-11 w-11 shrink-0 rotate-45 items-center justify-center rounded-xl bg-aru-primary text-white shadow-lg shadow-aru-primary/20">
                    <svg class="h-5 w-5 -rotate-45" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m3 11 15-5v12L3 13z" />
                        <path d="M11.5 15.5 13 21H8l-1.5-6" />
                        <path d="M18 9.5c1.7.5 3 2 3 3.5s-1.3 3-3 3.5" />
                    </svg>
                </span>
                <span class="h-px flex-1 bg-gradient-to-l from-transparent to-aru-primary/35"></span>
            </div>

            <p class="mt-6 text-[11px] font-bold uppercase tracking-[0.24em] text-[#8A5A00] sm:text-xs">
                ARU Newsroom &amp; Official Notices
            </p>

            <h2 id="announcements-title" class="mt-3 text-3xl font-extrabold tracking-tight text-aru-text sm:text-4xl">
                ข่าวสาร <span class="text-aru-primary">และประกาศ</span>
            </h2>

            <p class="mx-auto mt-4 max-w-2xl text-sm leading-7 text-aru-muted sm:text-base">
                ศูนย์รวมข่าวประชาสัมพันธ์ ประกาศทางราชการ และข้อมูลสำคัญจากมหาวิทยาลัยราชภัฏพระนครศรีอยุธยา
            </p>
        </div>

        {{-- =====================================================
            SEARCH AND CATEGORY FILTERS
        ====================================================== --}}
        <div class="mt-10 overflow-hidden rounded-[24px] border border-aru-border/70 bg-white shadow-sm lg:mt-12">
            <form class="p-4 sm:p-5 lg:p-6" role="search" @submit.prevent>
                <label for="announcement-search" class="mb-2 block text-sm font-bold text-aru-text">
                    ค้นหาข่าวสารและประกาศ
                </label>

                <div
                    class="flex min-h-13 overflow-hidden rounded-xl border border-aru-border bg-aru-surface-soft/40 transition focus-within:border-aru-primary/60 focus-within:bg-white focus-within:ring-4 focus-within:ring-aru-primary/5">
                    <span class="flex w-12 shrink-0 items-center justify-center text-aru-muted" aria-hidden="true">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m20 20-3.6-3.6" />
                        </svg>
                    </span>

                    <input id="announcement-search" type="search" x-model.debounce.200ms="query"
                        placeholder="พิมพ์ชื่อประกาศ หน่วยงาน หรือคำสำคัญ..." autocomplete="off"
                        class="min-w-0 flex-1 border-0 bg-transparent px-0 py-3 text-base text-aru-text outline-none placeholder:text-aru-muted/70 sm:text-sm">

                    <button type="button" x-cloak x-show="query.length" @click="clearSearch()"
                        class="my-2 mr-2 inline-flex min-h-9 items-center justify-center rounded-lg px-3 text-xs font-semibold text-aru-muted transition hover:bg-white hover:text-aru-primary focus-visible:outline-2 focus-visible:outline-aru-primary">
                        ล้างคำค้น
                    </button>

                    <span
                        class="hidden min-w-28 items-center justify-center gap-2 bg-aru-primary px-5 text-sm font-semibold text-white sm:flex"
                        aria-hidden="true">
                        ค้นหา
                    </span>
                </div>
            </form>

            <div class="border-t border-aru-border/60 px-4 py-4 sm:px-5 lg:px-6">
                <div class="mb-3 flex items-center justify-between gap-4">
                    <p class="text-xs font-bold uppercase tracking-wide text-aru-muted">เลือกหมวดหมู่</p>
                    <button type="button" x-cloak x-show="hasActiveFilter" @click="resetFilters()"
                        class="text-xs font-semibold text-aru-primary hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-aru-primary">
                        ล้างตัวกรอง
                    </button>
                </div>

                <div class="-mx-4 overflow-x-auto px-4 pb-1 sm:mx-0 sm:px-0" role="group"
                    aria-label="กรองข่าวสารและประกาศตามหมวดหมู่">
                    <div class="flex min-w-max gap-2">
                        <button type="button" @click="setCategory('all')"
                            :aria-pressed="(category === 'all').toString()"
                            class="inline-flex min-h-10 items-center justify-center rounded-lg border px-3.5 text-sm font-semibold transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-aru-primary"
                            :class="category === 'all'
                                ?
                                'border-aru-primary bg-aru-primary text-white shadow-sm' :
                                'border-aru-border bg-white text-aru-text hover:border-aru-primary/40 hover:text-aru-primary'">
                            ทั้งหมด
                        </button>

                        @foreach ($categories as $categoryItem)
                            <button type="button" @click="setCategory(@js($categoryItem['key']))"
                                :aria-pressed="(category === @js($categoryItem['key'])).toString()"
                                class="inline-flex min-h-10 items-center gap-2 rounded-lg border px-3.5 text-sm font-semibold transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-aru-primary"
                                :class="category === @js($categoryItem['key']) ?
                                    'border-aru-primary bg-aru-primary text-white shadow-sm' :
                                    'border-aru-border bg-white text-aru-text hover:border-aru-primary/40 hover:text-aru-primary'">
                                @switch($categoryItem['icon'])
                                    @case('megaphone')
                                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <path d="m3 11 15-5v12L3 13z" />
                                            <path d="M11.5 15.5 13 21H8l-1.5-6" />
                                        </svg>
                                    @break

                                    @case('cart')
                                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <circle cx="9" cy="20" r="1" />
                                            <circle cx="18" cy="20" r="1" />
                                            <path d="M3 4h2l2.2 10.2a2 2 0 0 0 2 1.6h7.6a2 2 0 0 0 2-1.6L20 8H6" />
                                        </svg>
                                    @break

                                    @case('briefcase')
                                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <rect x="3" y="7" width="18" height="13" rx="2" />
                                            <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12h18" />
                                        </svg>
                                    @break

                                    @case('student')
                                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="m3 10 9-5 9 5-9 5z" />
                                            <path d="M7 12.2V17c2.8 2 7.2 2 10 0v-4.8" />
                                        </svg>
                                    @break

                                    @default
                                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <rect x="3" y="5" width="18" height="16" rx="2" />
                                            <path d="M16 3v4M8 3v4M3 11h18" />
                                        </svg>
                                @endswitch
                                {{ $categoryItem['label'] }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- =====================================================
            RESULT STATUS
        ====================================================== --}}
        <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#8A5A00]">Official Notices</p>
                <h3 class="mt-1 text-lg font-extrabold text-aru-text sm:text-xl">รายการข่าวสารและประกาศ</h3>
            </div>

            <p class="inline-flex min-h-8 items-center self-start rounded-full bg-aru-primary/8 px-3 text-xs font-semibold text-aru-primary"
                aria-live="polite">
                <span x-text="resultLabel"></span>
            </p>
        </div>

        {{-- =====================================================
            ANNOUNCEMENT LIST
        ====================================================== --}}
        <div class="mt-5 space-y-4">
            @forelse ($items as $index => $item)
                @php
                    $publishedAt = Carbon::parse($item['published_at'])->timezone('Asia/Bangkok');
                    $updatedAt = !empty($item['updated_at'])
                        ? Carbon::parse($item['updated_at'])->timezone('Asia/Bangkok')
                        : null;

                    $weekday = $weekdayColors[$publishedAt->isoWeekday()];
                    $month = $thaiMonths[$publishedAt->month];
                    $buddhistYear = $publishedAt->year + 543;

                    $categoryLabel =
                        $item['category_label'] ??
                        (optional($categories->firstWhere('key', $item['category'] ?? null))['label'] ?? 'ประกาศ');

                    $itemUrl = $item['url'] ?? '#';
                    $attachments = collect($item['attachments'] ?? [])
                        ->map(function ($attachment): array {
                            $url = (string) ($attachment['url'] ?? '#');
                            $type = strtolower((string) ($attachment['type'] ?? ''));

                            if ($type === '' && $url !== '#') {
                                $path = parse_url($url, PHP_URL_PATH) ?: '';
                                $type = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                            }

                            $type = match ($type) {
                                'xls' => 'xlsx',
                                'doc' => 'docx',
                                default => $type ?: 'file',
                            };

                            return [
                                'name' => (string) ($attachment['name'] ?? 'เอกสารแนบ'),
                                'type' => $type,
                                'url' => $url,
                            ];
                        })
                        ->filter(fn($attachment) => $attachment['name'] !== '')
                        ->values();

                    if ($attachments->isEmpty() && $itemUrl !== '#') {
                        $path = parse_url($itemUrl, PHP_URL_PATH) ?: '';
                        $type = strtolower(pathinfo($path, PATHINFO_EXTENSION)) ?: 'file';
                        $attachments->push([
                            'name' => 'เอกสารประกาศ',
                            'type' => $type,
                            'url' => $itemUrl,
                        ]);
                    }

                    $primaryAttachment = $attachments->first(fn($attachment) => $attachment['url'] !== '#');
                    $primaryAttachmentUrl = $primaryAttachment['url'] ?? '#';
                    $hasAttachments = $attachments->isNotEmpty();
                @endphp

                <article x-cloak x-show="isVisible({{ $index }})" x-transition.opacity.duration.150ms
                    class="group relative overflow-hidden rounded-2xl border border-aru-border/70 bg-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-aru-primary/30 hover:shadow-lg hover:shadow-black/5">
                    <div class="absolute inset-y-0 left-0 w-1 bg-aru-primary/15 transition group-hover:bg-aru-primary"
                        aria-hidden="true"></div>

                    <div
                        class="grid gap-4 p-4 pl-5 sm:grid-cols-[78px_minmax(0,1fr)] sm:items-center sm:gap-5 sm:p-5 sm:pl-6 lg:grid-cols-[88px_minmax(0,1fr)_minmax(190px,240px)] lg:items-start lg:gap-6 lg:px-7">
                        {{-- Official date block --}}
                        <time datetime="{{ $publishedAt->toIso8601String() }}"
                            class="{{ $weekday['border'] }} {{ $weekday['surface'] }} flex w-[72px] shrink-0 flex-col overflow-hidden rounded-xl border text-center shadow-sm sm:w-[78px] lg:w-[88px]"
                            title="เผยแพร่วัน{{ $weekday['name'] }}ที่ {{ $publishedAt->day }} {{ $month }} {{ $buddhistYear }}">
                            <span class="{{ $weekday['header'] }} px-2 py-1.5 text-xs font-bold text-white">
                                {{ $month }}
                            </span>
                            <span
                                class="{{ $weekday['text'] }} pt-2 text-[28px] font-extrabold leading-none sm:text-[32px]">
                                {{ $publishedAt->format('d') }}
                            </span>
                            <span class="pb-2 pt-1 text-[10px] font-semibold text-aru-muted sm:text-[11px]">
                                {{ $buddhistYear }}
                            </span>
                        </time>

                        {{-- Announcement details --}}
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span
                                    class="inline-flex rounded-md border border-aru-gold/40 bg-aru-gold/20 px-2.5 py-1 text-[11px] font-bold text-[#6B4600]">
                                    {{ $categoryLabel }}
                                </span>

                            </div>

                            <h4
                                class="mt-2.5 text-[15px] font-medium leading-7 text-aru-text transition-colors group-hover:text-aru-primary sm:text-base lg:line-clamp-2 lg:text-[17px]">
                                @if ($primaryAttachmentUrl !== '#')
                                    <a href="{{ $primaryAttachmentUrl }}"
                                        class="rounded-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-aru-primary">
                                        {{ $item['title'] }}
                                    </a>
                                @else
                                    {{ $item['title'] }}
                                @endif
                            </h4>

                            <div
                                class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-2 border-t border-aru-border/50 pt-3 text-[11px] text-aru-muted sm:text-xs">
                                @if (!empty($item['department']))
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="M3 21h18M5 21V9l7-4 7 4v12M9 13h1M14 13h1M9 17h1M14 17h1" />
                                        </svg>
                                        {{ $item['department'] }}
                                    </span>
                                @endif

                                <span class="inline-flex items-center gap-1.5">
                                    <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="9" />
                                        <path d="M12 7v5l3 2" />
                                    </svg>
                                    ประกาศ {{ $publishedAt->format('d') }} {{ $month }} {{ $buddhistYear }}
                                    เวลา {{ $publishedAt->format('H:i') }} น.
                                </span>

                                @if ($updatedAt)
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="M20 11a8 8 0 1 0-2.3 5.7" />
                                            <path d="M20 4v7h-7" />
                                        </svg>
                                        ปรับปรุง {{ $updatedAt->format('d') }} {{ $thaiMonths[$updatedAt->month] }}
                                        {{ $updatedAt->year + 543 }} เวลา {{ $updatedAt->format('H:i') }} น.
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if ($hasAttachments)
                            <div
                                class="col-span-full border-t border-aru-border/50 pt-4 sm:col-span-1 sm:col-start-2 lg:col-start-3 lg:row-start-1 lg:border-l lg:border-t-0 lg:pl-5 lg:pt-0">
                                <p class="mb-2 text-[11px] font-bold text-aru-muted">
                                    เอกสารแนบ {{ $attachments->count() }} ไฟล์
                                </p>

                                <div class="flex flex-wrap gap-2 lg:flex-col">
                                    @foreach ($attachments as $attachment)
                                        @php
                                            $attachmentType = $attachment['type'];
                                            $isDownloadable = $attachment['url'] !== '#';
                                            $attachmentTypeClass = match ($attachmentType) {
                                                'pdf' => 'bg-red-50 text-red-700 ring-red-200',
                                                'xlsx', 'csv' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                                                'docx' => 'bg-blue-50 text-blue-700 ring-blue-200',
                                                default => 'bg-slate-100 text-slate-700 ring-slate-200',
                                            };
                                            $attachmentTag = $isDownloadable ? 'a' : 'span';
                                        @endphp

                                        <{{ $attachmentTag }}
                                            @if ($isDownloadable) href="{{ $attachment['url'] }}" @endif
                                            class="inline-flex min-h-11 min-w-0 items-center gap-2.5 rounded-xl border border-aru-border/70 bg-white px-2.5 py-2 text-left shadow-sm transition {{ $isDownloadable ? 'hover:border-aru-primary/35 hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-aru-primary' : 'cursor-default opacity-75' }}">
                                            <span
                                                class="{{ $attachmentTypeClass }} flex h-8 w-10 shrink-0 items-center justify-center rounded-lg text-[9px] font-black uppercase ring-1">
                                                {{ $attachmentType }}
                                            </span>
                                            <span class="min-w-0">
                                                <span class="mt-0.5 block text-[10px] text-aru-muted">
                                                    {{ $isDownloadable ? 'เปิดเอกสาร' : 'ไฟล์เอกสาร' }}
                                                </span>
                                            </span>
                                            </{{ $attachmentTag }}>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-aru-border/70 bg-white px-6 py-14 text-center shadow-sm">
                    <div
                        class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-aru-primary/10 text-aru-primary">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 6h16M4 12h16M4 18h10" />
                        </svg>
                    </div>
                    <p class="mt-4 text-sm font-semibold text-aru-text">ยังไม่มีข่าวสารและประกาศ</p>
                </div>
            @endforelse

            @if ($items->isNotEmpty())
                <div x-cloak x-show="filteredCount === 0"
                    class="rounded-2xl border border-aru-border/70 bg-white px-6 py-14 text-center shadow-sm">
                    <div
                        class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-aru-surface-soft text-aru-muted">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m20 20-3.6-3.6" />
                        </svg>
                    </div>
                    <p class="mt-4 text-sm font-semibold text-aru-text">ไม่พบข่าวหรือประกาศที่ตรงกับการค้นหา</p>
                    <button type="button" @click="resetFilters()"
                        class="mt-3 inline-flex min-h-10 items-center rounded-lg px-3 text-xs font-semibold text-aru-primary hover:bg-aru-primary/5 focus-visible:outline-2 focus-visible:outline-aru-primary">
                        แสดงทั้งหมด
                    </button>
                </div>
            @endif
        </div>

        <div class="mt-7 flex flex-col items-center justify-center gap-3 sm:flex-row">
            <button type="button" x-cloak x-show="hasMore" @click="showMore()"
                class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl border border-aru-primary/25 bg-white px-6 text-sm font-bold text-aru-primary shadow-sm transition hover:-translate-y-0.5 hover:border-aru-primary/45 hover:bg-aru-primary/5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-aru-primary">
                ดูเพิ่มเติม
                <span class="inline-flex min-w-7 items-center justify-center rounded-full bg-aru-primary/10 px-2 py-0.5 text-xs"
                    x-text="remainingCount"></span>
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    aria-hidden="true">
                    <path d="m6 9 6 6 6-6" />
                </svg>
            </button>

            <a href="{{ $allUrl }}"
                class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl bg-aru-primary px-6 text-sm font-bold text-white shadow-md shadow-aru-primary/15 transition hover:-translate-y-0.5 hover:bg-aru-primary-dark focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-aru-primary">
                ดูข่าวและประกาศทั้งหมด
                <span aria-hidden="true">→</span>
            </a>
        </div>
    </div>
</section>
