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

    isVisible(index) {
        const item = this.items[Number(index)];
        return this.itemMatches(item);
    },

    get filteredCount() {
        return this.items.reduce(
            (count, item) => count + (this.itemMatches(item) ? 1 : 0),
            0,
        );
    },

    get hasActiveFilter() {
        return this.normalize(this.query) !== '' || this.category !== 'all';
    },

    get resultLabel() {
        if (this.items.length === 0) {
            return 'ยังไม่มีข่าวสารและประกาศ';
        }

        if (!this.hasActiveFilter) {
            return `แสดง ${this.items.length} รายการล่าสุด`;
        }

        if (this.filteredCount === 0) {
            return 'ไม่พบรายการที่ตรงกับการค้นหา';
        }

        return `พบ ${this.filteredCount} รายการ`;
    },

    setCategory(category) {
        this.category = this.normalizeCategory(category);
    },

    clearSearch() {
        this.query = '';
    },

    resetFilters() {
        this.query = '';
        this.category = 'all';
    },
}));

/* =============================================================
   Start Alpine
============================================================= */
Alpine.start();
