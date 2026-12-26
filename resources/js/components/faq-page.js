export default function faqPage({
    items = [],
    initialLimit = 6,
    stepSize = 5,
} = {}) {
    return {
        query: "",
        openDropdown: false,
        activeIndex: -1,
        selectedFaq: null,
        highlightedFaqId: null,
        highlightTimer: null,
        viewedIds: new Set(),
        initialLimit,
        stepSize,
        visibleCount: initialLimit,
        items,

        normalize(str) {
            return (str || "").toLowerCase().trim();
        },

        get filteredItems() {
            const q = this.normalize(this.query);
            if (!q) return [];

            return this.items
                .filter((item) => this.normalize(item.question).includes(q))
                .slice(0, 12);
        },

        get listPool() {
            const selectedId = this.selectedFaq?.id;
            return selectedId
                ? this.items.filter((item) => item.id !== selectedId)
                : this.items;
        },

        get visibleItems() {
            return this.listPool.slice(0, this.visibleCount);
        },

        get remainingCount() {
            return Math.max(0, this.listPool.length - this.visibleCount);
        },

        isFaqVisible(id) {
            return this.visibleItems.some((item) => item.id === id);
        },

        loadMore() {
            this.visibleCount = Math.min(
                this.listPool.length,
                this.visibleCount + this.stepSize,
            );
        },

        collapseList() {
            this.visibleCount = this.initialLimit;
            this.scrollToSearch();
        },

        scrollToSearch() {
            const input =
                this.$refs.searchInput ?? document.getElementById("Search");
            if (!input) return;

            input.scrollIntoView({ behavior: "smooth", block: "center" });
            this.$nextTick(() => {
                input.focus({ preventScroll: true });
                if (this.query.trim().length > 0) {
                    this.openDropdown = true;
                }
            });
        },

        jumpToFaq(id) {
            this.highlightedFaqId = id;
            clearTimeout(this.highlightTimer);

            this.$nextTick(() => {
                const el = document.getElementById(`faq-${id}`);
                if (!el) return;

                el.open = true;
                el.scrollIntoView({ behavior: "smooth", block: "center" });

                this.highlightTimer = setTimeout(() => {
                    if (this.highlightedFaqId === id) {
                        this.highlightedFaqId = null;
                    }
                }, 2200);
            });
        },

        highlightParts(text) {
            const q = this.query.trim();
            if (!q) return [{ text, match: false }];

            const escaped = q.replace(/[.*+?^${}()|[\]\\]/g, "\\$&");
            const regex = new RegExp(
                `(^|[^\\p{L}\\p{N}_])(${escaped}[\\p{L}\\p{N}_]*)`,
                "giu",
            );

            const parts = [];
            let lastIndex = 0;

            for (const match of text.matchAll(regex)) {
                const fullMatch = match[0];
                const prefix = match[1] || "";
                const matchedWord = match[2] || "";
                const start = match.index ?? 0;

                if (start > lastIndex) {
                    parts.push({
                        text: text.slice(lastIndex, start),
                        match: false,
                    });
                }

                if (prefix) {
                    parts.push({ text: prefix, match: false });
                }

                parts.push({ text: matchedWord, match: true });
                lastIndex = start + fullMatch.length;
            }

            if (lastIndex < text.length) {
                parts.push({ text: text.slice(lastIndex), match: false });
            }

            return parts.length ? parts : [{ text, match: false }];
        },

        selectItem(item) {
            this.query = "";
            this.openDropdown = false;
            this.activeIndex = -1;
            this.trackView(item.id);

            if (this.isFaqVisible(item.id)) {
                this.jumpToFaq(item.id);
            } else {
                this.highlightedFaqId = null;
                this.selectedFaq = item;
            }
        },

        clearSearch() {
            this.query = "";
            this.selectedFaq = null;
            this.highlightedFaqId = null;
            clearTimeout(this.highlightTimer);
            this.openDropdown = false;
            this.activeIndex = -1;

            this.$nextTick(() => {
                const input =
                    this.$refs.searchInput ?? document.getElementById("Search");
                if (input) {
                    input.value = "";
                    input.focus();
                }
            });
        },

        move(delta) {
            const len = this.filteredItems.length;
            if (!len) return;
            this.openDropdown = true;
            this.activeIndex = (this.activeIndex + delta + len) % len;
        },

        trackView(faqId) {
            const id = Number(faqId);
            const csrf = document.querySelector(
                'meta[name="csrf-token"]',
            )?.content;

            if (!id || !csrf || this.viewedIds.has(id)) return;
            this.viewedIds.add(id);

            fetch(`/faq/${id}/view`, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": csrf,
                    Accept: "application/json",
                },
            }).catch(() => {});
        },
    };
}
