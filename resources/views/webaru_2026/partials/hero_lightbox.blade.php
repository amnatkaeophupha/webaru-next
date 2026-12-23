@php
    $viewerButton = 'grid size-11 shrink-0 place-items-center rounded-full bg-white/10 text-xl text-white hover:bg-aru-primary focus-visible:outline-2 focus-visible:outline-aru-gold disabled:opacity-40';
@endphp

<dialog id="hero-lightbox" x-ref="lightbox" aria-label="ภาพประชาสัมพันธ์ขนาดใหญ่" @close="closeLightbox()"
    class="fixed inset-0 m-0 h-dvh max-h-none w-full max-w-none bg-transparent p-0 text-white backdrop:bg-black/90">
    <div x-data="heroViewer" x-init="$watch('active', () => resetView()); $watch('lightboxOpen', () => resetView())"
        @resize.window="resetView()" class="flex h-full flex-col gap-1 p-2 sm:p-4">
        <div class="flex items-center justify-end gap-2">
            <span role="status" class="mr-auto pl-2 text-sm tabular-nums" x-text="(active + 1) + ' / ' + total"></span>
            <button type="button" aria-label="ย่อภาพ" class="{{ $viewerButton }}" @click="zoom(scale - 0.5)" :disabled="scale <= 1">−</button>
            <button type="button" aria-label="คืนขนาดพอดีจอ" class="min-h-11 w-14 rounded-lg text-sm tabular-nums hover:bg-white/10"
                @click="resetView()" x-text="Math.round(scale * 100) + '%'"></button>
            <button type="button" aria-label="ขยายภาพ" class="{{ $viewerButton }}" @click="zoom(scale + 0.5)" :disabled="scale >= 4">+</button>
            <button type="button" autofocus aria-label="ปิดภาพขยาย" class="{{ $viewerButton }}" @click="$refs.lightbox.close()">×</button>
        </div>

        <div x-ref="stage" class="relative -mx-2 grid min-h-0 sm:mx-0 flex-1 touch-none place-items-center overflow-hidden select-none [container-type:size]"
            @pointerdown="beginGesture($event)" @pointermove="moveGesture($event)" @pointerup="finishGesture($event)"
            @pointercancel="cancelGesture()" :class="scale > 1 ? 'cursor-grab active:cursor-grabbing' : 'cursor-zoom-in'">
            <template x-if="lightboxOpen">
                <img x-ref="zoomImage" :src="currentArtwork.src" :alt="currentArtwork.alt" draggable="false"
                    class="pointer-events-none h-auto w-[min(100cqw,266.6667cqh)] max-w-none"
                    :style="{ transform: 'translate(' + offsetX + 'px,' + offsetY + 'px) scale(' + scale + ')' }">
            </template>
        </div>

        <div class="flex items-center justify-center gap-4">
            @if (count($slides) > 1)
                <button type="button" class="{{ $viewerButton }}" aria-label="ภาพก่อนหน้า" @click="previous()">‹</button>
            @endif
            @if (count($slides) > 1)
                <div class="hidden max-w-full items-center overflow-x-auto md:flex" role="group" aria-label="เลือกภาพขยาย">
                    @foreach ($slides as $index => $slide)
                        <button type="button" class="grid h-11 w-7 shrink-0 place-items-center rounded-full focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-aru-gold"
                            :aria-current="active === {{ $index }} ? 'true' : 'false'"
                            aria-label="เลือกภาพที่ {{ $index + 1 }}" @click="goTo({{ $index }})">
                            <span class="size-1.5 rounded-full" :class="active === {{ $index }} ? 'bg-aru-gold' : 'bg-white/60'"></span>
                        </button>
                    @endforeach
                </div>
            @endif
            <span @class(['text-center text-xs text-white/80 sm:text-sm', 'md:hidden' => count($slides) > 1]) x-text="scale > 1 ? 'ลากเพื่อดูรายละเอียด' : 'แตะสองครั้งเพื่อซูม'"></span>
            @if (count($slides) > 1)
                <button type="button" class="{{ $viewerButton }}" aria-label="ภาพถัดไป" @click="next()">›</button>
            @endif
        </div>
    </div>
</dialog>
