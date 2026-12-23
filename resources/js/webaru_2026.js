import Alpine from 'alpinejs';

window.Alpine = Alpine;

/* =============================================================
   Mobile Navigation
============================================================= */
Alpine.data('mobileMenu', () => ({
    open: false,

    toggle() {
        this.open = !this.open;
    },

    close() {
        this.open = false;
    },
}));

/* =============================================================
   Hero Carousel
============================================================= */
Alpine.data('heroCarousel', (config = {}) => ({
    active: 0,
    total: Number(config.total ?? 1),
    interval: Number(config.interval ?? 6000),

    lightboxOpen: false,
    swipeStart: null,
    timer: null,
    userPaused: false,
    hoverPaused: false,
    focusPaused: false,
    reducedMotion: false,

    motionQuery: null,
    motionChangeHandler: null,
    visibilityHandler: null,

    init() {
        this.total = Math.max(1, Number.isFinite(this.total) ? this.total : 1);
        this.interval = Math.max(1000, Number.isFinite(this.interval) ? this.interval : 6000);

        this.motionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
        this.reducedMotion = this.motionQuery.matches;
        this.userPaused = this.reducedMotion;

        this.motionChangeHandler = (event) => {
            this.reducedMotion = event.matches;

            if (this.reducedMotion) {
                this.userPaused = true;
                this.stop();
                return;
            }

            this.userPaused = false;
            this.start();
        };

        this.visibilityHandler = () => {
            if (document.hidden) {
                this.stop();
                return;
            }

            this.start();
        };

        if (this.motionQuery.addEventListener) {
            this.motionQuery.addEventListener('change', this.motionChangeHandler);
        } else {
            this.motionQuery.addListener(this.motionChangeHandler);
        }

        document.addEventListener('visibilitychange', this.visibilityHandler);
        this.start();
    },

    destroy() {
        this.stop();

        if (this.motionQuery?.removeEventListener) {
            this.motionQuery.removeEventListener('change', this.motionChangeHandler);
        } else {
            this.motionQuery?.removeListener(this.motionChangeHandler);
        }

        document.removeEventListener('visibilitychange', this.visibilityHandler);
    },

    get currentArtwork() {
        return this.$refs.artwork.querySelectorAll('img')[this.active];
    },

    openLightbox() {
        this.stop();
        this.lightboxOpen = true;
        this.$refs.lightbox.showModal();
    },

    closeLightbox() {
        this.lightboxOpen = false;
        this.focusPaused = false;
        this.hoverPaused = false;
        this.start();
    },

    beginSwipe(event) {
        this.swipeStart = event.touches.length === 1 && (window.visualViewport?.scale ?? 1) <= 1
            ? event.touches[0]
            : null;
    },

    endSwipe(event) {
        const start = this.swipeStart;
        this.swipeStart = null;
        if (!start || event.touches.length || this.total <= 1) {
            return;
        }

        const end = event.changedTouches[0];
        const horizontal = end.clientX - start.clientX;
        const vertical = end.clientY - start.clientY;
        if (Math.abs(horizontal) < 45 || Math.abs(horizontal) <= Math.abs(vertical)) {
            return;
        }

        if (horizontal < 0) {
            this.next();
        } else {
            this.previous();
        }
    },

    advance() {
        if (this.total <= 1) {
            return;
        }

        this.active = (this.active + 1) % this.total;
    },

    next() {
        this.advance();
        this.restart();
    },

    previous() {
        if (this.total <= 1) {
            return;
        }

        this.active = (this.active - 1 + this.total) % this.total;
        this.restart();
    },

    isIndicatorVisible(index, maximum) {
        const limit = Math.min(maximum, this.total);
        const first = Math.max(0, Math.min(this.active - Math.floor(limit / 2), this.total - limit));

        return index >= first && index < first + limit;
    },

    goTo(index) {
        const target = Number(index);

        if (!Number.isInteger(target) || target < 0 || target >= this.total) {
            return;
        }

        this.active = target;
        this.restart();
    },

    togglePlay() {
        if (this.reducedMotion) {
            return;
        }

        this.userPaused = !this.userPaused;

        if (this.userPaused) {
            this.stop();
            return;
        }

        this.hoverPaused = false;
        this.focusPaused = false;
        this.start();
    },

    pauseForHover() {
        this.hoverPaused = true;
        this.stop();
    },

    resumeAfterHover() {
        this.hoverPaused = false;
        this.start();
    },

    pauseForFocus() {
        this.focusPaused = true;
        this.stop();
    },

    resumeAfterFocus() {
        this.focusPaused = false;
        this.start();
    },

    start() {
        if (
            this.total <= 1
            || this.lightboxOpen
            || this.userPaused
            || this.hoverPaused
            || this.focusPaused
            || this.reducedMotion
            || document.hidden
        ) {
            return;
        }

        this.stop();

        this.timer = window.setInterval(() => {
            this.advance();
        }, this.interval);
    },

    stop() {
        if (this.timer === null) {
            return;
        }

        window.clearInterval(this.timer);
        this.timer = null;
    },

    restart() {
        this.stop();
        this.start();
    },
}));

Alpine.data('heroViewer', () => ({
    scale: 1,
    offsetX: 0,
    offsetY: 0,
    pointers: {},
    gesture: null,
    lastTap: null,

    resetView() {
        this.cancelGesture();
        this.scale = 1;
        this.offsetX = 0;
        this.offsetY = 0;
    },

    cancelGesture() {
        this.pointers = {};
        this.gesture = null;
        this.lastTap = null;
    },

    setPosition(x, y) {
        const { stage, zoomImage } = this.$refs;
        const clamp = (value, size, viewport) => {
            const limit = Math.max(0, (size * this.scale - viewport) / 2);
            return Math.min(limit, Math.max(-limit, value));
        };

        this.offsetX = clamp(x, zoomImage.offsetWidth, stage.clientWidth);
        this.offsetY = clamp(y, zoomImage.offsetHeight, stage.clientHeight);
    },

    zoom(value, x = 0, y = 0) {
        const next = Math.max(1, Math.min(4, value));
        const ratio = next / this.scale;
        this.scale = next;
        this.setPosition(x + (this.offsetX - x) * ratio, y + (this.offsetY - y) * ratio);
    },

    point(event) {
        const rect = this.$refs.stage.getBoundingClientRect();
        return {
            x: event.clientX - rect.left - rect.width / 2,
            y: event.clientY - rect.top - rect.height / 2,
        };
    },

    beginGesture(event) {
        if (event.button !== 0 || Object.keys(this.pointers).length >= 2) {
            return;
        }

        event.currentTarget.setPointerCapture(event.pointerId);
        this.pointers[event.pointerId] = this.point(event);
        const [first, second] = Object.values(this.pointers);
        if (second) {
            this.lastTap = null;
            this.gesture = {
                distance: Math.max(1, Math.hypot(first.x - second.x, first.y - second.y)),
                scale: this.scale,
            };
        } else {
            this.gesture = { ...first, offsetX: this.offsetX, offsetY: this.offsetY };
        }
    },

    moveGesture(event) {
        if (!this.pointers[event.pointerId]) {
            return;
        }

        this.pointers[event.pointerId] = this.point(event);
        const [first, second] = Object.values(this.pointers);
        const start = this.gesture;
        if (second) {
            const distance = Math.hypot(first.x - second.x, first.y - second.y);
            this.zoom(start.scale * distance / start.distance, (first.x + second.x) / 2, (first.y + second.y) / 2);
        } else if (this.scale > 1) {
            this.setPosition(start.offsetX + first.x - start.x, start.offsetY + first.y - start.y);
        }
    },

    finishGesture(event) {
        if (!this.pointers[event.pointerId]) {
            return;
        }

        const start = this.gesture;
        const lastTap = this.lastTap;
        this.cancelGesture();
        if (start.distance) {
            return;
        }

        const point = this.point(event);
        const dx = point.x - start.x;
        const dy = point.y - start.y;
        if (this.scale === 1 && Math.abs(dx) >= 45 && Math.abs(dx) > Math.abs(dy)) {
            if (dx < 0) {
                this.next();
            } else {
                this.previous();
            }
        } else if (Math.hypot(dx, dy) < 10) {
            if (lastTap && event.timeStamp - lastTap.time < 350 && Math.hypot(point.x - lastTap.x, point.y - lastTap.y) < 30) {
                this.zoom(this.scale > 1 ? 1 : 2, point.x, point.y);
            } else {
                this.lastTap = { ...point, time: event.timeStamp };
            }
        }
    },
}));

/* =============================================================
   Announcements Search / Category Filter

   Expected config:
   announcementBoard({
       items: [
           {
               category: 'jobs',
               search: 'ประกาศรับสมัครงาน งานทรัพยากรบุคคล ...'
           }
       ]
   })
============================================================= */
Alpine.data('announcementBoard', (config = {}) => ({
    query: '',
    category: 'all',
    items: Array.isArray(config.items) ? config.items : [],
    mobilePageSize: Number(config.mobilePageSize) || 4,
    desktopPageSize: Number(config.desktopPageSize) || 6,
    visibleLimit: 4,
    mediaQuery: null,

    init() {
        this.mediaQuery = window.matchMedia('(min-width: 640px)');
        this.resetVisibleLimit();
        this.mediaQuery.addEventListener('change', () => this.resetVisibleLimit());
        this.$watch('query', () => this.resetVisibleLimit());
    },

    normalize(value) {
        return String(value ?? '')
            .normalize('NFC')
            .replace(/\s+/g, ' ')
            .trim()
            .toLocaleLowerCase('th-TH');
    },

    normalizeCategory(value) {
        const normalized = this.normalize(value);
        return normalized || 'all';
    },

    itemMatches(item) {
        if (!item || typeof item !== 'object') {
            return false;
        }

        const selectedCategory = this.normalizeCategory(this.category);
        const itemCategory = this.normalizeCategory(item.category);

        const categoryMatches = selectedCategory === 'all'
            || itemCategory === selectedCategory;

        if (!categoryMatches) {
            return false;
        }

        const query = this.normalize(this.query);

        if (!query) {
            return true;
        }

        const searchableText = this.normalize(item.search);

        // รองรับการค้นหาหลายคำ โดยทุกคำต้องพบในข้อความเดียวกัน
        const keywords = query.split(' ').filter(Boolean);

        return keywords.every((keyword) => searchableText.includes(keyword));
    },

    get pageSize() {
        return this.mediaQuery?.matches ? this.desktopPageSize : this.mobilePageSize;
    },

    get filteredIndexes() {
        return this.items.reduce((indexes, item, index) => {
            if (this.itemMatches(item)) {
                indexes.push(index);
            }

            return indexes;
        }, []);
    },

    isVisible(index) {
        return this.filteredIndexes
            .slice(0, this.visibleLimit)
            .includes(Number(index));
    },

    get filteredCount() {
        return this.filteredIndexes.length;
    },

    get visibleCount() {
        return Math.min(this.visibleLimit, this.filteredCount);
    },

    get remainingCount() {
        return Math.max(this.filteredCount - this.visibleCount, 0);
    },

    get hasMore() {
        return this.remainingCount > 0;
    },

    get hasActiveFilter() {
        return this.normalize(this.query) !== '' || this.category !== 'all';
    },

    get resultLabel() {
        if (this.items.length === 0) {
            return 'ยังไม่มีข่าวสารและประกาศ';
        }

        if (!this.hasActiveFilter) {
            return `แสดง ${this.visibleCount} จาก ${this.items.length} รายการล่าสุด`;
        }

        if (this.filteredCount === 0) {
            return 'ไม่พบรายการที่ตรงกับการค้นหา';
        }

        return `พบ ${this.filteredCount} รายการ แสดง ${this.visibleCount} รายการ`;
    },

    resetVisibleLimit() {
        this.visibleLimit = this.pageSize;
    },

    showMore() {
        this.visibleLimit += this.pageSize;
    },

    setCategory(category) {
        this.category = this.normalizeCategory(category);
        this.resetVisibleLimit();
    },

    clearSearch() {
        this.query = '';
    },

    resetFilters() {
        this.query = '';
        this.category = 'all';
        this.resetVisibleLimit();
    },
}));

/* =============================================================
   Start Alpine
============================================================= */
Alpine.start();
