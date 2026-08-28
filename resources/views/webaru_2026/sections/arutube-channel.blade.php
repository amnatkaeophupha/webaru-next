@php
    $channelHandle = $channelHandle ?? 'https://www.youtube.com/@ARU-Official-Channel';
    $channelUrl = $channelUrl ?? $channelHandle;
    $channelVideosUrl = $channelVideosUrl ?? rtrim($channelHandle, '/') . '/videos';

    $channelName = $channelName ?? 'มหาวิทยาลัยราชภัฏพระนครศรีอยุธยา';
    $channelNameEn = $channelNameEn ?? 'Phranakhon Si Ayutthaya Rajabhat University';

    $featuredVideo = $featuredVideo ?? null;
    $latestVideos = collect($latestVideos ?? [])
        ->take(3)
        ->values();

    $videoUrl = function (?array $video) use ($channelUrl) {
        if (!$video) {
            return $channelUrl;
        }

        if (!empty($video['url'])) {
            return $video['url'];
        }

        if (!empty($video['video_id'])) {
            return 'https://www.youtube.com/watch?v=' . $video['video_id'];
        }

        return $channelUrl;
    };

    $thumbnailUrl = function (?array $video) {
        if (!$video) {
            return asset('images/webaru_2026/hero/slide-02-desktop.webp');
        }

        if (!empty($video['thumbnail_url'])) {
            return $video['thumbnail_url'];
        }

        if (!empty($video['video_id'])) {
            return 'https://i.ytimg.com/vi/' . $video['video_id'] . '/maxresdefault.jpg';
        }

        return asset('images/webaru_2026/hero/slide-02-desktop.webp');
    };

    $featuredUrl = $videoUrl($featuredVideo);
    $featuredThumbnail = $thumbnailUrl($featuredVideo);
    $featuredEmbedUrl = !empty($featuredVideo['video_id'])
        ? 'https://www.youtube-nocookie.com/embed/' . $featuredVideo['video_id'] . '?autoplay=1&rel=0&modestbranding=1'
        : null;
@endphp

<section id="arutube-channel"
    class="relative overflow-hidden border-y border-aru-border/50 bg-white py-14 sm:py-16 lg:py-20">
    <div class="pointer-events-none absolute -right-24 top-10 h-72 w-72 rounded-full bg-aru-gold/10 blur-3xl"
        aria-hidden="true"></div>
    <div class="pointer-events-none absolute -left-28 bottom-0 h-72 w-72 rounded-full bg-aru-primary/[0.045] blur-3xl"
        aria-hidden="true"></div>
    <div class="webaru-container relative">

        <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,1.08fr)_minmax(380px,0.92fr)] xl:items-stretch">
            <article
                class="overflow-hidden rounded-[24px] border border-aru-border/70 bg-white shadow-sm lg:rounded-[28px] xl:h-full"
                @if ($featuredEmbedUrl) x-data="{ playing: false }" @endif>
                <div class="relative aspect-video overflow-hidden bg-slate-950">
                    @if ($featuredEmbedUrl)
                        <template x-if="playing">
                            <iframe src="{{ $featuredEmbedUrl }}"
                                title="{{ $featuredVideo['title'] ?? 'ARU Featured Video' }}"
                                class="absolute inset-0 h-full w-full" loading="lazy"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                        </template>

                        <button type="button" x-show="!playing" @click="playing = true"
                            class="group absolute inset-0 block h-full w-full overflow-hidden text-left focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-inset focus-visible:ring-aru-gold"
                            aria-label="เล่นวิดีโอ {{ $featuredVideo['title'] ?? 'จาก ARU Tube Channel' }}">
                            <img src="{{ $featuredThumbnail }}"
                                alt="{{ $featuredVideo['thumbnail_alt'] ?? ($featuredVideo['title'] ?? 'ARU Tube Channel') }}"
                                loading="lazy" decoding="async"
                                class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.015]">
                            <span
                                class="absolute inset-0 bg-gradient-to-t from-black/45 via-black/5 to-black/10"></span>

                            <span
                                class="absolute left-4 top-4 inline-flex items-center gap-2 rounded-full bg-[#B8860B] px-3.5 py-2 text-xs font-bold text-white shadow-lg sm:left-5 sm:top-5">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path
                                        d="m12 2.5 2.7 5.47 6.03.88-4.36 4.25 1.03 6-5.4-2.84L6.6 19.1l1.03-6-4.36-4.25 6.03-.88L12 2.5Z" />
                                </svg>
                                Featured Video
                            </span>

                            <span
                                class="absolute left-1/2 top-1/2 flex h-20 w-20 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full border-4 border-white/90 bg-aru-primary text-white shadow-2xl shadow-black/25 transition duration-300 group-hover:scale-110 group-hover:bg-aru-primary-dark sm:h-24 sm:w-24">
                                <svg class="ml-1 h-9 w-9 sm:h-11 sm:w-11" viewBox="0 0 24 24" fill="currentColor"
                                    aria-hidden="true">
                                    <path d="M8 5v14l11-7L8 5Z" />
                                </svg>
                            </span>

                            @if (!empty($featuredVideo['duration']))
                                <span
                                    class="absolute bottom-4 right-4 rounded-md bg-black/75 px-2 py-1 text-xs font-semibold tabular-nums text-white backdrop-blur">
                                    {{ $featuredVideo['duration'] }}
                                </span>
                            @endif
                        </button>
                    @else
                        <a href="{{ $featuredUrl }}" target="_blank" rel="noopener noreferrer"
                            class="group absolute inset-0 block focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-inset focus-visible:ring-aru-gold">
                            <img src="{{ $featuredThumbnail }}"
                                alt="{{ $featuredVideo['thumbnail_alt'] ?? ($featuredVideo['title'] ?? 'ARU Tube Channel') }}"
                                loading="lazy" decoding="async"
                                class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.015]">
                            <span
                                class="absolute inset-0 bg-gradient-to-t from-black/50 via-black/5 to-black/10"></span>
                            <span
                                class="absolute left-1/2 top-1/2 flex h-20 w-20 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full border-4 border-white/90 bg-aru-primary text-white shadow-2xl shadow-black/25 transition duration-300 group-hover:scale-110 sm:h-24 sm:w-24">
                                <svg class="ml-1 h-9 w-9 sm:h-11 sm:w-11" viewBox="0 0 24 24" fill="currentColor"
                                    aria-hidden="true">
                                    <path d="M8 5v14l11-7L8 5Z" />
                                </svg>
                            </span>
                        </a>
                    @endif
                </div>

                <div class="p-5 sm:p-6 lg:p-7">
                    <div class="flex flex-wrap items-center gap-2">
                        <span
                            class="inline-flex items-center rounded-full bg-aru-primary/10 px-3 py-1.5 text-[11px] font-bold text-aru-primary">
                            ARU Official Channel
                        </span>

                        @if (!empty($featuredVideo['published_at']))
                            <span class="text-xs text-aru-muted">{{ $featuredVideo['published_at'] }}</span>
                        @endif
                    </div>

                    <h3 class="mt-4 text-xl font-extrabold leading-8 text-aru-text sm:text-2xl sm:leading-9">
                        {{ $featuredVideo['title'] ?? 'วีดิทัศน์มหาวิทยาลัยราชภัฏพระนครศรีอยุธยา' }}
                    </h3>

                    <p class="mt-3 text-sm leading-7 text-aru-muted sm:text-[15px]">
                        {{ $featuredVideo['excerpt'] ?? 'ติดตามข่าวสาร กิจกรรมสำคัญ วีดิทัศน์ประชาสัมพันธ์ และเรื่องราวจากมหาวิทยาลัยราชภัฏพระนครศรีอยุธยา' }}
                    </p>

                    <div class="mt-6 grid gap-3 border-t border-aru-border/60 pt-5 sm:flex sm:flex-wrap">
                        <a href="{{ $featuredUrl }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl bg-aru-primary px-5 text-sm font-bold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-aru-primary-dark focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-aru-primary sm:w-auto">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path
                                    d="M23.5 6.2a3.1 3.1 0 0 0-2.2-2.2C19.4 3.5 12 3.5 12 3.5s-7.4 0-9.3.5A3.1 3.1 0 0 0 .5 6.2 32.7 32.7 0 0 0 0 12a32.7 32.7 0 0 0 .5 5.8A3.1 3.1 0 0 0 2.7 20c1.9.5 9.3.5 9.3.5s7.4 0 9.3-.5a3.1 3.1 0 0 0 2.2-2.2A32.7 32.7 0 0 0 24 12a32.7 32.7 0 0 0-.5-5.8ZM9.6 15.7V8.3L16 12l-6.4 3.7Z" />
                            </svg>
                            รับชมบน YouTube
                            <span aria-hidden="true">↗</span>
                        </a>
                        <a href="{{ $channelVideosUrl }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl border border-aru-border bg-white px-5 text-sm font-semibold text-aru-text transition hover:border-aru-primary/30 hover:text-aru-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-aru-primary sm:w-auto">
                            <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" aria-hidden="true">
                                <path d="M8 6h13M8 12h13M8 18h13" />
                                <path d="M3 6h.01M3 12h.01M3 18h.01" />
                            </svg>
                            วิดีโอทั้งหมด
                            <span aria-hidden="true">→</span>
                        </a>

                    </div>
                </div>

            </article>

            <div class="xl:h-full">
                <aside
                    class="flex h-full flex-col overflow-hidden rounded-[24px] border border-aru-border/70 bg-white shadow-sm lg:rounded-[28px]">
                    <div
                        class="relative overflow-hidden border-b border-aru-border/60 bg-gradient-to-br from-aru-primary/[0.07] via-white to-aru-gold/[0.12] p-5 sm:p-6">
                        <span
                            class="pointer-events-none absolute -right-2 -top-8 select-none text-[92px] font-black leading-none text-aru-primary/[0.035]"
                            aria-hidden="true">ARU</span>
                        <div class="relative flex items-start gap-4 sm:gap-5">
                            <span class="flex h-20 w-20 shrink-0 items-center justify-center sm:h-24 sm:w-24">
                                <img src="{{ asset('images/webaru_2026/logo/aru-logo.png') }}"
                                    alt="ตราสัญลักษณ์มหาวิทยาลัยราชภัฏพระนครศรีอยุธยา"
                                    class="h-full w-auto object-contain">
                            </span>
                            <div class="min-w-0 flex-1 pt-1">
                                <h3 class="text-lg font-extrabold leading-7 text-aru-text sm:text-xl">ARU Tube Channel
                                </h3>
                                <p class="mt-1 text-xs leading-5 text-aru-muted sm:text-sm">{{ $channelName }}</p>
                                <p class="mt-0.5 text-[11px] leading-5 text-aru-muted">{{ $channelNameEn }}</p>
                                <span
                                    class="mt-3 inline-flex items-center rounded-full bg-aru-primary/10 px-2.5 py-1 text-[11px] font-bold text-aru-primary">Official
                                    University Channel</span>
                            </div>
                        </div>
                    </div>
                    <section class="flex flex-1 flex-col bg-gradient-to-b from-white to-aru-surface-soft/40" aria-labelledby="arutube-latest-title">
                        <div
                            class="flex items-center justify-between gap-4 border-b border-aru-border/60 px-5 py-4 sm:px-6">
                            <h3 id="arutube-latest-title"
                                class="flex items-center gap-2 text-base font-extrabold text-aru-text">
                                <span
                                    class="flex h-8 w-8 items-center justify-center rounded-full bg-aru-primary text-white">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path d="M8 5v14l11-7L8 5Z" />
                                    </svg>
                                </span>
                                วิดีโอล่าสุด
                            </h3>

                            <a href="{{ $channelVideosUrl }}" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 text-xs font-bold text-aru-primary hover:text-aru-primary-dark focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-aru-primary">
                                ดูทั้งหมด <span aria-hidden="true">→</span>
                            </a>
                        </div>

                        @if ($latestVideos->isNotEmpty())
                            <div class="divide-y divide-aru-border/60 px-5 sm:px-6">
                                @foreach ($latestVideos as $video)
                                    @php
                                        $itemUrl = $videoUrl($video);
                                        $itemThumbnail = $thumbnailUrl($video);
                                    @endphp

                                    <article class="group py-4">
                                        <a href="{{ $itemUrl }}" target="_blank" rel="noopener noreferrer"
                                            class="grid gap-3 rounded-xl focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-aru-primary sm:grid-cols-[150px_minmax(0,1fr)] sm:gap-4">
                                            <div class="relative aspect-video overflow-hidden rounded-xl bg-slate-100">
                                                <img src="{{ $itemThumbnail }}"
                                                    alt="{{ $video['title'] ?? 'วิดีโอ ARU' }}" loading="lazy"
                                                    decoding="async"
                                                    class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.035]">
                                                <span
                                                    class="absolute inset-0 bg-black/5 transition group-hover:bg-black/15"></span>
                                                <span
                                                    class="absolute left-1/2 top-1/2 flex h-8 w-8 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full border-2 border-white bg-black/55 text-white shadow-sm backdrop-blur">
                                                    <svg class="ml-0.5 h-3.5 w-3.5" viewBox="0 0 24 24"
                                                        fill="currentColor" aria-hidden="true">
                                                        <path d="M8 5v14l11-7L8 5Z" />
                                                    </svg>
                                                </span>
                                                @if (!empty($video['duration']))
                                                    <span
                                                        class="absolute bottom-1.5 right-1.5 rounded bg-black/80 px-1.5 py-0.5 text-[10px] font-semibold tabular-nums text-white">
                                                        {{ $video['duration'] }}
                                                    </span>
                                                @endif
                                            </div>

                                            <div class="min-w-0">
                                                <h4
                                                    class="line-clamp-2 text-[13px] font-bold leading-6 text-aru-text transition group-hover:text-aru-primary sm:text-sm">
                                                    {{ $video['title'] ?? 'วิดีโอจากมหาวิทยาลัยราชภัฏพระนครศรีอยุธยา' }}
                                                </h4>
                                                @if (!empty($video['published_at']))
                                                    <p class="mt-1.5 flex items-center gap-1.5 text-[11px] text-aru-muted">
                                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                            <rect x="3" y="5" width="18" height="16"
                                                                rx="2" />
                                                            <path d="M16 3v4M8 3v4M3 11h18" />
                                                        </svg>
                                                        {{ $video['published_at'] }}
                                                    </p>
                                                @endif
                                            </div>
                                        </a>
                                    </article>
                                @endforeach
                            </div>
                        @else
                            <div class="flex flex-1 flex-col items-center justify-center px-5 py-10 text-center sm:px-6">
                                <span
                                    class="flex h-12 w-12 items-center justify-center rounded-2xl bg-aru-primary/10 text-aru-primary">
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8" aria-hidden="true">
                                        <rect x="3" y="5" width="18" height="14" rx="2" />
                                        <path d="m10 9 5 3-5 3V9Z" />
                                    </svg>
                                </span>
                                <p class="mt-4 text-sm font-bold text-aru-text">ติดตามวิดีโอล่าสุดจาก ARU</p>
                                <p class="mt-1 max-w-sm text-xs leading-6 text-aru-muted">
                                    สามารถเปิดดูรายการวิดีโอทั้งหมดได้จากช่อง YouTube อย่างเป็นทางการ
                                </p>
                                <a href="{{ $channelVideosUrl }}" target="_blank" rel="noopener noreferrer"
                                    class="mt-4 inline-flex items-center gap-1.5 text-xs font-bold text-aru-primary hover:text-aru-primary-dark focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-aru-primary">
                                    เปิดหน้าวิดีโอล่าสุด <span aria-hidden="true">↗</span>
                                </a>
                            </div>
                        @endif
                    </section>
                    <div class="border-t border-aru-border/60 bg-white p-5 sm:p-6">
                        <a href="{{ $channelUrl }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl bg-aru-primary px-5 text-sm font-bold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-aru-primary-dark focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-aru-primary">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path
                                    d="M23.5 6.2a3.1 3.1 0 0 0-2.2-2.2C19.4 3.5 12 3.5 12 3.5s-7.4 0-9.3.5A3.1 3.1 0 0 0 .5 6.2 32.7 32.7 0 0 0 0 12a32.7 32.7 0 0 0 .5 5.8A3.1 3.1 0 0 0 2.7 20c1.9.5 9.3.5 9.3.5s7.4 0 9.3-.5a3.1 3.1 0 0 0 2.2-2.2A32.7 32.7 0 0 0 24 12a32.7 32.7 0 0 0-.5-5.8ZM9.6 15.7V8.3L16 12l-6.4 3.7Z" />
                            </svg>
                            ติดตาม ARU Tube Channel
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</section>
