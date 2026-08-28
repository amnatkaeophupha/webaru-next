@php
    /*
    |--------------------------------------------------------------------------
    | YOUR VOICE
    |--------------------------------------------------------------------------
    |
    | ค่าเริ่มต้นของ section สามารถ override ได้จาก @include(..., ['voiceItems' => ...])
    | โดยออกแบบให้ section ทำงานได้เองแม้ยังไม่ได้ต่อฐานข้อมูลจริง
    |
    */

    $voiceItems = collect($voiceItems ?? [
        [
            'no' => '01',
            'title' => 'เสนอแนะ',
            'en' => 'Suggestions',
            'description' => 'ส่งข้อเสนอแนะเพื่อการพัฒนา และปรับปรุงการให้บริการของมหาวิทยาลัย',
            'action' => 'ส่งเสนอแนะ',
            'url' => '#',
            'icon' => 'suggestion',
            'accent' => '#E63C52',
            'soft' => '#FDECEF',
        ],
        [
            'no' => '02',
            'title' => 'แจ้งเรื่องร้องเรียน',
            'en' => 'Complaints',
            'description' => 'แจ้งปัญหาหรือความเดือดร้อน จากการให้บริการของหน่วยงาน',
            'action' => 'แจ้งร้องเรียน',
            'url' => '#',
            'icon' => 'megaphone',
            'accent' => '#F47A1F',
            'soft' => '#FFF1E5',
        ],
        [
            'no' => '03',
            'title' => 'ร้องเรียนการทุจริตและประพฤติมิชอบ',
            'en' => 'Corruption Report',
            'description' => 'แจ้งเบาะแสการทุจริต หรือประพฤติมิชอบอย่างไม่เปิดเผยตัวตน',
            'action' => 'แจ้งเบาะแส',
            'url' => '#',
            'icon' => 'report',
            'accent' => '#7547EA',
            'soft' => '#F1ECFF',
        ],
        [
            'no' => '04',
            'title' => 'ศูนย์ร้องเรียน ป.ป.ช',
            'en' => 'Service Report',
            'description' => 'ส่งเรื่องร้องเรียนไปยัง ศูนย์รับเรื่องร้องเรียน ป.ป.ช.',
            'action' => 'เข้าสู่ศูนย์ร้องเรียน',
            'url' => '#',
            'icon' => 'headset',
            'accent' => '#2F80ED',
            'soft' => '#EAF3FF',
        ],
        [
            'no' => '05',
            'title' => 'ศูนย์ร้องเรียน ป.ป.ท',
            'en' => 'Message to President',
            'description' => 'ส่งเรื่องร้องเรียนไปยัง ศูนย์รับเรื่องร้องเรียน ป.ป.ท.',
            'action' => 'เข้าสู่ศูนย์ร้องเรียน',
            'url' => '#',
            'icon' => 'mail',
            'accent' => '#69AD45',
            'soft' => '#EFF8E9',
        ],
        [
            'no' => '06',
            'title' => 'สายตรงอธิการบดี',
            'en' => "President's Direct Line",
            'description' => 'ส่งข้อความถึงอธิการบดี เพื่อสื่อสารโดยตรง',
            'action' => 'ส่งข้อความ',
            'url' => '#',
            'icon' => 'president',
            'accent' => '#1BA4A8',
            'soft' => '#E8F8F8',
        ],
    ])->values();

    $voiceFeatures = collect($voiceFeatures ?? [
        [
            'icon' => 'shield',
            'title' => 'ข้อมูลของคุณปลอดภัย',
            'description' => 'เรารักษาข้อมูลของคุณเป็นความลับ และปลอดภัยตามนโยบายคุ้มครองข้อมูล',
        ],
        [
            'icon' => 'clock',
            'title' => 'ติดตามสถานะเรื่อง',
            'description' => 'ตรวจสอบความคืบหน้า ของเรื่องที่คุณแจ้งได้ตลอดเวลา',
        ],
        [
            'icon' => 'bell',
            'title' => 'แจ้งเตือนความคืบหน้า',
            'description' => 'รับการแจ้งเตือนเมื่อมีความคืบหน้า ของเรื่องที่คุณแจ้ง',
        ],
        [
            'icon' => 'heart',
            'title' => 'ร่วมพัฒนามหาวิทยาลัย',
            'description' => 'ทุกความคิดเห็นของคุณ มีความหมายต่อการพัฒนา',
        ],
    ])->values();
@endphp

<section id="yourvoice"
    class="relative isolate overflow-hidden border-y border-aru-border/50 bg-aru-surface-soft py-14 sm:py-16 lg:py-20"
    aria-labelledby="yourvoice-title">

    {{-- Ambient background --}}
    <div class="pointer-events-none absolute inset-0 -z-20"
        style="background:
            radial-gradient(circle at 7% 8%, rgba(251, 176, 64, .045), transparent 24rem),
            radial-gradient(circle at 82% 15%, rgba(160, 29, 41, .055), transparent 30rem),
            linear-gradient(180deg, #f8f8f8 0%, #f3f4f5 52%, #f8f8f8 100%);"
        aria-hidden="true"></div>

    {{-- Decorative dotted pattern --}}
    <div class="pointer-events-none absolute right-[4%] top-10 -z-10 hidden grid-cols-5 gap-2 opacity-40 lg:grid"
        aria-hidden="true">
        @for ($i = 0; $i < 25; $i++)
            <span class="h-1 w-1 rounded-full bg-aru-primary/20"></span>
        @endfor
    </div>

    <div class="webaru-container relative">

        {{-- =====================================================
            SECTION HEADER
        ====================================================== --}}
        <div class="mb-8 flex flex-col items-center gap-4 text-center md:flex-row md:items-center md:text-left">
            <span
                class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-aru-primary/[0.08] text-aru-primary ring-1 ring-aru-primary/10"
                aria-hidden="true">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M7 17.5 3.5 20v-4.7A7.5 7.5 0 0 1 2 10.8C2 6.5 6.5 3 12 3s10 3.5 10 7.8-4.5 7.7-10 7.7c-1.8 0-3.5-.4-5-1Z" />
                    <path d="M8 10.8h.01M12 10.8h.01M16 10.8h.01" />
                </svg>
            </span>

            <div class="min-w-0">
                <div class="flex flex-col items-center gap-1.5 md:flex-row md:gap-3">
                    <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-aru-primary">
                        Your Voice
                    </span>
                    <span class="hidden h-px w-9 bg-aru-gold md:block" aria-hidden="true"></span>
                    <h2 id="yourvoice-title" class="text-2xl font-extrabold tracking-tight text-aru-primary sm:text-3xl">
                        เสียงจาก<span class="text-aru-gold-dark">คุณ</span>
                    </h2>
                </div>

                <p class="mt-2 max-w-4xl text-sm font-medium leading-6 text-aru-muted sm:text-base">
                    เสนอแนะ ติชม ร้องเรียน หรือส่งข้อความถึงอธิการบดี เราพร้อมรับฟังและพัฒนาร่วมกันเพื่อมหาวิทยาลัยที่ดียิ่งขึ้น
                </p>
            </div>
        </div>

        {{-- =====================================================
            VOICE CARDS
        ====================================================== --}}
        <ul class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 xl:gap-4 2xl:gap-5"
            role="list">
            @foreach ($voiceItems as $item)
                <li class="min-w-0">
                    <a href="{{ $item['url'] }}"
                        class="group relative flex h-full min-h-[380px] flex-col overflow-hidden rounded-[22px] border border-white/80 bg-white/95 p-5 text-center shadow-[0_15px_45px_rgba(15,23,42,0.055)] ring-1 ring-black/[0.025] transition duration-300 hover:-translate-y-1 hover:shadow-[0_22px_60px_rgba(15,23,42,0.09)] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-aru-primary"
                        style="--voice-accent: {{ $item['accent'] }}; --voice-soft: {{ $item['soft'] }};">

                        {{-- Number --}}
                        <span
                            class="absolute left-5 top-5 inline-flex h-10 min-w-10 items-center justify-center rounded-full border px-2 text-sm font-bold"
                            style="border-color: {{ $item['accent'] }}33; background-color: {{ $item['soft'] }}; color: {{ $item['accent'] }};">
                            {{ $item['no'] }}
                        </span>

                        {{-- Icon --}}
                        <span
                            class="mx-auto mt-6 flex h-[88px] w-[88px] items-center justify-center rounded-full bg-[var(--voice-soft)] text-[var(--voice-accent)] transition duration-300 group-hover:scale-105">
                            @switch($item['icon'])
                                @case('suggestion')
                                    <svg class="h-12 w-12" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                                        <path d="M9 10.5h25A5.5 5.5 0 0 1 39.5 16v13A5.5 5.5 0 0 1 34 34.5h-8.5L18 41v-6.5H9A5.5 5.5 0 0 1 3.5 29V16A5.5 5.5 0 0 1 9 10.5Z"
                                            fill="currentColor" opacity=".92" />
                                        <circle cx="13.5" cy="22.5" r="2.2" fill="white" />
                                        <circle cx="21.5" cy="22.5" r="2.2" fill="white" />
                                        <circle cx="29.5" cy="22.5" r="2.2" fill="white" />
                                        <path d="M31 32.5h6.5l5.5 5v-5h.5a3 3 0 0 0 3-3v-9a3 3 0 0 0-3-3H41"
                                            stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" opacity=".65" />
                                    </svg>
                                @break

                                @case('megaphone')
                                    <svg class="h-12 w-12" viewBox="0 0 48 48" fill="none" stroke="currentColor"
                                        stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M8 20h8l18-9v26l-18-9H8a4 4 0 0 1-4-4 4 4 0 0 1 4-4Z" />
                                        <path d="M16 28l2 11h-7L9 28M39 17l4-3M40 24h5M39 31l4 3" />
                                    </svg>
                                @break

                                @case('report')
                                    <svg class="h-12 w-12" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                                        <path d="M10 5h21l8 8v20a5 5 0 0 1-5 5H10a5 5 0 0 1-5-5V10a5 5 0 0 1 5-5Z"
                                            fill="currentColor" opacity=".94" />
                                        <path d="M31 5v8h8" fill="white" opacity=".55" />
                                        <path d="M13 17h16M13 23h13M13 29h8" stroke="white" stroke-width="2.5"
                                            stroke-linecap="round" />
                                        <circle cx="34" cy="34" r="8" fill="white" stroke="currentColor" stroke-width="3" />
                                        <path d="m40 40 4 4" stroke="currentColor" stroke-width="3" stroke-linecap="round" />
                                    </svg>
                                @break

                                @case('headset')
                                    <svg class="h-12 w-12" viewBox="0 0 48 48" fill="none" stroke="currentColor"
                                        stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M8 25v-3C8 13.7 14.7 7 23 7h2c8.3 0 15 6.7 15 15v3" />
                                        <path d="M8 24h4a4 4 0 0 1 4 4v7a4 4 0 0 1-4 4h-1a3 3 0 0 1-3-3V24ZM40 24h-4a4 4 0 0 0-4 4v7a4 4 0 0 0 4 4h1a3 3 0 0 0 3-3V24Z" />
                                        <path d="M32 40c-2 2-4.5 3-8 3" />
                                    </svg>
                                @break

                                @case('mail')
                                    <svg class="h-12 w-12" viewBox="0 0 48 48" fill="none" stroke="currentColor"
                                        stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="5" y="11" width="38" height="27" rx="5" />
                                        <path d="m8 17 16 11 16-11" />
                                        <path d="M15 8h18" opacity=".55" />
                                    </svg>
                                @break

                                @case('president')
                                    <svg class="h-12 w-12" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                                        <circle cx="24" cy="15" r="9" fill="currentColor" />
                                        <path d="M8 42c1.5-10.3 7.2-15.5 16-15.5S38.5 31.7 40 42H8Z" fill="currentColor" />
                                        <path d="m20 29 4 5 4-5-1 13h-6l-1-13Z" fill="white" opacity=".92" />
                                    </svg>
                                @break
                            @endswitch
                        </span>

                        {{-- Content --}}
                        <div class="mt-5">
                            <h3 class="min-h-[3.5rem] text-[15px] font-extrabold leading-7 text-aru-text sm:text-base">
                                {{ $item['title'] }}
                            </h3>

                            <p class="mt-1 min-h-5 text-[10px] font-semibold uppercase tracking-[0.06em] text-[var(--voice-accent)] sm:text-[11px]">
                                {{ $item['en'] }}
                            </p>

                            <p class="mt-5 text-xs leading-6 text-aru-muted">
                                {{ $item['description'] }}
                            </p>
                        </div>

                        {{-- CTA --}}
                        <span
                            class="mt-auto inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-full border border-[var(--voice-accent)] px-4 py-2 text-xs font-bold text-[var(--voice-accent)] transition duration-200 group-hover:bg-[var(--voice-accent)] group-hover:text-white">
                            <span>{{ $item['action'] }}</span>
                            <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" viewBox="0 0 20 20"
                                fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path d="m7.5 5 5 5-5 5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>

        {{-- =====================================================
            TRUST / SERVICE FEATURES
        ====================================================== --}}
        <div class="mt-8 overflow-hidden rounded-[20px] border border-white/90 bg-white/90 shadow-[0_12px_40px_rgba(15,23,42,0.04)] ring-1 ring-black/[0.025] lg:mt-9">
            <ul class="grid gap-px bg-aru-border/30 sm:grid-cols-2 xl:grid-cols-4" role="list">
                @foreach ($voiceFeatures as $feature)
                    <li class="flex items-start gap-4 bg-white/95 px-5 py-5 sm:px-6 lg:py-6">
                        <span
                            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-aru-primary/[0.07] text-aru-primary ring-1 ring-aru-primary/10">
                            @switch($feature['icon'])
                                @case('shield')
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M12 3 5.5 6v5.2c0 4.7 2.8 8 6.5 9.8 3.7-1.8 6.5-5.1 6.5-9.8V6L12 3Z" />
                                        <path d="M12 7v10" />
                                    </svg>
                                @break

                                @case('clock')
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="8.5" />
                                        <path d="M12 7.5V12l3.2 2" />
                                    </svg>
                                @break

                                @case('bell')
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M6.5 10a5.5 5.5 0 0 1 11 0c0 6 2 6 2 7.5h-15C4.5 16 6.5 16 6.5 10Z" />
                                        <path d="M10 20h4" />
                                    </svg>
                                @break

                                @case('heart')
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20.8 8.6c0 5-8.8 10.4-8.8 10.4S3.2 13.6 3.2 8.6A4.6 4.6 0 0 1 12 6.7a4.6 4.6 0 0 1 8.8 1.9Z" />
                                    </svg>
                                @break
                            @endswitch
                        </span>

                        <div class="min-w-0">
                            <h3 class="text-sm font-bold text-aru-text">{{ $feature['title'] }}</h3>
                            <p class="mt-1 text-xs leading-5 text-aru-muted">{{ $feature['description'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
