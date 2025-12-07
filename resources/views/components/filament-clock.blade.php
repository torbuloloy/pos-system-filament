<div
    x-data="{
        time: '',
        date: '',
        init() {
            this.update();
            setInterval(() => this.update(), 1000);
        },
        update() {
            const now = new Date();
            this.time = new Intl.DateTimeFormat('en-US', {
                hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true
            }).format(now);
            this.date = new Intl.DateTimeFormat('en-US', {
                weekday: 'short', month: 'short', day: 'numeric', year: 'numeric'
            }).format(now);
        }
    }"
    class="flex flex-col items-center justify-center px-6 py-3 rounded-2xl shadow-lg border border-primary-400/50 bg-gradient-to-br from-primary-400 to-primary-600 text-white min-w-[160px]"
>
    <div class="text-2xl font-bold tracking-tight tabular-nums drop-shadow-sm" x-text="time"></div>
    <div class="w-full h-px bg-white/30 my-1"></div>
    <div class="text-xs font-medium uppercase tracking-wider text-white/90" x-text="date"></div>
</div>
