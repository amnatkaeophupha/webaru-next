@php
    $interval = $interval ?? 6000;
@endphp

{{-- =========================================================
    HERO / CAROUSEL
========================================================== --}}
<section id="home" class="relative bg-gradient-to-b from-aru-surface-soft to-white pt-4 sm:pt-5 lg:pt-6"
    x-data="heroCarousel({ total: {{ count($slides) }}, interval: {{ $interval }} })" @pointerenter="if ($event.pointerType === 'mouse') pauseForHover()"
    @pointerleave="if ($event.pointerType === 'mouse') resumeAfterHover()" @focusin="pauseForFocus()"
    @focusout="if (!$el.contains($event.relatedTarget)) resumeAfterFocus()" @keydown.arrow-left.prevent="previous()"
    @keydown.arrow-right.prevent="next()" role="region" aria-label="ภาพประชาสัมพันธ์มหาวิทยาลัย"
    aria-roledescription="carousel">

    <div class="webaru-container">
        <div
            class="relative overflow-hidden rounded-[22px] border border-black/5 bg-white shadow-[0_22px_70px_rgba(15,23,42,0.08)] lg:rounded-[30px]">

            <div class="relative">
                <div x-ref="artwork" class="relative aspect-[8/3] w-full overflow-hidden bg-white"
                    @touchstart.passive="beginSwipe($event)" @touchend.passive="endSwipe($event)" @touchcancel="swipeStart = null">
                    @foreach ($slides as $index => $slide)
                        <div x-cloak x-show="active === {{ $index }}" x-transition.opacity.duration.700ms
                            class="absolute inset-0" role="group" aria-roledescription="slide"
                            aria-label="สไลด์ที่ {{ $index + 1 }} จาก {{ count($slides) }}"
                            :aria-hidden="(active !== {{ $index }}).toString()">
                            <img src="{{ asset('images/webaru_2026/hero/' . $slide['image']) }}"
                                alt="{{ $slide['alt'] }}" width="1920" height="720" decoding="async"
                                @if ($index === 0) fetchpriority="high" @else loading="lazy" @endif
                                class="block size-full object-contain md:object-cover">
                        </div>
                    @endforeach
                    @if (count($slides))
                        <button type="button" aria-haspopup="dialog" aria-controls="hero-lightbox"
                            :aria-label="'ขยายภาพสไลด์ที่ ' + (active + 1)" @click="openLightbox()"
                            class="absolute inset-0 cursor-zoom-in focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-aru-primary">
                            <span class="absolute top-1 right-1 grid size-11 place-items-center md:top-3 md:right-3">
                                <svg class="size-8 rounded-full bg-black/45 p-2 text-white ring-1 ring-white/30 backdrop-blur-sm hover:bg-aru-primary md:size-10 md:p-2.5"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                                    <path d="M3 9V3h6m6 0h6v6m0 6v6h-6m-6 0H3v-6" />
                                </svg>
                            </span>
                        </button>
                    @endif
                </div>

                @if (count($slides) > 1)
                    <div class="bg-linear-to-r from-aru-primary/10 via-aru-primary/5 to-aru-primary/10 py-1 md:contents">
                        <div role="group" aria-label="ควบคุมสไลด์"
                            class="mx-auto flex w-fit max-w-full items-center justify-center rounded-full bg-white/80 px-1 shadow-sm ring-1 ring-inset ring-aru-primary/10 sm:gap-1 sm:px-2 md:contents">
                            @php
                                $controlClass = 'grid size-11 shrink-0 place-items-center rounded-full text-aru-primary focus-visible:outline-2 focus-visible:outline-aru-primary md:focus-visible:outline-white [&>svg]:size-8 [&>svg]:rounded-full [&>svg]:bg-white [&>svg]:p-2 [&>svg]:shadow-sm [&>svg]:transition-colors [&>svg]:duration-200 hover:[&>svg]:bg-aru-primary hover:text-white motion-reduce:[&>svg]:transition-none md:text-white md:[&>svg]:bg-white/10 md:hover:[&>svg]:bg-aru-primary';
                                $arrowClass = 'grid size-11 shrink-0 place-items-center rounded-full text-aru-primary focus-visible:outline-2 focus-visible:outline-aru-primary max-md:hover:text-white max-md:[&>svg]:size-8 max-md:[&>svg]:rounded-full max-md:[&>svg]:bg-white max-md:[&>svg]:p-2 max-md:[&>svg]:shadow-sm max-md:hover:[&>svg]:bg-aru-primary md:absolute md:top-1/2 md:-translate-y-1/2 md:bg-black/25 md:text-white md:shadow-sm md:ring-1 md:ring-inset md:ring-white/30 md:backdrop-blur-[4px] md:hover:bg-aru-primary md:focus-visible:outline-white md:[&>svg]:size-6 transition-colors duration-200 motion-reduce:transition-none';
                            @endphp
                            <button type="button" @click="previous()" class="{{ $arrowClass }} md:left-4" aria-label="แสดงสไลด์ก่อนหน้า">
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m15 5-7 7 7 7" />
                                </svg>
                            </button>

                            <div @class([
                                'hidden' => !($showSlidePanel ?? true),
                                'contents md:absolute md:bottom-[8px] md:left-1/2 md:flex md:w-fit md:-translate-x-1/2 md:items-center md:gap-1 md:rounded-full md:bg-black/10 md:px-2 md:shadow-lg md:ring-1 md:ring-inset md:ring-white/25 md:backdrop-blur-[4px]' => $showSlidePanel ?? true,
                            ])>
                                <div class="hidden min-[480px]:flex">
                                    @foreach ($slides as $index => $slide)
                                        <button type="button" x-cloak
                                            :class="{
                                                'max-md:hidden': !isIndicatorVisible({{ $index }}, 5),
                                                'md:max-lg:hidden': !isIndicatorVisible({{ $index }}, 10),
                                            }"
                                            @click="goTo({{ $index }})" aria-label="ไปยังสไลด์ที่ {{ $index + 1 }}"
                                            :aria-current="active === {{ $index }} ? 'true' : 'false'"
                                            class="group grid h-11 w-7 place-items-center rounded-full focus-visible:outline-2 focus-visible:outline-aru-primary md:focus-visible:outline-white">
                                            <span aria-hidden="true" class="size-1.5 rounded-full transition-colors duration-200 motion-reduce:transition-none"
                                                :class="active === {{ $index }} ? 'bg-aru-primary md:bg-aru-gold' : 'bg-aru-primary/40 group-hover:bg-aru-primary md:bg-white/65 md:group-hover:bg-white'"></span>
                                        </button>
                                    @endforeach
                                </div>

                                <span role="status" aria-atomic="true" class="text-center text-xs font-medium whitespace-nowrap text-aru-primary-dark tabular-nums md:text-white md:text-shadow-sm"
                                    :style="{ minWidth: (String(total).length * 2 + 3) + 'ch' }">
                                    <span class="sr-only">สไลด์ที่</span>
                                    <span class="font-semibold text-aru-primary md:text-white" x-text="active + 1">1</span>
                                    <span aria-hidden="true"> / </span><span class="sr-only">จาก</span>
                                    {{ count($slides) }}
                                </span>

                                <button type="button" @click="togglePlay()" :aria-pressed="userPaused.toString()"
                                    :disabled="reducedMotion" class="{{ $controlClass }} disabled:cursor-not-allowed disabled:opacity-50"
                                    :aria-label="reducedMotion ? 'ปิดการเล่นอัตโนมัติตามการตั้งค่าลดการเคลื่อนไหว' : (userPaused ? 'เล่นสไลด์อัตโนมัติ' : 'หยุดสไลด์อัตโนมัติ')">
                                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="currentColor">
                                        <g x-show="!userPaused">
                                            <rect x="6" y="4" width="4" height="16" rx="1" />
                                            <rect x="14" y="4" width="4" height="16" rx="1" />
                                        </g>
                                        <path x-cloak x-show="userPaused" d="M7 4.5v15l12-7.5z" />
                                    </svg>
                                </button>
                            </div>

                            <button type="button" @click="next()" class="{{ $arrowClass }} md:right-4" aria-label="แสดงสไลด์ถัดไป">
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m9 5 7 7-7 7" />
                                </svg>
                            </button>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Quick services --}}
            <div class="border-t border-black/5 bg-white px-4 py-6 sm:px-6 lg:px-8">

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
                    @foreach ($quickServices as $service)
                        <a href="{{ $service['url'] }}"
                            class="group relative flex min-h-28 items-center gap-4 overflow-hidden rounded-2xl border p-4 shadow-[0_1px_2px_rgba(15,23,42,0.03),0_8px_24px_rgba(15,23,42,0.04)] ring-1 ring-white/70 transition duration-300 hover:-translate-y-1 hover:shadow-[0_14px_32px_rgba(15,23,42,0.09)] focus-visible:outline-2 focus-visible:outline-offset-2 {{ $service['card_class'] }} {{ $service['focus_class'] }}">

                            @if (isset($service['image']))
                                <img src="{{ $service['image'] }}" alt="{{ $service['alt'] ?? '' }}"
                                    class="size-11 shrink-0 rounded-xl object-cover" loading="lazy" decoding="async">
                            @else
                                <span
                                    class="flex size-11 shrink-0 items-center justify-center rounded-xl text-sm font-bold transition-colors duration-300 {{ $service['number_class'] }}"
                                    aria-hidden="true">
                                    {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                </span>
                            @endif

                            <span class="min-w-0 flex-1">
                                <span
                                    class="block text-sm font-bold leading-6 text-slate-900">
                                    {{ $service['label'] }}
                                </span>

                                <span class="mt-1 line-clamp-2 block text-xs leading-5 text-slate-600">
                                    {{ $service['subtitle'] }}
                                </span>
                            </span>

                            <svg class="size-5 shrink-0 text-slate-400 transition group-hover:translate-x-1 group-hover:text-slate-700"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="m9 18 6-6-6-6" />
                            </svg>

                            <span
                                class="pointer-events-none absolute inset-x-0 bottom-0 h-0.5 origin-left scale-x-0 transition-transform duration-300 group-hover:scale-x-100 {{ $service['accent_class'] }}"></span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @if (count($slides))
        @include('webaru_2026.partials.hero_lightbox')
    @endif
</section>
