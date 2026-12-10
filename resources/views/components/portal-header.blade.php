@props([
    'title' => 'OJT PORTAL',
])

<header
    x-data="{
        hoursMinutes: '',
        seconds: '',
        ampm: '',
        dateText: '',
        isFullscreen: false,
        updateClock() {
            const now = new Date();
            let h = now.getHours();
            const m = String(now.getMinutes()).padStart(2, '0');
            const s = String(now.getSeconds()).padStart(2, '0');
            this.ampm = h >= 12 ? 'PM' : 'AM';
            h = h % 12 || 12;
            this.hoursMinutes = `${h}:${m}`;
            this.seconds = `:${s}`;

            const days = ['SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT'];
            const months = ['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'];
            this.dateText = `${days[now.getDay()]}, ${months[now.getMonth()]} ${now.getDate()}, ${now.getFullYear()}`;
        },
        toggleFullscreen() {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen?.();
            } else {
                document.exitFullscreen?.();
            }
        },
        init() {
            this.updateClock();
            setInterval(() => this.updateClock(), 1000);
            document.addEventListener('fullscreenchange', () => {
                this.isFullscreen = !!document.fullscreenElement;
            });
        }
    }"
    class="bg-white border-b border-gray-200 px-6 lg:px-8 py-3.5 flex items-center justify-between gap-4"
>
    <!-- Portal Title -->
    <h1 class="text-xl sm:text-2xl font-extrabold tracking-wide text-green-cobra uppercase">
        {{ $title }}
    </h1>

    <!-- Right Controls: Live Clock & Fullscreen -->
    <div class="flex items-center gap-3">
        <!-- Clock Card -->
        <div class="relative flex items-center gap-3 rounded-xl bg-[#EEF6F0] border border-[#D4E6D9] px-4 py-2 overflow-hidden">
            <span class="absolute left-0 top-0 bottom-0 w-1 bg-[#E0A70D]" aria-hidden="true"></span>

            <svg
                class="w-5 h-5 text-clsu-green shrink-0"
                fill="none"
                stroke="currentColor"
                stroke-width="1.75"
                viewBox="0 0 24 24"
            >
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 1 1-20 0 10 10 0 0 1 20 0Z" />
            </svg>

            <div class="leading-tight">
                <div class="flex items-baseline gap-1 font-mono tabular-nums">
                    <span class="text-sm sm:text-base font-bold text-green-cobra" x-text="hoursMinutes"></span><span class="text-xs font-semibold text-clsu-green" x-text="seconds"></span>
                    <span class="text-[11px] font-bold text-[#C69214] ml-0.5" x-text="ampm"></span>
                </div>
                <p class="text-[10px] sm:text-[11px] font-medium tracking-wider text-gray-500 uppercase mt-0.5" x-text="dateText"></p>
            </div>
        </div>

        <!-- Fullscreen Toggle -->
        <button
            type="button"
            @click="toggleFullscreen()"
            :aria-label="isFullscreen ? 'Exit fullscreen' : 'Enter fullscreen'"
            title="Toggle Fullscreen"
            class="w-10 h-10 rounded-xl bg-white border border-gray-200 hover:border-clsu-green/40 hover:bg-[#F5FAF6] flex items-center justify-center text-clsu-green transition-colors focus:outline-none"
        >
            <svg x-show="!isFullscreen" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 9V5a1 1 0 0 1 1-1h4m6 0h4a1 1 0 0 1 1 1v4m0 6v4a1 1 0 0 1-1 1h-4M9 20H5a1 1 0 0 1-1-1v-4" />
            </svg>
            <svg x-show="isFullscreen" style="display: none;" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 4v4a1 1 0 0 1-1 1H4m16 0h-4a1 1 0 0 1-1-1V4m0 16v-4a1 1 0 0 1 1-1h4M4 15h4a1 1 0 0 1 1 1v4" />
            </svg>
        </button>
    </div>
</header>
