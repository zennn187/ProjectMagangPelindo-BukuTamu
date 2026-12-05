@props([
    'id' => null,
    'name',
    'value' => '',
    'placeholder' => 'Pilih...',
    'searchPlaceholder' => 'Cari...',
    'options' => [],
])

@php
    $componentId = $id ?: 'combobox-' . \Illuminate\Support\Str::random(6);
    $listboxId = $componentId . '-listbox';
@endphp

<div
    x-data="{
        open: false,
        search: '',
        selected: @js((string) $value),
        activeIndex: -1,
        options: @js($options),
        get filteredOptions() {
            const q = this.search.trim().toLowerCase();
            if (!q) return this.options;
            return this.options.filter((opt) => opt.label.toLowerCase().includes(q));
        },
        get selectedLabel() {
            const found = this.options.find((opt) => String(opt.value) === String(this.selected));
            return found ? found.label : @js($placeholder);
        },
        toggle() {
            this.open = !this.open;
            if (this.open) {
                this.search = '';
                this.activeIndex = Math.max(0, this.filteredOptions.findIndex((opt) => String(opt.value) === String(this.selected)));
                this.$nextTick(() => this.$refs.searchInput?.focus());
            }
        },
        close() {
            this.open = false;
            this.activeIndex = -1;
        },
        select(val) {
            this.selected = String(val);
            this.close();
            this.$refs.trigger?.focus();
        },
        move(step) {
            if (!this.open) {
                this.toggle();
                return;
            }
            const len = this.filteredOptions.length;
            if (len === 0) return;
            this.activeIndex = (this.activeIndex + step + len) % len;
        },
        selectActive() {
            if (!this.open) {
                this.toggle();
                return;
            }
            const item = this.filteredOptions[this.activeIndex];
            if (item) this.select(item.value);
        }
    }"
    @click.outside="close()"
    @keydown.escape.window="if (open) { close(); $refs.trigger?.focus(); }"
    class="relative w-full"
>
    <input type="hidden" name="{{ $name }}" :value="selected">

    <button
        id="{{ $componentId }}"
        x-ref="trigger"
        type="button"
        role="combobox"
        :aria-expanded="open.toString()"
        aria-haspopup="listbox"
        aria-controls="{{ $listboxId }}"
        @click="toggle()"
        @keydown.arrow-down.prevent="move(1)"
        @keydown.arrow-up.prevent="move(-1)"
        @keydown.enter.prevent="selectActive()"
        class="soft-input flex w-full items-center justify-between gap-2 text-left text-sm text-bank-navy focus:outline-none focus:ring-2 focus:ring-bank-blue/30"
    >
        <span class="truncate" x-text="selectedLabel"></span>
        <svg class="h-4 w-4 shrink-0 text-slate-500 transition-transform duration-150" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    <div
        x-show="open"
        x-cloak
        x-transition.opacity.duration.100ms
        class="absolute left-0 right-0 z-40 mt-1.5 overflow-hidden rounded-xl border border-bank-light bg-white shadow-lg ring-1 ring-black/5"
    >
        <div class="border-b border-bank-light p-2">
            <input
                x-ref="searchInput"
                x-model="search"
                type="text"
                placeholder="{{ $searchPlaceholder }}"
                aria-label="{{ $searchPlaceholder }}"
                @input="activeIndex = filteredOptions.length ? Math.max(0, filteredOptions.findIndex((opt) => String(opt.value) === String(selected))) : -1"
                @keydown.arrow-down.prevent="move(1)"
                @keydown.arrow-up.prevent="move(-1)"
                @keydown.enter.prevent="selectActive()"
                @keydown.escape.prevent="close(); $refs.trigger?.focus()"
                class="w-full rounded-lg border border-bank-light bg-bank-bg px-2.5 py-1.5 text-xs text-bank-navy placeholder:text-slate-400 focus:border-bank-blue focus:outline-none"
            >
        </div>

        <ul
            id="{{ $listboxId }}"
            role="listbox"
            class="max-h-56 overflow-y-auto py-1 text-sm"
        >
            <template x-for="(opt, idx) in filteredOptions" :key="opt.value">
                <li
                    role="option"
                    :aria-selected="(String(opt.value) === String(selected)).toString()"
                    @click="select(opt.value)"
                    @mouseenter="activeIndex = idx"
                    class="flex cursor-pointer items-center justify-between gap-2 px-3 py-2 text-xs transition-colors"
                    :class="activeIndex === idx ? 'bg-bank-bg text-bank-navy font-medium' : 'text-bank-navy hover:bg-bank-bg/60'"
                >
                    <span class="truncate" x-text="opt.label"></span>
                    <svg
                        x-show="String(opt.value) === String(selected)"
                        class="h-4 w-4 shrink-0 text-bank-blue"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2.2"
                        aria-hidden="true"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                </li>
            </template>
            <li x-show="filteredOptions.length === 0" class="px-3 py-3 text-center text-xs text-slate-500">
                Tidak ada pilihan yang cocok.
            </li>
        </ul>
    </div>
</div>
